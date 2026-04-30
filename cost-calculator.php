<?php
require_once 'includes/db.php';

if (!$logged_in) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$calculation_result = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $location = sanitize($_POST['location']);
    $budget = (int)$_POST['budget'];
    
    // Rough estimation algorithm based on location
    $rent = $budget * 0.4;  // 40% for rent
    $food = $budget * 0.2;  // 20% for food
    $transport = $budget * 0.15; // 15% for transport
    $utilities = $budget * 0.1;  // 10% for utilities
    $entertainment = $budget * 0.15; // 15% for entertainment
    $total = $rent + $food + $transport + $utilities + $entertainment;
    
    // Save to database
    $stmt = $conn->prepare("INSERT INTO cost_calculations (user_id, location, budget, rent, food, transport, utilities, entertainment, total) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isiddddd", $user_id, $location, $budget, $rent, $food, $transport, $utilities, $entertainment, $total);
    $stmt->execute();
    
    $calculation_result = [
        'location' => $location,
        'budget' => $budget,
        'rent' => $rent,
        'food' => $food,
        'transport' => $transport,
        'utilities' => $utilities,
        'entertainment' => $entertainment,
        'total' => $total
    ];
}

// Get user's calculation history
$history = $conn->query("SELECT * FROM cost_calculations WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-8 mb-4">
            <h2 class="fw-bold mb-4">
                <i class="fas fa-calculator text-primary"></i> Cost Calculator
            </h2>
            <p class="text-muted mb-4">Estimate your monthly living costs in different cities</p>
            
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-5">
                    <form method="POST">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-500">Select Location</label>
                                <input type="text" class="form-control form-control-lg" name="location" placeholder="e.g., New York, Paris, Tokyo" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-500">Monthly Budget ($)</label>
                                <input type="number" class="form-control form-control-lg" name="budget" placeholder="e.g., 2000" min="100" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-calculator"></i> Calculate Cost
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Results -->
            <?php if ($calculation_result): ?>
                <div class="card shadow-sm border-0 rounded-3 mt-4">
                    <div class="card-body p-5">
                        <h5 class="fw-bold mb-4">Cost Breakdown for <span class="text-primary"><?php echo htmlspecialchars($calculation_result['location']); ?></span></h5>
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <div class="cost-item p-3 rounded-3" style="background: #e0f7ff;">
                                    <p class="text-muted small mb-2">
                                        <i class="fas fa-home"></i> Rent (40%)
                                    </p>
                                    <h5 class="fw-bold text-primary mb-0">
                                        $<?php echo number_format($calculation_result['rent'], 2); ?>
                                    </h5>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="cost-item p-3 rounded-3" style="background: #fff3cd;">
                                    <p class="text-muted small mb-2">
                                        <i class="fas fa-utensils"></i> Food (20%)
                                    </p>
                                    <h5 class="fw-bold text-warning mb-0">
                                        $<?php echo number_format($calculation_result['food'], 2); ?>
                                    </h5>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="cost-item p-3 rounded-3" style="background: #d1ecf1;">
                                    <p class="text-muted small mb-2">
                                        <i class="fas fa-bus"></i> Transport (15%)
                                    </p>
                                    <h5 class="fw-bold text-info mb-0">
                                        $<?php echo number_format($calculation_result['transport'], 2); ?>
                                    </h5>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="cost-item p-3 rounded-3" style="background: #f0f0f0;">
                                    <p class="text-muted small mb-2">
                                        <i class="fas fa-lightbulb"></i> Utilities (10%)
                                    </p>
                                    <h5 class="fw-bold text-secondary mb-0">
                                        $<?php echo number_format($calculation_result['utilities'], 2); ?>
                                    </h5>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="cost-item p-3 rounded-3" style="background: #f8d7da;">
                                    <p class="text-muted small mb-2">
                                        <i class="fas fa-smile"></i> Entertainment (15%)
                                    </p>
                                    <h5 class="fw-bold text-danger mb-0">
                                        $<?php echo number_format($calculation_result['entertainment'], 2); ?>
                                    </h5>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="cost-item p-3 rounded-3" style="background: #d4edda;">
                                    <p class="text-muted small mb-2 fw-bold">
                                        <i class="fas fa-check-circle"></i> Total Estimated
                                    </p>
                                    <h5 class="fw-bold text-success mb-0">
                                        $<?php echo number_format($calculation_result['total'], 2); ?>/month
                                    </h5>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-lightbulb"></i> This is an estimated breakdown. Actual costs may vary based on personal lifestyle and local market rates.
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Info Card -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-info-circle text-primary"></i> How it Works
                    </h5>
                    
                    <p class="text-muted small">
                        Our calculator uses average cost percentages to help you estimate your monthly expenses:
                    </p>
                    
                    <ul class="list-unstyled text-muted small">
                        <li class="mb-2"><strong>Rent:</strong> 40% of budget</li>
                        <li class="mb-2"><strong>Food:</strong> 20% of budget</li>
                        <li class="mb-2"><strong>Transport:</strong> 15% of budget</li>
                        <li class="mb-2"><strong>Utilities:</strong> 10% of budget</li>
                        <li class="mb-0"><strong>Entertainment:</strong> 15% of budget</li>
                    </ul>
                </div>
            </div>
            
            <!-- History -->
            <?php if (!empty($history)): ?>
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-history"></i> Recent Calculations
                        </h5>
                        
                        <div class="list-group list-group-flush">
                            <?php foreach ($history as $calc): ?>
                                <div class="list-group-item px-0 border-bottom">
                                    <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($calc['location']); ?></h6>
                                    <p class="text-muted small mb-0">
                                        Budget: $<?php echo number_format($calc['budget'], 0); ?> 
                                        | Total: <strong class="text-primary">$<?php echo number_format($calc['total'], 0); ?></strong>
                                    </p>
                                    <p class="text-muted very-small">
                                        <?php echo date('M d, Y', strtotime($calc['created_at'])); ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
