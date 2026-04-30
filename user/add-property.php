<?php
require_once '../includes/db.php';

if (!$logged_in) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $location = sanitize($_POST['location']);
    $city = sanitize($_POST['city']);
    $country = sanitize($_POST['country']);
    $price = (float)$_POST['price'];
    $type = sanitize($_POST['type']);
    $category = sanitize($_POST['category']);
    $furnished = sanitize($_POST['furnished']);
    $bedrooms = (int)$_POST['bedrooms'];
    $bathrooms = (int)$_POST['bathrooms'];
    $area = (int)$_POST['area'];
    $amenities = sanitize($_POST['amenities']);
    $image = sanitize($_POST['image']);
    
    if (empty($title) || empty($description) || empty($location) || empty($price)) {
        $error = 'Please fill all required fields';
    } else {
        $stmt = $conn->prepare("INSERT INTO properties (user_id, title, description, location, city, country, price, type, category, furnished, bedrooms, bathrooms, area, amenities, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->bind_param("isssissssiiiis", $user_id, $title, $description, $location, $city, $country, $price, $type, $category, $furnished, $bedrooms, $bathrooms, $area, $amenities, $image);
        
        if ($stmt->execute()) {
            $success = 'Property added successfully!';
            header('refresh:2;url=my-properties.php');
        } else {
            $error = 'Error adding property';
        }
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 p-5">
        <h2 class="fw-bold mb-4">
            <i class="fas fa-plus"></i> Add New Property
        </h2>
        
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-5">
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <!-- Basic Info -->
                    <h5 class="fw-bold mb-3">Basic Information</h5>
                    
                    <div class="mb-4">
                        <label class="form-label fw-500">Property Title *</label>
                        <input type="text" class="form-control form-control-lg" name="title" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-500">Description *</label>
                        <textarea class="form-control form-control-lg" name="description" rows="5" required></textarea>
                    </div>
                    
                    <!-- Location -->
                    <h5 class="fw-bold mb-3 mt-5">Location</h5>
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-500">Address *</label>
                            <input type="text" class="form-control form-control-lg" name="location" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">City *</label>
                            <input type="text" class="form-control form-control-lg" name="city" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Country *</label>
                            <input type="text" class="form-control form-control-lg" name="country" required>
                        </div>
                    </div>
                    
                    <!-- Property Details -->
                    <h5 class="fw-bold mb-3 mt-5">Property Details</h5>
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-500">Price *</label>
                            <input type="number" class="form-control form-control-lg" name="price" step="0.01" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Type *</label>
                            <select class="form-select form-select-lg" name="type" required>
                                <option value="">Select type</option>
                                <option value="rent">Rent</option>
                                <option value="sell">Sell</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Category *</label>
                            <select class="form-select form-select-lg" name="category" required>
                                <option value="">Select category</option>
                                <option value="apartment">Apartment</option>
                                <option value="house">House</option>
                                <option value="hostel">Hostel</option>
                                <option value="villa">Villa</option>
                                <option value="studio">Studio</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-500">Bedrooms</label>
                            <input type="number" class="form-control form-control-lg" name="bedrooms" min="0" value="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Bathrooms</label>
                            <input type="number" class="form-control form-control-lg" name="bathrooms" min="0" value="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Area (sqm)</label>
                            <input type="number" class="form-control form-control-lg" name="area" min="0" value="0">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-500">Furnished</label>
                        <select class="form-select form-select-lg" name="furnished">
                            <option value="no">Not Furnished</option>
                            <option value="partially">Partially Furnished</option>
                            <option value="yes">Fully Furnished</option>
                        </select>
                    </div>
                    
                    <!-- Amenities -->
                    <h5 class="fw-bold mb-3 mt-5">Amenities</h5>
                    
                    <div class="mb-4">
                        <label class="form-label fw-500">Amenities (comma separated)</label>
                        <textarea class="form-control form-control-lg" name="amenities" rows="3" placeholder="WiFi, TV, Kitchen, Gym, Pool, ..."></textarea>
                    </div>
                    
                    <!-- Image -->
                    <h5 class="fw-bold mb-3 mt-5">Image</h5>
                    
                    <div class="mb-4">
                        <label class="form-label fw-500">Image URL</label>
                        <input type="url" class="form-control form-control-lg" name="image" placeholder="https://images.unsplash.com/photo-...">
                        <small class="text-muted">Use URLs from Unsplash or Pexels</small>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Add Property
                        </button>
                        <a href="my-properties.php" class="btn btn-outline-secondary btn-lg">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
