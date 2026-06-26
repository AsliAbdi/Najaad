<?php
// INLAPMS Verification and Diagnostics Tool

require_once __DIR__ . '/../app/config/config.php';

// Custom PSR-4 Namespace Autoloader
spl_autoload_register(function ($class) {
    $parts = explode('\\', $class);
    if ($parts[0] === 'App') {
        $parts[0] = 'app';
        for ($i = 1; $i < count($parts) - 1; $i++) {
            $parts[$i] = strtolower($parts[$i]);
        }
        $path = __DIR__ . '/../' . implode('/', $parts) . '.php';
        if (file_exists($path)) {
            require_once $path;
        }
    }
});

use App\Core\Database;
use App\Core\EmailService;
use App\Core\Request;
use App\Core\Session;

Session::start();

// Handle Test Email Form Submission
$emailResult = null;
$emailError = null;

if (Request::isPost() && Request::post('action') === 'send_test') {
    // Validate CSRF
    if (Request::validateCsrf()) {
        $recipient = Request::post('recipient_email');
        if (filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            $testData = [
                'full_name' => 'Diagnostics Test Recipient',
                'username'  => 'diagnostics_test',
                'email'     => $recipient,
                'id'        => null
            ];
            
            $success = EmailService::send(
                $recipient, 
                "INLAPMS Diagnostics: SMTP Verification Test", 
                "<h3>INLAPMS SMTP Active Connection</h3><p>This is a successful SMTP diagnostic email triggered from the INLAPMS Verification script.</p><p>Time Sent: " . date('Y-m-d H:i:s') . "</p>"
            );
            
            if ($success) {
                $emailResult = "Test email sent successfully to {$recipient}! Please check your inbox/spam folder.";
            } else {
                $emailError = "SMTP mail send failed. Please check your PHP/Apache error logs and system_settings configurations.";
            }
        } else {
            $emailError = "Invalid recipient email address.";
        }
    } else {
        $emailError = "Invalid CSRF Token.";
    }
}

// 1. Run Checks
$dbStatus = false;
$dbMessage = '';
$rolesCount = 0;
$adminExists = false;

try {
    $db = Database::getInstance()->getConnection();
    $dbStatus = true;
    $dbMessage = "Successfully connected to MySQL database: " . DB_NAME;
    
    // Check roles table
    $roleQuery = $db->query("SELECT COUNT(*) as cnt FROM roles");
    $rolesCount = $roleQuery->fetch()['cnt'];

    // Check if system administrator account exists
    $adminQuery = $db->query("SELECT COUNT(*) as cnt FROM users WHERE role_id = 1");
    $adminExists = $adminQuery->fetch()['cnt'] > 0;
} catch (\PDOException $e) {
    $dbMessage = "Connection failed: " . $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnostics & Verification | INLAPMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', system-ui, sans-serif; background-color: #f4f6f9; color: #333; }
        .card-header { background-color: #0b2240; color: #fff; border-bottom: 2px solid #f1b814; }
        .text-navy { color: #0b2240; }
        .btn-navy { background-color: #0b2240; color: #fff; }
        .btn-navy:hover { background-color: #16365f; color: #fff; }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-5">
                    <i class="fa-solid fa-screwdriver-wrench text-navy fa-3x mb-2"></i>
                    <h2 class="fw-bold text-navy">INLAPMS Systems Diagnostics</h2>
                    <p class="text-muted">Phase 1 Infrastructure and Integration Verification Panel</p>
                </div>

                <!-- Database Verification -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header py-3">
                        <h5 class="mb-0 fw-bold"><i class="fa-solid fa-database text-warning me-2"></i> Database Connection Verification</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 30%;">Database Status</th>
                                    <td>
                                        <?php if ($dbStatus): ?>
                                            <span class="badge bg-success"><i class="fa-solid fa-circle-check"></i> CONNECTED</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger"><i class="fa-solid fa-circle-xmark"></i> DISCONNECTED</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Details</th>
                                    <td><code><?php echo htmlspecialchars($dbMessage); ?></code></td>
                                </tr>
                                <tr>
                                    <th>Roles Seeded</th>
                                    <td>
                                        <?php if ($rolesCount > 0): ?>
                                            <span class="text-success fw-bold"><?php echo $rolesCount; ?> Roles Seeded</span>
                                        </td>
                                        <?php else: ?>
                                            <span class="text-danger fw-bold">0 Roles (Run schema.sql to seed roles)</span>
                                        <?php endif; ?>
                                </tr>
                                <tr>
                                    <th>Super Admin Account</th>
                                    <td>
                                        <?php if ($adminExists): ?>
                                            <span class="text-success fw-bold"><i class="fa-solid fa-user-check"></i> Super Admin Configured</span>
                                        <?php else: ?>
                                            <span class="text-warning fw-bold"><i class="fa-solid fa-user-xmark"></i> No Admin Account Found (Must seed user or setup via script)</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- SMTP & PHPMailer Diagnostics -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header py-3">
                        <h5 class="mb-0 fw-bold"><i class="fa-solid fa-envelope-open-text text-warning me-2"></i> PHPMailer & SMTP Test Engine</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small">Use the form below to verify that SMTP configurations are correctly fetched from the database, and that PHPMailer can successfully dispatch notifications.</p>
                        
                        <?php if ($emailResult): ?>
                            <div class="alert alert-success border-0 shadow-sm py-3 mb-3">
                                <i class="fa-solid fa-circle-check me-2"></i> <?php echo htmlspecialchars($emailResult); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($emailError): ?>
                            <div class="alert alert-danger border-0 shadow-sm py-3 mb-3">
                                <i class="fa-solid fa-circle-exclamation me-2"></i> <?php echo htmlspecialchars($emailError); ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST">
                            <input type="hidden" name="action" value="send_test">
                            <input type="hidden" name="csrf_token" value="<?php echo Session::csrfToken(); ?>">
                            
                            <div class="mb-3">
                                <label for="recipient_email" class="form-label fw-semibold">Recipient Email Address</label>
                                <input type="email" class="form-control" id="recipient_email" name="recipient_email" placeholder="enter-test-email@domain.com" required>
                            </div>
                            
                            <button type="submit" class="btn btn-navy fw-semibold" <?php echo !$dbStatus ? 'disabled' : ''; ?>>
                                Run SMTP Relay Test <i class="fa-solid fa-paper-plane ms-1"></i>
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="text-center mt-5">
                    <a href="<?php echo APP_URL; ?>/login" class="btn btn-sm btn-link text-navy text-decoration-none">
                        <i class="fa-solid fa-arrow-left"></i> Return to Login Portal
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
