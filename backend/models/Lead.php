<?php
namespace App\Models;

use PDO;

class Lead {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Creates a new property inquiry lead
     */
    public function create(array $data): int {
        $sql = "INSERT INTO leads (name, email, phone, message, property_id) 
                VALUES (:name, :email, :phone, :message, :property_id)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':name'        => $data['name'],
            ':email'       => $data['email'],
            ':phone'       => $data['phone'],
            ':message'     => $data['message'],
            ':property_id' => $data['property_id']
        ]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Fetch leads for properties uploaded by specific user ID
     */
    public function getMyLeads(int $userId): array {
        $sql = "SELECT l.*, p.title as property_title 
                FROM leads l 
                JOIN properties p ON l.property_id = p.id 
                WHERE p.created_by = :user_id 
                ORDER BY l.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Retrieve all inquiry leads across all properties (Admin function)
     */
    public function getAllAdminLeads(): array {
        $sql = "SELECT l.*, p.title as property_title, u.name as lister_name, u.email as lister_email 
                FROM leads l 
                JOIN properties p ON l.property_id = p.id 
                JOIN users u ON p.created_by = u.id 
                ORDER BY l.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
