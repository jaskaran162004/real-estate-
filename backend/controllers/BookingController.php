<?php
namespace App\Controllers;

use App\Db\Connection;
use App\Models\Booking;
use App\Services\MailService;
use App\Helpers\Response;
use App\Helpers\Sanitizer;
use PDO;

class BookingController {
    private PDO $db;
    private Booking $bookingModel;
    private MailService $mailService;

    public function __construct() {
        $this->db = Connection::getConnection();
        $this->bookingModel = new Booking($this->db);
        $this->mailService = new MailService();
    }

    /**
     * Handles consultation booking request submission
     */
    public function create(): void {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            Response::json(400, false, "Invalid JSON input.");
        }

        $sanitized = Sanitizer::sanitizeArray($input);

        $required = ['name', 'email', 'phone', 'space_type', 'budget'];
        foreach ($required as $field) {
            if (empty($sanitized[$field])) {
                Response::json(400, false, "Field '{$field}' is required.");
            }
        }

        $this->db->beginTransaction();
        try {
            $this->bookingModel->create($sanitized);

            // Send notification to admin (thescoutstravellers@gmail.com)
            $this->mailService->sendBookingAlert($sanitized);
            
            // Send auto-generated thank-you email to customer
            $this->mailService->sendBookingThankYou($sanitized['email'], $sanitized['name'], $sanitized['space_type']);

            $this->db->commit();
            Response::json(201, true, "Consultation booked successfully! Our property advisor will contact you shortly.");
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Booking Transaction Failure: " . $e->getMessage());
            Response::json(500, false, "Failed to book property consultation.");
        }
    }
}
