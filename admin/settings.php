<?php
require_once '../includes/auth.php';
requireAdminAccess();

$db = new Database();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    
    // General Settings
    if (isset($_POST['save_general'])) {
        $settings_to_update = [
            'company_name' => sanitize($_POST['company_name'] ?? ''),
            'currency' => sanitize($_POST['currency'] ?? 'UGX'),
            'working_hours' => sanitize($_POST['working_hours'] ?? ''),
            'about_us' => sanitize($_POST['about_us'] ?? ''),
            'service_area_radius' => intval($_POST['service_area_radius'] ?? 50)
        ];
        
        foreach ($settings_to_update as $key => $value) {
            $db->update('settings', 
                ['setting_value' => $value], 
                'setting_key = ?', 
                [$key]
            );
        }
        
        $_SESSION['success'] = 'General settings updated successfully!';
        
    } elseif (isset($_POST['save_contact'])) {
        // Contact Settings
        $settings_to_update = [
            'phone_number' => sanitize($_POST['phone_number'] ?? ''),
            'whatsapp_number' => sanitize($_POST['whatsapp_number'] ?? ''),
            'email' => sanitize($_POST['email'] ?? ''),
            'address' => sanitize($_POST['address'] ?? ''),
            'emergency_contact_title' => sanitize($_POST['emergency_contact_title'] ?? ''),
            'whatsapp_message' => sanitize($_POST['whatsapp_message'] ?? '')
        ];
        
        foreach ($settings_to_update as $key => $value) {
            $db->update('settings', 
                ['setting_value' => $value], 
                'setting_key = ?', 
                [$key]
            );
        }
        
        $_SESSION['success'] = 'Contact settings updated successfully!';
        
    } elseif (isset($_POST['save_social'])) {
        // Social Media Settings
        $settings_to_update = [
            'facebook_url' => sanitize($_POST['facebook_url'] ?? ''),
            'instagram_url' => sanitize($_POST['instagram_url'] ?? ''),
            'twitter_url' => sanitize($_POST['twitter_url'] ?? '')
        ];
        
        foreach ($settings_to_update as $key => $value) {
            $db->update('settings', 
                ['setting_value' => $value], 
                'setting_key = ?', 
                [$key]
            );
        }
        
        $_SESSION['success'] = 'Social media settings updated successfully!';
        
    } elseif (isset($_POST['save_api'])) {
        // API Settings
        $settings_to_update = [
            'google_maps_api' => sanitize($_POST['google_maps_api'] ?? ''),
            'whatsapp_api_key' => sanitize($_POST['whatsapp_api_key'] ?? ''),
            'sms_api_key' => sanitize($_POST['sms_api_key'] ?? '')
        ];
        
        foreach ($settings_to_update as $key => $value) {
            $db->update('settings', 
                ['setting_value' => $value], 
                'setting_key = ?', 
                [$key]
            );
        }
        
        $_SESSION['success'] = 'API settings updated successfully!';
    }
    
    header('Location: settings.php');
    exit;
}

