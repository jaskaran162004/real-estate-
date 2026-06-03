<?php
namespace App\Models;

use PDO;

class Favorite {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Adds a property to the user's wishlist
     */
    public function add(int $userId, int $propertyId): bool {
        $sql = "INSERT IGNORE INTO favorites (user_id, property_id) VALUES (:user_id, :property_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':user_id'     => $userId,
            ':property_id' => $propertyId
        ]);
    }

    /**
     * Removes a property from the user's wishlist
     */
    public function remove(int $userId, int $propertyId): bool {
        $sql = "DELETE FROM favorites WHERE user_id = :user_id AND property_id = :property_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':user_id'     => $userId,
            ':property_id' => $propertyId
        ]);
    }

    /**
     * Retrieves wishlist elements for a user
     */
    public function get(int $userId): array {
        $sql = "SELECT f.*, p.title, p.price, p.property_type, p.city, p.full_address, 
                       (SELECT image_path FROM property_images WHERE property_id = p.id AND is_thumbnail = 1 LIMIT 1) as thumbnail 
                FROM favorites f 
                JOIN properties p ON f.property_id = p.id 
                WHERE f.user_id = :user_id 
                ORDER BY f.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Checks if a listing is currently favorited by a user
     */
    public function isFavorite(int $userId, int $propertyId): bool {
        $sql = "SELECT COUNT(*) as count FROM favorites WHERE user_id = :user_id AND property_id = :property_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user_id'     => $userId,
            ':property_id' => $propertyId
        ]);
        $row = $stmt->fetch();
        return (int)($row['count'] ?? 0) > 0;
    }
}
