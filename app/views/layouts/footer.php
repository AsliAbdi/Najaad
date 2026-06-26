<?php
// Layout Footer Component
?>
    </main>

    <!-- Government Footer -->
    <footer class="footer-gov mt-auto py-5 bg-navy text-white border-top border-gold">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5 col-md-12">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fa-solid fa-map-location-dot text-gold fa-2x me-2"></i>
                        <div>
                            <h5 class="mb-0 text-white font-heading fw-bold">INLAPMS</h5>
                            <span class="text-gold fs-xs" style="letter-spacing: 0.5px;">LAND ADMINISTRATION & PROPERTY SYSTEM</span>
                        </div>
                    </div>
                    <p class="text-muted-gov small font-body">
                        The Integrated National Land Administration and Property Management System (INLAPMS) is the central authority database for secure property registry, land titling, municipality coordination, and public works planning.
                    </p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="text-gold font-heading fw-bold mb-3">SYSTEM PORTALS</h6>
                    <ul class="list-unstyled footer-links font-body small">
                        <li class="mb-2"><a href="<?php echo APP_URL; ?>/login" class="text-muted-gov text-decoration-none hover-gold"><i class="fa-solid fa-chevron-right me-1 fs-xs text-gold"></i> Sign In</a></li>
                        <li class="mb-2"><a href="<?php echo APP_URL; ?>/register" class="text-muted-gov text-decoration-none hover-gold"><i class="fa-solid fa-chevron-right me-1 fs-xs text-gold"></i> Register Account</a></li>
                        <li class="mb-2"><a href="#" class="text-muted-gov text-decoration-none hover-gold"><i class="fa-solid fa-chevron-right me-1 fs-xs text-gold"></i> Public Registry Lookups</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h6 class="text-gold font-heading fw-bold mb-3">SECURITY & AUDIT</h6>
                    <div class="p-3 bg-navy-light rounded-3 border border-secondary border-opacity-25 small font-body">
                        <div class="d-flex align-items-start gap-2">
                            <i class="fa-solid fa-shield-halved text-gold mt-1"></i>
                            <div>
                                <span class="d-block fw-semibold text-white">Government-Grade Protection</span>
                                <span class="text-muted-gov d-block mt-1 fs-xs">
                                    All activities on this portal are fully audited, cryptographic, and monitored under cybersecurity policy protocols.
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr class="my-4 border-secondary border-opacity-50">
            
            <div class="row align-items-center font-heading small">
                <div class="col-md-6 text-center text-md-start mb-2 mb-md-0 text-muted-gov">
                    &copy; <?php echo date('Y'); ?> Republic of Somalia. Ministry of Public Works, Reconstruction & Housing.
                </div>
                <div class="col-md-6 text-center text-md-end text-muted-gov">
                    <span class="me-3">Version 1.0.0 (Phase 1 Approved)</span>
                    <a href="#" class="text-muted-gov text-decoration-none hover-gold">Privacy Policy</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart.js (Required for dashboard statistics) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Leaflet.js Map (Required for land location plotting) -->
    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Custom Main JavaScript -->
    <script src="<?php echo APP_URL; ?>/public/assets/js/main.js"></script>
</body>
</html>
