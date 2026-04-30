<?php
require_once '../includes/db.php';

if (!$logged_in) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$property_id = isset($_GET['property_id']) ? (int)$_GET['property_id'] : 0;

if ($property_id <= 0) {
    header('Location: ../properties.php');
    exit;
}

// Get property
$property = getPropertyById($property_id);

if (!$property) {
    header('Location: ../properties.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $check_in_date = sanitize($_POST['check_in_date']);
    $check_out_date = sanitize($_POST['check_out_date']);
    $num_guests = (int)$_POST['num_guests'];
    
    // Calculate total price
    $check_in = new DateTime($check_in_date);
    $check_out = new DateTime($check_out_date);
    $interval = $check_in->diff($check_out);
    $nights = $interval->days;
    $total_price = $nights * $property['price'];
    
    if ($nights <= 0) {
        $error = 'Check-out date must be after check-in date';
    } else if ($num_guests <= 0) {
        $error = 'Number of guests must be at least 1';
    } else {
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, property_id, check_in_date, check_out_date, num_guests, total_price, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
        
        $stmt->bind_param("iissid", $user_id, $property_id, $check_in_date, $check_out_date, $num_guests, $total_price);
        
        if ($stmt->execute()) {
            $success = 'Booking created successfully! Your booking is pending confirmation.';
            header('refresh:3;url=my-bookings.php');
        } else {
            $error = 'Error creating booking. Please try again.';
        }
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-5">
                    <h2 class="fw-bold mb-4">
                        <i class="fas fa-calendar"></i> Complete Your Booking
                    </h2>
                    
                    <!-- Property Summary -->
                    <div class="card bg-light border-0 mb-4">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <img src="<?php echo htmlspecialchars($property['image']); ?>" class="img-fluid rounded" alt="">
                                </div>
                                <div class="col-md-9">
                                    <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($property['title']); ?></h5>
                                    <p class="text-muted small mb-1">
                                        <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['location']); ?>
                                    </p>
                                    <h5 class="text-primary fw-bold">$<?php echo number_format($property['price'], 0); ?>/night</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?php echo $success; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-500">Check-in Date *</label>
                                <input type="date" class="form-control form-control-lg" name="check_in_date" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-500">Check-out Date *</label>
                                <input type="date" class="form-control form-control-lg" name="check_out_date" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-500">Number of Guests *</label>
                            <input type="number" class="form-control form-control-lg" name="num_guests" value="1" min="1" required>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-check"></i> Confirm Booking
                            </button>
                            <a href="../property-details.php?id=<?php echo $property_id; ?>" class="btn btn-outline-secondary btn-lg">
                                Back to Property
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
