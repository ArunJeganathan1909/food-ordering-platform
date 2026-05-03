<?php
// Detect current directory level
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
$base_url = ($current_dir == 'customer' || $current_dir == 'seller' || $current_dir == 'admin') ? '../' : '';
?>

<!-- Top Bar -->
<div class="top-bar bg-success text-white py-2">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <small><i class="fas fa-phone me-2"></i> +94 77 123 4567</small>
                <small class="ms-3"><i class="fas fa-envelope me-2"></i> info@homemadefoods.lk</small>
            </div>
            <div class="col-md-6 text-end">
                <small class="me-3">Follow us:</small>
                <a href="#" class="text-white me-2"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-white me-2"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-white me-2"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Main Navigation -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-success" href="<?php echo $base_url; ?>index.php">
            <i class="fas fa-utensils me-2"></i>HomeMade<span class="text-warning">Foods</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' && $current_dir != 'customer' ? 'active' : ''; ?>" href="<?php echo $base_url; ?>index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'shop.php' ? 'active' : ''; ?>" href="<?php echo $base_url; ?>shop.php">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>" href="<?php echo $base_url; ?>about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>" href="<?php echo $base_url; ?>contact.php">Contact</a>
                </li>
            </ul>
            
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link position-relative" href="<?php echo $base_url; ?>customer/cart.php">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            3
                        </span>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user fa-lg"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <!-- If logged in -->
                        <li><a class="dropdown-item" href="<?php echo $base_url; ?>customer/index.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                        <li><a class="dropdown-item" href="<?php echo $base_url; ?>customer/profile.php"><i class="fas fa-user-circle me-2"></i>My Profile</a></li>
                        <li><a class="dropdown-item" href="<?php echo $base_url; ?>customer/orders.php"><i class="fas fa-box me-2"></i>My Orders</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?php echo $base_url; ?>logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        
                        <!-- If not logged in (comment out when user is logged in) -->
                        <!-- 
                        <li><a class="dropdown-item" href="<?php echo $base_url; ?>login.php"><i class="fas fa-sign-in-alt me-2"></i>Login</a></li>
                        <li><a class="dropdown-item" href="<?php echo $base_url; ?>register.php"><i class="fas fa-user-plus me-2"></i>Register</a></li>
                        -->
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>