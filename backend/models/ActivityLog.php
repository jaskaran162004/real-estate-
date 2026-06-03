<?php
namespace App\Models;

use PDO;

class ActivityLog {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Logs user or admin actions to database
     */
    public function log(?int $userId, ?int $adminId, string $action, string $details, ?string $ipAddress): bool {
        $sql = "INSERT INTO activity_logs (user_id, admin_id, action, details, ip_address) 
                VALUES (:user_id, :admin_id, :action, :details, :ip_address)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':user_id'    => $userId,
            ':admin_id'   => $adminId,
            ':action'     => $action,
            ':details'    => $details,
            ':ip_address' => $ipAddress
        ]);
    }

    /**
     * Retrieves recent logs (limited to 100)
     */
    public function getLogs(): array {
        $sql = "SELECT al.*, u.name as user_name, a.name as admin_name 
                FROM activity_logs al 
                LEFT JOIN users u ON al.user_id = u.id 
                LEFT JOIN admins a ON al.admin_id = a.id 
                ORDER BY al.id DESC LIMIT 100";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
