<?php
require_once '../includes/db.php';

if (!$logged_in || $_SESSION['user_role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

// Get statistics
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'")->fetch_assoc()['count'];
$total_properties = $conn->query("SELECT COUNT(*) as count FROM properties")->fetch_assoc()['count'];
$total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(total_price) as total FROM bookings WHERE payment_status = 'paid'")->fetch_assoc()['total'] ?? 0;

// Get recent bookings
$recent_bookings = $conn->query("
    SELECT b.*, u.name, p.title 
    FROM bookings b 
    JOIN users u ON b.user_id = u.id 
    JOIN properties p ON b.property_id = p.id 
    ORDER BY b.created_at DESC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 p-5">
        <h2 class="fw-bold mb-4">
            <i class="fas fa-chart-line"></i> Admin Dashboard
        </h2>
        
        <!-- Stats Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-4">
                        <h2 class="text-primary fw-bold mb-2"><?php echo $total_users; ?></h2>
                        <p class="text-muted mb-0">Total Users</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-4">
                        <h2 class="text-success fw-bold mb-2"><?php echo $total_properties; ?></h2>
                        <p class="text-muted mb-0">Total Properties</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-4">
                        <h2 class="text-warning fw-bold mb-2"><?php echo $total_bookings; ?></h2>
                        <p class="text-muted mb-0">Total Bookings</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-4">
                        <h2 class="text-danger fw-bold mb-2">$<?php echo number_format($total_revenue, 0); ?></h2>
                        <p class="text-muted mb-0">Total Revenue</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Quick Actions</h5>
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="manage-properties.php" class="btn btn-outline-primary w-100">
                            <i class="fas fa-home"></i> Manage Properties
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="manage-users.php" class="btn btn-outline-primary w-100">
                            <i class="fas fa-users"></i> Manage Users
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="manage-bookings.php" class="btn btn-outline-primary w-100">
                            <i class="fas fa-calendar"></i> Manage Bookings
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="manage-tourist-places.php" class="btn btn-outline-primary w-100">
                            <i class="fas fa-map-marker-alt"></i> Tourist Places
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Bookings -->
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Recent Bookings</h5>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>User</th>
                                <th>Property</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_bookings as $booking): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($booking['name']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['title']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($booking['check_in_date'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($booking['check_out_date'])); ?></td>
                                    <td>
                                        <span class="badge bg-primary"><?php echo ucfirst($booking['status']); ?></span>
                                    </td>
                                    <td>
                                        <a href="manage-bookings.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>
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
