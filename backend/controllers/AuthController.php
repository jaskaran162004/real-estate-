<?php
namespace App\Controllers;

use App\Db\Connection;
use App\Models\User;
use App\Models\ActivityLog;
use App\Services\MailService;
use App\Services\JWTService;
use App\Helpers\Response;
use App\Helpers\Sanitizer;
use App\Middleware\RateLimiter;
use App\Middleware\AuthMiddleware;
use PDO;

class AuthController {
    private PDO $db;
    private User $userModel;
    private ActivityLog $activityLogModel;
    private MailService $mailService;
    private JWTService $jwtService;

    public function __construct() {
        $this->db = Connection::getConnection();
        $this->userModel = new User($this->db);
        $this->activityLogModel = new ActivityLog($this->db);
        $this->mailService = new MailService();
        $this->jwtService = new JWTService();
    }

    /**
     * Handles user registration
     */
    public function register(): void {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            Response::json(400, false, "Invalid JSON input.");
        }

        $sanitized = Sanitizer::sanitizeArray($input);
        
        $required = ['name', 'email', 'phone', 'password'];
        foreach ($required as $field) {
            if (empty($sanitized[$field])) {
                Response::json(400, false, "Field '{$field}' is required.");
            }
        }

        // Email format check
        if (!filter_var($sanitized['email'], FILTER_VALIDATE_EMAIL)) {
            Response::json(400, false, "Invalid email address format.");
        }

        // Check if duplicate user exists
        if ($this->userModel->findByEmail($sanitized['email'])) {
            Response::json(409, false, "Email address is already registered.");
        }

