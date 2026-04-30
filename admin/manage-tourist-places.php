<?php
require_once '../includes/db.php';

if (!$logged_in || $_SESSION['user_role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

$success = '';
$error = '';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($conn->query("DELETE FROM tourist_places WHERE id = $id")) {
        $success = 'Tourist place deleted';
    }
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $location = sanitize($_POST['location']);
    $city = sanitize($_POST['city']);
    $description = sanitize($_POST['description']);
    $image = sanitize($_POST['image']);
    $category = sanitize($_POST['category']);
    
    if (isset($_POST['id'])) {
        // Edit
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("UPDATE tourist_places SET name = ?, location = ?, city = ?, description = ?, image = ?, category = ? WHERE id = ?");
        $stmt->bind_param("ssssssi", $name, $location, $city, $description, $image, $category, $id);
    } else {
        // Add
        $stmt = $conn->prepare("INSERT INTO tourist_places (name, location, city, description, image, category) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $location, $city, $description, $image, $category);
    }
    
    if ($stmt->execute()) {
        $success = 'Tourist place saved successfully';
    } else {
        $error = 'Error saving tourist place';
    }
}

// Get all tourist places
$places = $conn->query("SELECT * FROM tourist_places ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 p-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">
                <i class="fas fa-map-marker-alt"></i> Manage Tourist Places
            </h2>
            <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fas fa-plus"></i> Add Place
            </button>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Location</th>
                                <th>City</th>
                                <th>Category</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($places as $place): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($place['name']); ?></td>
                                    <td><?php echo htmlspecialchars($place['location']); ?></td>
                                    <td><?php echo htmlspecialchars($place['city'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($place['category'] ?? '-'); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $place['id']; ?>">Edit</button>
                                        <a href="?delete=<?php echo $place['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
                                    </td>
                                </tr>
                                
                                <!-- Edit Modal -->
                                <div class="modal fade" id="editModal<?php echo $place['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Tourist Place</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST">
                                                <div class="modal-body">
                                                    <input type="hidden" name="id" value="<?php echo $place['id']; ?>">
                                                    
                                                    <div class="mb-3">
                                                        <label class="form-label">Name</label>
                                                        <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($place['name']); ?>" required>
                                                    </div>
                                                    
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label">Location</label>
                                                            <input type="text" class="form-control" name="location" value="<?php echo htmlspecialchars($place['location']); ?>" required>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">City</label>
                                                            <input type="text" class="form-control" name="city" value="<?php echo htmlspecialchars($place['city'] ?? ''); ?>">
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="mb-3">
                                                        <label class="form-label">Category</label>
                                                        <input type="text" class="form-control" name="category" value="<?php echo htmlspecialchars($place['category'] ?? ''); ?>" placeholder="e.g., monument, museum, nature">
                                                    </div>
                                                    
                                                    <div class="mb-3">
                                                        <label class="form-label">Description</label>
                                                        <textarea class="form-control" name="description" rows="4"><?php echo htmlspecialchars($place['description'] ?? ''); ?></textarea>
                                                    </div>
                                                    
                                                    <div class="mb-3">
                                                        <label class="form-label">Image URL</label>
                                                        <input type="url" class="form-control" name="image" value="<?php echo htmlspecialchars($place['image'] ?? ''); ?>" placeholder="https://...">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Tourist Place</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <input type="text" class="form-control" name="location" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" name="city">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <input type="text" class="form-control" name="category" placeholder="e.g., monument, museum, nature">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="4"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Image URL</label>
                        <input type="url" class="form-control" name="image" placeholder="https://...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Place</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
