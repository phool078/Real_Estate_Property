<?php
require_once 'includes/db.php';

$property_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($property_id <= 0) {
    header('Location: properties.php');
    exit;
}

// Get property details
$property = getPropertyById($property_id);

if (!$property) {
    header('Location: properties.php');
    exit;
}

// Get reviews
$reviews = $conn->query("
    SELECT r.*, u.name 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    WHERE property_id = $property_id 
    ORDER BY r.created_at DESC 
    LIMIT 10
")->fetch_all(MYSQLI_ASSOC);

// Calculate average rating
$rating_result = $conn->query("SELECT AVG(rating) as avg_rating FROM reviews WHERE property_id = $property_id");
$avg_rating = $rating_result->fetch_assoc()['avg_rating'] ?? 0;

// Check if user has added to wishlist
$in_wishlist = false;
if ($logged_in) {
    $wish_check = $conn->query("SELECT id FROM wishlist WHERE user_id = {$_SESSION['user_id']} AND property_id = $property_id");
    $in_wishlist = $wish_check->num_rows > 0;
}

// Add to wishlist
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_wishlist'])) {
    if ($logged_in) {
        $user_id = $_SESSION['user_id'];
        $conn->query("INSERT IGNORE INTO wishlist (user_id, property_id) VALUES ($user_id, $property_id)");
        $in_wishlist = true;
    } else {
        $wishlist_error = 'Please login to add to wishlist';
    }
}

