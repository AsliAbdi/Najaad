<?php
// Court Administrator Dashboard View
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid px-4 my-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-light">
        <div>
            <h2 class="font-heading fw-bold text-navy mb-1">
                <i class="fa-solid fa-gavel text-gold me-2"></i> Land Dispute Court Dashboard
            </h2>
            <p class="text-muted font-body mb-0">Property Litigation, Title Injunctions, and Judicial Deeds Verification</p>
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
                        <h6 class="text-muted uppercase tracking-wider font-heading small mb-1">Active Land Disputes</h6>
                        <h3 class="fw-bold text-navy mb-0">14</h3>
                    </div>
                    <div class="stat-icon-gov bg-danger bg-opacity-10 text-danger rounded-circle p-3">
                        <i class="fa-solid fa-scale-balanced fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card-gov border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-muted uppercase tracking-wider font-heading small mb-1">Property Injunctions</h6>
                        <h3 class="fw-bold text-navy mb-0">8</h3>
                    </div>
                    <div class="stat-icon-gov bg-navy bg-opacity-10 text-navy rounded-circle p-3">
                        <i class="fa-solid fa-ban fa-2x text-navy"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card-gov border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-muted uppercase tracking-wider font-heading small mb-1">Resolved Cases (YTD)</h6>
                        <h3 class="fw-bold text-navy mb-0">37</h3>
                    </div>
                    <div class="stat-icon-gov bg-success bg-opacity-10 text-success rounded-circle p-3">
                        <i class="fa-solid fa-check-double fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Disputes List -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card card-gov border-0 shadow-sm">
                <div class="card-header bg-navy text-white py-3 border-bottom border-gold">
                    <h5 class="mb-0 font-heading fw-bold"><i class="fa-solid fa-folder-open text-gold me-2"></i> Current Land Litigation Calendar</h5>
                </div>
                <div class="card-body bg-white p-3">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-sm font-body small">
                            <thead>
                                <tr class="table-light text-navy font-heading">
                                    <th>Case ID</th>
                                    <th>Disputed Parcel</th>
                                    <th>Plaintiff vs Defendant</th>
                                    <th>Hearing Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>L-2026-004</code></td>
                                    <td>Parcel #405-A, Mogadishu</td>
                                    <td>Ali Mohamed vs. Ahmed Hersi</td>
                                    <td>2026-07-05</td>
                                    <td><span class="badge bg-warning text-dark">Hearing Pending</span></td>
                                </tr>
                                <tr>
                                    <td><code>L-2026-011</code></td>
                                    <td>Zoning grid #15-C, Hodan</td>
                                    <td>Municipality vs. SomSteel Ltd</td>
                                    <td>2026-07-12</td>
                                    <td><span class="badge bg-danger">Injunction Issued</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-gov border-0 shadow-sm h-100">
                <div class="card-header bg-navy text-white py-3 border-bottom border-gold">
                    <h5 class="mb-0 font-heading fw-bold"><i class="fa-solid fa-passport text-gold me-2"></i> Deeds Validation</h5>
                </div>
                <div class="card-body bg-white p-4">
                    <h6 class="font-heading fw-semibold text-navy">Submit Title for Verification</h6>
                    <p class="small text-muted font-body">Input the cryptographic registration number of the deed to retrieve verified registration files directly from the INLAPMS ledger database.</p>
                    <div class="input-group input-group-sm mb-3">
                        <input type="text" class="form-control" placeholder="Deed Token ID...">
                        <button class="btn btn-navy text-gold" type="button"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../layouts/footer.php';
?>
