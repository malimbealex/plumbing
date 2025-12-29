<?php
require_once '../includes/auth.php';
requireAdminAccess();

$db = new Database();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['send_message'])) {
        $phone = sanitize($_POST['phone'] ?? '');
        $message = sanitize($_POST['message'] ?? '');
        $message_type = sanitize($_POST['message_type'] ?? 'lead_notification');
        
        if (empty($phone) || empty($message)) {
            $_SESSION['error'] = 'Phone and message are required';
        } else {
            // Queue WhatsApp message
            $data = [
                'phone_number' => $phone,
                'message' => $message,
                'message_type' => $message_type,
                'status' => 'pending',
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $db->insert('whatsapp_queue', $data);
            
            logActivity('queue_whatsapp', "Queued WhatsApp message to: $phone");
            
            $_SESSION['success'] = 'WhatsApp message queued for sending!';
        }
        
    } elseif (isset($_POST['process_queue'])) {
        // Process pending messages
        require_once '../php/whatsapp-api.php';
        $whatsapp = new WhatsAppAPI();
        $whatsapp->processQueue();
        
        $_SESSION['success'] = 'WhatsApp queue processed!';
        
    } elseif (isset($_POST['resend_message'])) {
        $id = intval($_POST['id']);
        
        $db->update('whatsapp_queue', 
            ['status' => 'pending', 'attempts' => 0], 
            'id = ?', 
            [$id]
        );
        
        logActivity('resend_whatsapp', "Resent WhatsApp message ID: $id");
        
        $_SESSION['success'] = 'Message queued for resending!';
    }
    
    header('Location: whatsapp-messages.php');
    exit;
}

// Get filter
$status_filter = $_GET['status'] ?? 'all';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

// Build query
$query = "SELECT * FROM whatsapp_queue";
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
    FROM whatsapp_queue 
    GROUP BY status
");

// Get pending messages count
$pending_count = $db->fetch("SELECT COUNT(*) as count FROM whatsapp_queue WHERE status = 'pending'")['count'];

