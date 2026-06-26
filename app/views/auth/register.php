<?php
// Registration Page View
require_once __DIR__ . '/../layouts/header.php';
use App\Core\Session;
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9 col-sm-12">
            <!-- Title -->
            <div class="text-center mb-4">
                <i class="fa-solid fa-file-signature text-gold fa-3x mb-2"></i>
                <h3 class="font-heading fw-bold text-navy mb-1">INLAPMS LAND PORTAL</h3>
                <p class="text-muted small uppercase tracking-wider font-heading">National Land Administration & Property Management System</p>
            </div>

            <!-- Card -->
            <div class="card card-gov border-0 shadow-lg overflow-hidden">
                <div class="card-header bg-navy text-center py-4 border-bottom border-gold">
                    <h5 class="card-title text-white mb-0 font-heading fw-semibold">Submit Registration Request</h5>
                    <small class="text-gold opacity-75 font-body">Fill out the form below to request a secure system account</small>
                </div>
                
                <div class="card-body p-4 p-md-5 bg-white">
                    <!-- Validation Errors -->
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger border-0 border-start border-4 border-danger shadow-sm rounded-3 py-3 mb-4" role="alert">
                            <h6 class="alert-heading font-heading fw-bold text-danger mb-2">
                                <i class="fa-solid fa-triangle-exclamation me-1 fa-lg"></i> Access Request Blocked:
                            </h6>
                            <ul class="mb-0 font-body small ps-3">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Form -->
                    <form action="<?php echo APP_URL; ?>/register" method="POST" autocomplete="off">
                        <!-- CSRF Token -->
                        <input type="hidden" name="csrf_token" value="<?php echo Session::csrfToken(); ?>">

                        <div class="row g-3 mb-4">
                            <!-- Full Name -->
                            <div class="col-md-6">
                                <label for="full_name" class="form-label font-heading text-navy fw-semibold small">Full Name</label>
                                <input type="text" class="form-control" id="full_name" name="full_name" placeholder="John Doe" value="<?php echo e($old['full_name'] ?? ''); ?>" required>
                            </div>

                            <!-- Username -->
                            <div class="col-md-6">
                                <label for="username" class="form-label font-heading text-navy fw-semibold small">Username</label>
                                <input type="text" class="form-control" id="username" name="username" placeholder="johndoe" value="<?php echo e($old['username'] ?? ''); ?>" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <!-- Email Address -->
                            <div class="col-md-6">
                                <label for="email" class="form-label font-heading text-navy fw-semibold small">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="johndoe@email.com" value="<?php echo e($old['email'] ?? ''); ?>" required>
                            </div>

                            <!-- Role Selection -->
                            <div class="col-md-6">
                                <label for="role_id" class="form-label font-heading text-navy fw-semibold small">Role Requested</label>
                                <select class="form-select" id="role_id" name="role_id" required>
                                    <option value="" disabled <?php echo !isset($old['role_id']) ? 'selected' : ''; ?>>Choose a role...</option>
                                    <?php foreach ($roles as $role): ?>
                                        <option value="<?php echo $role['id']; ?>" <?php echo (isset($old['role_id']) && intval($old['role_id']) === intval($role['id'])) ? 'selected' : ''; ?>>
                                            <?php echo e($role['display_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <hr class="my-4 border-light">

                        <div class="row g-3 mb-4">
                            <!-- Password -->
                            <div class="col-md-6">
                                <label for="password" class="form-label font-heading text-navy fw-semibold small">Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="At least 8 characters" required>
                            </div>

                            <!-- Confirm Password -->
                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label font-heading text-navy fw-semibold small">Confirm Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Re-enter password" required>
                            </div>
                        </div>

                        <!-- Info Alert -->
                        <div class="alert alert-warning border-0 border-start border-4 border-gold bg-light shadow-sm rounded-3 py-3 mb-4 small" role="alert">
                            <i class="fa-solid fa-circle-info text-gold me-2 fa-lg"></i>
                            <strong>Important Notice:</strong> Registrations are subject to security clearance. An email notification will be dispatched to the Super Administrator immediately upon submission. You will receive an email notice when approved or rejected.
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-navy py-2 font-heading fw-bold">
                                Submit Account Registration Request <i class="fa-solid fa-paper-plane ms-1 text-gold"></i>
                            </button>
                        </div>

                        <div class="text-center font-body small mt-4">
                            <span class="text-muted">Already have a profile?</span> 
                            <a href="<?php echo APP_URL; ?>/login" class="text-navy fw-bold text-decoration-none hover-gold">Sign In here</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../layouts/footer.php';
?>
