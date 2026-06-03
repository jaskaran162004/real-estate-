<?php
namespace App\Middleware;

use App\Services\JWTService;
use App\Helpers\Response;
use App\Db\Connection;
use PDO;

class AuthMiddleware {
    private JWTService $jwtService;
    private PDO $db;

    public function __construct() {
        $this->jwtService = new JWTService();
        $this->db = Connection::getConnection();
    }

    /**
     * Authenticates authorization header token, verifies session, and performs RBAC validation
     */
    public function authenticate(?string $requiredRole = null): array {
        $authHeader = null;

        // Robust headers retrieval supporting CLI and server platforms
        if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
        } elseif (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            $authHeader = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        } elseif (function_exists('getallheaders')) {
            $headers = getallheaders();
            $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? null;
        }

        if (!$authHeader || !preg_match('/Bearer\s(\S+)/i', $authHeader, $matches)) {
            Response::json(401, false, "Unauthorized: Authorization token not found.");
        }

        $token = $matches[1];
        $decoded = $this->jwtService->decodeToken($token);

        if (!$decoded) {
            Response::json(401, false, "Unauthorized: Token is invalid or expired.");
        }

        $jwtData = (array)$decoded['data'];
        $jti = $decoded['jti'] ?? null;

        // Verify token session exists in DB (revocation whitelist)
        if ($jti) {
            $sql = "SELECT id FROM sessions WHERE jwt_id = :jti AND token_expiry > :now";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':jti' => $jti,
                ':now' => time()
            ]);
            if (!$stmt->fetch()) {
                Response::json(401, false, "Unauthorized: Session has been logged out.");
            }
        }

        // Validate Roles (RBAC validation)
        if ($requiredRole !== null) {
            $role = $jwtData['role'] ?? 'user';
            
            if ($requiredRole === 'admin' && !in_array($role, ['admin', 'superadmin'])) {
                Response::json(403, false, "Forbidden: Administrative access required.");
            }
            
            if ($requiredRole === 'superadmin' && $role !== 'superadmin') {
                Response::json(403, false, "Forbidden: Super Administrator access required.");
            }
        }

        return $jwtData;
    }
}
