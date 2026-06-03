<?php
namespace App\Helpers;

class Response {
    /**
     * Sends a formatted JSON response and exits
     */
    public static function json(int $statusCode, bool $success, string $message, ?array $data = null): void {
        // Clear output buffer if active
        if (ob_get_level()) {
            ob_clean();
        }

        // Set response headers
        header('Content-Type: application/json; charset=UTF-8');
        http_response_code($statusCode);

        $response = [
            'success' => $success,
            'message' => $message
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        echo json_encode($response, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        exit;
    }
}