$page_title = "WhatsApp Messages";
include 'admin-header.php';
?>

    <div class="header-bar">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">WhatsApp Messages</h4>
                <p class="text-muted mb-0">Send and manage WhatsApp messages</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#sendMessageModal">
                    <i class="fab fa-whatsapp me-2"></i> Send Message
                </button>
                <?php if($pending_count > 0): ?>
                <form method="POST" class="d-inline">
                    <button type="submit" name="process_queue" class="btn btn-success">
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
    
    <!-- Filters -->
    <div class="table-container mb-3">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    <option value="all" <?php echo $status_filter == 'all' ? 'selected' : ''; ?>>All Status</option>
                    <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="sent" <?php echo $status_filter == 'sent' ? 'selected' : ''; ?>>Sent</option>
                    <option value="delivered" <?php echo $status_filter == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                    <option value="read" <?php echo $status_filter == 'read' ? 'selected' : ''; ?>>Read</option>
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
                    <a href="whatsapp-messages.php" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Status Summary -->
    <div class="row mb-4">
        <?php foreach ($status_counts as $count): ?>
        <div class="col-md-2 col-6">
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
            <table class="table table-hover table-admin" id="messagesTable">
                <thead>
                    <tr>
                        <th>Phone Number</th>
                        <th>Message</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Attempts</th>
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
                            <span class="badge bg-info">
                                <?php echo str_replace('_', ' ', $message['message_type']); ?>
                            </span>
                        </td>
                        <td>
                            <?php 
                            $statusClass = [
                                'pending' => 'warning',
                                'sent' => 'info',
                                'delivered' => 'primary',
                                'read' => 'success',
                                'failed' => 'danger'
                            ];
                            ?>
                            <span class="badge bg-<?php echo $statusClass[$message['status']] ?? 'secondary'; ?>">
                                <?php echo ucfirst($message['status']); ?>
                            </span>
                        </td>
                        <td>
                            <?php echo $message['attempts']; ?>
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
                                        data-bs-target="#viewMessageModal"
                                        onclick="viewMessage(<?php echo htmlspecialchars(json_encode($message)); ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <?php if($message['status'] == 'failed'): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="id" value="<?php echo $message['id']; ?>">
                                    <button type="submit" name="resend_message" class="btn btn-outline-warning">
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
                            <i class="fab fa-whatsapp fa-2x text-muted mb-3"></i>
                            <h5 class="text-muted">No WhatsApp messages found</h5>
                            <p class="text-muted">Try adjusting your filters</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Send Message Modal -->
    <div class="modal fade" id="sendMessageModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Send WhatsApp Message</h5>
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
                                <label class="form-label">Message Type</label>
                                <select class="form-select" name="message_type">
                                    <option value="lead_notification">Lead Notification</option>
                                    <option value="reminder">Appointment Reminder</option>
                                    <option value="followup">Follow-up</option>
                                    <option value="promotional">Promotional</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Message *</label>
                                <textarea class="form-control" name="message" rows="6" required></textarea>
                                <small class="text-muted">
                                    WhatsApp formatting: Use *bold*, _italic_, and ~strikethrough~. 
                                    For line breaks, press Enter.
                                </small>
                            </div>
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-info-circle me-2"></i> Message Templates</h6>
                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="loadTemplate('lead')">
                                            Lead Notification
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="loadTemplate('reminder')">
                                            Appointment Reminder
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="loadTemplate('followup')">
                                            Follow-up
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="send_message" class="btn btn-primary">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- View Message Modal -->
    <div class="modal fade" id="viewMessageModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Message Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="messageDetails"></div>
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
    // View message details
    function viewMessage(message) {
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
                        <label class="form-label text-muted">Message Type</label>
                        <p><span class="badge bg-info">${message.message_type.replace('_', ' ')}</span></p>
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
                        <label class="form-label text-muted">Status</label>
                        <p><span class="badge bg-${getStatusColor(message.status)}">${capitalizeFirst(message.status)}</span></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label text-muted">Attempts</label>
                        <p>${message.attempts}</p>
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
                ${message.response_data ? `
                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label text-muted">Response Data</label>
                        <div class="alert alert-secondary">
                            <pre class="mb-0 small">${JSON.stringify(JSON.parse(message.response_data), null, 2)}</pre>
                        </div>
                    </div>
                </div>
                ` : ''}
            </div>
        `;
        
        document.getElementById('messageDetails').innerHTML = detailsHtml;
    }
    
    // Load message template
    function loadTemplate(type) {
        const templates = {
            'lead': `🆕 *NEW LEAD RECEIVED* 🆕\n\n👤 *Name:* [Customer Name]\n📞 *Phone:* [Phone Number]\n🔧 *Service:* [Service Type]\n\n📝 *Message:*\n[Customer Message]\n\n⏰ *Received:* ${new Date().toLocaleString()}\n\n📍 *Action Required:* Please contact the client immediately!`,
            
            'reminder': `🔔 *APPOINTMENT REMINDER*\n\nHello [Customer Name],\n\nThis is a reminder for your plumbing service scheduled for:\n📅 *Date:* [Date]\n⏰ *Time:* [Time]\n🔧 *Service:* [Service Type]\n\nPlease ensure someone will be available at the service address.\n\nIf you need to reschedule or have any questions, please reply to this message.\n\nThank you,\n*ProFlow Plumbing* Team`,
            
            'followup': `👋 *FOLLOW-UP*\n\nHello [Customer Name],\n\nHope you're doing well! We wanted to follow up on the plumbing service we provided on [Date].\n\n✅ *Service:* [Service Type]\n\nIs everything working properly? If you have any concerns or need further assistance, please let us know.\n\nWe appreciate your business!\n\nThank you,\n*ProFlow Plumbing* Team`
        };
        
        document.querySelector('textarea[name="message"]').value = templates[type] || '';
    }
    
    // Helper functions
    function getStatusColor(status) {
        const colors = {
            'pending': 'warning',
            'sent': 'info',
            'delivered': 'primary',
            'read': 'success',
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
        $('#messagesTable').DataTable({
            pageLength: 25,
            order: [[5, 'desc']],
            responsive: true
        });
    });
</script>