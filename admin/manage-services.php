<?php
require_once '../includes/auth.php';
requireAdminAccess();

$db = new Database();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_service'])) {
        $slug = createSlug($_POST['title']);
        
        $data = [
            'title' => $_POST['title'],
            'slug' => $slug,
            'description' => $_POST['description'],
            'detailed_description' => $_POST['detailed_description'],
            'icon' => $_POST['icon'],
            'price_range' => $_POST['price_range'],
            'duration' => $_POST['duration'],
            'is_emergency' => isset($_POST['is_emergency']) ? 1 : 0,
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'display_order' => $_POST['display_order'],
            'meta_title' => $_POST['meta_title'],
            'meta_description' => $_POST['meta_description']
        ];
        
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $imageName = uploadImage($_FILES['image'], 'services');
            if ($imageName) {
                $data['image_url'] = $imageName;
            }
        }
        
        $db->insert('services', $data);
        $_SESSION['success'] = 'Service added successfully!';
        header('Location: manage-services.php');
        exit;
    }
    
    if (isset($_POST['update_service'])) {
        $id = $_POST['id'];
        $slug = createSlug($_POST['title']);
        
        $data = [
            'title' => $_POST['title'],
            'slug' => $slug,
            'description' => $_POST['description'],
            'detailed_description' => $_POST['detailed_description'],
            'icon' => $_POST['icon'],
            'price_range' => $_POST['price_range'],
            'duration' => $_POST['duration'],
            'is_emergency' => isset($_POST['is_emergency']) ? 1 : 0,
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'display_order' => $_POST['display_order'],
            'meta_title' => $_POST['meta_title'],
            'meta_description' => $_POST['meta_description']
        ];
        
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $imageName = uploadImage($_FILES['image'], 'services');
            if ($imageName) {
                $data['image_url'] = $imageName;
            }
        }
        
        $db->update('services', $data, 'id = :id', ['id' => $id]);
        $_SESSION['success'] = 'Service updated successfully!';
        header('Location: manage-services.php');
        exit;
    }
    
    if (isset($_POST['delete_service'])) {
        $id = $_POST['id'];
        $db->delete('services', 'id = ?', [$id]);
        $_SESSION['success'] = 'Service deleted successfully!';
        header('Location: manage-services.php');
        exit;
    }
}

