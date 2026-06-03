<?php
namespace App\Middleware;

use App\Helpers\Response;

class RateLimiter {
    /**
     * Throttles request attempts based on client IP address and action key
     */
    public static function check(string $key, int $maxAttempts = 5, int $decaySeconds = 60): void {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $hash = md5($ip . '_' . $key);
        
        // Cache directory inside local workspace for rate limits
        $tempDir = __DIR__ . '/../logs/rate_limit/';
        
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0777, true);
        }

        $file = $tempDir . $hash;
        $now = time();

        if (file_exists($file)) {
            $data = json_decode(file_get_contents($file), true);
            
            if ($data && $data['reset_time'] > $now) {
                if ($data['attempts'] >= $maxAttempts) {
                    $retryAfter = $data['reset_time'] - $now;
                    header("Retry-After: {$retryAfter}");
                    Response::json(429, false, "Too many requests. Please try again in {$retryAfter} seconds.");
                }
                $data['attempts']++;
                file_put_contents($file, json_encode($data));
            } else {
                // Log limit reset
                $data = [
                    'attempts' => 1,
                    'reset_time' => $now + $decaySeconds
                ];
                file_put_contents($file, json_encode($data));
            }
        } else {
            // Initialize new limit
            $data = [
                'attempts' => 1,
                'reset_time' => $now + $decaySeconds
            ];
            file_put_contents($file, json_encode($data));
        }
    }
}
