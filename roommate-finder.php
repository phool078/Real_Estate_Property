<?php
require_once 'includes/db.php';

if (!$logged_in) {
    header('Location: login.php');
    exit;
}

// Get current user's roommate profile
$user_id = $_SESSION['user_id'];
$my_profile = $conn->query("SELECT * FROM roommates WHERE user_id = $user_id")->fetch_assoc();

// Get all roommate profiles except current user
$all_roommates = $conn->query("
    SELECT r.*, u.name, u.profile_image 
    FROM roommates r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.user_id != $user_id AND r.status = 'active' 
    LIMIT 20
")->fetch_all(MYSQLI_ASSOC);

// Function to calculate compatibility
function getCompatibilityScore($user_profile, $other_profile) {
    $score = 0;
    
    // Budget compatibility (30%)
    $budget_diff = abs($user_profile['budget'] - $other_profile['budget']);
    $max_diff = max($user_profile['budget'], $other_profile['budget']);
    if ($max_diff > 0) {
        $budget_score = ((max_diff - $budget_diff) / $max_diff) * 30;
        $score += $budget_score;
    }
    
    // Location compatibility (40%)
    if (strtolower(trim($user_profile['location'])) === strtolower(trim($other_profile['location']))) {
        $score += 40;
    }
    
    // Lifestyle compatibility (30%)
    if (strtolower(trim($user_profile['lifestyle'])) === strtolower(trim($other_profile['lifestyle']))) {
        $score += 30;
    }
    
    return round($score);
}

// Get matches with scores
$matches = [];
if ($my_profile) {
    foreach ($all_roommates as $roommate) {
        $compatibility_score = getCompatibilityScore($my_profile, $roommate);
        $roommate['compatibility'] = $compatibility_score;
        $matches[] = $roommate;
    }
    
    // Sort by compatibility score
    usort($matches, function($a, $b) {
        return $b['compatibility'] <=> $a['compatibility'];
    });
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-5">
    <!-- My Profile Section -->
    <div class="mb-5">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="fw-bold mb-3">
                    <i class="fas fa-users"></i> Roommate Finder
                </h2>
                <p class="text-muted">Find your perfect roommate based on lifestyle, budget, and location</p>
            </div>
            <?php if (!$my_profile): ?>
                <div class="col-md-4 text-end">
                    <a href="user/roommate-profile.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus"></i> Create Your Profile
                    </a>
                </div>
            <?php else: ?>
                <div class="col-md-4 text-end">
                    <a href="user/roommate-profile.php" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-edit"></i> Edit Profile
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Profile Card -->
    <?php if ($my_profile): ?>
        <div class="card shadow-sm border-0 rounded-3 mb-5">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Your Profile</h5>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <p class="text-muted small">Budget</p>
                        <h6 class="fw-bold text-primary">$<?php echo number_format($my_profile['budget'], 0); ?>/month</h6>
                    </div>
                    <div class="col-md-3 mb-3">
                        <p class="text-muted small">Location</p>
                        <h6 class="fw-bold"><?php echo htmlspecialchars($my_profile['location']); ?></h6>
                    </div>
                    <div class="col-md-3 mb-3">
                        <p class="text-muted small">Lifestyle</p>
                        <h6 class="fw-bold"><?php echo htmlspecialchars($my_profile['lifestyle']); ?></h6>
                    </div>
                    <div class="col-md-3 mb-3">
                        <p class="text-muted small">Gender</p>
                        <h6 class="fw-bold"><?php echo ucfirst($my_profile['gender']); ?></h6>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Matches -->
    <h3 class="fw-bold mb-4">
        <i class="fas fa-heart"></i> Your Matches
        <span class="badge bg-primary"><?php echo count($matches); ?></span>
    </h3>
    
    <?php if (empty($matches)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> 
            <?php echo $my_profile ? 'No matches found yet. Try updating your profile to see more matches.' : 'Create your profile to see potential roommate matches.'; ?>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($matches as $match): ?>
                <div class="col-md-6 mb-4">
                    <div class="card roommate-card shadow-sm border-0 rounded-3 h-100 hover-lift">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-start mb-3">
                                <div>
                                    <img src="<?php echo htmlspecialchars($match['profile_image'] ?? 'https://via.placeholder.com/60x60'); ?>" 
                                         alt="<?php echo htmlspecialchars($match['name']); ?>" 
                                         class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($match['name']); ?></h6>
                                    <p class="text-muted small mb-0"><?php echo htmlspecialchars($match['occupation'] ?? 'Professional'); ?></p>
                                </div>
                                <div class="text-end">
                                    <div class="compatibility-badge bg-success text-white rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px; font-size: 18px; font-weight: bold;">
                                        <?php echo $match['compatibility']; ?>%
                                    </div>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <div class="row text-muted small mb-3">
                                <div class="col-6">
                                    <p class="mb-2">
                                        <i class="fas fa-money-bill text-primary"></i> 
                                        $<?php echo number_format($match['budget'], 0); ?>/month
                                    </p>
                                    <p class="mb-0">
                                        <i class="fas fa-map-marker-alt text-primary"></i> 
                                        <?php echo htmlspecialchars($match['location']); ?>
                                    </p>
                                </div>
                                <div class="col-6">
                                    <p class="mb-2">
                                        <i class="fas fa-smile text-primary"></i> 
                                        <?php echo htmlspecialchars($match['lifestyle']); ?>
                                    </p>
                                    <p class="mb-0">
                                        <i class="fas fa-venus-mars text-primary"></i> 
                                        <?php echo ucfirst($match['gender']); ?>
                                    </p>
                                </div>
                            </div>
                            
                            <?php if ($match['bio']): ?>
                                <p class="text-muted small mb-3">
                                    <?php echo htmlspecialchars(substr($match['bio'], 0, 80)); ?>...
                                </p>
                            <?php endif; ?>
                            
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#messageModal<?php echo $match['user_id']; ?>">
                                    <i class="fas fa-envelope"></i> Send Message
                                </button>
                                <a href="user/roommate-profile.php?view=<?php echo $match['user_id']; ?>" class="btn btn-outline-primary">
                                    View Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Message Modal -->
                <div class="modal fade" id="messageModal<?php echo $match['user_id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Message <?php echo htmlspecialchars($match['name']); ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form method="POST" action="user/send-roommate-message.php">
                                    <input type="hidden" name="recipient_id" value="<?php echo $match['user_id']; ?>">
                                    <div class="mb-3">
                                        <label class="form-label">Message</label>
                                        <textarea class="form-control" name="message" rows="5" required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">Send Message</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