// Get all settings
$settings_result = $db->fetchAll("SELECT setting_key, setting_value FROM settings");
$settings = [];
foreach ($settings_result as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$page_title = "Settings";
include 'admin-header.php';
?>

    <div class="header-bar">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Settings</h4>
                <p class="text-muted mb-0">Configure website and system settings</p>
            </div>
        </div>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <!-- Settings Tabs -->
    <div class="table-container">
        <ul class="nav nav-tabs" id="settingsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button">
                    <i class="fas fa-cog me-2"></i> General
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button">
                    <i class="fas fa-phone me-2"></i> Contact
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="social-tab" data-bs-toggle="tab" data-bs-target="#social" type="button">
                    <i class="fas fa-share-alt me-2"></i> Social Media
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="api-tab" data-bs-toggle="tab" data-bs-target="#api" type="button">
                    <i class="fas fa-code me-2"></i> API Keys
                </button>
            </li>
        </ul>
        
        <div class="tab-content p-4" id="settingsTabsContent">
            <!-- General Settings Tab -->
            <div class="tab-pane fade show active" id="general" role="tabpanel">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Company Name *</label>
                            <input type="text" class="form-control" name="company_name" 
                                   value="<?php echo $settings['company_name'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Currency</label>
                            <select class="form-select" name="currency">
                                <option value="UGX" <?php echo ($settings['currency'] ?? 'UGX') == 'UGX' ? 'selected' : ''; ?>>UGX - Ugandan Shilling</option>
                                <option value="USD" <?php echo ($settings['currency'] ?? '') == 'USD' ? 'selected' : ''; ?>>USD - US Dollar</option>
                                <option value="KES" <?php echo ($settings['currency'] ?? '') == 'KES' ? 'selected' : ''; ?>>KES - Kenyan Shilling</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Working Hours Display</label>
                            <input type="text" class="form-control" name="working_hours" 
                                   value="<?php echo $settings['working_hours'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Service Area Radius (km)</label>
                            <input type="number" class="form-control" name="service_area_radius" 
                                   value="<?php echo $settings['service_area_radius'] ?? 50; ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">About Us Content</label>
                            <textarea class="form-control" name="about_us" rows="6"><?php echo $settings['about_us'] ?? ''; ?></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" name="save_general" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i> Save General Settings
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Contact Settings Tab -->
            <div class="tab-pane fade" id="contact" role="tabpanel">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" class="form-control" name="phone_number" 
                                   value="<?php echo $settings['phone_number'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">WhatsApp Number *</label>
                            <input type="tel" class="form-control" name="whatsapp_number" 
                                   value="<?php echo $settings['whatsapp_number'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address *</label>
                            <input type="email" class="form-control" name="email" 
                                   value="<?php echo $settings['email'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Emergency Contact Title</label>
                            <input type="text" class="form-control" name="emergency_contact_title" 
                                   value="<?php echo $settings['emergency_contact_title'] ?? ''; ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Business Address</label>
                            <input type="text" class="form-control" name="address" 
                                   value="<?php echo $settings['address'] ?? ''; ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Default WhatsApp Message</label>
                            <textarea class="form-control" name="whatsapp_message" rows="3"><?php echo $settings['whatsapp_message'] ?? ''; ?></textarea>
                            <small class="text-muted">This message is sent when users click the WhatsApp button</small>
                        </div>
                        <div class="col-12">
                            <button type="submit" name="save_contact" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i> Save Contact Settings
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Social Media Tab -->
            <div class="tab-pane fade" id="social" role="tabpanel">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Facebook URL</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fab fa-facebook text-primary"></i>
                                </span>
                                <input type="url" class="form-control" name="facebook_url" 
                                       value="<?php echo $settings['facebook_url'] ?? ''; ?>"
                                       placeholder="https://facebook.com/yourpage">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Instagram URL</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fab fa-instagram text-danger"></i>
                                </span>
                                <input type="url" class="form-control" name="instagram_url" 
                                       value="<?php echo $settings['instagram_url'] ?? ''; ?>"
                                       placeholder="https://instagram.com/yourpage">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Twitter/X URL</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fab fa-twitter text-info"></i>
                                </span>
                                <input type="url" class="form-control" name="twitter_url" 
                                       value="<?php echo $settings['twitter_url'] ?? ''; ?>"
                                       placeholder="https://twitter.com/yourpage">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle me-2"></i> Social Media Tips</h6>
                                <ul class="mb-0">
                                    <li>Use full URLs including https://</li>
                                    <li>Leave fields empty to hide social icons</li>
                                    <li>Test links after saving</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" name="save_social" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i> Save Social Media Settings
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- API Keys Tab -->
            <div class="tab-pane fade" id="api" role="tabpanel">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Google Maps API Key</label>
                            <input type="password" class="form-control" name="google_maps_api" 
                                   value="<?php echo $settings['google_maps_api'] ?? ''; ?>">
                            <small class="text-muted">
                                Required for interactive maps. 
                                <a href="https://developers.google.com/maps/documentation/javascript/get-api-key" target="_blank">
                                    Get API Key
                                </a>
                            </small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">WhatsApp Business API Key</label>
                            <input type="password" class="form-control" name="whatsapp_api_key" 
                                   value="<?php echo $settings['whatsapp_api_key'] ?? ''; ?>">
                            <small class="text-muted">
                                For automated WhatsApp messages via WhatsApp Business API
                            </small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">SMS API Key (Africa's Talking)</label>
                            <input type="password" class="form-control" name="sms_api_key" 
                                   value="<?php echo $settings['sms_api_key'] ?? ''; ?>">
                            <small class="text-muted">
                                For SMS notifications via Africa's Talking
                            </small>
                        </div>
                        <div class="col-12">
                            <div class="alert alert-warning">
                                <h6><i class="fas fa-exclamation-triangle me-2"></i> Security Notice</h6>
                                <ul class="mb-0">
                                    <li>API keys are stored securely in the database</li>
                                    <li>Never share your API keys</li>
                                    <li>Rotate keys periodically for security</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="showApiKeys">
                                <label class="form-check-label" for="showApiKeys">
                                    Show API Keys
                                </label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" name="save_api" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i> Save API Settings
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- System Information -->
    <div class="table-container mt-4">
        <h5 class="fw-bold mb-3">System Information</h5>
        <div class="row">
            <div class="col-md-6">
                <table class="table table-sm table-admin">
                    <tbody>
                        <tr>
                            <th>PHP Version</th>
                            <td><?php echo phpversion(); ?></td>
                        </tr>
                        <tr>
                            <th>Database Version</th>
                            <td><?php 
                            $db_version = $db->fetch("SELECT VERSION() as version");
                            echo $db_version['version'] ?? 'Unknown';
                            ?></td>
                        </tr>
                        <tr>
                            <th>Server Software</th>
                            <td><?php echo $_SERVER['SERVER_SOFTWARE']; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-admin">
                    <tbody>
                        <tr>
                            <th>Website URL</th>
                            <td><?php echo SITE_URL; ?></td>
                        </tr>
                        <tr>
                            <th>Upload Directory</th>
                            <td><?php echo is_writable(UPLOAD_PATH) ? 
                                '<span class="badge bg-success">Writable</span>' : 
                                '<span class="badge bg-danger">Not Writable</span>'; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Last Database Backup</th>
                            <td><?php 
                            $backup_file = dirname(__DIR__) . '/backup/latest.sql';
                            if (file_exists($backup_file)) {
                                echo date('Y-m-d H:i', filemtime($backup_file));
                            } else {
                                echo 'No backup found';
                            }
                            ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="mt-4">
            <h6 class="fw-bold mb-3">Quick Actions</h6>
            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-outline-primary" onclick="clearCache()">
                    <i class="fas fa-broom me-2"></i> Clear Cache
                </button>
                <button class="btn btn-outline-warning" onclick="runDatabaseBackup()">
                    <i class="fas fa-database me-2"></i> Backup Database
                </button>
                <button class="btn btn-outline-danger" onclick="checkSystemHealth()">
                    <i class="fas fa-heartbeat me-2"></i> System Health Check
                </button>
            </div>
        </div>
    </div>

<?php 
include 'admin-sidebar.php';
include 'admin-footer.php'; 
?>

<script>
    // Show/hide API keys
    document.getElementById('showApiKeys').addEventListener('change', function() {
        const apiInputs = document.querySelectorAll('input[type="password"]');
        apiInputs.forEach(input => {
            input.type = this.checked ? 'text' : 'password';
        });
    });
    
    // Clear cache function
    function clearCache() {
        if (confirm('Are you sure you want to clear the cache?')) {
            fetch('../php/clear-cache.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Cache cleared successfully!');
                    } else {
                        alert('Error clearing cache: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error: ' + error);
                });
        }
    }
    
    // Database backup
    function runDatabaseBackup() {
        if (confirm('Create a database backup?')) {
            const btn = event.target;
            const originalText = btn.innerHTML;
            
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Backing up...';
            btn.disabled = true;
            
            fetch('../php/backup-database.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Backup created successfully!\nFile: ' + data.filename);
                    } else {
                        alert('Backup failed: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error: ' + error);
                })
                .finally(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                });
        }
    }
    
    // System health check
    function checkSystemHealth() {
        const btn = event.target;
        const originalText = btn.innerHTML;
        
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Checking...';
        btn.disabled = true;
        
        fetch('../php/system-health.php')
            .then(response => response.json())
            .then(data => {
                let message = 'System Health Check Results:\n\n';
                
                if (data.database) {
                    message += '✅ Database: Connected\n';
                } else {
                    message += '❌ Database: Connection Failed\n';
                }
                
                if (data.uploads_writable) {
                    message += '✅ Uploads Directory: Writable\n';
                } else {
                    message += '❌ Uploads Directory: Not Writable\n';
                }
                
                if (data.php_version_ok) {
                    message += '✅ PHP Version: OK (' + data.php_version + ')\n';
                } else {
                    message += '❌ PHP Version: Too Old (' + data.php_version + ')\n';
                }
                
                if (data.disk_space) {
                    message += '✅ Disk Space: ' + data.disk_space_free + ' free\n';
                }
                
                alert(message);
            })
            .catch(error => {
                alert('Error checking system health: ' + error);
            })
            .finally(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
    }
</script>