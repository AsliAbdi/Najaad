<?php
// Municipality Administrator Dashboard View
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid px-4 my-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-light">
        <div>
            <h2 class="font-heading fw-bold text-navy mb-1">
                <i class="fa-solid fa-city text-gold me-2"></i> Municipality Dashboard
            </h2>
            <p class="text-muted font-body mb-0">Zoning Records, Land Titling, and Municipal Boundary Control</p>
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
                        <h6 class="text-muted uppercase tracking-wider font-heading small mb-1">Registered Parcels</h6>
                        <h3 class="fw-bold text-navy mb-0">1,240</h3>
                    </div>
                    <div class="stat-icon-gov bg-navy bg-opacity-10 text-navy rounded-circle p-3">
                        <i class="fa-solid fa-map-location fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card-gov border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-muted uppercase tracking-wider font-heading small mb-1">Zoning Permits Pending</h6>
                        <h3 class="fw-bold text-navy mb-0">18</h3>
                    </div>
                    <div class="stat-icon-gov bg-warning bg-opacity-10 text-warning rounded-circle p-3">
                        <i class="fa-solid fa-file-invoice fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card-gov border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-muted uppercase tracking-wider font-heading small mb-1">Urban Valuation</h6>
                        <h3 class="fw-bold text-navy mb-0">$24.5M</h3>
                    </div>
                    <div class="stat-icon-gov bg-success bg-opacity-10 text-success rounded-circle p-3">
                        <i class="fa-solid fa-hand-holding-dollar fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Map & Details -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card card-gov border-0 shadow-sm">
                <div class="card-header bg-navy text-white py-3 border-bottom border-gold">
                    <h5 class="mb-0 font-heading fw-bold"><i class="fa-solid fa-map text-gold me-2"></i> Municipal Zoning Map</h5>
                </div>
                <div class="card-body bg-white p-3">
                    <div id="muniMap" class="rounded border" style="height: 350px; z-index:1;"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-gov border-0 shadow-sm h-100">
                <div class="card-header bg-navy text-white py-3 border-bottom border-gold">
                    <h5 class="mb-0 font-heading fw-bold"><i class="fa-solid fa-bullhorn text-gold me-2"></i> Municipal Directives</h5>
                </div>
                <div class="card-body bg-white p-4">
                    <h6 class="font-heading fw-bold text-navy border-bottom pb-2">Zoning Ordinance 2026-A</h6>
                    <p class="small text-muted font-body">
                        Zoning parameters for Sector 4 have been updated. Ensure all land title submissions follow the revised residential density framework.
                    </p>
                    <a href="#" class="btn btn-navy btn-sm font-heading fw-semibold mt-2">Download Ordinance File <i class="fa-solid fa-file-pdf ms-1 text-gold"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    try {
        var map = L.map('muniMap').setView([2.0408, 45.3426], 13);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19
        }).addTo(map);

        // Mock Zoning Polygon
        var polygon = L.polygon([
            [2.049, 45.33],
            [2.055, 45.35],
            [2.03, 45.36],
            [2.025, 45.33]
        ], {
            color: '#0b2240',
            fillColor: '#f1b814',
            fillOpacity: 0.3
        }).addTo(map);
        polygon.bindPopup("<b>Zone A-1 Residential Sector</b>");
    } catch(err) {
        console.error(err);
    }
});
</script>

<?php
require_once __DIR__ . '/../layouts/footer.php';
?>
