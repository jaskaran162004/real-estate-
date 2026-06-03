<?php
namespace App\Controllers;

use App\Db\Connection;
use App\Models\Favorite;
use App\Models\ActivityLog;
use App\Helpers\Response;
use App\Helpers\Sanitizer;
use App\Middleware\AuthMiddleware;
use PDO;

class FavoriteController {
    private PDO $db;
    private Favorite $favoriteModel;
    private ActivityLog $activityLogModel;

    public function __construct() {
        $this->db = Connection::getConnection();
        $this->favoriteModel = new Favorite($this->db);
        $this->activityLogModel = new ActivityLog($this->db);
    }

    /**
     * Gets favorited listings for the authenticated user
     */
    public function get(): void {
        $auth = new AuthMiddleware();
        $userPayload = $auth->authenticate();

        $favorites = $this->favoriteModel->get($userPayload['id']);
        Response::json(200, true, "Wishlist items retrieved.", $favorites);
    }

    /**
     * Adds property to user favorites
     */
    public function add(): void {
        $auth = new AuthMiddleware();
        $userPayload = $auth->authenticate();

        $input = json_decode(file_get_contents('php://input'), true);
        $propertyId = isset($input['property_id']) ? Sanitizer::sanitizeInt($input['property_id']) : 0;

        if ($propertyId <= 0) {
            Response::json(400, false, "Invalid property ID parameter.");
        }

        $success = $this->favoriteModel->add($userPayload['id'], $propertyId);
        if ($success) {
            $this->activityLogModel->log($userPayload['id'], null, 'favorite_add', "Property ID {$propertyId} added to favorites.", $_SERVER['REMOTE_ADDR']);
            Response::json(200, true, "Listing added to favorites successfully.");
        } else {
            Response::json(500, false, "Failed to add listing to favorites.");
        }
    }

    /**
     * Removes property from user favorites
     */
    public function remove(): void {
        $auth = new AuthMiddleware();
        $userPayload = $auth->authenticate();

        $input = json_decode(file_get_contents('php://input'), true);
        $propertyId = isset($input['property_id']) ? Sanitizer::sanitizeInt($input['property_id']) : 0;

        if ($propertyId <= 0) {
            Response::json(400, false, "Invalid property ID parameter.");
        }

        $success = $this->favoriteModel->remove($userPayload['id'], $propertyId);
        if ($success) {
            $this->activityLogModel->log($userPayload['id'], null, 'favorite_remove', "Property ID {$propertyId} removed from favorites.", $_SERVER['REMOTE_ADDR']);
            Response::json(200, true, "Listing removed from favorites successfully.");
        } else {
            Response::json(500, false, "Failed to remove listing from favorites.");
        }
    }
}
