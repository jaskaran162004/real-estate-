<?php
namespace App\Controllers;

use App\Db\Connection;
use App\Models\Admin;
use App\Models\User;
use App\Models\Property;
use App\Models\Lead;
use App\Models\ActivityLog;
use App\Services\JWTService;
use App\Helpers\Response;
use App\Helpers\Sanitizer;
use App\Middleware\AuthMiddleware;
use PDO;

class AdminController {
    private PDO $db;
    private Admin $adminModel;
    private User $userModel;
    private Property $propertyModel;
    private Lead $leadModel;
    private ActivityLog $activityLogModel;
    private JWTService $jwtService;

    public function __construct() {
        $this->db = Connection::getConnection();
        $this->adminModel = new Admin($this->db);
        $this->userModel = new User($this->db);
        $this->propertyModel = new Property($this->db);
        $this->leadModel = new Lead($this->db);
        $this->activityLogModel = new ActivityLog($this->db);
        $this->jwtService = new JWTService();
    }

    /**
     * Authenticates administrator credentials and returns token
     */
    public function login(): void {
        $input = json_decode(file_get_contents('php://input'), true);
        $email = Sanitizer::sanitizeEmail($input['email'] ?? '');
        $password = $input['password'] ?? '';

        if (empty($email) || empty($password)) {
            Response::json(400, false, "Email and password parameters are required.");
        }

        $admin = $this->adminModel->findByEmail($email);
        if (!$admin || !password_verify($password, $admin['password'])) {
            Response::json(401, false, "Invalid admin credentials.");
        }

        if ($admin['status'] !== 'active') {
            Response::json(403, false, "Admin account has been deactivated.");
        }

        // Generate JTI and token
        $jti = bin2hex(random_bytes(16));
        $jwtConfig = require __DIR__ . '/../config/jwt.php';
        $expiryTime = time() + (int)$jwtConfig['expiry'];

        $payload = [
            'id' => $admin['id'],
            'email' => $admin['email'],
            'name' => $admin['name'],
            'role' => $admin['role']
        ];

        $token = $this->jwtService->generateToken($payload, $jti);

        // Store active admin session
        $sql = "INSERT INTO sessions (admin_id, jwt_id, token_expiry, user_agent, ip_address) 
                VALUES (:admin_id, :jwt_id, :token_expiry, :user_agent, :ip_address)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':admin_id' => $admin['id'],
            ':jwt_id' => $jti,
            ':token_expiry' => $expiryTime,
            ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
            ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'
        ]);

        $this->activityLogModel->log(null, $admin['id'], 'admin_login', 'Admin logged in successfully.', $_SERVER['REMOTE_ADDR']);

        Response::json(200, true, "Admin login successful.", [
            'token' => $token,
            'admin' => [
                'id' => $admin['id'],
                'name' => $admin['name'],
                'email' => $admin['email'],
                'role' => $admin['role']
            ]
        ]);
    }

    /**
     * Retrieves aggregated administrative statistics
     */
    public function getStats(): void {
        $auth = new AuthMiddleware();
        $auth->authenticate('admin');

        // Extract totals
        $totalUsers = (int)$this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $pendingProperties = (int)$this->db->query("SELECT COUNT(*) FROM properties WHERE status = 'pending'")->fetchColumn();
        $approvedProperties = (int)$this->db->query("SELECT COUNT(*) FROM properties WHERE status = 'approved'")->fetchColumn();
        $totalProperties = (int)$this->db->query("SELECT COUNT(*) FROM properties")->fetchColumn();
        $totalViews = (int)$this->db->query("SELECT COALESCE(SUM(views_count), 0) FROM properties")->fetchColumn();
        $totalLeads = (int)$this->db->query("SELECT COUNT(*) FROM leads")->fetchColumn();

        Response::json(200, true, "Admin statistics retrieved.", [
            'users' => $totalUsers,
            'properties' => [
                'pending' => $pendingProperties,
                'approved' => $approvedProperties,
                'total' => $totalProperties
            ],
            'views' => $totalViews,
            'leads' => $totalLeads
        ]);
    }

    /**
     * List all registered users
     */
    public function getUsers(): void {
        $auth = new AuthMiddleware();
        $auth->authenticate('admin');

        $users = $this->userModel->getAllUsers();
        Response::json(200, true, "Users listing retrieved.", $users);
    }

    /**
     * Updates user status (Admin toggle active/suspended)
     */
    public function updateUserStatus(int $id): void {
        $auth = new AuthMiddleware();
        $adminPayload = $auth->authenticate('admin');

        $input = json_decode(file_get_contents('php://input'), true);
        $status = Sanitizer::sanitizeString($input['status'] ?? '');

        if (!in_array($status, ['active', 'suspended'])) {
            Response::json(400, false, "Invalid status parameter. Must be active or suspended.");
        }

        $success = $this->userModel->updateStatus($id, $status);
        if ($success) {
            $this->activityLogModel->log(null, $adminPayload['id'], 'user_status_update', "User ID {$id} status updated to {$status}.", $_SERVER['REMOTE_ADDR']);
            Response::json(200, true, "User status updated successfully.");
        } else {
            Response::json(500, false, "Failed to update user status.");
        }
    }

    /**
     * List all property listings
     */
    public function getProperties(): void {
        $auth = new AuthMiddleware();
        $auth->authenticate('admin');

        $properties = $this->propertyModel->getAllAdminProperties();
        Response::json(200, true, "Properties listing retrieved.", $properties);
    }

    /**
     * Approves listing for listing view
     */
    public function approveListing(int $id): void {
        $auth = new AuthMiddleware();
        $adminPayload = $auth->authenticate('admin');

        $property = $this->propertyModel->findById($id);
        if (!$property) {
            Response::json(404, false, "Property listing not found.");
        }

        $success = $this->propertyModel->updateApprovalStatus($id, 'approved', $adminPayload['id']);
        if ($success) {
            $this->activityLogModel->log(null, $adminPayload['id'], 'property_approve', "Property ID {$id} approved.", $_SERVER['REMOTE_ADDR']);
            Response::json(200, true, "Property listing approved successfully.");
        } else {
            Response::json(500, false, "Failed to approve property listing.");
        }
    }

    /**
     * Rejects listing
     */
    public function rejectListing(int $id): void {
        $auth = new AuthMiddleware();
        $adminPayload = $auth->authenticate('admin');

        $property = $this->propertyModel->findById($id);
        if (!$property) {
            Response::json(404, false, "Property listing not found.");
        }

        $success = $this->propertyModel->updateApprovalStatus($id, 'rejected', $adminPayload['id']);
        if ($success) {
            $this->activityLogModel->log(null, $adminPayload['id'], 'property_reject', "Property ID {$id} rejected.", $_SERVER['REMOTE_ADDR']);
            Response::json(200, true, "Property listing rejected successfully.");
        } else {
            Response::json(500, false, "Failed to reject property listing.");
        }
    }

    /**
     * Admin forcefully removes listing
     */
    public function deleteSpamListing(int $id): void {
        $auth = new AuthMiddleware();
        $adminPayload = $auth->authenticate('admin');

        $property = $this->propertyModel->findById($id);
        if (!$property) {
            Response::json(404, false, "Property listing not found.");
        }

        $this->db->beginTransaction();
        try {
            $images = $this->propertyModel->getImages($id);
            foreach ($images as $img) {
                $filePath = __DIR__ . '/../' . $img['image_path'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            $this->propertyModel->delete($id);
            $this->activityLogModel->log(null, $adminPayload['id'], 'property_spam_delete', "Property ID {$id} deleted as spam.", $_SERVER['REMOTE_ADDR']);
            $this->db->commit();
            
            Response::json(200, true, "Spam listing deleted successfully.");
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Spam Listing Deletion Transaction Failed: " . $e->getMessage());
            Response::json(500, false, "Failed to delete listing.");
        }
    }

    /**
     * Lists all inquiries
     */
    public function getLeads(): void {
        $auth = new AuthMiddleware();
        $auth->authenticate('admin');

        $leads = $this->leadModel->getAllAdminLeads();
        Response::json(200, true, "All leads retrieved successfully.", $leads);
    }

    /**
     * Lists recent activity logs
     */
    public function getLogs(): void {
        $auth = new AuthMiddleware();
        $auth->authenticate('admin');

        $logs = $this->activityLogModel->getLogs();
        Response::json(200, true, "Activity logs retrieved successfully.", $logs);
    }
}
