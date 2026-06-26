<?php
// Login Page View
require_once __DIR__ . '/../layouts/header.php';
use App\Core\Session;
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-8 col-sm-10">
            <!-- Emblems and Titles above card -->
            <div class="text-center mb-4">
                <i class="fa-solid fa-shield-halved text-gold fa-3x mb-2 animate-bounce"></i>
                <h3 class="font-heading fw-bold text-navy mb-1">INLAPMS PORTAL</h3>
                <p class="text-muted small uppercase tracking-wider font-heading">Secure National Identity Gateway</p>
            </div>

            <!-- Login Card (Glassmorphism inspired borders and subtle gold highlights) -->
            <div class="card card-gov border-0 shadow-lg overflow-hidden">
                <div class="card-header bg-navy text-center py-4 border-bottom border-gold">
                    <h5 class="card-title text-white mb-0 font-heading fw-semibold">Sign In to Your Account</h5>
                    <small class="text-gold opacity-75 font-body">Authorized Access Only</small>
                </div>
                
                <div class="card-body p-4 p-md-5 bg-white">
                    <!-- Error / Success Messages -->
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger d-flex align-items-center border-0 border-start border-4 border-danger shadow-sm rounded-3 py-3" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2 fa-lg text-danger"></i>
                            <div class="small font-body fw-medium"><?php echo e($error); ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success d-flex align-items-center border-0 border-start border-4 border-success shadow-sm rounded-3 py-3" role="alert">
                            <i class="fa-solid fa-circle-check me-2 fa-lg text-success"></i>
                            <div class="small font-body fw-medium"><?php echo e($success); ?></div>
                        </div>
                    <?php endif; ?>

                    <!-- Form -->
                    <form action="<?php echo APP_URL; ?>/login" method="POST" autocomplete="off" class="needs-validation">
                        <!-- CSRF Token -->
                        <input type="hidden" name="csrf_token" value="<?php echo Session::csrfToken(); ?>">

                        <!-- Username Field -->
                        <div class="mb-4">
                            <label for="username" class="form-label font-heading text-navy fw-semibold small">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-user"></i></span>
                                <input type="text" class="form-control border-start-0 ps-0" id="username" name="username" placeholder="Enter your username" required autofocus>
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="mb-4">
                            <label for="password" class="form-label font-heading text-navy fw-semibold small">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" class="form-control border-start-0 ps-0" id="password" name="password" placeholder="Enter your password" required>
                            </div>
                        </div>

                        <!-- Login Button -->
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-navy py-2 font-heading fw-bold">
                                Authenticate Security Credentials <i class="fa-solid fa-shield-halved ms-1 text-gold"></i>
                            </button>
                        </div>
                        
                        <div class="text-center font-body small mt-4">
                            <span class="text-muted">Need a registry profile?</span> 
                            <a href="<?php echo APP_URL; ?>/register" class="text-navy fw-bold text-decoration-none hover-gold">Request registration</a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Security Disclaimer -->
            <div class="text-center mt-4 text-muted small px-3">
                <i class="fa-solid fa-info-circle me-1"></i> Warning: Unauthorized access attempts are strictly prohibited and prosecuted under federal security acts.
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../layouts/footer.php';
?>
