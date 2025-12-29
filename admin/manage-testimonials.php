<?php
require_once '../includes/auth.php';
requireAdminAccess();

$db = new Database();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['approve_testimonial'])) {
        $id = intval($_POST['id']);
        $db->update('testimonials', 
            ['is_approved' => 1, 'is_featured' => isset($_POST['feature']) ? 1 : 0], 
            'id = ?', 
            [$id]
        );
        
        logActivity('approve_testimonial', "Approved testimonial ID: $id");
        
        $_SESSION['success'] = 'Testimonial approved successfully!';
        
    } elseif (isset($_POST['update_testimonial'])) {
        $id = intval($_POST['id']);
        $client_name = sanitize($_POST['client_name'] ?? '');
        $client_location = sanitize($_POST['client_location'] ?? '');
        $rating = intval($_POST['rating'] ?? 5);
        $content = sanitize($_POST['content'] ?? '');
        $service_received = sanitize($_POST['service_received'] ?? '');
        $is_approved = isset($_POST['is_approved']) ? 1 : 0;
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        
        $data = [
            'client_name' => $client_name,
            'client_location' => $client_location,
            'rating' => $rating,
            'content' => $content,
            'service_received' => $service_received,
            'is_approved' => $is_approved,
            'is_featured' => $is_featured
        ];
        
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            try {
                $image_name = uploadImage($_FILES['image'], 'testimonials');
                if ($image_name) {
                    $data['image_url'] = $image_name;
                }
            } catch (Exception $e) {
                $_SESSION['error'] = 'Image upload failed: ' . $e->getMessage();
            }
        }
        
        $db->update('testimonials', $data, 'id = ?', [$id]);
        
        logActivity('update_testimonial', "Updated testimonial ID: $id");
        
        $_SESSION['success'] = 'Testimonial updated successfully!';
        
    } elseif (isset($_POST['delete_testimonial'])) {
        $id = intval($_POST['id']);
        $db->delete('testimonials', 'id = ?', [$id]);
        
        logActivity('delete_testimonial', "Deleted testimonial ID: $id");
        
        $_SESSION['success'] = 'Testimonial deleted successfully!';
    }
    
    header('Location: manage-testimonials.php');
    exit;
}

// Get filter
$status_filter = $_GET['status'] ?? 'all';

// Build query
$query = "SELECT * FROM testimonials";
$params = [];

if ($status_filter == 'pending') {
    $query .= " WHERE is_approved = 0";
} elseif ($status_filter == 'approved') {
    $query .= " WHERE is_approved = 1";
} elseif ($status_filter == 'featured') {
    $query .= " WHERE is_featured = 1";
}

$query .= " ORDER BY created_at DESC";

// Get testimonials
$testimonials = $db->fetchAll($query, $params);

// Get status counts
$status_counts = [
    'pending' => $db->fetch("SELECT COUNT(*) as count FROM testimonials WHERE is_approved = 0")['count'],
    'approved' => $db->fetch("SELECT COUNT(*) as count FROM testimonials WHERE is_approved = 1")['count'],
    'featured' => $db->fetch("SELECT COUNT(*) as count FROM testimonials WHERE is_featured = 1")['count'],
    'total' => $db->fetch("SELECT COUNT(*) as count FROM testimonials")['count']
];

