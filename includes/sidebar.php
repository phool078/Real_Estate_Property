<?php
// Sidebar Component for Admin/User Dashboard
?>
<div class="sidebar bg-light border-end" style="min-height: 100vh; width: 250px;">
    <div class="p-4">
        <h5 class="fw-bold text-primary mb-4">
            <i class="fas fa-bars"></i> Menu
        </h5>
        
        <ul class="list-unstyled">
            <?php if ($user_role == 'admin'): ?>
                <li class="mb-3">
                    <a href="/real_estate/admin/dashboard.php" class="text-decoration-none text-dark d-block p-2 rounded <?php echo $current_page == 'dashboard.php' ? 'bg-primary text-white' : ''; ?>">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                </li>
                <li class="mb-3">
                    <a href="/real_estate/admin/manage-properties.php" class="text-decoration-none text-dark d-block p-2 rounded">
                        <i class="fas fa-home"></i> Properties
                    </a>
                </li>
                <li class="mb-3">
                    <a href="/real_estate/admin/manage-users.php" class="text-decoration-none text-dark d-block p-2 rounded">
                        <i class="fas fa-users"></i> Users
                    </a>
                </li>
                <li class="mb-3">
                    <a href="/real_estate/admin/manage-bookings.php" class="text-decoration-none text-dark d-block p-2 rounded">
                        <i class="fas fa-calendar"></i> Bookings
                    </a>
                </li>
                <li class="mb-3">
                    <a href="/real_estate/admin/manage-tourist-places.php" class="text-decoration-none text-dark d-block p-2 rounded">
                        <i class="fas fa-map-marker-alt"></i> Tourist Places
                    </a>
                </li>
                <li class="mb-3">
                    <a href="/real_estate/admin/manage-hotels.php" class="text-decoration-none text-dark d-block p-2 rounded">
                        <i class="fas fa-hotel"></i> Hotels
                    </a>
                </li>
            <?php else: ?>
                <li class="mb-3">
                    <a href="/real_estate/user/dashboard.php" class="text-decoration-none text-dark d-block p-2 rounded <?php echo $current_page == 'dashboard.php' ? 'bg-primary text-white' : ''; ?>">
                        <i class="fas fa-home"></i> My Dashboard
                    </a>
                </li>
                <li class="mb-3">
                    <a href="/real_estate/user/my-properties.php" class="text-decoration-none text-dark d-block p-2 rounded">
                        <i class="fas fa-building"></i> My Properties
                    </a>
                </li>
                <li class="mb-3">
                    <a href="/real_estate/user/my-bookings.php" class="text-decoration-none text-dark d-block p-2 rounded">
                        <i class="fas fa-calendar"></i> My Bookings
                    </a>
                </li>
                <li class="mb-3">
                    <a href="/real_estate/user/wishlist.php" class="text-decoration-none text-dark d-block p-2 rounded">
                        <i class="fas fa-heart"></i> Wishlist
                    </a>
                </li>
                <li class="mb-3">
                    <a href="/real_estate/user/roommate-profile.php" class="text-decoration-none text-dark d-block p-2 rounded">
                        <i class="fas fa-users"></i> Roommate Profile
                    </a>
                </li>
                <li class="mb-3">
                    <a href="/real_estate/user/profile.php" class="text-decoration-none text-dark d-block p-2 rounded">
                        <i class="fas fa-user"></i> My Profile
                    </a>
                </li>
            <?php endif; ?>
        </ul>
        
        <hr>
        
        <a href="/real_estate/logout.php" class="text-decoration-none text-dark d-block p-2 rounded">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>
