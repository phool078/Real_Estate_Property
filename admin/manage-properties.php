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
    if ($conn->query("DELETE FROM properties WHERE id = $id")) {
        $success = 'Property deleted successfully';
    }
}

// Get all properties
$properties = $conn->query("
    SELECT p.*, u.name as owner_name 
    FROM properties p 
    JOIN users u ON p.user_id = u.id 
    ORDER BY p.created_at DESC
")->fetch_all(MYSQLI_ASSOC);
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 p-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">
                <i class="fas fa-building"></i> Manage Properties
            </h2>
            <a href="add-property.php" class="btn btn-primary btn-lg">
                <i class="fas fa-plus"></i> Add Property
            </a>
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
                                <th>Title</th>
                                <th>Owner</th>
                                <th>Location</th>
                                <th>Price</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($properties as $property): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($property['title']); ?></td>
                                    <td><?php echo htmlspecialchars($property['owner_name']); ?></td>
                                    <td><?php echo htmlspecialchars($property['location']); ?></td>
                                    <td>$<?php echo number_format($property['price'], 0); ?></td>
                                    <td><?php echo ucfirst($property['type']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $property['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                            <?php echo ucfirst($property['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="edit-property.php?id=<?php echo $property['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <a href="?delete=<?php echo $property['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this property?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