// Get all services
$services = $db->fetchAll("SELECT * FROM services ORDER BY display_order, created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services - Admin Panel</title>
    <?php include 'admin-header.php'; ?>
    <style>
        .service-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
        }
        .icon-preview {
            font-size: 24px;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <?php include 'admin-sidebar.php'; ?>
    
    <div class="main-content">
        <div class="header-bar">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Manage Services</h4>
                    <p class="text-muted mb-0">Add, edit, or delete plumbing services</p>
                </div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addServiceModal">
                    <i class="fas fa-plus me-2"></i> Add New Service
                </button>
            </div>
        </div>
        
        <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="80">Image</th>
                            <th>Service</th>
                            <th>Icon</th>
                            <th>Price Range</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Order</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($services as $service): ?>
                        <tr>
                            <td>
                                <?php if($service['image_url']): ?>
                                <img src="../uploads/services/<?php echo $service['image_url']; ?>" 
                                     class="service-image" 
                                     alt="<?php echo $service['title']; ?>">
                                <?php else: ?>
                                <div class="service-image bg-light d-flex align-items-center justify-content-center">
                                    <i class="fas fa-tools text-muted"></i>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?php echo $service['title']; ?></strong>
                                <div class="text-muted small"><?php echo substr($service['description'], 0, 60); ?>...</div>
                                <div>
                                    <?php if($service['is_emergency']): ?>
                                    <span class="badge bg-danger me-1">Emergency</span>
                                    <?php endif; ?>
                                    <?php if($service['is_featured']): ?>
                                    <span class="badge bg-success">Featured</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <i class="<?php echo $service['icon']; ?> icon-preview text-primary"></i>
                            </td>
                            <td><?php echo $service['price_range']; ?></td>
                            <td><?php echo $service['duration']; ?></td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" 
                                           <?php echo $service['is_featured'] ? 'checked' : ''; ?>
                                           onclick="toggleServiceStatus(<?php echo $service['id']; ?>, this)">
                                </div>
                            </td>
                            <td><?php echo $service['display_order']; ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editServiceModal"
                                        onclick="editService(<?php echo htmlspecialchars(json_encode($service)); ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteModal"
                                        onclick="setDeleteId(<?php echo $service['id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Add Service Modal -->
    <div class="modal fade" id="addServiceModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Service</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Service Title *</label>
                                <input type="text" class="form-control" name="title" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Icon (Font Awesome Class) *</label>
                                <input type="text" class="form-control" name="icon" value="fas fa-wrench" required>
                                <small class="text-muted">e.g., fas fa-wrench, fas fa-toilet, fas fa-shower</small>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Short Description *</label>
                                <textarea class="form-control" name="description" rows="2" required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Detailed Description</label>
                                <textarea class="form-control" name="detailed_description" rows="4"></textarea>
                                <small class="text-muted">Use semicolons (;) to separate features</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Price Range *</label>
                                <input type="text" class="form-control" name="price_range" placeholder="e.g., 50,000 - 200,000 UGX" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Duration *</label>
                                <input type="text" class="form-control" name="duration" placeholder="e.g., 2-4 hours" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Display Order</label>
                                <input type="number" class="form-control" name="display_order" value="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Service Image</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Options</label>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="is_emergency" id="is_emergency">
                                    <label class="form-check-label" for="is_emergency">
                                        Emergency Service
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" checked>
                                    <label class="form-check-label" for="is_featured">
                                        Featured on Homepage
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Meta Title</label>
                                <input type="text" class="form-control" name="meta_title">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Meta Description</label>
                                <input type="text" class="form-control" name="meta_description">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_service" class="btn btn-primary">Add Service</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Edit Service Modal -->
    <div class="modal fade" id="editServiceModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Service</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Service Title *</label>
                                <input type="text" class="form-control" name="title" id="edit_title" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Icon (Font Awesome Class) *</label>
                                <input type="text" class="form-control" name="icon" id="edit_icon" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Short Description *</label>
                                <textarea class="form-control" name="description" id="edit_description" rows="2" required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Detailed Description</label>
                                <textarea class="form-control" name="detailed_description" id="edit_detailed_description" rows="4"></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Price Range *</label>
                                <input type="text" class="form-control" name="price_range" id="edit_price_range" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Duration *</label>
                                <input type="text" class="form-control" name="duration" id="edit_duration" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Display Order</label>
                                <input type="number" class="form-control" name="display_order" id="edit_display_order">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Service Image</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                                <div class="mt-2" id="current_image"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Options</label>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="is_emergency" id="edit_is_emergency">
                                    <label class="form-check-label" for="edit_is_emergency">
                                        Emergency Service
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_featured" id="edit_is_featured">
                                    <label class="form-check-label" for="edit_is_featured">
                                        Featured on Homepage
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Meta Title</label>
                                <input type="text" class="form-control" name="meta_title" id="edit_meta_title">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Meta Description</label>
                                <input type="text" class="form-control" name="meta_description" id="edit_meta_description">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_service" class="btn btn-primary">Update Service</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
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
                        <p>Are you sure you want to delete this service? This action cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="delete_service" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function editService(service) {
            document.getElementById('edit_id').value = service.id;
            document.getElementById('edit_title').value = service.title;
            document.getElementById('edit_icon').value = service.icon;
            document.getElementById('edit_description').value = service.description;
            document.getElementById('edit_detailed_description').value = service.detailed_description;
            document.getElementById('edit_price_range').value = service.price_range;
            document.getElementById('edit_duration').value = service.duration;
            document.getElementById('edit_display_order').value = service.display_order;
            document.getElementById('edit_is_emergency').checked = service.is_emergency == 1;
            document.getElementById('edit_is_featured').checked = service.is_featured == 1;
            document.getElementById('edit_meta_title').value = service.meta_title || '';
            document.getElementById('edit_meta_description').value = service.meta_description || '';
            
            // Show current image
            let imageHtml = '';
            if (service.image_url) {
                imageHtml = `
                    <small>Current Image:</small><br>
                    <img src="../uploads/services/${service.image_url}" class="service-image mt-1" alt="Current Image">
                `;
            } else {
                imageHtml = '<small class="text-muted">No image uploaded</small>';
            }
            document.getElementById('current_image').innerHTML = imageHtml;
        }
        
        function setDeleteId(id) {
            document.getElementById('delete_id').value = id;
        }
        
        function toggleServiceStatus(id, checkbox) {
            const isFeatured = checkbox.checked ? 1 : 0;
            fetch('toggle-service-status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id, is_featured: isFeatured })
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    checkbox.checked = !checkbox.checked;
                    alert('Error updating service status');
                }
            });
        }
    </script>
</body>
</html>