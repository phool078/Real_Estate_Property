<?php
require_once '../includes/db.php';

if (!$logged_in) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Get user bookings
$bookings = $conn->query("
    SELECT b.*, p.title, p.image, p.location 
    FROM bookings b 
    JOIN properties p ON b.property_id = p.id 
    WHERE b.user_id = $user_id 
    ORDER BY b.created_at DESC
")->fetch_all(MYSQLI_ASSOC);
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 p-5">
        <h2 class="fw-bold mb-4">
            <i class="fas fa-calendar"></i> My Bookings
        </h2>
        
        <?php if (empty($bookings)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> You haven't made any bookings yet. 
                <a href="../properties.php">Browse properties</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($bookings as $booking): ?>
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 rounded-3">
                            <img src="<?php echo htmlspecialchars($booking['image'] ?? 'https://via.placeholder.com/400x200'); ?>" 
                                 class="card-img-top" alt="" style="height: 200px; object-fit: cover;">
                            
                            <div class="card-body">
                                <h6 class="card-title fw-bold"><?php echo htmlspecialchars($booking['title']); ?></h6>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($booking['location']); ?>
                                </p>
                                
                                <div class="mb-3">
                                    <p class="small mb-1"><strong>Check-in:</strong> <?php echo date('M d, Y', strtotime($booking['check_in_date'])); ?></p>
                                    <p class="small mb-0"><strong>Check-out:</strong> <?php echo date('M d, Y', strtotime($booking['check_out_date'])); ?></p>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-primary"><?php echo ucfirst($booking['status']); ?></span>
                                    <h5 class="text-primary fw-bold mb-0">$<?php echo number_format($booking['total_price'], 0); ?></h5>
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
