<?php
require_once '../includes/db.php';

if (!$logged_in) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user = getUserById($user_id);

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $city = sanitize($_POST['city']);
    $country = sanitize($_POST['country']);
    $bio = sanitize($_POST['bio']);
    
    $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, phone = ?, city = ?, country = ?, bio = ? WHERE id = ?");
    $stmt->bind_param("ssssssi", $name, $email, $phone, $city, $country, $bio, $user_id);
    
    if ($stmt->execute()) {
        $success = 'Profile updated successfully!';
        $_SESSION['user_name'] = $name;
        // Refresh user data
        $user = getUserById($user_id);
    } else {
        $error = 'Error updating profile';
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 p-5">
        <h2 class="fw-bold mb-4">
            <i class="fas fa-user"></i> My Profile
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
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-500">Full Name</label>
                            <input type="text" class="form-control form-control-lg" name="name" 
                                   value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-500">Email Address</label>
                            <input type="email" class="form-control form-control-lg" name="email" 
                                   value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-500">Phone Number</label>
                            <input type="tel" class="form-control form-control-lg" name="phone" 
                                   value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label fw-500">City</label>
                            <input type="text" class="form-control form-control-lg" name="city" 
                                   value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>">
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label fw-500">Country</label>
                            <input type="text" class="form-control form-control-lg" name="country" 
                                   value="<?php echo htmlspecialchars($user['country'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-500">Bio</label>
                        <textarea class="form-control form-control-lg" name="bio" rows="5"><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
