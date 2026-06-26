<?php
// Public Works Administrator Dashboard View
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid px-4 my-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-light">
        <div>
            <h2 class="font-heading fw-bold text-navy mb-1">
                <i class="fa-solid fa-road text-gold me-2"></i> Public Works Dashboard
            </h2>
            <p class="text-muted font-body mb-0">Infrastructure Projects, Right-of-Way Registry, and Utility Mapping</p>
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
                        <h6 class="text-muted uppercase tracking-wider font-heading small mb-1">Infrastructure Projects</h6>
                        <h3 class="fw-bold text-navy mb-0">42</h3>
                    </div>
                    <div class="stat-icon-gov bg-navy bg-opacity-10 text-navy rounded-circle p-3">
                        <i class="fa-solid fa-helmet-safety fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card-gov border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-muted uppercase tracking-wider font-heading small mb-1">Construction Permits</h6>
                        <h3 class="fw-bold text-navy mb-0">89</h3>
                    </div>
                    <div class="stat-icon-gov bg-warning bg-opacity-10 text-warning rounded-circle p-3">
                        <i class="fa-solid fa-building-flag fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card-gov border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-muted uppercase tracking-wider font-heading small mb-1">Utility Right-of-Way</h6>
                        <h3 class="fw-bold text-navy mb-0">915 km</h3>
                    </div>
                    <div class="stat-icon-gov bg-success bg-opacity-10 text-success rounded-circle p-3">
                        <i class="fa-solid fa-lines-leaning fa-2x"></i>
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
                    <h5 class="mb-0 font-heading fw-bold"><i class="fa-solid fa-map-location-dot text-gold me-2"></i> Right-of-Way GIS Map</h5>
                </div>
                <div class="card-body bg-white p-3">
                    <div id="worksMap" class="rounded border" style="height: 350px; z-index:1;"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-gov border-0 shadow-sm h-100">
                <div class="card-header bg-navy text-white py-3 border-bottom border-gold">
                    <h5 class="mb-0 font-heading fw-bold"><i class="fa-solid fa-triangle-exclamation text-gold me-2"></i> Active Utility Alerts</h5>
                </div>
                <div class="card-body bg-white p-4">
                    <h6 class="font-heading fw-bold text-danger border-bottom pb-2">Water Main Overlay Dispute</h6>
                    <p class="small text-muted font-body">
                        Zoning overlay conflict identified in Mogadishu Sector 3. Construction on Route 4 halted pending Court land boundary validation.
                    </p>
                    <a href="#" class="btn btn-navy btn-sm font-heading fw-semibold mt-2">View Conflict Details <i class="fa-solid fa-arrow-right-long ms-1 text-gold"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    try {
        var map = L.map('worksMap').setView([2.0408, 45.3426], 13);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19
        }).addTo(map);

        // Mock road pipeline
        var latlngs = [
            [2.03, 45.33],
            [2.04, 45.34],
            [2.05, 45.35]
        ];
        var polyline = L.polyline(latlngs, {color: '#d4af37', weight: 5}).addTo(map);
        polyline.bindPopup("<b>Proposed Sewer Line Phase 2</b>");
    } catch(err) {
        console.error(err);
    }
});
</script>

<?php
require_once __DIR__ . '/../layouts/footer.php';
?>
