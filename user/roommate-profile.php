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

// Get or create roommate profile
$roommate_profile = $conn->query("SELECT * FROM roommates WHERE user_id = $user_id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $budget = (int)$_POST['budget'];
    $location = sanitize($_POST['location']);
    $lifestyle = sanitize($_POST['lifestyle']);
    $gender = sanitize($_POST['gender']);
    $bio = sanitize($_POST['bio']);
    
    if ($roommate_profile) {
        // Update existing profile
        $stmt = $conn->prepare("UPDATE roommates SET budget = ?, location = ?, lifestyle = ?, gender = ?, bio = ? WHERE user_id = ?");
        $stmt->bind_param("issss", $budget, $location, $lifestyle, $gender, $user_id);
        $stmt->execute();
        $success = 'Profile updated successfully!';
    } else {
        // Create new profile
        $stmt = $conn->prepare("INSERT INTO roommates (user_id, budget, location, lifestyle, gender, bio) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $user_id, $budget, $location, $lifestyle, $gender, $bio);
        $stmt->execute();
        $success = 'Profile created successfully!';
    }
    
    // Refresh profile data
    $roommate_profile = $conn->query("SELECT * FROM roommates WHERE user_id = $user_id")->fetch_assoc();
}
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 p-5">
        <h2 class="fw-bold mb-4">
            <i class="fas fa-users"></i> Roommate Profile
        </h2>
        
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-5">
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-500">Monthly Budget ($)</label>
                            <input type="number" class="form-control form-control-lg" name="budget" 
                                   value="<?php echo $roommate_profile['budget'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-500">Preferred Location</label>
                            <input type="text" class="form-control form-control-lg" name="location" 
                                   value="<?php echo htmlspecialchars($roommate_profile['location'] ?? ''); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-500">Lifestyle</label>
                            <select class="form-select form-select-lg" name="lifestyle" required>
                                <option value="">Select lifestyle</option>
                                <option value="quiet" <?php echo ($roommate_profile['lifestyle'] ?? '') == 'quiet' ? 'selected' : ''; ?>>Quiet & studious</option>
                                <option value="social" <?php echo ($roommate_profile['lifestyle'] ?? '') == 'social' ? 'selected' : ''; ?>>Social & outgoing</option>
                                <option value="balanced" <?php echo ($roommate_profile['lifestyle'] ?? '') == 'balanced' ? 'selected' : ''; ?>>Balanced</option>
                                <option value="party" <?php echo ($roommate_profile['lifestyle'] ?? '') == 'party' ? 'selected' : ''; ?>>Fun-loving</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-500">Gender Preference</label>
                            <select class="form-select form-select-lg" name="gender" required>
                                <option value="">Select preference</option>
                                <option value="male" <?php echo ($roommate_profile['gender'] ?? '') == 'male' ? 'selected' : ''; ?>>Male</option>
                                <option value="female" <?php echo ($roommate_profile['gender'] ?? '') == 'female' ? 'selected' : ''; ?>>Female</option>
                                <option value="any" <?php echo ($roommate_profile['gender'] ?? '') == 'any' ? 'selected' : ''; ?>>Any</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-500">About You</label>
                        <textarea class="form-control form-control-lg" name="bio" rows="5" 
                                  placeholder="Tell us about yourself..."><?php echo htmlspecialchars($roommate_profile['bio'] ?? ''); ?></textarea>
                        <small class="text-muted">Share your interests, work, and what you're looking for in a roommate</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i> 
                        <?php echo $roommate_profile ? 'Update Profile' : 'Create Profile'; ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
