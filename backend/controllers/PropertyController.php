<?php
namespace App\Controllers;

use App\Db\Connection;
use App\Models\Property;
use App\Models\ActivityLog;
use App\Helpers\Response;
use App\Helpers\Sanitizer;
use App\Middleware\AuthMiddleware;
use PDO;

class PropertyController {
    private PDO $db;
    private Property $propertyModel;
    private ActivityLog $activityLogModel;

    public function __construct() {
        $this->db = Connection::getConnection();
        $this->propertyModel = new Property($this->db);
        $this->activityLogModel = new ActivityLog($this->db);
    }

    /**
     * Search properties listing
     */
    public function search(): void {
        $filters = [
            'city'          => Sanitizer::sanitizeString($_GET['city'] ?? ''),
            'state'         => Sanitizer::sanitizeString($_GET['state'] ?? ''),
            'property_type' => Sanitizer::sanitizeString($_GET['property_type'] ?? ''),
            'budget_min'    => isset($_GET['budget_min']) ? Sanitizer::sanitizeFloat($_GET['budget_min']) : '',
            'budget_max'    => isset($_GET['budget_max']) ? Sanitizer::sanitizeFloat($_GET['budget_max']) : '',
            'keywords'      => Sanitizer::sanitizeString($_GET['keywords'] ?? '')
        ];

        $page = isset($_GET['page']) ? max(1, Sanitizer::sanitizeInt($_GET['page'])) : 1;
        $limit = isset($_GET['limit']) ? min(50, max(1, Sanitizer::sanitizeInt($_GET['limit']))) : 10;
        $offset = ($page - 1) * $limit;

        $sortBy = Sanitizer::sanitizeString($_GET['sort_by'] ?? 'created_at');
        $sortOrder = strtoupper(Sanitizer::sanitizeString($_GET['sort_order'] ?? 'DESC'));

        $totalMatches = $this->propertyModel->searchCount($filters);
        $properties = $this->propertyModel->search($filters, $limit, $offset, $sortBy, $sortOrder);

        Response::json(200, true, "Search completed.", [
            'properties'    => $properties,
            'pagination' => [
                'total_items'  => $totalMatches,
                'current_page' => $page,
                'limit'        => $limit,
                'total_pages'  => ceil($totalMatches / $limit)
            ]
        ]);
    }

    /**
     * Show details of specific property and increment views
     */
    public function show(int $id): void {
        $property = $this->propertyModel->findById($id);
        if (!$property) {
            Response::json(404, false, "Property listing not found.");
        }

        // Increment view count
        $this->propertyModel->incrementViews($id);

        Response::json(200, true, "Property details retrieved.", $property);
    }

    /**
     * Create a new property listing
     */
    public function create(): void {
        $auth = new AuthMiddleware();
        $userPayload = $auth->authenticate();

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input && empty($_POST)) {
            Response::json(400, false, "Request parameters are missing.");
        }

        // Support both application/json and multipart/form-data
        $data = !empty($_POST) ? $_POST : $input;
        $sanitized = Sanitizer::sanitizeArray($data);

        $required = ['title', 'description', 'property_type', 'price', 'area', 'full_address', 'pincode'];
        foreach ($required as $field) {
            if (empty($sanitized[$field])) {
                Response::json(400, false, "Field '{$field}' is required.");
            }
        }

        $sanitized['created_by'] = $userPayload['id'];

