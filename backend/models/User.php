<?php
namespace App\Models;

use PDO;

class User {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Creates a new user record
     */
    public function create(array $data): int {
        $sql = "INSERT INTO users (name, email, phone, password, is_email_verified, status) 
                VALUES (:name, :email, :phone, :password, 0, 'inactive')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':name'     => $data['name'],
            ':email'    => $data['email'],
            ':phone'    => $data['phone'],
            ':password' => password_hash($data['password'], PASSWORD_BCRYPT)
        ]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Finds user by email address
     */
    public function findByEmail(string $email): ?array {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Finds user by numeric ID
     */
    public function findById(int $id): ?array {
        $sql = "SELECT id, name, email, phone, is_email_verified, status, last_login, created_at 
                FROM users WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Updates account status
     */
    public function updateStatus(int $id, string $status): bool {
        $sql = "UPDATE users SET status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    /**
     * Activates user account after email verification
     */
    public function verifyEmail(int $id): bool {
        $sql = "UPDATE users SET is_email_verified = 1, status = 'active' WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Updates user last login date
     */
    public function updateLastLogin(int $id): bool {
        $sql = "UPDATE users SET last_login = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Updates user account password
     */
    public function updatePassword(int $id, string $newPassword): bool {
        $sql = "UPDATE users SET password = :password WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':password' => password_hash($newPassword, PASSWORD_BCRYPT),
            ':id'       => $id
        ]);
    }

    /**
     * Updates user profile info
     */
    public function updateProfile(int $id, string $name, string $phone): bool {
        $sql = "UPDATE users SET name = :name, phone = :phone WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name'  => $name,
            ':phone' => $phone,
            ':id'    => $id
        ]);
    }

    /**
     * Adds dynamic OTP verification token
     */
    public function addOTP(string $email, string $otp, int $expiryMinutes = 15): bool {
        // Clear previous entries
        $sql = "DELETE FROM email_verifications WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);

        // Insert new entry
        $sql = "INSERT INTO email_verifications (email, otp, expires_at) 
                VALUES (:email, :otp, DATE_ADD(NOW(), INTERVAL :expiry MINUTE))";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':email'  => $email,
            ':otp'    => $otp,
            ':expiry' => $expiryMinutes
        ]);
    }

    /**
     * Verifies user input verification OTP code
     */
    public function verifyOTP(string $email, string $otp): bool {
        $sql = "SELECT * FROM email_verifications 
                WHERE email = :email AND otp = :otp AND expires_at > NOW()";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email, ':otp' => $otp]);
        $result = $stmt->fetch();
        if ($result) {
            // Delete verified record
            $sql = "DELETE FROM email_verifications WHERE email = :email";
            $deleteStmt = $this->db->prepare($sql);
            $deleteStmt->execute([':email' => $email]);
            return true;
        }
        return false;
    }

    /**
     * Registers a secure password reset token
     */
    public function createPasswordResetToken(string $email, string $token, int $expiryHours = 1): bool {
        // Clear any old reset requests
        $sql = "DELETE FROM password_resets WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);

        // Insert new request
        $sql = "INSERT INTO password_resets (email, token, expires_at) 
                VALUES (:email, :token, DATE_ADD(NOW(), INTERVAL :expiry HOUR))";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':email'  => $email,
            ':token'  => $token,
            ':expiry' => $expiryHours
        ]);
    }

    /**
     * Validates and matches token for password resets
     */
    public function verifyPasswordResetToken(string $token): ?string {
        $sql = "SELECT email FROM password_resets 
                WHERE token = :token AND expires_at > NOW()";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':token' => $token]);
        $row = $stmt->fetch();
        return $row ? $row['email'] : null;
    }

    /**
     * Clears reset tokens once reset succeeds
     */
    public function deletePasswordResetToken(string $email): bool {
        $sql = "DELETE FROM password_resets WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':email' => $email]);
    }

    /**
     * Fetch list of all registered users (Admin function)
     */
    public function getAllUsers(): array {
        $sql = "SELECT id, name, email, phone, is_email_verified, status, last_login, created_at 
                FROM users ORDER BY id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
