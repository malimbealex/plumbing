<?php
require_once '../includes/auth.php';
requireAdminAccess();

$db = new Database();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_gallery'])) {
        $title = sanitize($_POST['title'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $category = sanitize($_POST['category'] ?? 'completed_work');
        $display_order = intval($_POST['display_order'] ?? 0);
        
        // Handle image upload
        $image_url = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            try {
                $image_name = uploadImage($_FILES['image'], 'gallery');
                if ($image_name) {
                    $image_url = $image_name;
                }
            } catch (Exception $e) {
                $_SESSION['error'] = 'Image upload failed: ' . $e->getMessage();
            }
        }
        
        if (empty($image_url)) {
            $_SESSION['error'] = 'Please upload an image';
        } else {
            $data = [
                'title' => $title,
                'description' => $description,
                'image_url' => $image_url,
                'category' => $category,
                'display_order' => $display_order,
                'is_active' => 1
            ];
            
            $db->insert('gallery', $data);
            
            logActivity('add_gallery', "Added gallery image: $title");
            
            $_SESSION['success'] = 'Gallery image added successfully!';
        }
        
    } elseif (isset($_POST['update_gallery'])) {
        $id = intval($_POST['id']);
        $title = sanitize($_POST['title'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $category = sanitize($_POST['category'] ?? 'completed_work');
        $display_order = intval($_POST['display_order'] ?? 0);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        $data = [
            'title' => $title,
            'description' => $description,
            'category' => $category,
            'display_order' => $display_order,
            'is_active' => $is_active
        ];
        
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            try {
                $image_name = uploadImage($_FILES['image'], 'gallery');
                if ($image_name) {
                    $data['image_url'] = $image_name;
                }
            } catch (Exception $e) {
                $_SESSION['error'] = 'Image upload failed: ' . $e->getMessage();
            }
        }
        
        $db->update('gallery', $data, 'id = ?', [$id]);
        
        logActivity('update_gallery', "Updated gallery image ID: $id");
        
        $_SESSION['success'] = 'Gallery image updated successfully!';
        
    } elseif (isset($_POST['delete_gallery'])) {
        $id = intval($_POST['id']);
        $db->delete('gallery', 'id = ?', [$id]);
        
        logActivity('delete_gallery', "Deleted gallery image ID: $id");
        
        $_SESSION['success'] = 'Gallery image deleted successfully!';
    }
    
    header('Location: manage-gallery.php');
    exit;
}

// Get filter
$category_filter = $_GET['category'] ?? 'all';

// Build query
$query = "SELECT * FROM gallery";
$params = [];

if ($category_filter !== 'all') {
    $query .= " WHERE category = ?";
    $params[] = $category_filter;
}

$query .= " ORDER BY display_order, created_at DESC";

// Get gallery items
$gallery_items = $db->fetchAll($query, $params);