        // Create transaction to verify insert & email
        $this->db->beginTransaction();
        try {
            $userId = $this->userModel->create($sanitized);
            
            // Generate verification OTP
            $otp = (string)rand(100000, 999999);
            $this->userModel->addOTP($sanitized['email'], $otp, 15);

            // Send Verification email
            $emailSent = $this->mailService->sendOTP($sanitized['email'], $sanitized['name'], $otp);
            
            if (!$emailSent) {
                // Warning logged but keep registration
                error_log("Verification email failed to send to: " . $sanitized['email']);
            }

            // Send registration alert to admin
            $this->mailService->sendRegistrationAlert($sanitized['email'], $sanitized['name'], $sanitized['phone']);

            $this->activityLogModel->log($userId, null, 'user_register', 'User registered successfully. Status set to inactive pending email OTP verification.', $_SERVER['REMOTE_ADDR']);
            $this->db->commit();
            
            Response::json(201, true, "Registration successful. Please check your email for the OTP verification code.");
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Registration Transaction Failed: " . $e->getMessage());
            Response::json(500, false, "Registration failed due to server error.");
        }
    }

    /**
     * Verifies OTP to activate user account
     */
    public function verifyEmail(): void {
        $input = json_decode(file_get_contents('php://input'), true);
        $email = Sanitizer::sanitizeEmail($input['email'] ?? '');
        $otp = Sanitizer::sanitizeString($input['otp'] ?? '');

        if (empty($email) || empty($otp)) {
            Response::json(400, false, "Email and OTP parameters are required.");
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            Response::json(404, false, "User not found.");
        }

        if ($user['is_email_verified']) {
            Response::json(200, true, "Account is already verified and active.");
        }

        $isValid = $this->userModel->verifyOTP($email, $otp);
        if (!$isValid) {
            Response::json(400, false, "Invalid or expired OTP code.");
        }

        $this->db->beginTransaction();
        try {
            $this->userModel->verifyEmail($user['id']);
            $this->mailService->sendWelcomeEmail($email, $user['name']);
            $this->activityLogModel->log($user['id'], null, 'email_verified', 'User verified email successfully and activated account.', $_SERVER['REMOTE_ADDR']);
            $this->db->commit();
            
            Response::json(200, true, "Email verified successfully. Account is now active. Please log in.");
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Verification Transaction Failed: " . $e->getMessage());
            Response::json(500, false, "Verification process failed.");
        }
    }

    /**
     * Resends email OTP code
     */
    public function resendOTP(): void {
        $input = json_decode(file_get_contents('php://input'), true);
        $email = Sanitizer::sanitizeEmail($input['email'] ?? '');

        if (empty($email)) {
            Response::json(400, false, "Email parameter is required.");
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            Response::json(404, false, "User not found.");
        }

        if ($user['is_email_verified']) {
            Response::json(200, true, "Account is already verified.");
        }

        $otp = (string)rand(100000, 999999);
        $this->userModel->addOTP($email, $otp, 15);
        $this->mailService->sendOTP($email, $user['name'], $otp);
        
        Response::json(200, true, "A new verification OTP code has been sent to your email.");
    }

    /**
     * Authenticates user and returns JWT token
     */
    public function login(): void {
        RateLimiter::check('login_attempts', 5, 60);

        $input = json_decode(file_get_contents('php://input'), true);
        $email = Sanitizer::sanitizeEmail($input['email'] ?? '');
        $password = $input['password'] ?? '';

        if (empty($email) || empty($password)) {
            Response::json(400, false, "Email and password are required.");
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            Response::json(401, false, "Invalid email address or password.");
        }

        if (!$user['is_email_verified']) {
            Response::json(403, false, "Account inactive. Please verify your email first.");
        }

        if ($user['status'] !== 'active') {
            Response::json(403, false, "Account has been suspended or deactivated. Contact support.");
        }

        // Generate JTI (JWT ID) and expiration
        $jti = bin2hex(random_bytes(16));
        $jwtConfig = require __DIR__ . '/../config/jwt.php';
        $expiryTime = time() + (int)$jwtConfig['expiry'];

        $payload = [
            'id' => $user['id'],
            'email' => $user['email'],
            'name' => $user['name'],
            'role' => 'user'
        ];

        $token = $this->jwtService->generateToken($payload, $jti);

        // Store active session in database (whitelist)
        $sql = "INSERT INTO sessions (user_id, jwt_id, token_expiry, user_agent, ip_address) 
                VALUES (:user_id, :jwt_id, :token_expiry, :user_agent, :ip_address)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user_id' => $user['id'],
            ':jwt_id' => $jti,
            ':token_expiry' => $expiryTime,
            ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
            ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'
        ]);

        $this->userModel->updateLastLogin($user['id']);
        $this->activityLogModel->log($user['id'], null, 'user_login', 'User logged in successfully.', $_SERVER['REMOTE_ADDR']);

        // Send login alert to admin
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown Device';
        $this->mailService->sendLoginAlert($user['email'], $user['name'], $ipAddress, $userAgent);

        Response::json(200, true, "Login successful.", [
            'token' => $token,
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'phone' => $user['phone']
            ]
        ]);
    }

    /**
     * Terminates active session
     */
    public function logout(): void {
        // Authenticate request and parse claims
        $authMiddleware = new AuthMiddleware();
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';
        
        if (preg_match('/Bearer\s(\S+)/i', $authHeader, $matches)) {
            $decoded = $this->jwtService->decodeToken($matches[1]);
            if ($decoded && isset($decoded['jti'])) {
                $jti = $decoded['jti'];
                
                // Remove session from DB (revocation list)
                $sql = "DELETE FROM sessions WHERE jwt_id = :jti";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([':jti' => $jti]);
                
                $jwtData = (array)$decoded['data'];
                $this->activityLogModel->log($jwtData['id'] ?? null, null, 'user_logout', 'User logged out and session revoked.', $_SERVER['REMOTE_ADDR']);
            }
        }
        Response::json(200, true, "Logged out successfully.");
    }

    /**
     * Triggers forgotten password reset email
     */
    public function forgotPassword(): void {
        RateLimiter::check('forgot_pass_attempts', 3, 300);

        $input = json_decode(file_get_contents('php://input'), true);
        $email = Sanitizer::sanitizeEmail($input['email'] ?? '');

        if (empty($email)) {
            Response::json(400, false, "Email address is required.");
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            // Keep security consistent, do not leak user existence. Return 200 OK.
            Response::json(200, true, "If the email is registered, a password reset link has been dispatched.");
        }

        $token = bin2hex(random_bytes(32));
        $this->userModel->createPasswordResetToken($email, $token, 1);
        $this->mailService->sendPasswordReset($email, $user['name'], $token);
        
        $this->activityLogModel->log($user['id'], null, 'password_forgot_request', 'Password reset requested and token generated.', $_SERVER['REMOTE_ADDR']);
        Response::json(200, true, "If the email is registered, a password reset link has been dispatched.");
    }

    /**
     * Resets password using verification token
     */
    public function resetPassword(): void {
        $input = json_decode(file_get_contents('php://input'), true);
        $token = Sanitizer::sanitizeString($input['token'] ?? '');
        $newPassword = $input['new_password'] ?? '';

        if (empty($token) || empty($newPassword)) {
            Response::json(400, false, "Reset token and new password parameters are required.");
        }

        if (strlen($newPassword) < 6) {
            Response::json(400, false, "Password must be at least 6 characters long.");
        }

        $email = $this->userModel->verifyPasswordResetToken($token);
        if (!$email) {
            Response::json(400, false, "Invalid or expired password reset token.");
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            Response::json(404, false, "User account not found.");
        }

        $this->db->beginTransaction();
        try {
            $this->userModel->updatePassword($user['id'], $newPassword);
            $this->userModel->deletePasswordResetToken($email);
            
            // Terminate all active sessions for security
            $sql = "DELETE FROM sessions WHERE user_id = :user_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':user_id' => $user['id']]);

            $this->activityLogModel->log($user['id'], null, 'password_reset_success', 'Password reset successfully using token. Active sessions cleared.', $_SERVER['REMOTE_ADDR']);
            $this->db->commit();
            
            Response::json(200, true, "Password has been reset successfully. Please login with your new credentials.");
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Password Reset Transaction Failure: " . $e->getMessage());
            Response::json(500, false, "Failed to reset password.");
        }
    }

    /**
     * Changes password while authenticated
     */
    public function changePassword(): void {
        $auth = new AuthMiddleware();
        $userPayload = $auth->authenticate();

        $input = json_decode(file_get_contents('php://input'), true);
        $oldPassword = $input['old_password'] ?? '';
        $newPassword = $input['new_password'] ?? '';

        if (empty($oldPassword) || empty($newPassword)) {
            Response::json(400, false, "Old and new password parameters are required.");
        }

        if (strlen($newPassword) < 6) {
            Response::json(400, false, "New password must be at least 6 characters long.");
        }

        $user = $this->userModel->findById($userPayload['id']);
        // Re-query database to fetch actual hashed password
        $sql = "SELECT password FROM users WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $userPayload['id']]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($oldPassword, $row['password'])) {
            Response::json(400, false, "Current password verification failed.");
        }

        $this->db->beginTransaction();
        try {
            $this->userModel->updatePassword($userPayload['id'], $newPassword);
            
            // Terminate other sessions
            $sql = "DELETE FROM sessions WHERE user_id = :user_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':user_id' => $userPayload['id']]);

            $this->activityLogModel->log($userPayload['id'], null, 'password_change', 'Password changed while logged in.', $_SERVER['REMOTE_ADDR']);
            $this->db->commit();
            
            Response::json(200, true, "Password changed successfully.");
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Password Change Transaction Failed: " . $e->getMessage());
            Response::json(500, false, "Failed to change password.");
        }
    }

    /**
     * Fetches current profile info
     */
    public function getProfile(): void {
        $auth = new AuthMiddleware();
        $userPayload = $auth->authenticate();

        $user = $this->userModel->findById($userPayload['id']);
        if (!$user) {
            Response::json(404, false, "User profile not found.");
        }

        Response::json(200, true, "Profile details retrieved.", $user);
    }

    /**
     * Updates profile info
     */
    public function updateProfile(): void {
        $auth = new AuthMiddleware();
        $userPayload = $auth->authenticate();

        $input = json_decode(file_get_contents('php://input'), true);
        $sanitized = Sanitizer::sanitizeArray($input);

        $name = $sanitized['name'] ?? '';
        $phone = $sanitized['phone'] ?? '';

        if (empty($name) || empty($phone)) {
            Response::json(400, false, "Name and Phone parameters are required.");
        }

        $success = $this->userModel->updateProfile($userPayload['id'], $name, $phone);
        if ($success) {
            $this->activityLogModel->log($userPayload['id'], null, 'profile_update', 'User profile details updated.', $_SERVER['REMOTE_ADDR']);
            
            // Return updated details
            $user = $this->userModel->findById($userPayload['id']);
            Response::json(200, true, "Profile updated successfully.", $user);
        } else {
            Response::json(500, false, "Failed to update profile details.");
        }
    }
}
