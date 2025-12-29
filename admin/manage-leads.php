<?php
require_once '../includes/auth.php';
requireAdminAccess();

$db = new Database();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_status'])) {
        $lead_id = intval($_POST['lead_id']);
        $status = sanitize($_POST['status']);
        $notes = sanitize($_POST['notes'] ?? '');
        
        $update_data = [
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if (!empty($notes)) {
            $update_data['notes'] = $notes;
        }
        
        if (isset($_POST['assigned_to'])) {
            $update_data['assigned_to'] = intval($_POST['assigned_to']);
        }
        
        $db->update('leads', $update_data, 'id = ?', [$lead_id]);
        
        // Log activity
        logActivity('update_lead', "Updated lead ID: $lead_id to status: $status");
        
        $_SESSION['success'] = 'Lead status updated successfully!';
        
    } elseif (isset($_POST['delete_lead'])) {
        $lead_id = intval($_POST['lead_id']);
        $db->delete('leads', 'id = ?', [$lead_id]);
        
        logActivity('delete_lead', "Deleted lead ID: $lead_id");
        
        $_SESSION['success'] = 'Lead deleted successfully!';
        
    } elseif (isset($_POST['export_leads'])) {
        exportLeads();
        exit;
    }
}

// Get filter parameters
$status_filter = $_GET['status'] ?? 'all';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$query = "SELECT l.*, s.title as service_name FROM leads l LEFT JOIN services s ON l.service_id = s.id";
$conditions = [];
$params = [];

if ($status_filter !== 'all') {
    $conditions[] = "l.status = ?";
    $params[] = $status_filter;
}

if (!empty($date_from)) {
    $conditions[] = "DATE(l.created_at) >= ?";
    $params[] = $date_from;
}

if (!empty($date_to)) {
    $conditions[] = "DATE(l.created_at) <= ?";
    $params[] = $date_to;
}

