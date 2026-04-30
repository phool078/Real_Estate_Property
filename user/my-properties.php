<?php
require_once '../includes/db.php';

if (!$logged_in) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Get user properties
$properties = $conn->query("
    SELECT * FROM properties 
    WHERE user_id = $user_id 
    ORDER BY created_at DESC
")->fetch_all(MYSQLI_ASSOC);
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 p-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">
                <i class="fas fa-building"></i> My Properties
            </h2>
            <a href="add-property.php" class="btn btn-primary btn-lg">
                <i class="fas fa-plus"></i> Add New Property
            </a>
        </div>
        
        <?php if (empty($properties)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> You haven't listed any properties yet. 
                <a href="add-property.php">Add one now</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($properties as $property): ?>
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 rounded-3 h-100">
                            <img src="<?php echo htmlspecialchars($property['image'] ?? 'https://via.placeholder.com/400x250'); ?>" 
                                 class="card-img-top" alt="" style="height: 200px; object-fit: cover;">
                            
                            <div class="card-body">
                                <h6 class="card-title fw-bold"><?php echo htmlspecialchars($property['title']); ?></h6>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['location']); ?>
                                </p>
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="text-primary fw-bold mb-0">$<?php echo number_format($property['price'], 0); ?></h5>
                                    <span class="badge bg-success"><?php echo ucfirst($property['status']); ?></span>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <a href="edit-property.php?id=<?php echo $property['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="delete-property.php?id=<?php echo $property['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
