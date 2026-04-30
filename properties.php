<?php
require_once 'includes/db.php';

// Get filters
$city = isset($_GET['city']) ? sanitize($_GET['city']) : '';
$type = isset($_GET['type']) ? sanitize($_GET['type']) : '';
$category = isset($_GET['category']) ? sanitize($_GET['category']) : '';
$min_price = isset($_GET['min_price']) ? (int)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 999999;

// Build query
$query = "SELECT * FROM properties WHERE status = 'active'";
$params = [];
$types = '';

if (!empty($city)) {
    $query .= " AND (city LIKE ? OR location LIKE ?)";
    $city_search = "%$city%";
    $params[] = $city_search;
    $params[] = $city_search;
    $types .= 'ss';
}

if (!empty($type)) {
    $query .= " AND type = ?";
    $params[] = $type;
    $types .= 's';
}

if (!empty($category)) {
    $query .= " AND category = ?";
    $params[] = $category;
    $types .= 's';
}

$query .= " AND price BETWEEN ? AND ?";
$params[] = $min_price;
$params[] = $max_price;
$types .= 'ii';

$query .= " ORDER BY created_at DESC LIMIT 50";

// Execute query with prepared statement
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$properties = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-4">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">
                        <i class="fas fa-filter"></i> Filters
                    </h5>
                    
                    <form method="GET" class="filter-form">
                        <!-- City Filter -->
                        <div class="mb-4">
                            <label class="form-label fw-500">City</label>
                            <input type="text" class="form-control" name="city" value="<?php echo htmlspecialchars($city); ?>" placeholder="Enter city name">
                        </div>
                        
                        <!-- Type Filter -->
                        <div class="mb-4">
                            <label class="form-label fw-500">Type</label>
                            <select class="form-select" name="type">
                                <option value="">All Types</option>
                                <option value="rent" <?php echo $type == 'rent' ? 'selected' : ''; ?>>Rent</option>
                                <option value="sell" <?php echo $type == 'sell' ? 'selected' : ''; ?>>Sell</option>
                            </select>
                        </div>
                        
                        <!-- Category Filter -->
                        <div class="mb-4">
                            <label class="form-label fw-500">Category</label>
                            <select class="form-select" name="category">
                                <option value="">All Categories</option>
                                <option value="apartment" <?php echo $category == 'apartment' ? 'selected' : ''; ?>>Apartment</option>
                                <option value="house" <?php echo $category == 'house' ? 'selected' : ''; ?>>House</option>
                                <option value="hostel" <?php echo $category == 'hostel' ? 'selected' : ''; ?>>Hostel</option>
                                <option value="villa" <?php echo $category == 'villa' ? 'selected' : ''; ?>>Villa</option>
                                <option value="studio" <?php echo $category == 'studio' ? 'selected' : ''; ?>>Studio</option>
                            </select>
                        </div>
                        
                        <!-- Price Range -->
                        <div class="mb-4">
                            <label class="form-label fw-500">Price Range</label>
                            <div class="input-group mb-2">
                                <input type="number" class="form-control" name="min_price" value="<?php echo $min_price; ?>" placeholder="Min">
                                <span class="input-group-text">-</span>
                                <input type="number" class="form-control" name="max_price" value="<?php echo $max_price; ?>" placeholder="Max">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i> Apply Filters
                        </button>
                        <a href="properties.php" class="btn btn-outline-secondary w-100 mt-2">Reset</a>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Properties Grid -->
        <div class="col-md-9">
            <div class="mb-4">
                <h3 class="fw-bold">
                    <i class="fas fa-building"></i> Properties
                    <span class="badge bg-primary"><?php echo count($properties); ?></span>
                </h3>
            </div>
            
            <?php if (empty($properties)): ?>
                <div class="alert alert-info" role="alert">
                    <i class="fas fa-info-circle"></i> No properties found matching your criteria. Try adjusting your filters.
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($properties as $property): ?>
                        <div class="col-md-6 mb-4">
                            <div class="card property-card shadow-sm border-0 rounded-3 h-100 hover-lift">
                                <div class="property-image-wrapper position-relative">
                                    <img src="<?php echo htmlspecialchars($property['image'] ?? 'https://via.placeholder.com/400x250'); ?>" 
                                         class="card-img-top" alt="<?php echo htmlspecialchars($property['title']); ?>" 
                                         style="height: 250px; object-fit: cover;">
                                    <span class="badge bg-primary position-absolute top-0 end-0 m-3">
                                        <?php echo ucfirst($property['type']); ?>
                                    </span>
                                    <span class="badge bg-success position-absolute bottom-0 end-0 m-3">
                                        <?php echo ucfirst($property['category']); ?>
                                    </span>
                                </div>
                                
                                <div class="card-body">
                                    <h6 class="card-title fw-bold"><?php echo htmlspecialchars($property['title']); ?></h6>
                                    
                                    <p class="text-muted small mb-2">
                                        <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['location']); ?>
                                    </p>
                                    
                                    <p class="card-text text-muted small mb-3">
                                        <?php echo htmlspecialchars(substr($property['description'], 0, 100)); ?>...
                                    </p>
                                    
                                    <div class="row mb-3 text-muted small">
                                        <?php if ($property['bedrooms']): ?>
                                            <div class="col-6">
                                                <i class="fas fa-bed"></i> <?php echo $property['bedrooms']; ?> Bedrooms
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($property['bathrooms']): ?>
                                            <div class="col-6">
                                                <i class="fas fa-bath"></i> <?php echo $property['bathrooms']; ?> Bathrooms
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                        <h5 class="text-primary fw-bold mb-0">$<?php echo number_format($property['price'], 0); ?></h5>
                                        <a href="property-details.php?id=<?php echo $property['id']; ?>" class="btn btn-sm btn-primary">
                                            View Details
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
</div>

<?php include 'includes/footer.php'; ?>