if (!empty($search)) {
    $conditions[] = "(l.name LIKE ? OR l.phone LIKE ? OR l.email LIKE ? OR l.address LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$query .= " ORDER BY l.created_at DESC";

// Get leads
$leads = $db->fetchAll($query, $params);

// Get status counts
$status_counts = $db->fetchAll("
    SELECT status, COUNT(*) as count 
    FROM leads 
    GROUP BY status
");

$page_title = "Manage Leads";
include 'admin-header.php';
?>

    <div class="header-bar">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Manage Leads</h4>
                <p class="text-muted mb-0">View and manage customer inquiries</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLeadModal">
                    <i class="fas fa-plus me-2"></i> Add Lead
                </button>
                <form method="POST" class="d-inline">
                    <button type="submit" name="export_leads" class="btn btn-success">
                        <i class="fas fa-file-export me-2"></i> Export
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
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
                    <option value="new" <?php echo $status_filter == 'new' ? 'selected' : ''; ?>>New</option>
                    <option value="contacted" <?php echo $status_filter == 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                    <option value="scheduled" <?php echo $status_filter == 'scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                    <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed</option>
                    <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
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
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" class="form-control" name="search" value="<?php echo $search; ?>" placeholder="Name, phone, email...">
            </div>
            <div class="col-12">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-2"></i> Apply Filters
                    </button>
                    <a href="manage-leads.php" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-2"></i> Clear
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
                    <?php echo ucfirst($count['status']); ?> Leads
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Leads Table -->
    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-hover table-admin" id="leadsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Urgency</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($leads as $lead): ?>
                    <tr>
                        <td>#<?php echo $lead['id']; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($lead['name']); ?></strong>
                            <?php if($lead['urgency'] == 'emergency'): ?>
                            <span class="badge bg-danger ms-1">Emergency</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div><?php echo formatPhoneNumber($lead['phone']); ?></div>
                            <?php if($lead['email']): ?>
                            <small class="text-muted"><?php echo $lead['email']; ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $lead['service_name'] ?? 'General'; ?></td>
                        <td>
                            <?php echo date('M d', strtotime($lead['created_at'])); ?><br>
                            <small class="text-muted"><?php echo date('h:i A', strtotime($lead['created_at'])); ?></small>
                        </td>
                        <td>
                            <?php 
                            $statusClass = [
                                'new' => 'badge-new',
                                'contacted' => 'badge-contacted',
                                'scheduled' => 'badge-scheduled',
                                'completed' => 'badge-completed',
                                'cancelled' => 'badge-secondary'
                            ];
                            ?>
                            <span class="badge <?php echo $statusClass[$lead['status']] ?? 'badge-secondary'; ?>">
                                <?php echo ucfirst($lead['status']); ?>
                            </span>
                        </td>
                        <td>
                            <?php 
                            $urgencyClass = [
                                'emergency' => 'danger',
                                'urgent' => 'warning',
                                'normal' => 'info'
                            ];
                            ?>
                            <span class="badge bg-<?php echo $urgencyClass[$lead['urgency']] ?? 'secondary'; ?>">
                                <?php echo ucfirst($lead['urgency']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-primary" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#viewLeadModal"
                                        onclick="viewLead(<?php echo htmlspecialchars(json_encode($lead)); ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-outline-warning" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#updateStatusModal"
                                        onclick="updateLeadStatus(<?php echo $lead['id']; ?>, '<?php echo $lead['status']; ?>')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-outline-danger" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteModal"
                                        onclick="setDeleteId(<?php echo $lead['id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($leads)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-inbox fa-2x text-muted mb-3"></i>
                            <h5 class="text-muted">No leads found</h5>
                            <p class="text-muted">Try adjusting your filters</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Add Lead Modal -->
    <div class="modal fade" id="addLeadModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" action="../php/add-lead.php">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Lead</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Name *</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone *</label>
                                <input type="tel" class="form-control" name="phone" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Service</label>
                                <select class="form-select" name="service_id">
                                    <option value="">Select Service</option>
                                    <?php 
                                    $services = $db->fetchAll("SELECT id, title FROM services ORDER BY title");
                                    foreach ($services as $service): 
                                    ?>
                                    <option value="<?php echo $service['id']; ?>"><?php echo $service['title']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="new">New</option>
                                    <option value="contacted">Contacted</option>
                                    <option value="scheduled">Scheduled</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Urgency</label>
                                <select class="form-select" name="urgency">
                                    <option value="normal">Normal</option>
                                    <option value="urgent">Urgent</option>
                                    <option value="emergency">Emergency</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <input type="text" class="form-control" name="address">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Message / Notes</label>
                                <textarea class="form-control" name="message" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Lead</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- View Lead Modal -->
    <div class="modal fade" id="viewLeadModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Lead Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="leadDetails"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Update Status Modal -->
    <div class="modal fade" id="updateStatusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <input type="hidden" name="lead_id" id="update_lead_id">
                    <div class="modal-header">
                        <h5 class="modal-title">Update Lead Status</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" id="update_status" required>
                                <option value="new">New</option>
                                <option value="contacted">Contacted</option>
                                <option value="scheduled">Scheduled</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Assigned To</label>
                            <select class="form-select" name="assigned_to">
                                <option value="">Unassigned</option>
                                <?php 
                                $admins = getAllAdmins();
                                foreach ($admins as $admin): 
                                ?>
                                <option value="<?php echo $admin['id']; ?>">
                                    <?php echo $admin['full_name'] ?: $admin['username']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <input type="hidden" name="lead_id" id="delete_lead_id">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this lead? This action cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="delete_lead" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php 
include 'admin-sidebar.php';
include 'admin-footer.php'; 
?>

<script>
    // View lead details
    function viewLead(lead) {
        let detailsHtml = `
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label text-muted">Name</label>
                        <p class="fw-bold">${lead.name}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label text-muted">Phone</label>
                        <p class="fw-bold">${lead.phone}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label text-muted">Email</label>
                        <p>${lead.email || 'N/A'}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label text-muted">Service</label>
                        <p>${lead.service_name || 'General'}</p>
                    </div>
                </div>
                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label text-muted">Address</label>
                        <p>${lead.address || 'N/A'}</p>
                    </div>
                </div>
                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label text-muted">Message</label>
                        <p>${lead.message || 'N/A'}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label text-muted">Status</label>
                        <p><span class="badge bg-${getStatusColor(lead.status)}">${capitalizeFirst(lead.status)}</span></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label text-muted">Urgency</label>
                        <p><span class="badge bg-${getUrgencyColor(lead.urgency)}">${capitalizeFirst(lead.urgency)}</span></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label text-muted">Source</label>
                        <p>${capitalizeFirst(lead.source)}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label text-muted">Created</label>
                        <p>${formatDate(lead.created_at)}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label text-muted">Last Updated</label>
                        <p>${formatDate(lead.updated_at)}</p>
                    </div>
                </div>
                ${lead.notes ? `
                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label text-muted">Internal Notes</label>
                        <div class="alert alert-info p-3">${lead.notes}</div>
                    </div>
                </div>
                ` : ''}
            </div>
        `;
        
        document.getElementById('leadDetails').innerHTML = detailsHtml;
    }
    
    // Update lead status
    function updateLeadStatus(leadId, currentStatus) {
        document.getElementById('update_lead_id').value = leadId;
        document.getElementById('update_status').value = currentStatus;
    }
    
    // Set delete ID
    function setDeleteId(leadId) {
        document.getElementById('delete_lead_id').value = leadId;
    }
    
    // Helper functions
    function getStatusColor(status) {
        const colors = {
            'new': 'danger',
            'contacted': 'warning',
            'scheduled': 'primary',
            'completed': 'success',
            'cancelled': 'secondary'
        };
        return colors[status] || 'secondary';
    }
    
    function getUrgencyColor(urgency) {
        const colors = {
            'emergency': 'danger',
            'urgent': 'warning',
            'normal': 'info'
        };
        return colors[urgency] || 'secondary';
    }
    
    function capitalizeFirst(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }
    
    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        return date.toLocaleString();
    }
    
    // Initialize DataTable
    $(document).ready(function() {
        $('#leadsTable').DataTable({
            pageLength: 25,
            order: [[0, 'desc']],
            responsive: true
        });
    });
</script>