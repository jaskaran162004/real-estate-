<?php
namespace App\Models;

use PDO;

class Admin {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Finds admin by email address
     */
    public function findByEmail(string $email): ?array {
        $sql = "SELECT * FROM admins WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $admin = $stmt->fetch();
        return $admin ?: null;
    }

    /**
     * Finds admin by numeric ID
     */
    public function findById(int $id): ?array {
        $sql = "SELECT id, name, email, role, status, created_at FROM admins WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $admin = $stmt->fetch();
        return $admin ?: null;
    }

    /**
     * Fetch list of all registered admins
     */
    public function getAllAdmins(): array {
        $sql = "SELECT id, name, email, role, status, created_at FROM admins ORDER BY id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