// Get category counts
$category_counts = $db->fetchAll("
    SELECT category, COUNT(*) as count 
    FROM gallery 
    GROUP BY category
");

$page_title = "Manage Gallery";
include 'admin-header.php';
?>

    <div class="header-bar">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Manage Gallery</h4>
                <p class="text-muted mb-0">Upload and manage gallery images</p>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addGalleryModal">
                <i class="fas fa-plus me-2"></i> Add Image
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
                <label class="form-label">Category</label>
                <select class="form-select" name="category">
                    <option value="all" <?php echo $category_filter == 'all' ? 'selected' : ''; ?>>All Categories</option>
                    <option value="completed_work" <?php echo $category_filter == 'completed_work' ? 'selected' : ''; ?>>Completed Work</option>
                    <option value="before_after" <?php echo $category_filter == 'before_after' ? 'selected' : ''; ?>>Before & After</option>
                    <option value="equipment" <?php echo $category_filter == 'equipment' ? 'selected' : ''; ?>>Equipment</option>
                    <option value="team" <?php echo $category_filter == 'team' ? 'selected' : ''; ?>>Our Team</option>
                </select>
            </div>
            <div class="col-md-8 d-flex align-items-end">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-2"></i> Filter
                    </button>
                    <a href="manage-gallery.php" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-2"></i> Clear
                    </a>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Category Summary -->
    <div class="row mb-4">
        <?php foreach ($category_counts as $count): ?>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-number">
                    <?php echo $count['count']; ?>
                </div>
                <div class="stat-label">
                    <?php echo ucwords(str_replace('_', ' ', $count['category'])); ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Gallery Grid -->
    <div class="table-container">
        <?php if (!empty($gallery_items)): ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($gallery_items as $item): ?>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="position-relative">
                        <img src="../uploads/gallery/<?php echo $item['image_url']; ?>" 
                             class="card-img-top" 
                             alt="<?php echo $item['title']; ?>"
                             style="height: 200px; object-fit: cover;">
                        <div class="position-absolute top-0 end-0 m-2">
                            <?php if($item['is_active']): ?>
                            <span class="badge bg-success">Active</span>
                            <?php else: ?>
                            <span class="badge bg-secondary">Inactive</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title fw-bold"><?php echo $item['title'] ?: 'Untitled'; ?></h6>
                        <p class="card-text small text-muted">
                            <?php echo substr($item['description'], 0, 100); ?>
                            <?php if(strlen($item['description']) > 100): ?>...<?php endif; ?>
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-primary">
                                <?php echo ucwords(str_replace('_', ' ', $item['category'])); ?>
                            </span>
                            <small class="text-muted">Order: <?php echo $item['display_order']; ?></small>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top-0">
                        <div class="btn-group w-100">
                            <button class="btn btn-sm btn-outline-primary" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editGalleryModal"
                                    onclick="editGallery(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-outline-danger" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteModal"
                                    onclick="setDeleteId(<?php echo $item['id']; ?>)">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-images fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No gallery images found</h5>
            <p class="text-muted">Click "Add Image" to upload your first gallery image</p>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Add Gallery Modal -->
    <div class="modal fade" id="addGalleryModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Gallery Image</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" name="title" placeholder="Image title">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Category</label>
                                <select class="form-select" name="category">
                                    <option value="completed_work">Completed Work</option>
                                    <option value="before_after">Before & After</option>
                                    <option value="equipment">Equipment</option>
                                    <option value="team">Our Team</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3" placeholder="Image description"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Display Order</label>
                                <input type="number" class="form-control" name="display_order" value="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Image *</label>
                                <input type="file" class="form-control" name="image" accept="image/*" required>
                                <small class="text-muted">Max size: 5MB. Formats: JPG, PNG, GIF, WebP</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_gallery" class="btn btn-primary">Add Image</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Edit Gallery Modal -->
    <div class="modal fade" id="editGalleryModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Gallery Image</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" name="title" id="edit_title">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Category</label>
                                <select class="form-select" name="category" id="edit_category">
                                    <option value="completed_work">Completed Work</option>
                                    <option value="before_after">Before & After</option>
                                    <option value="equipment">Equipment</option>
                                    <option value="team">Our Team</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" id="edit_description" rows="3"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Display Order</label>
                                <input type="number" class="form-control" name="display_order" id="edit_display_order">
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="edit_is_active">
                                    <label class="form-check-label" for="edit_is_active">Active</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Current Image</label>
                                <div id="current_image" class="mb-3"></div>
                                <label class="form-label">Replace Image</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                                <small class="text-muted">Leave empty to keep current image</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_gallery" class="btn btn-primary">Update Image</button>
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
                        <p>Are you sure you want to delete this gallery image? This action cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="delete_gallery" class="btn btn-danger">Delete</button>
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
    // Edit gallery
    function editGallery(item) {
        document.getElementById('edit_id').value = item.id;
        document.getElementById('edit_title').value = item.title || '';
        document.getElementById('edit_description').value = item.description || '';
        document.getElementById('edit_category').value = item.category;
        document.getElementById('edit_display_order').value = item.display_order;
        document.getElementById('edit_is_active').checked = item.is_active == 1;
        
        // Show current image
        let imageHtml = `
            <img src="../uploads/gallery/${item.image_url}" 
                 class="img-fluid rounded" 
                 style="max-height: 150px;"
                 alt="Current Image">
        `;
        document.getElementById('current_image').innerHTML = imageHtml;
    }
    
    // Set delete ID
    function setDeleteId(id) {
        document.getElementById('delete_id').value = id;
    }
</script>