<?php
session_start();
require_once '../includes/auth.php';

// Require login to access this page
requireLogin();

// Set page title
$pageTitle = "Dashboard";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-wrench"></i> ProFlow Admin
            </a>
            <div class="navbar-nav ms-auto">
    <span class="navbar-text me-3">
        Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>
    </span>
    <a class="nav-link" href="logout.php">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-3">
                <!-- Sidebar -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Navigation</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="dashboard.php" class="list-group-item list-group-item-action active">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                        <?php if (hasPermission('all') || hasPermission('view_leads')): ?>
                        <a href="leads.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-users me-2"></i> Leads
                        </a>
                        <?php endif; ?>
                        <?php if (hasPermission('all') || hasPermission('view_services')): ?>
                        <a href="services.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-tools me-2"></i> Services
                        </a>
                        <?php endif; ?>
                        <?php if (hasPermission('all') || hasPermission('view_reports')): ?>
                        <a href="reports.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-chart-bar me-2"></i> Reports
                        </a>
                        <?php endif; ?>
                        <?php if ($_SESSION['admin_role'] === 'admin'): ?>
                        <a href="admins.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-user-cog me-2"></i> Administrators
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-9">
                <!-- Dashboard Content -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Dashboard</h4>
                    </div>
                    <div class="card-body">
                        <h5>Welcome to the Admin Panel</h5>
                        <p>You are logged in as: <strong><?php echo htmlspecialchars($_SESSION['admin_role']); ?></strong></p>
                        <p>Last login: <?php echo $_SESSION['last_login'] ? date('F j, Y, g:i a', strtotime($_SESSION['last_login'])) : 'First login'; ?></p>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            This is a protected area. Only authenticated users can access this page.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Font Awesome -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>