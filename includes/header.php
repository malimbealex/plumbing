<?php
require_once 'db.php';
require_once 'functions.php';

$settings = getSettings();
$services = getServices();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | ' . $settings['company_name'] : $settings['company_name']; ?></title>
    <meta name="description" content="<?php echo isset($meta_description) ? $meta_description : 'Professional plumbing services in Uganda. 24/7 emergency plumbing, leak repair, water heater installation.'; ?>">
    
    <!-- SEO Meta Tags -->
    <meta name="keywords" content="plumbing Uganda, emergency plumber Kampala, water heater installation, leak repair, drain cleaning">
    <meta name="author" content="<?php echo $settings['company_name']; ?>">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="<?php echo $settings['company_name']; ?>">
    <meta property="og:description" content="Professional plumbing services in Uganda">
    <meta property="og:image" content="<?php echo SITE_URL; ?>/images/og-image.jpg">
    <meta property="og:url" content="<?php echo SITE_URL; ?>">
    <meta property="og:type" content="website">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/style.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/custom.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo SITE_URL; ?>/images/favicon.ico">
    
    <!-- Google Analytics -->
    <!-- Replace with your Google Analytics ID -->
    <!-- <script async src="https://www.googletagmanager.com/gtag/js?id=UA-XXXXXXXXX-X"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'UA-XXXXXXXXX-X');
    </script> -->
</head>
<body>
    <!-- WhatsApp Floating Button -->
    <div class="whatsapp-float">
        <a href="https://wa.me/<?php echo $settings['whatsapp_number']; ?>?text=<?php echo urlencode($settings['whatsapp_message']); ?>" 
           target="_blank" 
           class="whatsapp-link"
           data-bs-toggle="tooltip" 
           data-bs-placement="left" 
           title="Chat on WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>
    
    <!-- Emergency Call Bar -->
    <div class="emergency-bar bg-danger text-white py-2">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>24/7 EMERGENCY SERVICE:</strong> Available for urgent plumbing issues
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="tel:<?php echo $settings['phone_number']; ?>" class="text-white text-decoration-none">
                        <i class="fas fa-phone me-2"></i>
                        <strong><?php echo formatPhoneNumber($settings['phone_number']); ?></strong>
                    </a>
                    <span class="mx-3">|</span>
                    <a href="emergency.php" class="text-white text-decoration-none">
                        <i class="fas fa-clock me-1"></i> Emergency Form
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <div class="d-flex align-items-center">
                    <div class="logo-icon bg-primary text-white rounded-circle p-2 me-2">
                        <i class="fas fa-wrench fa-lg"></i>
                    </div>
                    <div>
                        <h1 class="h4 mb-0 fw-bold text-primary"><?php echo $settings['company_name']; ?></h1>
                        <small class="text-danger fw-bold">24/7 Emergency Service</small>
                    </div>
                </div>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">
                            <i class="fas fa-home me-1"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>" href="about.php">
                            <i class="fas fa-info-circle me-1"></i> About
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-tools me-1"></i> Services
                        </a>
                        <ul class="dropdown-menu">
                            <?php if (!empty($services)): ?>
                                <?php foreach ($services as $service): ?>
                                    <li>
                                        <a class="dropdown-item" href="service-details.php?slug=<?php echo $service['slug']; ?>">
                                            <i class="<?php echo $service['icon']; ?> me-2"></i>
                                            <?php echo $service['title']; ?>
                                            <?php if($service['is_emergency']): ?>
                                                <span class="badge bg-danger ms-2">Emergency</span>
                                            <?php endif; ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                                <li><hr class="dropdown-divider"></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item" href="services.php"><i class="fas fa-list me-2"></i> All Services</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'gallery.php' ? 'active' : ''; ?>" href="gallery.php">
                            <i class="fas fa-images me-1"></i> Gallery
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'testimonials.php' ? 'active' : ''; ?>" href="testimonials.php">
                            <i class="fas fa-star me-1"></i> Testimonials
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'area-coverage.php' ? 'active' : ''; ?>" href="area-coverage.php">
                            <i class="fas fa-map-marker-alt me-1"></i> Service Area
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>" href="contact.php">
                            <i class="fas fa-phone me-1"></i> Contact
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a href="tel:<?php echo $settings['phone_number']; ?>" class="btn btn-danger btn-call">
                            <i class="fas fa-phone-alt me-2"></i>
                            Call Now
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a href="emergency.php" class="btn btn-warning btn-emergency">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Emergency
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>