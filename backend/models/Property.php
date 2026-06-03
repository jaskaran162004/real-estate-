<?php
namespace App\Models;

use PDO;

class Property {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Inserts a new property listing record
     */
    public function create(array $data): int {
        $sql = "INSERT INTO properties (title, description, property_type, price, area, city, state, full_address, pincode, status, created_by) 
                VALUES (:title, :description, :property_type, :price, :area, :city, :state, :full_address, :pincode, 'pending', :created_by)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':title'         => $data['title'],
            ':description'   => $data['description'],
            ':property_type' => $data['property_type'],
            ':price'         => $data['price'],
            ':area'          => $data['area'],
            ':city'          => $data['city'] ?? 'Kolkata',
            ':state'         => $data['state'] ?? 'West Bengal',
            ':full_address'  => $data['full_address'],
            ':pincode'       => $data['pincode'],
            ':created_by'    => $data['created_by']
        ]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Updates an existing property record
     */
    public function update(int $id, array $data): bool {
        $sql = "UPDATE properties 
                SET title = :title, description = :description, property_type = :property_type, 
                    price = :price, area = :area, city = :city, state = :state, 
                    full_address = :full_address, pincode = :pincode
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':title'         => $data['title'],
            ':description'   => $data['description'],
            ':property_type' => $data['property_type'],
            ':price'         => $data['price'],
            ':area'          => $data['area'],
            ':city'          => $data['city'],
            ':state'         => $data['state'],
            ':full_address'  => $data['full_address'],
            ':pincode'       => $data['pincode'],
            ':id'            => $id
        ]);
    }

    /**
     * Deletes a property listing
     */
    public function delete(int $id): bool {
        $sql = "DELETE FROM properties WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Retrieves detail model of a specific property listing
     */
    public function findById(int $id): ?array {
        $sql = "SELECT p.*, u.name as lister_name, u.email as lister_email, u.phone as lister_phone 
                FROM properties p 
                JOIN users u ON p.created_by = u.id 
                WHERE p.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $property = $stmt->fetch();
        
        if ($property) {
            $property['images'] = $this->getImages($id);
        }
        return $property ?: null;
    }

    /**
     * Fetch properties created by specific user ID
     */
    public function getMyProperties(int $userId): array {
        $sql = "SELECT p.*, (SELECT image_path FROM property_images WHERE property_id = p.id AND is_thumbnail = 1 LIMIT 1) as thumbnail 
                FROM properties p 
                WHERE p.created_by = :user_id 
                ORDER BY p.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Increments views counter
     */
    public function incrementViews(int $id): bool {
        $sql = "UPDATE properties SET views_count = views_count + 1 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Approves/rejects property listing (Admin only)
     */
    public function updateApprovalStatus(int $id, string $status, int $adminId): bool {
        $sql = "UPDATE properties 
                SET status = :status, approved_by = :admin_id, approved_at = NOW() 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':status'   => $status,
            ':admin_id' => $adminId,
            ':id'       => $id
        ]);
    }

    /**
     * Registers a new image path linked to property ID
     */
    public function addImage(int $propertyId, string $imagePath, bool $isThumbnail = false): int {
        $sql = "INSERT INTO property_images (property_id, image_path, is_thumbnail) 
                VALUES (:property_id, :image_path, :is_thumbnail)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':property_id' => $propertyId,
            ':image_path'  => $imagePath,
            ':is_thumbnail' => $isThumbnail ? 1 : 0
        ]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Retrieve images for a specific property
     */
    public function getImages(int $propertyId): array {
        $sql = "SELECT id, image_path, is_thumbnail FROM property_images WHERE property_id = :property_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':property_id' => $propertyId]);
        return $stmt->fetchAll();
    }

    /**
     * Deletes all linked images
     */
    public function deleteImages(int $propertyId): bool {
        $sql = "DELETE FROM property_images WHERE property_id = :property_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':property_id' => $propertyId]);
    }

    /**
     * Performs indexed filter searches on approved properties
     */
    public function search(array $filters, int $limit = 10, int $offset = 0, string $sortBy = 'created_at', string $sortOrder = 'DESC'): array {
        $sql = "SELECT p.*, (SELECT image_path FROM property_images WHERE property_id = p.id AND is_thumbnail = 1 LIMIT 1) as thumbnail 
                FROM properties p 
                WHERE p.status = 'approved'";
        
        $params = [];

        if (!empty($filters['city'])) {
            $sql .= " AND p.city = :city";
            $params[':city'] = $filters['city'];
        }

        if (!empty($filters['state'])) {
            $sql .= " AND p.state = :state";
            $params[':state'] = $filters['state'];
        }

        if (!empty($filters['property_type'])) {
            $sql .= " AND p.property_type = :property_type";
            $params[':property_type'] = $filters['property_type'];
        }

        if (isset($filters['budget_min']) && $filters['budget_min'] !== '') {
            $sql .= " AND p.price >= :budget_min";
            $params[':budget_min'] = (float)$filters['budget_min'];
        }

        if (isset($filters['budget_max']) && $filters['budget_max'] !== '') {
            $sql .= " AND p.price <= :budget_max";
            $params[':budget_max'] = (float)$filters['budget_max'];
        }

        if (!empty($filters['keywords'])) {
            $sql .= " AND (p.title LIKE :keywords OR p.description LIKE :keywords OR p.full_address LIKE :keywords)";
            $params[':keywords'] = '%' . $filters['keywords'] . '%';
        }

        // Validate sorting params
        $allowedSortBy = ['created_at', 'price', 'views_count', 'area'];
        $allowedSortOrder = ['ASC', 'DESC'];

        if (!in_array($sortBy, $allowedSortBy)) {
            $sortBy = 'created_at';
        }
        if (!in_array($sortOrder, $allowedSortOrder)) {
            $sortOrder = 'DESC';
        }

        $sql .= " ORDER BY p.{$sortBy} {$sortOrder} LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        
        // Bind variables
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Retrieve total search match count
     */
    public function searchCount(array $filters): int {
        $sql = "SELECT COUNT(*) as total FROM properties p WHERE p.status = 'approved'";
        $params = [];

        if (!empty($filters['city'])) {
            $sql .= " AND p.city = :city";
            $params[':city'] = $filters['city'];
        }

        if (!empty($filters['state'])) {
            $sql .= " AND p.state = :state";
            $params[':state'] = $filters['state'];
        }

        if (!empty($filters['property_type'])) {
            $sql .= " AND p.property_type = :property_type";
            $params[':property_type'] = $filters['property_type'];
        }

        if (isset($filters['budget_min']) && $filters['budget_min'] !== '') {
            $sql .= " AND p.price >= :budget_min";
            $params[':budget_min'] = (float)$filters['budget_min'];
        }

        if (isset($filters['budget_max']) && $filters['budget_max'] !== '') {
            $sql .= " AND p.price <= :budget_max";
            $params[':budget_max'] = (float)$filters['budget_max'];
        }

        if (!empty($filters['keywords'])) {
            $sql .= " AND (p.title LIKE :keywords OR p.description LIKE :keywords OR p.full_address LIKE :keywords)";
            $params[':keywords'] = '%' . $filters['keywords'] . '%';
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return (int)($row['total'] ?? 0);
    }

    /**
     * Admin view of all properties
     */
    public function getAllAdminProperties(): array {
        $sql = "SELECT p.*, u.name as lister_name, u.email as lister_email 
                FROM properties p 
                JOIN users u ON p.created_by = u.id 
                ORDER BY p.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
