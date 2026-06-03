<?php
namespace App\Helpers;

class Sanitizer {
    /**
     * Sanitizes strings to prevent XSS (Cross-Site Scripting)
     */
    public static function sanitizeString(string $input): string {
        return htmlspecialchars(trim($input), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Sanitizes email addresses
     */
    public static function sanitizeEmail(string $email): string {
        return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
    }

    /**
     * Sanitizes integers
     */
    public static function sanitizeInt($input): int {
        return (int)$input;
    }

    /**
     * Sanitizes floats / decimals
     */
    public static function sanitizeFloat($input): float {
        return (float)$input;
    }

    /**
     * Recursively sanitizes arrays
     */
    public static function sanitizeArray(array $data): array {
        $sanitized = [];
        foreach ($data as $key => $value) {
            $cleanKey = self::sanitizeString($key);
            if (is_array($value)) {
                $sanitized[$cleanKey] = self::sanitizeArray($value);
            } elseif (is_string($value)) {
                $sanitized[$cleanKey] = self::sanitizeString($value);
            } else {
                $sanitized[$cleanKey] = $value;
            }
        }
        return $sanitized;
    }
}
