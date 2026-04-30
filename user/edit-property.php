<?php
require_once '../includes/db.php';

if (!$logged_in) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$property_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($property_id <= 0) {
    header('Location: my-properties.php');
    exit;
}

// Check if user owns this property
$property = $conn->query("SELECT * FROM properties WHERE id = $property_id AND user_id = $user_id")->fetch_assoc();

if (!$property) {
    header('Location: my-properties.php');
    exit;
}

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
    $status = sanitize($_POST['status']);
    
    if (empty($title) || empty($description) || empty($location) || empty($price)) {
        $error = 'Please fill all required fields';
    } else {
        $stmt = $conn->prepare("UPDATE properties SET title = ?, description = ?, location = ?, city = ?, country = ?, price = ?, type = ?, category = ?, furnished = ?, bedrooms = ?, bathrooms = ?, area = ?, amenities = ?, image = ?, status = ? WHERE id = ? AND user_id = ?");
        
        $stmt->bind_param("sssissssiiiisii", $title, $description, $location, $city, $country, $price, $type, $category, $furnished, $bedrooms, $bathrooms, $area, $amenities, $image, $status, $property_id, $user_id);
        
        if ($stmt->execute()) {
            $success = 'Property updated successfully!';
            // Refresh property data
            $property = $conn->query("SELECT * FROM properties WHERE id = $property_id AND user_id = $user_id")->fetch_assoc();
        } else {
            $error = 'Error updating property';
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
            <i class="fas fa-edit"></i> Edit Property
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
                        <input type="text" class="form-control form-control-lg" name="title" value="<?php echo htmlspecialchars($property['title']); ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-500">Description *</label>
                        <textarea class="form-control form-control-lg" name="description" rows="5" required><?php echo htmlspecialchars($property['description']); ?></textarea>
                    </div>
                    
                    <!-- Location -->
                    <h5 class="fw-bold mb-3 mt-5">Location</h5>
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-500">Address *</label>
                            <input type="text" class="form-control form-control-lg" name="location" value="<?php echo htmlspecialchars($property['location']); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">City *</label>
                            <input type="text" class="form-control form-control-lg" name="city" value="<?php echo htmlspecialchars($property['city']); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Country *</label>
                            <input type="text" class="form-control form-control-lg" name="country" value="<?php echo htmlspecialchars($property['country']); ?>" required>
                        </div>
                    </div>
                    
                    <!-- Property Details -->
                    <h5 class="fw-bold mb-3 mt-5">Property Details</h5>
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-500">Price *</label>
                            <input type="number" class="form-control form-control-lg" name="price" step="0.01" value="<?php echo $property['price']; ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Type *</label>
                            <select class="form-select form-select-lg" name="type" required>
                                <option value="rent" <?php echo $property['type'] == 'rent' ? 'selected' : ''; ?>>Rent</option>
                                <option value="sell" <?php echo $property['type'] == 'sell' ? 'selected' : ''; ?>>Sell</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Category *</label>
                            <select class="form-select form-select-lg" name="category" required>
                                <option value="apartment" <?php echo $property['category'] == 'apartment' ? 'selected' : ''; ?>>Apartment</option>
                                <option value="house" <?php echo $property['category'] == 'house' ? 'selected' : ''; ?>>House</option>
                                <option value="hostel" <?php echo $property['category'] == 'hostel' ? 'selected' : ''; ?>>Hostel</option>
                                <option value="villa" <?php echo $property['category'] == 'villa' ? 'selected' : ''; ?>>Villa</option>
                                <option value="studio" <?php echo $property['category'] == 'studio' ? 'selected' : ''; ?>>Studio</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-500">Bedrooms</label>
                            <input type="number" class="form-control form-control-lg" name="bedrooms" min="0" value="<?php echo $property['bedrooms'] ?? 0; ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Bathrooms</label>
                            <input type="number" class="form-control form-control-lg" name="bathrooms" min="0" value="<?php echo $property['bathrooms'] ?? 0; ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Area (sqm)</label>
                            <input type="number" class="form-control form-control-lg" name="area" min="0" value="<?php echo $property['area'] ?? 0; ?>">
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-500">Furnished</label>
                            <select class="form-select form-select-lg" name="furnished">
                                <option value="no" <?php echo $property['furnished'] == 'no' ? 'selected' : ''; ?>>Not Furnished</option>
                                <option value="partially" <?php echo $property['furnished'] == 'partially' ? 'selected' : ''; ?>>Partially Furnished</option>
                                <option value="yes" <?php echo $property['furnished'] == 'yes' ? 'selected' : ''; ?>>Fully Furnished</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Status</label>
                            <select class="form-select form-select-lg" name="status">
                                <option value="active" <?php echo $property['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $property['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                <option value="sold" <?php echo $property['status'] == 'sold' ? 'selected' : ''; ?>>Sold</option>
                                <option value="rented" <?php echo $property['status'] == 'rented' ? 'selected' : ''; ?>>Rented</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Amenities -->
                    <h5 class="fw-bold mb-3 mt-5">Amenities</h5>
                    
                    <div class="mb-4">
                        <label class="form-label fw-500">Amenities (comma separated)</label>
                        <textarea class="form-control form-control-lg" name="amenities" rows="3"><?php echo htmlspecialchars($property['amenities'] ?? ''); ?></textarea>
                    </div>
                    
                    <!-- Image -->
                    <h5 class="fw-bold mb-3 mt-5">Image</h5>
                    
                    <div class="mb-4">
                        <label class="form-label fw-500">Image URL</label>
                        <input type="url" class="form-control form-control-lg" name="image" value="<?php echo htmlspecialchars($property['image'] ?? ''); ?>">
                        <small class="text-muted">Use URLs from Unsplash or Pexels</small>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                        <a href="my-properties.php" class="btn btn-outline-secondary btn-lg">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
