<?php
namespace App\Controllers;

use App\Db\Connection;
use App\Models\Lead;
use App\Models\Property;
use App\Services\MailService;
use App\Helpers\Response;
use App\Helpers\Sanitizer;
use App\Middleware\AuthMiddleware;
use PDO;

class LeadController {
    private PDO $db;
    private Lead $leadModel;
    private Property $propertyModel;
    private MailService $mailService;

    public function __construct() {
        $this->db = Connection::getConnection();
        $this->leadModel = new Lead($this->db);
        $this->propertyModel = new Property($this->db);
        $this->mailService = new MailService();
    }

    /**
     * Submits a property inquiry lead and dispatches mail notices
     */
    public function create(): void {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            Response::json(400, false, "Invalid JSON input.");
        }

        $sanitized = Sanitizer::sanitizeArray($input);

        $required = ['name', 'email', 'phone', 'message', 'property_id'];
        foreach ($required as $field) {
            if (empty($sanitized[$field])) {
                Response::json(400, false, "Field '{$field}' is required.");
            }
        }

        $propertyId = (int)$sanitized['property_id'];
        $property = $this->propertyModel->findById($propertyId);
        if (!$property) {
            Response::json(404, false, "Property listing not found.");
        }

        $this->db->beginTransaction();
        try {
            $this->leadModel->create($sanitized);

            // Retrieve owner details
            $ownerEmail = $property['lister_email'];
            $ownerName = $property['lister_name'];

            // Send notification to owner and confirmation to visitor
            $this->mailService->sendLeadNotification($ownerEmail, $ownerName, $sanitized, $property['title']);
            $this->mailService->sendContactEmail($sanitized['email'], $sanitized['name'], $sanitized['message']);

            $this->db->commit();
            Response::json(201, true, "Inquiry lead submitted successfully. The property owner has been notified.");
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Lead Transaction Failure: " . $e->getMessage());
            Response::json(500, false, "Failed to submit property inquiry.");
        }
    }

    /**
     * Retrieves leads received on properties uploaded by the user
     */
    public function getMyLeads(): void {
        $auth = new AuthMiddleware();
        $userPayload = $auth->authenticate();

        $leads = $this->leadModel->getMyLeads($userPayload['id']);
        Response::json(200, true, "Received inquiries retrieved successfully.", $leads);
    }
}
