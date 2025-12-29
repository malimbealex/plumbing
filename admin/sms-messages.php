<?php
require_once '../includes/auth.php';
requireAdminAccess();

$db = new Database();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['send_sms'])) {
        $phone = sanitize($_POST['phone'] ?? '');
        $message = sanitize($_POST['message'] ?? '');
        
        if (empty($phone) || empty($message)) {
            $_SESSION['error'] = 'Phone and message are required';
        } else {
            // Save SMS to database
            $data = [
                'phone_number' => $phone,
                'message' => $message,
                'status' => 'pending',
                'provider' => 'africas_talking',
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $db->insert('sms_messages', $data);
            
            logActivity('queue_sms', "Queued SMS to: $phone");
            
            $_SESSION['success'] = 'SMS queued for sending!';
        }
        
    } elseif (isset($_POST['process_sms'])) {
        // Process pending SMS messages
        processSMSQueue();
        
        $_SESSION['success'] = 'SMS queue processed!';
        
    } elseif (isset($_POST['resend_sms'])) {
        $id = intval($_POST['id']);
        
        $db->update('sms_messages', 
            ['status' => 'pending'], 
            'id = ?', 
            [$id]
        );
        
        logActivity('resend_sms', "Resent SMS ID: $id");
        
        $_SESSION['success'] = 'SMS queued for resending!';
    }
    
    header('Location: sms-messages.php');
    exit;
}

// Get filter
$status_filter = $_GET['status'] ?? 'all';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

// Build query
$query = "SELECT * FROM sms_messages";
$conditions = [];
$params = [];

if ($status_filter !== 'all') {
    $conditions[] = "status = ?";
    $params[] = $status_filter;
}

if (!empty($date_from)) {
    $conditions[] = "DATE(created_at) >= ?";
    $params[] = $date_from;
}

if (!empty($date_to)) {
    $conditions[] = "DATE(created_at) <= ?";
    $params[] = $date_to;
}

if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$query .= " ORDER BY created_at DESC";

// Get messages
$messages = $db->fetchAll($query, $params);

// Get status counts
$status_counts = $db->fetchAll("
    SELECT status, COUNT(*) as count 
    FROM sms_messages 
    GROUP BY status
");

// Get pending messages count
$pending_count = $db->fetch("SELECT COUNT(*) as count FROM sms_messages WHERE status = 'pending'")['count'];

$page_title = "SMS Messages";
include 'admin-header.php';
?>

    <div class="header-bar">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">SMS Messages</h4>
                <p class="text-muted mb-0">Send and manage SMS messages</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#sendSMSModal">
                    <i class="fas fa-sms me-2"></i> Send SMS
                </button>
                <?php if($pending_count > 0): ?>
                <form method="POST" class="d-inline">
                    <button type="submit" name="process_sms" class="btn btn-success">
                        <i class="fas fa-play me-2"></i> Process Queue (<?php echo $pending_count; ?>)
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <!-- SMS Configuration Alert -->
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>SMS Integration Required:</strong> Configure Africa's Talking API in settings to enable SMS sending.
    </div>
    
    <!-- Filters -->
    <div class="table-container mb-3">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    <option value="all" <?php echo $status_filter == 'all' ? 'selected' : ''; ?>>All Status</option>
                    <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="sent" <?php echo $status_filter == 'sent' ? 'selected' : ''; ?>>Sent</option>
                    <option value="failed" <?php echo $status_filter == 'failed' ? 'selected' : ''; ?>>Failed</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">From Date</label>
                <input type="date" class="form-control" name="date_from" value="<?php echo $date_from; ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">To Date</label>
                <input type="date" class="form-control" name="date_to" value="<?php echo $date_to; ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <div class="d-flex gap-2 w-100">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="fas fa-filter me-2"></i> Filter
                    </button>
                    <a href="sms-messages.php" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Status Summary -->
    <div class="row mb-4">
        <?php foreach ($status_counts as $count): ?>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-number">
                    <?php echo $count['count']; ?>
                </div>
                <div class="stat-label">
                    <?php echo ucfirst($count['status']); ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Messages Table -->
    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-hover table-admin" id="smsTable">
                <thead>
                    <tr>
                        <th>Phone Number</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Provider</th>
                        <th>Cost</th>
                        <th>Created</th>
                        <th>Sent</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $message): ?>
                    <tr>
                        <td>
                            <a href="tel:<?php echo $message['phone_number']; ?>" class="text-decoration-none">
                                <?php echo formatPhoneNumber($message['phone_number']); ?>
                            </a>
                        </td>
                        <td>
                            <div class="message-preview">
                                <?php echo substr($message['message'], 0, 50); ?>...
                            </div>
                        </td>
                        <td>
                            <?php 
                            $statusClass = [
                                'pending' => 'warning',
                                'sent' => 'success',
                                'failed' => 'danger'
                            ];
                            ?>
                            <span class="badge bg-<?php echo $statusClass[$message['status']] ?? 'secondary'; ?>">
                                <?php echo ucfirst($message['status']); ?>
                            </span>
                        </td>
                        <td>
                            <?php echo $message['provider'] ?: 'N/A'; ?>
                        </td>
                        <td>
                            <?php echo $message['cost'] ? number_format($message['cost'], 2) . ' UGX' : 'N/A'; ?>
                        </td>
                        <td>
                            <?php echo date('M d, H:i', strtotime($message['created_at'])); ?>
                        </td>
                        <td>
                            <?php echo $message['sent_at'] ? date('M d, H:i', strtotime($message['sent_at'])) : 'N/A'; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-primary" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#viewSMSModal"
                                        onclick="viewSMS(<?php echo htmlspecialchars(json_encode($message)); ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <?php if($message['status'] == 'failed'): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="id" value="<?php echo $message['id']; ?>">
                                    <button type="submit" name="resend_sms" class="btn btn-outline-warning">
                                        <i class="fas fa-redo"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($messages)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-sms fa-2x text-muted mb-3"></i>
                            <h5 class="text-muted">No SMS messages found</h5>
                            <p class="text-muted">Try adjusting your filters</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Send SMS Modal -->
    <div class="modal fade" id="sendSMSModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Send SMS Message</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" name="phone" 
                                       placeholder="256XXXXXXXXX" required>
                                <small class="text-muted">Format: 256XXXXXXXXX (Uganda)</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Character Count</label>
                                <div class="alert alert-info">
                                    <span id="charCount">0</span> characters
                                    <br>
                                    <small>1 SMS = 160 characters</small>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Message *</label>
                                <textarea class="form-control" name="message" 
                                          rows="6" 
                                          required
                                          oninput="updateCharCount(this)"></textarea>
                                <small class="text-muted">
                                    SMS messages are limited to 160 characters per message.
                                    Longer messages will be split into multiple SMS.
                                </small>
                            </div>
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-info-circle me-2"></i> SMS Templates</h6>
                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="loadSMSTemplate('appointment')">
                                            Appointment Confirmation
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="loadSMSTemplate('reminder')">
                                            24hr Reminder
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="loadSMSTemplate('followup')">
                                            Service Follow-up
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="send_sms" class="btn btn-primary">Send SMS</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- View SMS Modal -->
    <div class="modal fade" id="viewSMSModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">SMS Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="smsDetails"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

