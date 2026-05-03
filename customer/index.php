<?php
$page_title = "Dashboard";
include '../includes/header.php';
include '../includes/navbar.php';
?>

<!-- Dashboard Section -->
<section class="dashboard-section py-4 bg-light">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="card border-0 shadow-sm dashboard-sidebar">
                    <!-- User Profile -->
                    <div class="card-body text-center border-bottom">
                        <div class="profile-avatar mb-3">
                            <img src="https://i.pravatar.cc/100?img=12" alt="Profile" class="rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                            <div class="avatar-badge">
                                <i class="fas fa-camera"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-1">John Doe</h5>
                        <p class="text-muted small mb-0">john.doe@email.com</p>
                    </div>
                    
                    <!-- Navigation Menu -->
                    <div class="list-group list-group-flush">
                        <a href="index.php" class="list-group-item list-group-item-action active">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                        <a href="orders.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-shopping-bag me-2"></i>My Orders
                            <span class="badge bg-success float-end">3</span>
                        </a>
                        <a href="profile.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-user-edit me-2"></i>Profile Settings
                        </a>
                        <a href="cart.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-shopping-cart me-2"></i>Shopping Cart
                            <span class="badge bg-danger float-end">2</span>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-heart me-2"></i>Wishlist
                            <span class="badge bg-light text-dark float-end">5</span>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-map-marker-alt me-2"></i>Addresses
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-bell me-2"></i>Notifications
                            <span class="badge bg-warning float-end">2</span>
                        </a>
                        <a href="../logout.php" class="list-group-item list-group-item-action text-danger">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Welcome Card -->
                <div class="card border-0 shadow-sm mb-4 welcome-card">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h3 class="fw-bold mb-2">Welcome back, John! 👋</h3>
                                <p class="text-muted mb-0">Here's what's happening with your orders today.</p>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <a href="../shop.php" class="btn btn-success">
                                    <i class="fas fa-shopping-basket me-2"></i>Order Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Stats Cards -->
                <div class="row g-4 mb-4">
                    <!-- Total Orders -->
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-0 shadow-sm stat-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1 small">Total Orders</p>
                                        <h3 class="fw-bold mb-0">24</h3>
                                    </div>
                                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                                        <i class="fas fa-shopping-bag"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pending Orders -->
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-0 shadow-sm stat-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1 small">Pending</p>
                                        <h3 class="fw-bold mb-0">3</h3>
                                    </div>
                                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Completed -->
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-0 shadow-sm stat-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1 small">Completed</p>
                                        <h3 class="fw-bold mb-0">21</h3>
                                    </div>
                                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Total Spent -->
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-0 shadow-sm stat-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1 small">Total Spent</p>
                                        <h3 class="fw-bold mb-0">Rs. 52K</h3>
                                    </div>
                                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                                        <i class="fas fa-wallet"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Orders -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-shopping-bag text-success me-2"></i>Recent Orders
                        </h5>
                        <a href="orders.php" class="text-success text-decoration-none">
                            View All <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Items</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Order 1 -->
                                    <tr>
                                        <td><strong>#ORD-12345</strong></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=40&h=40&fit=crop" 
                                                     alt="Product" 
                                                     class="rounded me-2"
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                                <span>Chicken Biryani +2</span>
                                            </div>
                                        </td>
                                        <td>Dec 20, 2024</td>
                                        <td><strong>Rs. 3,850</strong></td>
                                        <td>
                                            <span class="badge bg-warning">Preparing</span>
                                        </td>
                                        <td>
                                            <a href="order-details.php" class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    
                                    <!-- Order 2 -->
                                    <tr>
                                        <td><strong>#ORD-12344</strong></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=40&h=40&fit=crop" 
                                                     alt="Product" 
                                                     class="rounded me-2"
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                                <span>Margherita Pizza</span>
                                            </div>
                                        </td>
                                        <td>Dec 19, 2024</td>
                                        <td><strong>Rs. 1,200</strong></td>
                                        <td>
                                            <span class="badge bg-info">Out for Delivery</span>
                                        </td>
                                        <td>
                                            <a href="order-details.php" class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    
                                    <!-- Order 3 -->
                                    <tr>
                                        <td><strong>#ORD-12343</strong></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=40&h=40&fit=crop" 
                                                     alt="Product" 
                                                     class="rounded me-2"
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                                <span>Chocolate Cake +1</span>
                                            </div>
                                        </td>
                                        <td>Dec 18, 2024</td>
                                        <td><strong>Rs. 2,350</strong></td>
                                        <td>
                                            <span class="badge bg-success">Delivered</span>
                                        </td>
                                        <td>
                                            <a href="order-details.php" class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Row with 2 cards -->
                <div class="row g-4">
                    <!-- Favorite Chefs -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-bottom">
                                <h6 class="mb-0 fw-bold">
                                    <i class="fas fa-star text-warning me-2"></i>Favorite Chefs
                                </h6>
                            </div>
                            <div class="card-body">
                                <!-- Chef 1 -->
                                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                    <img src="https://i.pravatar.cc/50?img=5" 
                                         alt="Chef" 
                                         class="rounded-circle me-3"
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                    <div class="flex-fill">
                                        <h6 class="mb-0 fw-bold">Chef Sarah's Kitchen</h6>
                                        <small class="text-muted">15 orders</small>
                                    </div>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <span class="fw-bold">5.0</span>
                                    </div>
                                </div>
                                
                                <!-- Chef 2 -->
                                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                    <img src="https://i.pravatar.cc/50?img=33" 
                                         alt="Chef" 
                                         class="rounded-circle me-3"
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                    <div class="flex-fill">
                                        <h6 class="mb-0 fw-bold">Italian Delights</h6>
                                        <small class="text-muted">8 orders</small>
                                    </div>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <span class="fw-bold">4.8</span>
                                    </div>
                                </div>
                                
                                <!-- Chef 3 -->
                                <div class="d-flex align-items-center">
                                    <img src="https://i.pravatar.cc/50?img=20" 
                                         alt="Chef" 
                                         class="rounded-circle me-3"
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                    <div class="flex-fill">
                                        <h6 class="mb-0 fw-bold">Sweet Dreams Bakery</h6>
                                        <small class="text-muted">6 orders</small>
                                    </div>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <span class="fw-bold">4.9</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Saved Addresses -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-bottom">
                                <h6 class="mb-0 fw-bold">
                                    <i class="fas fa-map-marker-alt text-danger me-2"></i>Saved Addresses
                                </h6>
                            </div>
                            <div class="card-body">
                                <!-- Address 1 -->
                                <div class="address-card mb-3 p-3 bg-light rounded">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <span class="badge bg-success mb-2">Home</span>
                                            <p class="mb-1 fw-bold">123 Main Street</p>
                                            <p class="mb-0 text-muted small">Colombo 03, Sri Lanka</p>
                                        </div>
                                        <div>
                                            <button class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Address 2 -->
                                <div class="address-card mb-3 p-3 bg-light rounded">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <span class="badge bg-info mb-2">Office</span>
                                            <p class="mb-1 fw-bold">456 Business Park</p>
                                            <p class="mb-0 text-muted small">Colombo 07, Sri Lanka</p>
                                        </div>
                                        <div>
                                            <button class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Add Address Button -->
                                <button class="btn btn-outline-success w-100">
                                    <i class="fas fa-plus me-2"></i>Add New Address
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>