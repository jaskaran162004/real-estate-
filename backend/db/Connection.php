<?php
namespace App\Db;

use PDO;
use PDOException;

class Connection {
    private static ?PDO $conn = null;

    /**
     * Retrieves the active PDO database connection
     */
    public static function getConnection(): PDO {
        if (self::$conn === null) {
            $config = require __DIR__ . '/../config/db.php';
            $dsn = "mysql:host={$config['host']};dbname={$config['db']};charset={$config['charset']}";
            
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$conn = new PDO($dsn, $config['user'], $config['pass'], $options);
            } catch (PDOException $e) {
                // Log the real message locally for developers
                error_log("KolkataCommercials PDO Connection Error: " . $e->getMessage());
                
                // Return a clean error to the client without leaking server configuration details
                header('Content-Type: application/json; charset=UTF-8');
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Database connection failed. Please check host settings.'
                ]);
                exit;
            }
        }
        return self::$conn;
    }
}