<?php 
include 'admin-sidebar.php';
include 'admin-footer.php'; 
?>

<script>
    // Update character count
    function updateCharCount(textarea) {
        const count = textarea.value.length;
        const messages = Math.ceil(count / 160);
        document.getElementById('charCount').textContent = `${count} (${messages} SMS)`;
    }
    
    // View SMS details
    function viewSMS(message) {
        let detailsHtml = `
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label text-muted">Phone Number</label>
                        <p class="fw-bold">${message.phone_number}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label text-muted">Status</label>
                        <p><span class="badge bg-${getSMSStatusColor(message.status)}">${capitalizeFirst(message.status)}</span></p>
                    </div>
                </div>
                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label text-muted">Message</label>
                        <div class="alert alert-light border">
                            <pre class="mb-0" style="white-space: pre-wrap;">${message.message}</pre>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label text-muted">Provider</label>
                        <p>${message.provider || 'N/A'}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label text-muted">Cost</label>
                        <p>${message.cost ? message.cost + ' UGX' : 'N/A'}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label text-muted">Created</label>
                        <p>${formatDateTime(message.created_at)}</p>
                    </div>
                </div>
                ${message.sent_at ? `
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label text-muted">Sent At</label>
                        <p>${formatDateTime(message.sent_at)}</p>
                    </div>
                </div>
                ` : ''}
            </div>
        `;
        
        document.getElementById('smsDetails').innerHTML = detailsHtml;
    }
    
    // Load SMS template
    function loadSMSTemplate(type) {
        const templates = {
            'appointment': `Hi [Name], your plumbing appointment is confirmed for [Date] at [Time]. Our technician [Tech Name] will arrive. Please ensure someone is available. Call ${<?php echo WHATSAPP_NUMBER; ?>} for changes. - ProFlow Plumbing`,
            
            'reminder': `Reminder: Your plumbing service is scheduled for tomorrow [Date] between [Time]. Please ensure access to the property. Call us if you need to reschedule. - ProFlow Plumbing`,
            
            'followup': `Hi [Name], hope our plumbing service met your expectations. Please rate us: [Link]. For any concerns, call ${<?php echo WHATSAPP_NUMBER; ?>}. Thank you for choosing ProFlow Plumbing!`
        };
        
        document.querySelector('textarea[name="message"]').value = templates[type] || '';
        updateCharCount(document.querySelector('textarea[name="message"]'));
    }
    
    // Helper functions
    function getSMSStatusColor(status) {
        const colors = {
            'pending': 'warning',
            'sent': 'success',
            'failed': 'danger'
        };
        return colors[status] || 'secondary';
    }
    
    function capitalizeFirst(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }
    
    function formatDateTime(dateString) {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        return date.toLocaleString();
    }
    
    // Initialize DataTable
    $(document).ready(function() {
        $('#smsTable').DataTable({
            pageLength: 25,
            order: [[5, 'desc']],
            responsive: true
        });
    });
</script>