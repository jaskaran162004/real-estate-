<?php
namespace App\Models;

use PDO;

class Booking {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Creates a new consultation booking request
     */
    public function create(array $data): int {
        $sql = "INSERT INTO bookings (name, email, phone, space_type, budget) 
                VALUES (:name, :email, :phone, :space_type, :budget)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':name'       => $data['name'],
            ':email'      => $data['email'],
            ':phone'      => $data['phone'],
            ':space_type' => $data['space_type'],
            ':budget'     => $data['budget']
        ]);
        return (int)$this->db->lastInsertId();
    }
}