// Remove from wishlist
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['remove_wishlist'])) {
    if ($logged_in) {
        $user_id = $_SESSION['user_id'];
        $conn->query("DELETE FROM wishlist WHERE user_id = $user_id AND property_id = $property_id");
        $in_wishlist = false;
    }
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-4">
    <div class="row">
        <!-- Main Content -->
        <div class="col-md-8 mb-4">
            <!-- Image Gallery -->
            <div class="mb-4">
                <img src="<?php echo htmlspecialchars($property['image'] ?? 'https://via.placeholder.com/800x400'); ?>" 
                     class="img-fluid rounded-3 mb-3" alt="<?php echo htmlspecialchars($property['title']); ?>" 
                     style="max-height: 400px; object-fit: cover; width: 100%;">
            </div>
            
            <!-- Property Info -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="fw-bold mb-2"><?php echo htmlspecialchars($property['title']); ?></h2>
                            <p class="text-muted mb-0">
                                <i class="fas fa-map-marker-alt text-primary"></i> 
                                <?php echo htmlspecialchars($property['location']); ?>
                            </p>
                        </div>
                        <h3 class="text-primary fw-bold">$<?php echo number_format($property['price'], 0); ?></h3>
                    </div>
                    
                    <!-- Badges -->
                    <div class="mb-4">
                        <span class="badge bg-primary me-2"><?php echo ucfirst($property['type']); ?></span>
                        <span class="badge bg-success me-2"><?php echo ucfirst($property['category']); ?></span>
                        <span class="badge bg-info"><?php echo ucfirst($property['furnished']); ?> Furnished</span>
                    </div>
                    
                    <!-- Key Info -->
                    <div class="row mb-4">
                        <?php if ($property['bedrooms']): ?>
                            <div class="col-6 col-md-3 mb-3">
                                <div class="text-center">
                                    <h5 class="text-primary fw-bold mb-0"><?php echo $property['bedrooms']; ?></h5>
                                    <p class="text-muted small">Bedrooms</p>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($property['bathrooms']): ?>
                            <div class="col-6 col-md-3 mb-3">
                                <div class="text-center">
                                    <h5 class="text-primary fw-bold mb-0"><?php echo $property['bathrooms']; ?></h5>
                                    <p class="text-muted small">Bathrooms</p>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($property['area']): ?>
                            <div class="col-6 col-md-3 mb-3">
                                <div class="text-center">
                                    <h5 class="text-primary fw-bold mb-0"><?php echo $property['area']; ?> m²</h5>
                                    <p class="text-muted small">Area</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Description -->
                    <h5 class="fw-bold mt-4 mb-3">About this property</h5>
                    <p class="text-muted"><?php echo htmlspecialchars($property['description']); ?></p>
                    
                    <!-- Amenities -->
                    <?php if ($property['amenities']): ?>
                        <h5 class="fw-bold mt-4 mb-3">Amenities</h5>
                        <div class="row">
                            <?php 
                            $amenities = explode(',', $property['amenities']);
                            foreach ($amenities as $amenity): 
                                if (trim($amenity)): 
                            ?>
                                <div class="col-md-6 mb-2">
                                    <i class="fas fa-check text-success"></i> <?php echo htmlspecialchars(trim($amenity)); ?>
                                </div>
                            <?php endif; endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Reviews Section -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">
                        <i class="fas fa-star text-warning"></i> Reviews
                        <?php if ($avg_rating > 0): ?>
                            <span class="badge bg-warning text-dark"><?php echo round($avg_rating, 1); ?>/5</span>
                        <?php endif; ?>
                    </h5>
                    
                    <?php if (empty($reviews)): ?>
                        <p class="text-muted">No reviews yet. Be the first to review!</p>
                    <?php else: ?>
                        <?php foreach ($reviews as $review): ?>
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex justify-content-between">
                                    <strong><?php echo htmlspecialchars($review['name']); ?></strong>
                                    <small class="text-muted"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></small>
                                </div>
                                <div class="text-warning small mb-2">
                                    <?php for ($i = 0; $i < $review['rating']; $i++): ?>
                                        <i class="fas fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                                <p class="mb-0 text-muted"><?php echo htmlspecialchars($review['comment']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Booking Card -->
            <div class="card shadow-sm border-0 rounded-3 sticky-top mb-4" style="top: 20px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Book This Property</h5>
                    
                    <?php if (isset($wishlist_error)): ?>
                        <div class="alert alert-warning alert-sm"><?php echo $wishlist_error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="user/create-booking.php?property_id=<?php echo $property_id; ?>">
                        <div class="mb-3">
                            <label class="form-label fw-500">Check-in Date</label>
                            <input type="date" class="form-control" name="check_in_date" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-500">Check-out Date</label>
                            <input type="date" class="form-control" name="check_out_date" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-500">Number of Guests</label>
                            <input type="number" class="form-control" name="num_guests" value="1" min="1" required>
                        </div>
                        
                        <?php if ($logged_in): ?>
                            <button type="submit" class="btn btn-primary btn-lg w-100 mb-2">
                                <i class="fas fa-calendar"></i> Book Now
                            </button>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary btn-lg w-100 mb-2">
                                <i class="fas fa-sign-in-alt"></i> Login to Book
                            </a>
                        <?php endif; ?>
                    </form>
                    
                    <!-- Wishlist Button -->
                    <form method="POST" class="d-grid">
                        <?php if ($in_wishlist): ?>
                            <button type="submit" name="remove_wishlist" class="btn btn-outline-danger">
                                <i class="fas fa-heart"></i> Remove from Wishlist
                            </button>
                        <?php else: ?>
                            <button type="submit" name="add_wishlist" class="btn btn-outline-primary">
                                <i class="far fa-heart"></i> Add to Wishlist
                            </button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
            
            <!-- Contact Card -->
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-user"></i> Property Owner
                    </h5>
                    
                    <?php 
                    $owner = getUserById($property['user_id']);
                    if ($owner): 
                    ?>
                        <p class="fw-500"><?php echo htmlspecialchars($owner['name']); ?></p>
                        <p class="text-muted small mb-2">
                            <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($owner['email']); ?>
                        </p>
                        <?php if ($owner['phone']): ?>
                            <p class="text-muted small">
                                <i class="fas fa-phone"></i> <?php echo htmlspecialchars($owner['phone']); ?>
                            </p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
