<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once 'includes/db.php';

// Initialize variables
$featured_properties = [];
$featured_hotels = [];

// Only query if database is connected
if (!isset($db_error) || !$db_error) {
    // Get featured properties
    if ($conn && !$conn->connect_error) {
        $featured_properties_result = $conn->query("
            SELECT * FROM properties 
            WHERE status = 'active' 
            ORDER BY created_at DESC 
            LIMIT 6
        ");
        $featured_properties = $featured_properties_result ? $featured_properties_result->fetch_all(MYSQLI_ASSOC) : [];

        // Get featured hotels
        $featured_hotels_result = $conn->query("
            SELECT * FROM hotels 
            LIMIT 4
        ");
        $featured_hotels = $featured_hotels_result ? $featured_hotels_result->fetch_all(MYSQLI_ASSOC) : [];
    }
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!-- Hero Section -->
<div class="hero-section" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 100px 20px; text-align: center;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-4 fade-in">
            Find Your Perfect Home, Anywhere in the World
        </h1>
        <p class="lead mb-4 fade-in" style="animation-delay: 0.2s;">
            Explore properties, find roommates, and discover amazing travel destinations
        </p>
        
        <div class="row g-3 justify-content-center slide-up" style="animation-delay: 0.4s;">
            <div class="col-md-8">
                <form method="GET" action="properties.php" class="search-form">
                    <div class="input-group input-group-lg">
                        <input type="text" class="form-control" name="city" placeholder="Search by city...">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Why Choose StaySmart?</h2>
        
        <div class="row g-4">
            <div class="col-md-3 text-center feature-card">
                <div class="mb-3">
                    <i class="fas fa-home fa-3x text-primary"></i>
                </div>
                <h5 class="fw-bold">Verified Properties</h5>
                <p class="text-muted">Thousands of verified properties worldwide</p>
            </div>
            
            <div class="col-md-3 text-center feature-card">
                <div class="mb-3">
                    <i class="fas fa-users fa-3x text-primary"></i>
                </div>
                <h5 class="fw-bold">Find Roommates</h5>
                <p class="text-muted">Smart matching based on lifestyle & budget</p>
            </div>
            
            <div class="col-md-3 text-center feature-card">
                <div class="mb-3">
                    <i class="fas fa-shield-alt fa-3x text-primary"></i>
                </div>
                <h5 class="fw-bold">Secure & Safe</h5>
                <p class="text-muted">Your safety and privacy are our priority</p>
            </div>
            
            <div class="col-md-3 text-center feature-card">
                <div class="mb-3">
                    <i class="fas fa-globe fa-3x text-primary"></i>
                </div>
                <h5 class="fw-bold">Global Network</h5>
                <p class="text-muted">Connect with people across the globe</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Properties -->
<section class="py-5">
    <div class="container">
        <h2 class="fw-bold mb-5">Featured Properties</h2>
        
        <div class="row g-4">
            <?php foreach ($featured_properties as $property): ?>
                <div class="col-md-4 mb-4">
                    <div class="card property-card shadow-sm border-0 rounded-3 h-100 hover-lift">
                        <div class="property-image-wrapper">
                            <img src="<?php echo htmlspecialchars($property['image'] ?? 'https://via.placeholder.com/300x200'); ?>" 
                                 class="card-img-top" alt="<?php echo htmlspecialchars($property['title']); ?>" 
                                 style="height: 200px; object-fit: cover;">
                            <span class="badge bg-primary position-absolute top-0 end-0 m-3">
                                <?php echo ucfirst($property['type']); ?>
                            </span>
                        </div>
                        
                        <div class="card-body">
                            <h6 class="card-title fw-bold"><?php echo htmlspecialchars($property['title']); ?></h6>
                            <p class="text-muted small mb-2">
                                <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['location']); ?>
                            </p>
                            
                            <p class="card-text text-truncate text-muted small">
                                <?php echo htmlspecialchars(substr($property['description'], 0, 80)); ?>...
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <h5 class="text-primary fw-bold mb-0">$<?php echo number_format($property['price'], 0); ?></h5>
                                <a href="property-details.php?id=<?php echo $property['id']; ?>" class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="properties.php" class="btn btn-primary btn-lg">
                View All Properties <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Featured Hotels -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="fw-bold mb-5">Featured Hotels & Accommodations</h2>
        
        <div class="row g-4">
            <?php foreach ($featured_hotels as $hotel): ?>
                <div class="col-md-3 mb-4">
                    <div class="card hotel-card shadow-sm border-0 rounded-3 h-100 hover-lift">
                        <img src="<?php echo htmlspecialchars($hotel['image'] ?? 'https://via.placeholder.com/300x200'); ?>" 
                             class="card-img-top" alt="<?php echo htmlspecialchars($hotel['name']); ?>" 
                             style="height: 150px; object-fit: cover;">
                        
                        <div class="card-body">
                            <h6 class="card-title fw-bold"><?php echo htmlspecialchars($hotel['name']); ?></h6>
                            <p class="text-muted small mb-2">
                                <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($hotel['city'] ?? $hotel['location']); ?>
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="text-primary fw-bold">$<?php echo number_format($hotel['price'], 0); ?>/night</span>
                                <span class="text-warning">
                                    <i class="fas fa-star"></i> <?php echo $hotel['rating'] ?? '4.5'; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-5 bg-primary text-white text-center">
    <div class="container">
        <h2 class="fw-bold mb-3">Ready to Find Your Perfect Destination?</h2>
        <p class="lead mb-4">Join thousands of users finding their ideal homes worldwide</p>
        <div class="btn-group gap-3" role="group">
            <a href="properties.php" class="btn btn-light btn-lg">Browse Properties</a>
            <a href="roommate-finder.php" class="btn btn-outline-light btn-lg">Find Roommates</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
