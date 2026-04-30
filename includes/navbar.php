<?php
// Navbar Component
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand fw-bold" href="/real_estate/index.php">
            <i class="fas fa-home text-primary"></i> <span class="text-primary">Stay</span>Smart
        </a>
        
        <!-- Toggle Button for Mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="/real_estate/index.php">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'properties.php' ? 'active' : ''; ?>" href="/real_estate/properties.php">
                        <i class="fas fa-building"></i> Properties
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'roommate-finder.php' ? 'active' : ''; ?>" href="/real_estate/roommate-finder.php">
                        <i class="fas fa-users"></i> Roommates
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'tourism.php' ? 'active' : ''; ?>" href="/real_estate/tourism.php">
                        <i class="fas fa-plane"></i> Tourism
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'cost-calculator.php' ? 'active' : ''; ?>" href="/real_estate/cost-calculator.php">
                        <i class="fas fa-calculator"></i> Cost Calculator
                    </a>
                </li>
                
                <?php if ($logged_in): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/real_estate/user/dashboard.php">
                            <i class="fas fa-user"></i> Dashboard
                        </a>
                    </li>
                    
                    <?php if ($user_role == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="/real_estate/admin/dashboard.php">
                                <i class="fas fa-cog"></i> Admin
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="/real_estate/logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/real_estate/login.php">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary text-white ms-2" href="/real_estate/signup.php">
                            Sign Up
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
