<?php
// Core Email Notification Service using PHPMailer

namespace App\Core;

require_once __DIR__ . '/../../lib/phpmailer/Exception.php';
require_once __DIR__ . '/../../lib/phpmailer/PHPMailer.php';
require_once __DIR__ . '/../../lib/phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailerException;
use App\Models\AuditLog;
use PDO;

class EmailService {
    
    /**
     * Retrieve all SMTP settings from the database
     */
    private static function getSmtpSettings(): array {
        try {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->query("SELECT setting_key, setting_value FROM system_settings");
            $settings = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
            return $settings;
        } catch (\Exception $e) {
            // Return empty array if DB fails; fallback defaults will be checked
            return [];
        }
    }

    /**
     * General function to send SMTP email
     */
    public static function send(string $to, string $subject, string $htmlBody, string $altBody = '', ?int $triggerUserId = null): bool {
        $settings = self::getSmtpSettings();
        
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            
            // Host
            $mail->Host       = $settings['smtp_host'] ?? 'localhost';
            
            // Authentication
            $smtpAuth         = isset($settings['smtp_auth']) && ($settings['smtp_auth'] === 'true' || $settings['smtp_auth'] === '1' || $settings['smtp_auth'] === true);
            $mail->SMTPAuth   = $smtpAuth;
            $mail->Username   = $settings['smtp_username'] ?? '';
            $mail->Password   = $settings['smtp_password'] ?? '';
            
            // Encryption
            $secure = strtolower($settings['smtp_secure'] ?? 'none');
            if ($secure === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } elseif ($secure === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } else {
                $mail->SMTPSecure = '';
                $mail->SMTPAutoTLS = false;
            }
            
            // Port
            $mail->Port       = intval($settings['smtp_port'] ?? 25);
            
            // Disable SSL certificate verification ONLY if localhost to prevent testing issues
            if ($mail->Host === 'localhost' || $mail->Host === '127.0.0.1') {
                $mail->SMTPOptions = [
                    'ssl' => [
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    ]
                ];
            }

            // Recipients
            $fromEmail = $settings['smtp_from_email'] ?? 'noreply@inlapms.gov.so';
            $fromName  = $settings['smtp_from_name'] ?? 'INLAPMS Notifications';
            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($to);

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $htmlBody;
            $mail->AltBody = $altBody ?: strip_tags($htmlBody);

            $mail->send();

            // Log Success in Audit Logs
            AuditLog::log(
                $triggerUserId, 
                'EMAIL_SENT_SUCCESS', 
                "Email sent successfully to {$to}. Subject: {$subject}"
            );
            return true;

        } catch (MailerException $e) {
            // Log Failure in Audit Logs
            $errorMsg = $mail->ErrorInfo ?: $e->getMessage();
            AuditLog::log(
                $triggerUserId, 
                'EMAIL_SENT_FAILURE', 
                "Failed to send email to {$to}. Subject: {$subject}. Error: {$errorMsg}"
            );
            return false;
        } catch (\Exception $e) {
            AuditLog::log(
                $triggerUserId, 
                'EMAIL_SENT_FAILURE', 
                "System exception during email send to {$to}: " . $e->getMessage()
            );
            return false;
        }
    }

    /**
     * Send email to Super Admin on new user registration
     */
    public static function sendAdminRegistrationNotification(array $userData): bool {
        $settings = self::getSmtpSettings();
        $adminEmail = $settings['admin_email'] ?? 'admin@inlapms.gov.so';
        
        $subject = "INLAPMS: New Registration Request Pending Approval";
        
        $roleName = $userData['role_name'] ?? 'Citizen';
        $dateTime = date('Y-m-d H:i:s');

        $htmlBody = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 8px;'>
            <div style='background-color: #0b2240; color: #f1b814; padding: 15px; text-align: center; border-radius: 6px 6px 0 0;'>
                <h2>INLAPMS Land Registry Portal</h2>
                <p style='margin: 0; font-size: 14px;'>National Land Administration & Property Management System</p>
            </div>
            <div style='padding: 20px; line-height: 1.6;'>
                <p>Hello Administrator,</p>
                <p>A new user account registration request has been submitted and is currently <strong>pending approval</strong>.</p>
                
                <table style='width: 100%; border-collapse: collapse; margin: 20px 0;'>
                    <tr style='background-color: #f9f9f9;'>
                        <td style='padding: 10px; font-weight: bold; border-bottom: 1px solid #eeeeee;'>Full Name:</td>
                        <td style='padding: 10px; border-bottom: 1px solid #eeeeee;'>" . e($userData['full_name']) . "</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; font-weight: bold; border-bottom: 1px solid #eeeeee;'>Username:</td>
                        <td style='padding: 10px; border-bottom: 1px solid #eeeeee;'>" . e($userData['username']) . "</td>
                    </tr>
                    <tr style='background-color: #f9f9f9;'>
                        <td style='padding: 10px; font-weight: bold; border-bottom: 1px solid #eeeeee;'>Email Address:</td>
                        <td style='padding: 10px; border-bottom: 1px solid #eeeeee;'>" . e($userData['email']) . "</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; font-weight: bold; border-bottom: 1px solid #eeeeee;'>Role Requested:</td>
                        <td style='padding: 10px; border-bottom: 1px solid #eeeeee;'>" . e($roleName) . "</td>
                    </tr>
                    <tr style='background-color: #f9f9f9;'>
                        <td style='padding: 10px; font-weight: bold; border-bottom: 1px solid #eeeeee;'>Registration Date:</td>
                        <td style='padding: 10px; border-bottom: 1px solid #eeeeee;'>{$dateTime}</td>
                    </tr>
                </table>
                
                <p style='text-align: center; margin-top: 30px;'>
                    <a href='" . APP_URL . "/login' style='background-color: #0b2240; color: #f1b814; padding: 12px 24px; text-decoration: none; border-radius: 4px; font-weight: bold; display: inline-block;'>Access Admin Dashboard</a>
                </p>
            </div>
            <div style='background-color: #f5f5f5; text-align: center; padding: 10px; font-size: 11px; color: #777777; border-radius: 0 0 6px 6px;'>
                This is an automated system message. Please do not reply directly to this email.
            </div>
        </div>";

        return self::send($adminEmail, $subject, $htmlBody);
    }

    /**
     * Send email to User when their account is approved
     */
    public static function sendUserApprovalNotification(array $userData): bool {
        $subject = "INLAPMS: Your Account Has Been Approved";
        
        $htmlBody = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 8px;'>
            <div style='background-color: #0b2240; color: #f1b814; padding: 15px; text-align: center; border-radius: 6px 6px 0 0;'>
                <h2>INLAPMS Land Registry Portal</h2>
                <p style='margin: 0; font-size: 14px;'>National Land Administration & Property Management System</p>
            </div>
            <div style='padding: 20px; line-height: 1.6;'>
                <p>Dear " . e($userData['full_name']) . ",</p>
                <p>We are pleased to inform you that your registration request for the Integrated National Land Administration and Property Management System (INLAPMS) has been <strong>approved</strong>.</p>
                
                <p>You can now log in to the portal using your credentials:</p>
                <ul>
                    <li><strong>Username:</strong> " . e($userData['username']) . "</li>
                    <li><strong>Registered Email:</strong> " . e($userData['email']) . "</li>
                </ul>

                <p style='text-align: center; margin-top: 30px;'>
                    <a href='" . APP_URL . "/login' style='background-color: #0b2240; color: #f1b814; padding: 12px 24px; text-decoration: none; border-radius: 4px; font-weight: bold; display: inline-block;'>Login to Portal</a>
                </p>
                
                <p>Thank you,<br>INLAPMS Administration Team</p>
            </div>
            <div style='background-color: #f5f5f5; text-align: center; padding: 10px; font-size: 11px; color: #777777; border-radius: 0 0 6px 6px;'>
                This is an automated system message. Please do not reply directly to this email.
            </div>
        </div>";

        return self::send($userData['email'], $subject, $htmlBody, '', $userData['id'] ?? null);
    }

    /**
     * Send email to User when their account is rejected
     */
    public static function sendUserRejectionNotification(array $userData): bool {
        $subject = "INLAPMS: Account Application Status Update";
        
        $htmlBody = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 8px;'>
            <div style='background-color: #0b2240; color: #f1b814; padding: 15px; text-align: center; border-radius: 6px 6px 0 0;'>
                <h2>INLAPMS Land Registry Portal</h2>
                <p style='margin: 0; font-size: 14px;'>National Land Administration & Property Management System</p>
            </div>
            <div style='padding: 20px; line-height: 1.6;'>
                <p>Dear " . e($userData['full_name']) . ",</p>
                <p>Thank you for submitting your registration request to the Integrated National Land Administration and Property Management System (INLAPMS).</p>
                <p>After careful review, we regret to inform you that your request has been <strong>rejected</strong> at this time. If you believe this was an error, please contact the administrator at the system's official contact email.</p>
                
                <p>Thank you,<br>INLAPMS Administration Team</p>
            </div>
            <div style='background-color: #f5f5f5; text-align: center; padding: 10px; font-size: 11px; color: #777777; border-radius: 0 0 6px 6px;'>
                This is an automated system message. Please do not reply directly to this email.
            </div>
        </div>";

        return self::send($userData['email'], $subject, $htmlBody, '', $userData['id'] ?? null);
    }
}
