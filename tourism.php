<?php
require_once 'includes/db.php';

// Get filter
$city = isset($_GET['city']) ? sanitize($_GET['city']) : '';
$category = isset($_GET['category']) ? sanitize($_GET['category']) : '';

// Build query
$query = "SELECT * FROM tourist_places";
$conditions = [];

if (!empty($city)) {
    $conditions[] = "(city LIKE '%$city%' OR location LIKE '%$city%')";
}

if (!empty($category)) {
    $conditions[] = "category = '$category'";
}

if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$query .= " LIMIT 50";

$tourist_places = $conn->query($query)->fetch_all(MYSQLI_ASSOC);

// Get hotels
$hotels = $conn->query("SELECT * FROM hotels LIMIT 20")->fetch_all(MYSQLI_ASSOC);
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-5">
    <!-- Hero Section -->
    <div class="mb-5">
        <h1 class="display-4 fw-bold mb-3">
            <i class="fas fa-plane"></i> Explore & Travel
        </h1>
        <p class="lead text-muted">Discover amazing tourist destinations and hotels worldwide</p>
    </div>
    
    <!-- Tabs -->
    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tourist-tab" data-bs-toggle="tab" data-bs-target="#tourist-pane" type="button" role="tab">
                <i class="fas fa-landmark"></i> Tourist Places
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="hotels-tab" data-bs-toggle="tab" data-bs-target="#hotels-pane" type="button" role="tab">
                <i class="fas fa-hotel"></i> Hotels
            </button>
        </li>
    </ul>
    
    <div class="tab-content">
        <!-- Tourist Places Tab -->
        <div class="tab-pane fade show active" id="tourist-pane" role="tabpanel">
            <!-- Filters -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <form method="GET" class="row g-3">
                        <div class="col-md-6">
                            <input type="text" name="city" class="form-control form-control-lg" placeholder="Search by city..." value="<?php echo htmlspecialchars($city); ?>">
                        </div>
                        <div class="col-md-4">
                            <select name="category" class="form-select form-select-lg">
                                <option value="">All Categories</option>
                                <option value="monument" <?php echo $category == 'monument' ? 'selected' : ''; ?>>Monument</option>
                                <option value="museum" <?php echo $category == 'museum' ? 'selected' : ''; ?>>Museum</option>
                                <option value="nature" <?php echo $category == 'nature' ? 'selected' : ''; ?>>Nature</option>
                                <option value="beach" <?php echo $category == 'beach' ? 'selected' : ''; ?>>Beach</option>
                                <option value="adventure" <?php echo $category == 'adventure' ? 'selected' : ''; ?>>Adventure</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Places Grid -->
            <div class="row g-4">
                <?php if (empty($tourist_places)): ?>
                    <div class="col-12">
                        <div class="alert alert-info">No tourist places found. Try different filters.</div>
                    </div>
                <?php else: ?>
                    <?php foreach ($tourist_places as $place): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card tourist-card shadow-sm border-0 rounded-3 h-100 hover-lift">
                                <img src="<?php echo htmlspecialchars($place['image'] ?? 'https://via.placeholder.com/400x250'); ?>" 
                                     class="card-img-top" alt="<?php echo htmlspecialchars($place['name']); ?>" 
                                     style="height: 200px; object-fit: cover;">
                                
                                <div class="card-body">
                                    <h6 class="card-title fw-bold"><?php echo htmlspecialchars($place['name']); ?></h6>
                                    
                                    <p class="text-muted small mb-2">
                                        <i class="fas fa-map-marker-alt"></i> 
                                        <?php echo htmlspecialchars($place['city'] ?? $place['location']); ?>
                                    </p>
                                    
                                    <p class="card-text text-muted small">
                                        <?php echo htmlspecialchars(substr($place['description'], 0, 80)); ?>...
                                    </p>
                                    
                                    <div class="mb-3">
                                        <span class="badge bg-primary"><?php echo htmlspecialchars($place['category'] ?? 'Attraction'); ?></span>
                                    </div>
                                    
                                    <button class="btn btn-sm btn-primary w-100" data-bs-toggle="modal" data-bs-target="#placeModal<?php echo $place['id']; ?>">
                                        View Details
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Place Modal -->
                        <div class="modal fade" id="placeModal<?php echo $place['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><?php echo htmlspecialchars($place['name']); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <img src="<?php echo htmlspecialchars($place['image']); ?>" class="img-fluid mb-3 rounded" alt="">
                                        
                                        <p class="text-muted small mb-2">
                                            <i class="fas fa-map-marker-alt"></i> 
                                            <?php echo htmlspecialchars($place['location']); ?>
                                        </p>
                                        
                                        <p><?php echo htmlspecialchars($place['description']); ?></p>
                                        
                                        <div class="row">
                                            <?php if ($place['opening_hours']): ?>
                                                <div class="col-md-6 mb-3">
                                                    <h6 class="fw-bold">Opening Hours</h6>
                                                    <p class="text-muted"><?php echo htmlspecialchars($place['opening_hours']); ?></p>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if ($place['entry_fee']): ?>
                                                <div class="col-md-6 mb-3">
                                                    <h6 class="fw-bold">Entry Fee</h6>
                                                    <p class="text-muted"><?php echo htmlspecialchars($place['entry_fee']); ?></p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Hotels Tab -->
        <div class="tab-pane fade" id="hotels-pane" role="tabpanel">
            <div class="row g-4">
                <?php if (empty($hotels)): ?>
                    <div class="col-12">
                        <div class="alert alert-info">No hotels found.</div>
                    </div>
                <?php else: ?>
                    <?php foreach ($hotels as $hotel): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card hotel-card shadow-sm border-0 rounded-3 h-100 hover-lift">
                                <img src="<?php echo htmlspecialchars($hotel['image'] ?? 'https://via.placeholder.com/400x200'); ?>" 
                                     class="card-img-top" alt="<?php echo htmlspecialchars($hotel['name']); ?>" 
                                     style="height: 200px; object-fit: cover;">
                                
                                <div class="card-body">
                                    <h6 class="card-title fw-bold"><?php echo htmlspecialchars($hotel['name']); ?></h6>
                                    
                                    <p class="text-muted small mb-2">
                                        <i class="fas fa-map-marker-alt"></i> 
                                        <?php echo htmlspecialchars($hotel['city'] ?? $hotel['location']); ?>
                                    </p>
                                    
                                    <p class="text-muted small mb-3">
                                        <?php echo htmlspecialchars(substr($hotel['description'], 0, 60)); ?>...
                                    </p>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="text-primary fw-bold mb-0">$<?php echo number_format($hotel['price'], 0); ?>/night</p>
                                            <p class="text-warning small mb-0">
                                                <i class="fas fa-star"></i> <?php echo $hotel['rating'] ?? '4.5'; ?>/5
                                            </p>
                                        </div>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#hotelModal<?php echo $hotel['id']; ?>">
                                            Details
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Hotel Modal -->
                        <div class="modal fade" id="hotelModal<?php echo $hotel['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><?php echo htmlspecialchars($hotel['name']); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <img src="<?php echo htmlspecialchars($hotel['image']); ?>" class="img-fluid mb-3 rounded" alt="">
                                        
                                        <p class="text-muted small mb-2">
                                            <i class="fas fa-map-marker-alt"></i> 
                                            <?php echo htmlspecialchars($hotel['location']); ?>
                                        </p>
                                        
                                        <p><?php echo htmlspecialchars($hotel['description']); ?></p>
                                        
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <h6 class="fw-bold">Price</h6>
                                                <p class="text-primary fw-bold">$<?php echo number_format($hotel['price'], 0); ?>/night</p>
                                            </div>
                                            
                                            <div class="col-md-4 mb-3">
                                                <h6 class="fw-bold">Rating</h6>
                                                <p class="text-warning"><i class="fas fa-star"></i> <?php echo $hotel['rating'] ?? '4.5'; ?>/5</p>
                                            </div>
                                            
                                            <div class="col-md-4 mb-3">
                                                <h6 class="fw-bold">Contact</h6>
                                                <p class="text-muted"><?php echo htmlspecialchars($hotel['contact'] ?? 'N/A'); ?></p>
                                            </div>
                                        </div>
                                        
                                        <?php if ($hotel['website']): ?>
                                            <a href="<?php echo htmlspecialchars($hotel['website']); ?>" target="_blank" class="btn btn-primary w-100">
                                                Visit Website
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
