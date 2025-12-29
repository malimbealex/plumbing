<?php
require_once '../includes/auth.php';
requireAdminAccess();

$db = new Database();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_area'])) {
        $area_name = sanitize($_POST['area_name'] ?? '');
        $postcode = sanitize($_POST['postcode'] ?? '');
        $latitude = floatval($_POST['latitude'] ?? 0);
        $longitude = floatval($_POST['longitude'] ?? 0);
        $radius_km = intval($_POST['radius_km'] ?? 10);
        
        $data = [
            'area_name' => $area_name,
            'postcode' => $postcode,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'radius_km' => $radius_km,
            'is_active' => 1
        ];
        
        $db->insert('service_areas', $data);
        
        logActivity('add_area', "Added service area: $area_name");
        
        $_SESSION['success'] = 'Service area added successfully!';
        
    } elseif (isset($_POST['update_area'])) {
        $id = intval($_POST['id']);
        $area_name = sanitize($_POST['area_name'] ?? '');
        $postcode = sanitize($_POST['postcode'] ?? '');
        $latitude = floatval($_POST['latitude'] ?? 0);
        $longitude = floatval($_POST['longitude'] ?? 0);
        $radius_km = intval($_POST['radius_km'] ?? 10);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        $data = [
            'area_name' => $area_name,
            'postcode' => $postcode,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'radius_km' => $radius_km,
            'is_active' => $is_active
        ];
        
        $db->update('service_areas', $data, 'id = ?', [$id]);
        
        logActivity('update_area', "Updated service area ID: $id");
        
        $_SESSION['success'] = 'Service area updated successfully!';
        
    } elseif (isset($_POST['delete_area'])) {
        $id = intval($_POST['id']);
        $db->delete('service_areas', 'id = ?', [$id]);
        
        logActivity('delete_area', "Deleted service area ID: $id");
        
        $_SESSION['success'] = 'Service area deleted successfully!';
    }
    
    header('Location: manage-areas.php');
    exit;
}

// Get service areas
$service_areas = $db->fetchAll("SELECT * FROM service_areas ORDER BY area_name");

$page_title = "Manage Service Areas";
include 'admin-header.php';
?>

    <div class="header-bar">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Manage Service Areas</h4>
                <p class="text-muted mb-0">Define areas where you provide service</p>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAreaModal">
                <i class="fas fa-plus me-2"></i> Add Area
            </button>
        </div>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <!-- Service Areas Table -->
    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-hover table-admin" id="areasTable">
                <thead>
                    <tr>
                        <th>Area Name</th>
                        <th>Postcode</th>
                        <th>Coordinates</th>
                        <th>Radius</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($service_areas as $area): ?>
                    <tr>
                        <td>
                            <strong><?php echo $area['area_name']; ?></strong>
                        </td>
                        <td>
                            <?php echo $area['postcode'] ?: 'N/A'; ?>
                        </td>
                        <td>
                            <?php if($area['latitude'] && $area['longitude']): ?>
                            <small>
                                Lat: <?php echo $area['latitude']; ?><br>
                                Lng: <?php echo $area['longitude']; ?>
                            </small>
                            <?php else: ?>
                            <span class="text-muted">Not set</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php echo $area['radius_km']; ?> km
                        </td>
                        <td>
                            <?php if($area['is_active']): ?>
                            <span class="badge bg-success">Active</span>
                            <?php else: ?>
                            <span class="badge bg-secondary">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-primary" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editAreaModal"
                                        onclick="editArea(<?php echo htmlspecialchars(json_encode($area)); ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-outline-danger" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteModal"
                                        onclick="setDeleteId(<?php echo $area['id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($service_areas)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <i class="fas fa-map-marker-alt fa-2x text-muted mb-3"></i>
                            <h5 class="text-muted">No service areas defined</h5>
                            <p class="text-muted">Click "Add Area" to define your first service area</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Coverage Map -->
    <div class="table-container mt-4">
        <h5 class="fw-bold mb-3">Coverage Map</h5>
        <div class="map-container rounded" style="height: 400px; background: #f8f9fa;">
            <div class="h-100 d-flex flex-column align-items-center justify-content-center">
                <i class="fas fa-map-marked-alt fa-4x text-muted mb-3"></i>
                <h4 class="text-muted mb-3">Service Coverage Visualization</h4>
                <p class="text-muted text-center mb-0">
                    <?php echo count($service_areas); ?> service areas defined<br>
                    <small>(Map visualization available with Google Maps API integration)</small>
                </p>
            </div>
        </div>
    </div>
    
    <!-- Add Area Modal -->
    <div class="modal fade" id="addAreaModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Service Area</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Area Name *</label>
                                <input type="text" class="form-control" name="area_name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Postcode</label>
                                <input type="text" class="form-control" name="postcode">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Radius (km) *</label>
                                <input type="number" class="form-control" name="radius_km" value="10" min="1" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Latitude</label>
                                <input type="number" step="any" class="form-control" name="latitude" placeholder="0.000000">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Longitude</label>
                                <input type="number" step="any" class="form-control" name="longitude" placeholder="0.000000">
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="add_is_active" checked>
                                    <label class="form-check-label" for="add_is_active">
                                        Active
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_area" class="btn btn-primary">Add Area</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Edit Area Modal -->
    <div class="modal fade" id="editAreaModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Service Area</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Area Name *</label>
                                <input type="text" class="form-control" name="area_name" id="edit_area_name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Postcode</label>
                                <input type="text" class="form-control" name="postcode" id="edit_postcode">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Radius (km) *</label>
                                <input type="number" class="form-control" name="radius_km" id="edit_radius_km" min="1" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Latitude</label>
                                <input type="number" step="any" class="form-control" name="latitude" id="edit_latitude">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Longitude</label>
                                <input type="number" step="any" class="form-control" name="longitude" id="edit_longitude">
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="edit_is_active">
                                    <label class="form-check-label" for="edit_is_active">
                                        Active
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_area" class="btn btn-primary">Update Area</button>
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
                        <p>Are you sure you want to delete this service area? This action cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="delete_area" class="btn btn-danger">Delete</button>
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
    // Edit area
    function editArea(area) {
        document.getElementById('edit_id').value = area.id;
        document.getElementById('edit_area_name').value = area.area_name;
        document.getElementById('edit_postcode').value = area.postcode || '';
        document.getElementById('edit_radius_km').value = area.radius_km;
        document.getElementById('edit_latitude').value = area.latitude || '';
        document.getElementById('edit_longitude').value = area.longitude || '';
        document.getElementById('edit_is_active').checked = area.is_active == 1;
    }
    
    // Set delete ID
    function setDeleteId(id) {
        document.getElementById('delete_id').value = id;
    }
    
    // Initialize DataTable
    $(document).ready(function() {
        $('#areasTable').DataTable({
            pageLength: 25,
            order: [[0, 'asc']],
            responsive: true
        });
    });
</script>