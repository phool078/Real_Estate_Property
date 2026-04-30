<?php
require_once '../includes/db.php';

if (!$logged_in) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Get wishlist
$wishlist = $conn->query("
    SELECT p.* 
    FROM wishlist w 
    JOIN properties p ON w.property_id = p.id 
    WHERE w.user_id = $user_id 
    ORDER BY w.created_at DESC
")->fetch_all(MYSQLI_ASSOC);
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 p-5">
        <h2 class="fw-bold mb-4">
            <i class="fas fa-heart"></i> My Wishlist
        </h2>
        
        <?php if (empty($wishlist)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Your wishlist is empty. 
                <a href="../properties.php">Browse properties</a> and add your favorites!
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($wishlist as $property): ?>
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 rounded-3 h-100">
                            <img src="<?php echo htmlspecialchars($property['image'] ?? 'https://via.placeholder.com/400x250'); ?>" 
                                 class="card-img-top" alt="" style="height: 200px; object-fit: cover;">
                            
                            <div class="card-body">
                                <h6 class="card-title fw-bold"><?php echo htmlspecialchars($property['title']); ?></h6>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['location']); ?>
                                </p>
                                <p class="card-text text-muted small">
                                    <?php echo htmlspecialchars(substr($property['description'], 0, 80)); ?>...
                                </p>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="text-primary fw-bold mb-0">$<?php echo number_format($property['price'], 0); ?></h5>
                                    <a href="../property-details.php?id=<?php echo $property['id']; ?>" class="btn btn-sm btn-primary">View</a>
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
