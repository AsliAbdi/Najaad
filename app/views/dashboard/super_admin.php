<?php
// Super Administrator Dashboard View
require_once __DIR__ . '/../layouts/header.php';
use App\Core\Session;
?>

<div class="container-fluid px-4 my-4">
    <!-- Header Title -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-2 border-bottom border-light">
        <div>
            <h2 class="font-heading fw-bold text-navy mb-1">
                <i class="fa-solid fa-user-gear text-gold me-2"></i> Super Administrator Portal
            </h2>
            <p class="text-muted font-body mb-0">System Security Clearance, User Administration, and Audit Trails</p>
        </div>
        <div class="mt-2 mt-md-0 font-heading">
            <span class="badge bg-navy py-2 px-3 border border-gold"><i class="fa-solid fa-clock me-1 text-gold"></i> <?php echo date('Y-m-d H:i:s'); ?></span>
        </div>
    </div>

    <!-- Feedback alerts -->
    <?php if (!empty($msgSuccess)): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 border-start border-4 border-success shadow-sm rounded-3 py-3 mb-4" role="alert">
            <i class="fa-solid fa-circle-check text-success fa-lg me-2"></i>
            <span class="small font-body fw-medium"><?php echo e($msgSuccess); ?></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($msgError)): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 border-start border-4 border-danger shadow-sm rounded-3 py-3 mb-4" role="alert">
            <i class="fa-solid fa-triangle-exclamation text-danger fa-lg me-2"></i>
            <span class="small font-body fw-medium"><?php echo e($msgError); ?></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Stat Widgets -->
    <div class="row g-3 mb-4">
        <!-- Pending Approvals Widget -->
        <div class="col-lg-3 col-sm-6">
            <div class="card stat-card-gov border-0 shadow-sm h-100 rounded-3">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-muted uppercase tracking-wider font-heading small mb-1">Pending Approvals</h6>
                        <h3 class="fw-bold text-navy mb-0"><?php echo count($pendingUsers); ?></h3>
                    </div>
                    <div class="stat-icon-gov bg-warning bg-opacity-10 text-warning rounded-circle p-3">
                        <i class="fa-solid fa-user-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- System Health Widget -->
        <div class="col-lg-3 col-sm-6">
            <div class="card stat-card-gov border-0 shadow-sm h-100 rounded-3">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-muted uppercase tracking-wider font-heading small mb-1">SMTP Gateway</h6>
                        <h5 class="fw-bold text-success mb-0"><i class="fa-solid fa-circle-nodes me-1"></i> Connected</h5>
                    </div>
                    <div class="stat-icon-gov bg-success bg-opacity-10 text-success rounded-circle p-3">
                        <i class="fa-solid fa-envelope-circle-check fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Audit Actions Widget -->
        <div class="col-lg-3 col-sm-6">
            <div class="card stat-card-gov border-0 shadow-sm h-100 rounded-3">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-muted uppercase tracking-wider font-heading small mb-1">Audit Entries</h6>
                        <h3 class="fw-bold text-navy mb-0"><?php echo count($recentLogs); ?></h3>
                    </div>
                    <div class="stat-icon-gov bg-primary bg-opacity-10 text-primary rounded-circle p-3">
                        <i class="fa-solid fa-fingerprint fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Database Status Widget -->
        <div class="col-lg-3 col-sm-6">
            <div class="card stat-card-gov border-0 shadow-sm h-100 rounded-3">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-muted uppercase tracking-wider font-heading small mb-1">Database Layer</h6>
                        <h5 class="fw-bold text-navy mb-0"><i class="fa-solid fa-database me-1 text-gold"></i> MySQL 8+</h5>
                    </div>
                    <div class="stat-icon-gov bg-navy bg-opacity-10 text-navy rounded-circle p-3">
                        <i class="fa-solid fa-server fa-2x text-navy"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area: Approvals and Interactive Tools -->
    <div class="row g-4 mb-4">
        <!-- Pending Users Table Card -->
        <div class="col-xl-8">
            <div class="card card-gov border-0 shadow-sm h-100">
                <div class="card-header bg-navy text-white d-flex align-items-center justify-content-between py-3 border-bottom border-gold">
                    <h5 class="mb-0 font-heading fw-bold"><i class="fa-solid fa-user-check text-gold me-2"></i> Pending Registrations</h5>
                    <span class="badge bg-gold text-dark"><?php echo count($pendingUsers); ?> Action Required</span>
                </div>
                <div class="card-body bg-white p-3 p-md-4">
                    <?php if (empty($pendingUsers)): ?>
                        <div class="text-center py-5">
                            <i class="fa-solid fa-users-slash text-muted fa-3x mb-3"></i>
                            <h6 class="text-navy font-heading fw-bold">All Requests Processed</h6>
                            <p class="text-muted small mb-0">There are no pending user registration approvals.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle table-striped border-top">
                                <thead class="table-light font-heading small text-navy">
                                    <tr>
                                        <th>Name</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Role Requested</th>
                                        <th>Date Submitted</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="font-body small">
                                    <?php foreach ($pendingUsers as $user): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-navy"><?php echo e($user['full_name']); ?></div>
                                            </td>
                                            <td><code><?php echo e($user['username']); ?></code></td>
                                            <td><a href="mailto:<?php echo e($user['email']); ?>" class="text-navy text-decoration-none"><?php echo e($user['email']); ?></a></td>
                                            <td><span class="badge bg-navy text-gold py-1 px-2"><?php echo e($user['role_display']); ?></span></td>
                                            <td><?php echo e($user['created_at']); ?></td>
                                            <td>
                                                <div class="d-flex justify-content-center gap-2">
                                                    <!-- Approve Button Form -->
                                                    <form action="<?php echo APP_URL; ?>/admin/approve" method="POST">
                                                        <input type="hidden" name="csrf_token" value="<?php echo Session::csrfToken(); ?>">
                                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-success d-flex align-items-center gap-1 font-heading fw-semibold">
                                                            <i class="fa-solid fa-check"></i> Approve
                                                        </button>
                                                    </form>
                                                    <!-- Reject Button Form -->
                                                    <form action="<?php echo APP_URL; ?>/admin/reject" method="POST">
                                                        <input type="hidden" name="csrf_token" value="<?php echo Session::csrfToken(); ?>">
                                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-danger d-flex align-items-center gap-1 font-heading fw-semibold" onclick="return confirm('Are you sure you want to reject this registration?');">
                                                            <i class="fa-solid fa-xmark"></i> Reject
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Interactive Map Widget (Leaflet.js) -->
        <div class="col-xl-4 col-lg-6">
            <div class="card card-gov border-0 shadow-sm h-100">
                <div class="card-header bg-navy text-white py-3 border-bottom border-gold">
                    <h5 class="mb-0 font-heading fw-bold"><i class="fa-solid fa-earth-africa text-gold me-2"></i> Land Survey Registry Mapping</h5>
                </div>
                <div class="card-body bg-white p-3">
                    <div id="govMap" class="rounded border" style="height: 250px; z-index: 1;"></div>
                    <div class="mt-2 small text-muted font-body d-flex align-items-center gap-1">
                        <i class="fa-solid fa-location-crosshairs text-gold"></i>
                        <span>Visual Land Grid Tracker (Mogadishu, Capital Center Zone)</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Statistical Activity Chart (Chart.js) -->
        <div class="col-xl-4 col-lg-6">
            <div class="card card-gov border-0 shadow-sm h-100">
                <div class="card-header bg-navy text-white py-3 border-bottom border-gold">
                    <h5 class="mb-0 font-heading fw-bold"><i class="fa-solid fa-chart-line text-gold me-2"></i> Access & Registration Frequency</h5>
                </div>
                <div class="card-body bg-white p-3 d-flex flex-column align-items-center justify-content-center">
                    <canvas id="activityChart" class="w-100" style="max-height: 220px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Audit Log Table Card -->
        <div class="col-xl-8">
            <div class="card card-gov border-0 shadow-sm h-100">
                <div class="card-header bg-navy text-white py-3 border-bottom border-gold">
                    <h5 class="mb-0 font-heading fw-bold"><i class="fa-solid fa-fingerprint text-gold me-2"></i> Real-time Security Audit Log (Last 10 Actions)</h5>
                </div>
                <div class="card-body bg-white p-3 p-md-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-sm">
                            <thead class="table-light font-heading small text-navy">
                                <tr>
                                    <th>Timestamp</th>
                                    <th>User</th>
                                    <th>Security Action</th>
                                    <th>Details</th>
                                    <th>IP Address</th>
                                </tr>
                            </thead>
                            <tbody class="font-body small">
                                <?php foreach ($recentLogs as $log): ?>
                                    <tr>
                                        <td class="text-nowrap"><code><?php echo $log['created_at']; ?></code></td>
                                        <td>
                                            <?php if ($log['username']): ?>
                                                <span class="fw-semibold text-navy"><i class="fa-solid fa-user-shield me-1"></i> <?php echo e($log['username']); ?></span>
                                            <?php else: ?>
                                                <span class="text-muted"><i class="fa-solid fa-user-secret me-1"></i> Anonymous</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $action = $log['action'];
                                            $badgeClass = 'bg-secondary';
                                            if (strpos($action, 'SUCCESS') !== false || strpos($action, 'APPROVED') !== false) {
                                                $badgeClass = 'bg-success';
                                            } elseif (strpos($action, 'FAILURE') !== false || strpos($action, 'REJECTED') !== false) {
                                                $badgeClass = 'bg-danger';
                                            } elseif (strpos($action, 'REQUEST') !== false) {
                                                $badgeClass = 'bg-warning text-dark';
                                            }
                                            ?>
                                            <span class="badge <?php echo $badgeClass; ?> font-monospace"><?php echo e($action); ?></span>
                                        </td>
                                        <td><span class="text-secondary"><?php echo e($log['details']); ?></span></td>
                                        <td><code><?php echo e($log['ip_address']); ?></code></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts for Chart and Map -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Initialize Leaflet Map
    try {
        var map = L.map('govMap').setView([2.0408, 45.3426], 12); // Mogadishu, Somalia coordinates
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Add a marker at Government Land Administration Office
        var marker = L.marker([2.0408, 45.3426]).addTo(map);
        marker.bindPopup("<b>INLAPMS HQ</b><br>Land Survey & Registry.").openPopup();
    } catch(err) {
        console.error("Leaflet Map failed to load:", err);
    }

    // 2. Initialize Chart.js
    try {
        var ctx = document.getElementById('activityChart').getContext('2d');
        var activityChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'System Access Audits',
                    data: [12, 19, 8, 15, 22, 5, 9],
                    backgroundColor: '#0b2240',
                    borderColor: '#f1b814',
                    borderWidth: 1.5,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        labels: {
                            font: {
                                family: 'Outfit, sans-serif'
                            }
                        }
                    }
                }
            }
        });
    } catch(err) {
        console.error("Chart.js failed to load:", err);
    }
});
</script>

<?php
require_once __DIR__ . '/../layouts/footer.php';
?>