        $this->db->beginTransaction();
        try {
            $propertyId = $this->propertyModel->create($sanitized);

            // Handle image uploads if present
            if (!empty($_FILES['images'])) {
                $this->handleImageUploads($propertyId);
            }

            $this->activityLogModel->log($userPayload['id'], null, 'property_create', "Property ID {$propertyId} created. Status set to pending admin approval.", $_SERVER['REMOTE_ADDR']);
            $this->db->commit();
            
            Response::json(201, true, "Property listing created successfully. Pending administrative verification.", ['id' => $propertyId]);
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Property Creation Failed: " . $e->getMessage());
            Response::json(500, false, "Failed to create property listing due to server error.");
        }
    }

    /**
     * Update an existing property listing
     */
    public function update(int $id): void {
        $auth = new AuthMiddleware();
        $userPayload = $auth->authenticate();

        $property = $this->propertyModel->findById($id);
        if (!$property) {
            Response::json(404, false, "Property listing not found.");
        }

        // Strict Ownership check (Only lister or admin can update)
        if ($property['created_by'] !== $userPayload['id'] && !in_array($userPayload['role'], ['admin', 'superadmin'])) {
            Response::json(403, false, "Forbidden: You are not authorized to update this listing.");
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $data = !empty($_POST) ? $_POST : $input;
        if (!$data) {
            Response::json(400, false, "No fields provided to update.");
        }

        $sanitized = Sanitizer::sanitizeArray($data);

        // Keep existing values if fields omitted
        $updatedData = [
            'title'         => $sanitized['title'] ?? $property['title'],
            'description'   => $sanitized['description'] ?? $property['description'],
            'property_type' => $sanitized['property_type'] ?? $property['property_type'],
            'price'         => $sanitized['price'] ?? $property['price'],
            'area'          => $sanitized['area'] ?? $property['area'],
            'city'          => $sanitized['city'] ?? $property['city'],
            'state'         => $sanitized['state'] ?? $property['state'],
            'full_address'  => $sanitized['full_address'] ?? $property['full_address'],
            'pincode'       => $sanitized['pincode'] ?? $property['pincode']
        ];

        $this->db->beginTransaction();
        try {
            $this->propertyModel->update($id, $updatedData);

            // Handle image uploads if present
            if (!empty($_FILES['images'])) {
                $this->handleImageUploads($id);
            }

            $this->activityLogModel->log($userPayload['id'], null, 'property_update', "Property ID {$id} updated.", $_SERVER['REMOTE_ADDR']);
            $this->db->commit();
            
            Response::json(200, true, "Property listing updated successfully.");
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Property Update Failed: " . $e->getMessage());
            Response::json(500, false, "Failed to update property listing.");
        }
    }

    /**
     * Delete property listing
     */
    public function delete(int $id): void {
        $auth = new AuthMiddleware();
        $userPayload = $auth->authenticate();

        $property = $this->propertyModel->findById($id);
        if (!$property) {
            Response::json(404, false, "Property listing not found.");
        }

        // Ownership/Admin check
        if ($property['created_by'] !== $userPayload['id'] && !in_array($userPayload['role'], ['admin', 'superadmin'])) {
            Response::json(403, false, "Forbidden: You are not authorized to delete this listing.");
        }

        $this->db->beginTransaction();
        try {
            // Delete physical images first
            $images = $this->propertyModel->getImages($id);
            foreach ($images as $img) {
                $filePath = __DIR__ . '/../' . $img['image_path'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            $this->propertyModel->delete($id);
            $this->activityLogModel->log($userPayload['id'], null, 'property_delete', "Property ID {$id} deleted.", $_SERVER['REMOTE_ADDR']);
            $this->db->commit();
            
            Response::json(200, true, "Property listing and associated images deleted successfully.");
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Property Deletion Failed: " . $e->getMessage());
            Response::json(500, false, "Failed to delete property listing.");
        }
    }

    /**
     * Returns properties listed by the logged-in user
     */
    public function getMyProperties(): void {
        $auth = new AuthMiddleware();
        $userPayload = $auth->authenticate();

        $properties = $this->propertyModel->getMyProperties($userPayload['id']);
        Response::json(200, true, "My properties listing retrieved.", $properties);
    }

    /**
     * Helper to process multiple file uploads securely
     */
    private function handleImageUploads(int $propertyId): void {
        $files = $_FILES['images'];
        $uploadDir = __DIR__ . '/../uploads/properties/';

        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        $maxSize = 5 * 1024 * 1024; // 5 MB

        $filesCount = is_array($files['name']) ? count($files['name']) : 1;

        for ($i = 0; $i < $filesCount; $i++) {
            $fileName = is_array($files['name']) ? $files['name'][$i] : $files['name'];
            $fileTmpName = is_array($files['tmp_name']) ? $files['tmp_name'][$i] : $files['tmp_name'];
            $fileSize = is_array($files['size']) ? $files['size'][$i] : $files['size'];
            $fileError = is_array($files['error']) ? $files['error'][$i] : $files['error'];

            if ($fileError !== UPLOAD_ERR_OK) {
                continue;
            }

            // Size validation
            if ($fileSize > $maxSize) {
                continue; // Skip oversized files
            }

            // MIME type validation
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $fileTmpName);
            finfo_close($finfo);

            if (!in_array($mimeType, $allowedTypes)) {
                continue; // Skip unsupported extensions
            }

            $ext = pathinfo($fileName, PATHINFO_EXTENSION);
            if (empty($ext)) {
                $ext = ($mimeType === 'image/png') ? 'png' : (($mimeType === 'image/webp') ? 'webp' : 'jpg');
            }

            // Secure unique file naming
            $newFileName = 'prop_' . $propertyId . '_' . bin2hex(random_bytes(8)) . '.' . strtolower($ext);
            $destination = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpName, $destination)) {
                // Set first image as thumbnail
                $isThumbnail = ($i === 0 && count($this->propertyModel->getImages($propertyId)) === 0);
                $imagePath = 'uploads/properties/' . $newFileName;
                
                $this->propertyModel->addImage($propertyId, $imagePath, $isThumbnail);
            }
        }
    }
}
