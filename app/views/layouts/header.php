<?php
// Layout Header Component
use App\Core\Session;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title ?? 'INLAPMS Portal'); ?></title>
    
    <!-- Modern Typography: Outfit & Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Leaflet JS Map (Pre-included for maps) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" />
    
    <!-- Custom Style Sheet -->
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/public/assets/css/main.css">
</head>
<body>

    <!-- Upper Gold Bar -->
    <div class="top-bar-gov bg-gold py-1">
        <div class="container d-flex justify-content-between align-items-center">
            <span class="small text-dark font-heading fw-semibold">
                <i class="fa-solid fa-building-columns me-1 text-primary"></i> 
                Republic of Somaliland • Land Registry Portal
            </span>
            <span class="small text-dark d-none d-md-inline font-heading">
                Official Government Portal
            </span>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-navy shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo APP_URL; ?>/dashboard">
                <!-- Golden crest or logo emblem -->
                <div class="brand-crest me-2 d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-map-location-dot text-gold fa-lg"></i>
                </div>
                <div>
                    <span class="brand-title font-heading fw-bold text-white mb-0 d-block">INLAPMS</span>
                    <span class="brand-subtitle text-gold font-body d-block" style="font-size: 10px; letter-spacing: 0.5px;">LAND ADMINISTRATION PORTAL</span>
                </div>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#inlapmsNav" aria-controls="inlapmsNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="inlapmsNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <?php if (Session::has('user_id')): ?>
                        <li class="nav-item">
                            <a class="nav-link active" href="<?php echo APP_URL; ?>/dashboard">
                                <i class="fa-solid fa-gauge-high me-1"></i> Dashboard
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
                
                <div class="d-flex align-items-center">
                    <?php if (Session::has('user_id')): ?>
                        <div class="dropdown">
                            <button class="btn btn-outline-gold dropdown-toggle d-flex align-items-center gap-2" type="button" id="userMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-user-shield text-gold"></i>
                                <span><?php echo e(Session::get('full_name')); ?></span>
                                <span class="badge bg-gold text-dark fs-xs py-1 px-2"><?php echo e(Session::get('role_display')); ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2 mt-2" aria-labelledby="userMenuButton">
                                <li class="dropdown-header font-heading border-bottom pb-2 mb-1">
                                    <h6 class="mb-0 text-navy"><?php echo e(Session::get('username')); ?></h6>
                                    <small class="text-muted">Account ID: #<?php echo e(Session::get('user_id')); ?></small>
                                </li>
                                <li>
                                    <a class="dropdown-item text-danger d-flex align-items-center gap-2 mt-1" href="<?php echo APP_URL; ?>/logout">
                                        <i class="fa-solid fa-sign-out-alt"></i> Logout
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo APP_URL; ?>/login" class="btn btn-link text-white text-decoration-none me-3 font-heading fw-medium">
                            <i class="fa-solid fa-right-to-bracket me-1 text-gold"></i> Sign In
                        </a>
                        <a href="<?php echo APP_URL; ?>/register" class="btn btn-gold font-heading fw-semibold">
                            Request Access <i class="fa-solid fa-user-plus ms-1"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Main content wrapping container -->
    <main class="py-4">
