<?php
// Get dashboard stats
$db = new Database();
$today = date('Y-m-d');

$stats = [
    'new_leads' => $db->fetch("SELECT COUNT(*) as count FROM leads WHERE status = 'new' AND DATE(created_at) = ?", [$today])['count'],
    'pending_testimonials' => $db->fetch("SELECT COUNT(*) as count FROM testimonials WHERE is_approved = 0")['count'],
    'pending_messages' => $db->fetch("SELECT COUNT(*) as count FROM whatsapp_queue WHERE status = 'pending'")['count']
];
?>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="logo">
        <h3 class="mb-0"><i class="fas fa-wrench me-2"></i> Admin Panel</h3>
        <small><?php echo SITE_NAME; ?></small>
        <div class="mt-3">
            <div class="user-info text-center">
                <div class="user-avatar bg-white text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                     style="width: 60px; height: 60px; font-size: 24px;">
                    <?php echo strtoupper(substr($_SESSION['admin_name'], 0, 1)); ?>
                </div>
                <h6 class="mb-1"><?php echo $_SESSION['admin_name']; ?></h6>
                <small class="text-white-50"><?php echo ucfirst($_SESSION['admin_role']); ?></small>
            </div>
        </div>
    </div>
    
    <nav class="nav flex-column mt-3">
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-leads.php' ? 'active' : ''; ?>" href="manage-leads.php">
            <i class="fas fa-users"></i> Leads
            <?php if($stats['new_leads'] > 0): ?>
            <span class="badge bg-danger"><?php echo $stats['new_leads']; ?></span>
            <?php endif; ?>
        </a>
        
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-services.php' ? 'active' : ''; ?>" href="manage-services.php">
            <i class="fas fa-tools"></i> Services
        </a>
        
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-gallery.php' ? 'active' : ''; ?>" href="manage-gallery.php">
            <i class="fas fa-images"></i> Gallery
        </a>
        
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-testimonials.php' ? 'active' : ''; ?>" href="manage-testimonials.php">
            <i class="fas fa-star"></i> Testimonials
            <?php if($stats['pending_testimonials'] > 0): ?>
            <span class="badge bg-warning"><?php echo $stats['pending_testimonials']; ?></span>
            <?php endif; ?>
        </a>
        
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-areas.php' ? 'active' : ''; ?>" href="manage-areas.php">
            <i class="fas fa-map-marker-alt"></i> Service Areas
        </a>
        
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'whatsapp-messages.php' ? 'active' : ''; ?>" href="whatsapp-messages.php">
            <i class="fab fa-whatsapp"></i> WhatsApp Messages
            <?php if($stats['pending_messages'] > 0): ?>
            <span class="badge bg-success"><?php echo $stats['pending_messages']; ?></span>
            <?php endif; ?>
        </a>
        
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'sms-messages.php' ? 'active' : ''; ?>" href="sms-messages.php">
            <i class="fas fa-sms"></i> SMS Messages
        </a>
        
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>" href="reports.php">
            <i class="fas fa-chart-bar"></i> Reports
        </a>
        
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>" href="settings.php">
            <i class="fas fa-cog"></i> Settings
        </a>
        
        <?php if ($_SESSION['admin_role'] == 'admin'): ?>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>" href="users.php">
            <i class="fas fa-user-cog"></i> Users
        </a>
        <?php endif; ?>
        
        <div class="mt-4 px-3">
            <div class="card bg-dark text-white">
                <div class="card-body text-center py-3">
                    <h6 class="mb-2">Emergency Hotline</h6>
                    <a href="tel:<?php echo WHATSAPP_NUMBER; ?>" class="text-white text-decoration-none">
                        <h5 class="mb-0"><?php echo formatPhoneNumber(WHATSAPP_NUMBER); ?></h5>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="mt-3 px-3">
            <a href="../index.php" class="btn btn-outline-light w-100 mb-2" target="_blank">
                <i class="fas fa-external-link-alt me-2"></i> View Site
            </a>
            <a href="logout.php" class="btn btn-danger w-100">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
        </div>
        
        <div class="mt-3 px-3 text-center">
            <small class="text-white-50">
                <?php echo SITE_NAME; ?> &copy; <?php echo date('Y'); ?>
            </small>
        </div>
    </nav>
</div>

<!-- Main Content -->
<div class="main-content" id="mainContent">