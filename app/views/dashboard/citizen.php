<?php
// Citizen Dashboard View
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container px-4 my-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-light">
        <div>
            <h2 class="font-heading fw-bold text-navy mb-1">
                <i class="fa-solid fa-house text-gold me-2"></i> Citizen Registry Portal
            </h2>
            <p class="text-muted font-body mb-0">Manage your land titles, property deeds, and verification request submissions.</p>
        </div>
        <div>
            <span class="badge bg-navy py-2 px-3 border border-gold"><?php echo e($roleDisplay); ?></span>
        </div>
    </div>

    <!-- Stat cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card-gov border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-muted uppercase tracking-wider font-heading small mb-1">My Registered Properties</h6>
                        <h3 class="fw-bold text-navy mb-0">2</h3>
                    </div>
                    <div class="stat-icon-gov bg-navy bg-opacity-10 text-navy rounded-circle p-3">
                        <i class="fa-solid fa-map-location-dot fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card-gov border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-muted uppercase tracking-wider font-heading small mb-1">Pending Transfers</h6>
                        <h3 class="fw-bold text-navy mb-0">1</h3>
                    </div>
                    <div class="stat-icon-gov bg-warning bg-opacity-10 text-warning rounded-circle p-3">
                        <i class="fa-solid fa-shuffle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card-gov border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-muted uppercase tracking-wider font-heading small mb-1">Verified Status</h6>
                        <h5 class="fw-bold text-success mb-0"><i class="fa-solid fa-circle-check me-1"></i> Active Clearance</h5>
                    </div>
                    <div class="stat-icon-gov bg-success bg-opacity-10 text-success rounded-circle p-3">
                        <i class="fa-solid fa-user-check fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- My Properties -->
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card card-gov border-0 shadow-sm">
                <div class="card-header bg-navy text-white py-3 border-bottom border-gold">
                    <h5 class="mb-0 font-heading fw-bold"><i class="fa-solid fa-folder-open text-gold me-2"></i> My Land Title Deeds</h5>
                </div>
                <div class="card-body bg-white p-3">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-sm font-body small">
                            <thead>
                                <tr class="table-light text-navy font-heading">
                                    <th>Deed ID</th>
                                    <th>Parcel Location</th>
                                    <th>Registry Area</th>
                                    <th>Issued Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>DEED-2026-9041</code></td>
                                    <td>Sector 2, Block 4, Lot 12</td>
                                    <td>Waberi Zone, Mogadishu</td>
                                    <td>2026-03-12</td>
                                    <td><span class="badge bg-success">Verified Active</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-gov border-0 shadow-sm h-100">
                <div class="card-header bg-navy text-white py-3 border-bottom border-gold">
                    <h5 class="mb-0 font-heading fw-bold"><i class="fa-solid fa-circle-info text-gold me-2"></i> Information Box</h5>
                </div>
                <div class="card-body bg-white p-4">
                    <h6 class="font-heading fw-semibold text-navy">Need to transfer land?</h6>
                    <p class="small text-muted font-body">If you plan to sell or transfer a parcel, submit a Transfer Request form at your local Municipality Admin office. You will be notified by email when the transfer is validated.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../layouts/footer.php';
?>
