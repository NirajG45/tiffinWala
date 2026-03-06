<?php
// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
?>
<nav class="navbar">
    <div class="nav-container">
        <a href="../../index.html" class="logo">
            <i class="fas fa-utensils"></i>
            <span>Tiffin</span>Wala
        </a>
        
        <div class="search-bar">
            <input type="text" placeholder="Search tiffin services...">
            <button><i class="fas fa-search"></i></button>
        </div>
        
        <ul class="nav-menu">
            <li><a href="../../index.html"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="../../tiffins.html"><i class="fas fa-box"></i> Tiffin Services</a></li>
            
            <?php if ($isLoggedIn): ?>
            <li><a href="profile.php" class="active"><i class="fas fa-user"></i> Profile</a></li>
            <li><a href="orders.php"><i class="fas fa-history"></i> Orders</a></li>
            <li><a href="../../cart.html" class="cart-icon"><i class="fas fa-shopping-cart"></i> <span id="cartCount">0</span></a></li>
            <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            <?php else: ?>
            <li><a href="../../login.html"><i class="fas fa-user"></i> Login</a></li>
            <li><a href="../../cart.html" class="cart-icon"><i class="fas fa-shopping-cart"></i> <span id="cartCount">0</span></a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>