$page_title = "Manage Testimonials";
include 'admin-header.php';
?>

    <div class="header-bar">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Manage Testimonials</h4>
                <p class="text-muted mb-0">Approve and manage customer testimonials</p>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTestimonialModal">
                <i class="fas fa-plus me-2"></i> Add Testimonial
            </button>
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
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    <option value="all" <?php echo $status_filter == 'all' ? 'selected' : ''; ?>>All Testimonials</option>
                    <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending Approval</option>
                    <option value="approved" <?php echo $status_filter == 'approved' ? 'selected' : ''; ?>>Approved</option>
                    <option value="featured" <?php echo $status_filter == 'featured' ? 'selected' : ''; ?>>Featured</option>
                </select>
            </div>
            <div class="col-md-8 d-flex align-items-end">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-2"></i> Filter
                    </button>
                    <a href="manage-testimonials.php" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-2"></i> Clear
                    </a>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Status Summary -->
    <div class="row mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-number"><?php echo $status_counts['total']; ?></div>
                <div class="stat-label">Total</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-number text-warning"><?php echo $status_counts['pending']; ?></div>
                <div class="stat-label">Pending</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-number text-success"><?php echo $status_counts['approved']; ?></div>
                <div class="stat-label">Approved</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-number text-primary"><?php echo $status_counts['featured']; ?></div>
                <div class="stat-label">Featured</div>
            </div>
        </div>
    </div>
    
    <!-- Testimonials Table -->
    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-hover table-admin" id="testimonialsTable">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Rating</th>
                        <th>Testimonial</th>
                        <th>Service</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($testimonials as $testimonial): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <?php if($testimonial['image_url']): ?>
                                <img src="../uploads/testimonials/<?php echo $testimonial['image_url']; ?>" 
                                     class="rounded-circle me-2" 
                                     width="40" 
                                     height="40"
                                     alt="<?php echo $testimonial['client_name']; ?>">
                                <?php else: ?>
                                <div class="avatar-placeholder bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                                     style="width: 40px; height: 40px;">
                                    <?php echo strtoupper(substr($testimonial['client_name'], 0, 1)); ?>
                                </div>
                                <?php endif; ?>
                                <div>
                                    <strong><?php echo $testimonial['client_name']; ?></strong>
                                    <div class="text-muted small"><?php echo $testimonial['client_location']; ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="rating">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?php echo $i <= $testimonial['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                        </td>
                        <td>
                            <div class="testimonial-preview">
                                "<?php echo substr($testimonial['content'], 0, 100); ?>..."
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info"><?php echo $testimonial['service_received']; ?></span>
                        </td>
                        <td>
                            <?php if(!$testimonial['is_approved']): ?>
                            <span class="badge bg-warning">Pending</span>
                            <?php elseif($testimonial['is_featured']): ?>
                            <span class="badge bg-primary">Featured</span>
                            <?php else: ?>
                            <span class="badge bg-success">Approved</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php echo date('M d, Y', strtotime($testimonial['created_at'])); ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <?php if(!$testimonial['is_approved']): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="id" value="<?php echo $testimonial['id']; ?>">
                                    <button type="button" class="btn btn-outline-success" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#approveModal"
                                            onclick="setApproveId(<?php echo $testimonial['id']; ?>)">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                                <button class="btn btn-outline-primary" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editTestimonialModal"
                                        onclick="editTestimonial(<?php echo htmlspecialchars(json_encode($testimonial)); ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-outline-danger" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteModal"
                                        onclick="setDeleteId(<?php echo $testimonial['id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($testimonials)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-comments fa-2x text-muted mb-3"></i>
                            <h5 class="text-muted">No testimonials found</h5>
                            <p class="text-muted">Try adjusting your filters</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Add Testimonial Modal -->
    <div class="modal fade" id="addTestimonialModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data" action="../php/add-testimonial.php">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Testimonial</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Client Name *</label>
                                <input type="text" class="form-control" name="client_name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="client_location">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Rating *</label>
                                <select class="form-select" name="rating" required>
                                    <option value="5">★★★★★ - Excellent</option>
                                    <option value="4">★★★★☆ - Very Good</option>
                                    <option value="3">★★★☆☆ - Good</option>
                                    <option value="2">★★☆☆☆ - Fair</option>
                                    <option value="1">★☆☆☆☆ - Poor</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Service Received *</label>
                                <input type="text" class="form-control" name="service_received" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Testimonial *</label>
                                <textarea class="form-control" name="content" rows="4" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Client Photo</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                            </div>
                            <div class="col-md-6">
                                <div class="form-check mt-4">
                                    <input class="form-check-input" type="checkbox" name="is_approved" id="add_is_approved" checked>
                                    <label class="form-check-label" for="add_is_approved">
                                        Approved
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_featured" id="add_is_featured" checked>
                                    <label class="form-check-label" for="add_is_featured">
                                        Featured
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Testimonial</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Edit Testimonial Modal -->
    <div class="modal fade" id="editTestimonialModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Testimonial</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Client Name *</label>
                                <input type="text" class="form-control" name="client_name" id="edit_client_name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="client_location" id="edit_client_location">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Rating *</label>
                                <select class="form-select" name="rating" id="edit_rating" required>
                                    <option value="5">★★★★★ - Excellent</option>
                                    <option value="4">★★★★☆ - Very Good</option>
                                    <option value="3">★★★☆☆ - Good</option>
                                    <option value="2">★★☆☆☆ - Fair</option>
                                    <option value="1">★☆☆☆☆ - Poor</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Service Received *</label>
                                <input type="text" class="form-control" name="service_received" id="edit_service_received" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Testimonial *</label>
                                <textarea class="form-control" name="content" id="edit_content" rows="4" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Current Photo</label>
                                <div id="current_photo" class="mb-3"></div>
                                <label class="form-label">Replace Photo</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                            </div>
                            <div class="col-md-6">
                                <div class="form-check mt-4">
                                    <input class="form-check-input" type="checkbox" name="is_approved" id="edit_is_approved">
                                    <label class="form-check-label" for="edit_is_approved">
                                        Approved
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_featured" id="edit_is_featured">
                                    <label class="form-check-label" for="edit_is_featured">
                                        Featured
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_testimonial" class="btn btn-primary">Update Testimonial</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Approve Modal -->
    <div class="modal fade" id="approveModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <input type="hidden" name="id" id="approve_id">
                    <div class="modal-header">
                        <h5 class="modal-title">Approve Testimonial</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Approve this testimonial for display on the website?</p>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="feature" id="feature" checked>
                            <label class="form-check-label" for="feature">
                                Mark as Featured
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="approve_testimonial" class="btn btn-success">Approve</button>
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
                    <input type="hidden" name="id" id="delete_id">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this testimonial? This action cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="delete_testimonial" class="btn btn-danger">Delete</button>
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
    // Edit testimonial
    function editTestimonial(testimonial) {
        document.getElementById('edit_id').value = testimonial.id;
        document.getElementById('edit_client_name').value = testimonial.client_name;
        document.getElementById('edit_client_location').value = testimonial.client_location || '';
        document.getElementById('edit_rating').value = testimonial.rating;
        document.getElementById('edit_service_received').value = testimonial.service_received || '';
        document.getElementById('edit_content').value = testimonial.content;
        document.getElementById('edit_is_approved').checked = testimonial.is_approved == 1;
        document.getElementById('edit_is_featured').checked = testimonial.is_featured == 1;
        
        // Show current photo
        let photoHtml = '';
        if (testimonial.image_url) {
            photoHtml = `
                <img src="../uploads/testimonials/${testimonial.image_url}" 
                     class="img-fluid rounded-circle" 
                     style="width: 80px; height: 80px; object-fit: cover;"
                     alt="Current Photo">
            `;
        } else {
            photoHtml = `
                <div class="avatar-placeholder bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                     style="width: 80px; height: 80px; font-size: 24px;">
                    ${testimonial.client_name.charAt(0).toUpperCase()}
                </div>
            `;
        }
        document.getElementById('current_photo').innerHTML = photoHtml;
    }
    
    // Set approve ID
    function setApproveId(id) {
        document.getElementById('approve_id').value = id;
    }
    
    // Set delete ID
    function setDeleteId(id) {
        document.getElementById('delete_id').value = id;
    }
    
    // Initialize DataTable
    $(document).ready(function() {
        $('#testimonialsTable').DataTable({
            pageLength: 25,
            order: [[5, 'desc']],
            responsive: true
        });
    });
</script>