<?php
require_once '../includes/db.php';

if (!$logged_in) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user = getUserById($user_id);

// Get user stats
$properties_count = $conn->query("SELECT COUNT(*) as count FROM properties WHERE user_id = $user_id")->fetch_assoc()['count'];
$bookings_count = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE user_id = $user_id")->fetch_assoc()['count'];
$wishlist_count = $conn->query("SELECT COUNT(*) as count FROM wishlist WHERE user_id = $user_id")->fetch_assoc()['count'];

// Get recent properties
$recent_properties = $conn->query("
    SELECT * FROM properties 
    WHERE user_id = $user_id 
    ORDER BY created_at DESC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Get recent bookings
$recent_bookings = $conn->query("
    SELECT b.*, p.title, p.image 
    FROM bookings b 
    JOIN properties p ON b.property_id = p.id 
    WHERE b.user_id = $user_id 
    ORDER BY b.created_at DESC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="d-flex">
    <!-- Sidebar -->
    <?php include '../includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="flex-grow-1 p-5">
        <h2 class="fw-bold mb-4">
            <i class="fas fa-home"></i> Dashboard
        </h2>
        
        <!-- Stats Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3 text-center">
                    <div class="card-body p-4">
                        <h2 class="text-primary fw-bold mb-2"><?php echo $properties_count; ?></h2>
                        <p class="text-muted mb-0">My Properties</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3 text-center">
                    <div class="card-body p-4">
                        <h2 class="text-success fw-bold mb-2"><?php echo $bookings_count; ?></h2>
                        <p class="text-muted mb-0">My Bookings</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3 text-center">
                    <div class="card-body p-4">
                        <h2 class="text-warning fw-bold mb-2"><?php echo $wishlist_count; ?></h2>
                        <p class="text-muted mb-0">Wishlist Items</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3 text-center">
                    <div class="card-body p-4">
                        <h5 class="text-primary fw-bold mb-2">User</h5>
                        <p class="text-muted mb-0">Member</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Properties -->
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Recent Properties</h5>
                    <a href="my-properties.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                
                <?php if (empty($recent_properties)): ?>
                    <p class="text-muted">No properties yet. <a href="add-property.php">Add one now</a></p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Location</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_properties as $prop): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($prop['title']); ?></td>
                                        <td><?php echo htmlspecialchars($prop['location']); ?></td>
                                        <td>$<?php echo number_format($prop['price'], 0); ?></td>
                                        <td>
                                            <span class="badge bg-success"><?php echo ucfirst($prop['status']); ?></span>
                                        </td>
                                        <td>
                                            <a href="../property-details.php?id=<?php echo $prop['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Recent Bookings -->
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Recent Bookings</h5>
                    <a href="my-bookings.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                
                <?php if (empty($recent_bookings)): ?>
                    <p class="text-muted">No bookings yet. <a href="../properties.php">Browse properties</a></p>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($recent_bookings as $booking): ?>
                            <div class="col-md-6">
                                <div class="card border-0 bg-light">
                                    <div class="card-body p-3">
                                        <h6 class="fw-bold"><?php echo htmlspecialchars($booking['title']); ?></h6>
                                        <p class="text-muted small mb-2">
                                            <?php echo date('M d, Y', strtotime($booking['check_in_date'])); ?> to 
                                            <?php echo date('M d, Y', strtotime($booking['check_out_date'])); ?>
                                        </p>
                                        <span class="badge bg-primary"><?php echo ucfirst($booking['status']); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
