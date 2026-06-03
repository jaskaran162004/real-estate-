<?php
namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class JWTService {
    private string $secret;
    private int $expiry;
    private string $algorithm;

    public function __construct() {
        $config = require __DIR__ . '/../config/jwt.php';
        $this->secret = $config['secret'];
        $this->expiry = (int)$config['expiry'];
        $this->algorithm = $config['algorithm'];
    }

    /**
     * Generates a new secure JSON Web Token
     */
    public function generateToken(array $payload, ?string $jti = null): string {
        $issuedAt = time();
        $expireAt = $issuedAt + $this->expiry;

        $tokenPayload = [
            'iat'  => $issuedAt,
            'exp'  => $expireAt,
            'data' => $payload
        ];

        if ($jti !== null) {
            $tokenPayload['jti'] = $jti;
        }

        return JWT::encode($tokenPayload, $this->secret, $this->algorithm);
    }

    /**
     * Decodes and validates a JSON Web Token
     */
    public function decodeToken(string $token): ?array {
        try {
            $decoded = JWT::decode($token, new Key($this->secret, $this->algorithm));
            return (array)$decoded;
        } catch (Exception $e) {
            error_log("KolkataCommercials JWT Verification Failure: " . $e->getMessage());
            return null;
        }
    }
}
