<?php
namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailService {
    private array $config;

    public function __construct() {
        $this->config = require __DIR__ . '/../config/mail.php';
    }

    /**
     * Initializes a PHPMailer instance with SMTP settings
     */
    private function getMailer(): PHPMailer {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = $this->config['host'];
        $mail->SMTPAuth   = !empty($this->config['username']);
        $mail->Username   = $this->config['username'];
        $mail->Password   = $this->config['password'];
        $mail->SMTPSecure = $this->config['encryption'] === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $this->config['port'];
        $mail->setFrom($this->config['from_email'], $this->config['from_name']);
        $mail->isHTML(true);
        
        // Timeout configurations
        $mail->Timeout = 15;

        // SSL certificate verification bypass for local environments (XAMPP/Windows compatibility)
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ];

        // Enable SMTP debugging in PHP error log for troubleshooting
        $mail->SMTPDebug = 2;
        $mail->Debugoutput = function($str, $level) {
            error_log("SMTP Debug: " . trim($str));
        };
        
        return $mail;
    }

    /**
     * Wraps body content in a beautiful, branded purple HTML template
     */
    private function wrapTemplate(string $title, string $bodyContent): string {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <style>
                body { font-family: 'Outfit', Arial, sans-serif; background-color: #F9FAFB; margin: 0; padding: 20px; color: #111827; }
                .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #E5E7EB; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
                .header { background: linear-gradient(135deg, #5B21B6 0%, #7C3AED 100%); color: #ffffff; padding: 30px; text-align: center; }
                .header h1 { margin: 0; font-size: 24px; font-weight: 800; }
                .content { padding: 30px; line-height: 1.6; font-size: 16px; }
                .footer { background-color: #0F0B1E; color: #9CA3AF; text-align: center; padding: 20px; font-size: 12px; }
                .footer a { color: #A78BFA; text-decoration: none; }
                .btn { display: inline-block; background: linear-gradient(135deg, #5B21B6 0%, #7C3AED 100%); color: #ffffff !important; padding: 12px 24px; border-radius: 6px; text-decoration: none; font-weight: 700; margin-top: 15px; text-align: center; }
                .otp-box { background-color: #F5F3FF; border: 2px dashed #7C3AED; color: #5B21B6; font-size: 28px; font-weight: 800; text-align: center; padding: 15px; margin: 20px 0; letter-spacing: 4px; border-radius: 8px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>KolkataCommercials</h1>
                </div>
                <div class='content'>
                    <h2 style='color:#5B21B6; margin-top: 0; border-bottom: 2px solid #F5F3FF; padding-bottom: 10px;'>{$title}</h2>
                    {$bodyContent}
                </div>
                <div class='footer'>
                    <p>&copy; 2026 KolkataCommercials Ltd. All rights reserved.</p>
                    <p>Restricting services strictly to Kolkata region.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    /**
     * Sends One-Time Password (OTP) verification email
     */
    public function sendOTP(string $email, string $name, string $otp): bool {
        try {
            $mail = $this->getMailer();
            $mail->addAddress($email, $name);
            $mail->Subject = 'Verify Your Account - OTP Code';
            
            $body = "<p>Dear {$name},</p>
            <p>Thank you for registering on KolkataCommercials. To activate your account, please verify your email address using the One-Time Password (OTP) below:</p>
            <div class='otp-box'>{$otp}</div>
            <p>This code is valid for 15 minutes. Please do not share this OTP with anyone.</p>";
            
            $mail->Body = $this->wrapTemplate('Account Verification OTP', $body);
            return $mail->send();
        } catch (Exception $e) {
            error_log("Mail Service Exception (sendOTP): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Sends verification welcome email
     */
    public function sendWelcomeEmail(string $email, string $name): bool {
        try {
            $mail = $this->getMailer();
            $mail->addAddress($email, $name);
            $mail->Subject = 'Welcome to KolkataCommercials!';
            
            $body = "<p>Dear {$name},</p>
            <p>Welcome to KolkataCommercials! Your email has been verified, and your account is now fully active.</p>
            <p>You can now list your commercial spaces, track inquiries from potential clients, and wishlist favorite warehouses or retail showrooms across Kolkata.</p>
            <p style='text-align: center;'><a href='http://localhost/real_estate-main/index.html' class='btn'>Explore Dashboard</a></p>";
            
            $mail->Body = $this->wrapTemplate('Welcome Aboard!', $body);
            return $mail->send();
        } catch (Exception $e) {
            error_log("Mail Service Exception (sendWelcomeEmail): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Sends password reset email
     */
    public function sendPasswordReset(string $email, string $name, string $token): bool {
        try {
            $mail = $this->getMailer();
            $mail->addAddress($email, $name);
            $mail->Subject = 'Reset Your Password - KolkataCommercials';
            
            $resetLink = "http://localhost/real_estate-main/login-signup.html?reset_token=" . $token . "&email=" . urlencode($email);
            
            $body = "<p>Dear {$name},</p>
            <p>We received a request to reset your password. You can reset it by clicking the button below:</p>
            <p style='text-align: center;'><a href='{$resetLink}' class='btn'>Reset Password</a></p>
            <p>Or copy this link to your browser: <br> <a href='{$resetLink}'>{$resetLink}</a></p>
            <p>This link is valid for 1 hour. If you did not request a password reset, please ignore this email.</p>";
            
            $mail->Body = $this->wrapTemplate('Reset Password Request', $body);
            return $mail->send();
        } catch (Exception $e) {
            error_log("Mail Service Exception (sendPasswordReset): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Sends lead inquiry details to property owner
     */
    public function sendLeadNotification(string $ownerEmail, string $ownerName, array $leadData, string $propertyTitle): bool {
        try {
            $mail = $this->getMailer();
            $mail->addAddress($ownerEmail, $ownerName);
            $mail->Subject = 'New Inquiry Lead - ' . $propertyTitle;
            
            $body = "<p>Dear {$ownerName},</p>
            <p>You have received a new inquiry on your listing: <strong>{$propertyTitle}</strong>.</p>
            <table style='width: 100%; border-collapse: collapse; margin: 20px 0;'>
                <tr style='background-color:#F5F3FF;'><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>Visitor Name</th><td style='padding:10px; border:1px solid #E5E7EB;'>{$leadData['name']}</td></tr>
                <tr><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>Email</th><td style='padding:10px; border:1px solid #E5E7EB;'>{$leadData['email']}</td></tr>
                <tr style='background-color:#F5F3FF;'><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>Phone</th><td style='padding:10px; border:1px solid #E5E7EB;'>{$leadData['phone']}</td></tr>
                <tr><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>Message</th><td style='padding:10px; border:1px solid #E5E7EB;'>{$leadData['message']}</td></tr>
            </table>
            <p>Please contact the lead directly to follow up on this inquiry.</p>";
            
            $mail->Body = $this->wrapTemplate('Property Inquiry Lead', $body);
            return $mail->send();
        } catch (Exception $e) {
            error_log("Mail Service Exception (sendLeadNotification): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Sends lead submission confirmation email to the visitor
     */
    public function sendContactEmail(string $visitorEmail, string $visitorName, string $messageText): bool {
        try {
            $mail = $this->getMailer();
            $mail->addAddress($visitorEmail, $visitorName);
            $mail->Subject = 'Inquiry Confirmation - KolkataCommercials';
            
            $body = "<p>Dear {$visitorName},</p>
            <p>Thank you for submitting your inquiry on KolkataCommercials. We have successfully sent your contact details and message to the property owner/agent.</p>
            <p>Your message:<br><em>\"{$messageText}\"</em></p>
            <p>The Lister will review your inquiry and get in touch with you shortly.</p>";
            
            $mail->Body = $this->wrapTemplate('Inquiry Confirmation', $body);
            return $mail->send();
        } catch (Exception $e) {
            error_log("Mail Service Exception (sendContactEmail): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Sends user login alert notification to admin
     */
    public function sendLoginAlert(string $userEmail, string $userName, string $ipAddress, string $userAgent): bool {
        try {
            $mail = $this->getMailer();
            $mail->addAddress('thescoutstravellers@gmail.com', 'System Admin');
            $mail->Subject = 'Security Alert: User Login Detected';
            
            $body = "<p>Dear Admin,</p>
            <p>A user login activity has been detected on KolkataCommercials. Please find details of the session below:</p>
            <table style='width: 100%; border-collapse: collapse; margin: 20px 0;'>
                <tr style='background-color:#F5F3FF;'><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>User Name</th><td style='padding:10px; border:1px solid #E5E7EB;'>{$userName}</td></tr>
                <tr><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>Email</th><td style='padding:10px; border:1px solid #E5E7EB;'>{$userEmail}</td></tr>
                <tr style='background-color:#F5F3FF;'><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>IP Address</th><td style='padding:10px; border:1px solid #E5E7EB;'>{$ipAddress}</td></tr>
                <tr><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>Browser/Device</th><td style='padding:10px; border:1px solid #E5E7EB;'>{$userAgent}</td></tr>
                <tr style='background-color:#F5F3FF;'><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>Time</th><td style='padding:10px; border:1px solid #E5E7EB;'>" . date('Y-m-d H:i:s') . "</td></tr>
            </table>
            <p>If you did not authorize this login or believe this is suspicious, please check security logs immediately.</p>";
            
            $mail->Body = $this->wrapTemplate('User Login Security Alert', $body);
            return $mail->send();
        } catch (Exception $e) {
            error_log("Mail Service Exception (sendLoginAlert): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Sends user registration alert notification to admin
     */
    public function sendRegistrationAlert(string $userEmail, string $userName, string $phone): bool {
        try {
            $mail = $this->getMailer();
            $mail->addAddress('thescoutstravellers@gmail.com', 'System Admin');
            $mail->Subject = 'New Account Created: ' . $userName;
            
            $body = "<p>Dear Admin,</p>
            <p>A new user account has been registered on the KolkataCommercials portal. Here are the account details:</p>
            <table style='width: 100%; border-collapse: collapse; margin: 20px 0;'>
                <tr style='background-color:#F5F3FF;'><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>User Name</th><td style='padding:10px; border:1px solid #E5E7EB;'>{$userName}</td></tr>
                <tr><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>Email</th><td style='padding:10px; border:1px solid #E5E7EB;'>{$userEmail}</td></tr>
                <tr style='background-color:#F5F3FF;'><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>Phone Number</th><td style='padding:10px; border:1px solid #E5E7EB;'>{$phone}</td></tr>
                <tr><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>Registration Date</th><td style='padding:10px; border:1px solid #E5E7EB;'>" . date('Y-m-d H:i:s') . "</td></tr>
            </table>
            <p>The user account requires email validation via OTP before it is fully active.</p>";
            
            $mail->Body = $this->wrapTemplate('New User Registration Alert', $body);
            return $mail->send();
        } catch (Exception $e) {
            error_log("Mail Service Exception (sendRegistrationAlert): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Sends consultation booking notification details to admin
     */
    public function sendBookingAlert(array $bookingData): bool {
        try {
            $mail = $this->getMailer();
            $mail->addAddress('thescoutstravellers@gmail.com', 'System Admin');
            $mail->Subject = 'New Consultation Booking Received - ' . $bookingData['name'];
            
            $body = "<p>Dear Admin,</p>
            <p>A new property consultation request has been submitted. Details are below:</p>
            <table style='width: 100%; border-collapse: collapse; margin: 20px 0;'>
                <tr style='background-color:#F5F3FF;'><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>Customer Name</th><td style='padding:10px; border:1px solid #E5E7EB;'>{$bookingData['name']}</td></tr>
                <tr><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>Email Address</th><td style='padding:10px; border:1px solid #E5E7EB;'>{$bookingData['email']}</td></tr>
                <tr style='background-color:#F5F3FF;'><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>Phone Number</th><td style='padding:10px; border:1px solid #E5E7EB;'>{$bookingData['phone']}</td></tr>
                <tr><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>Preferred Space Type</th><td style='padding:10px; border:1px solid #E5E7EB;'>{$bookingData['space_type']}</td></tr>
                <tr style='background-color:#F5F3FF;'><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>Monthly Rent/Budget</th><td style='padding:10px; border:1px solid #E5E7EB;'>{$bookingData['budget']}</td></tr>
                <tr><th style='padding:10px; border:1px solid #E5E7EB; text-align:left;'>Submitted At</th><td style='padding:10px; border:1px solid #E5E7EB;'>" . date('Y-m-d H:i:s') . "</td></tr>
            </table>
            <p>Please contact the client as soon as possible to discuss their commercial space requirements.</p>";
            
            $mail->Body = $this->wrapTemplate('New Consultation Booking Request', $body);
            return $mail->send();
        } catch (Exception $e) {
            error_log("Mail Service Exception (sendBookingAlert): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Sends auto-generated thank you email to the booking customer
     */
    public function sendBookingThankYou(string $customerEmail, string $customerName, string $spaceType): bool {
        try {
            $mail = $this->getMailer();
            $mail->addAddress($customerEmail, $customerName);
            $mail->Subject = 'Consultation Booked Successfully - KolkataCommercials';
            
            $body = "<p>Dear {$customerName},</p>
            <p>Thank you for booking a commercial property consultation with KolkataCommercials!</p>
            <p>We have successfully received your request for a <strong>{$spaceType}</strong> consultation. Our dedicated property advisor is reviewing your requirements and will contact you within the next 24 business hours to share tailored listings that match your criteria.</p>
            <p>In the meantime, you can explore our active verified listings for warehouses, office layouts, and retail spaces directly on our portal.</p>
            <p style='text-align: center;'><a href='http://localhost/real_estate-main/index.html' class='btn'>Explore Properties</a></p>
            <p>Best regards,<br><strong>KolkataCommercials Advisory Team</strong></p>";
            
            $mail->Body = $this->wrapTemplate('Thank You for Booking!', $body);
            return $mail->send();
        } catch (Exception $e) {
            error_log("Mail Service Exception (sendBookingThankYou): " . $e->getMessage());
            return false;
        }
    }
}
