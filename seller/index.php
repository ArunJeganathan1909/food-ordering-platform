<?php
$page_title = "Seller Dashboard";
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
                    <!-- Seller Profile -->
                    <div class="card-body text-center border-bottom">
                        <div class="profile-avatar mb-3">
                            <img src="https://i.pravatar.cc/100?img=5" alt="Profile" class="rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                            <div class="avatar-badge bg-warning">
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-1">Chef Sarah's Kitchen</h5>
                        <p class="text-muted small mb-2">sarah@example.com</p>
                        <div class="d-flex justify-content-center align-items-center">
                            <span class="badge bg-success me-2">Verified Seller</span>
                            <div class="text-warning">
                                <i class="fas fa-star"></i>
                                <span class="fw-bold">4.9</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Navigation Menu -->
                    <div class="list-group list-group-flush">
                        <a href="index.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                        <a href="products.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">
                            <i class="fas fa-box me-2"></i>My Products
                            <span class="badge bg-success float-end">24</span>
                        </a>
                        <a href="add-product.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'add-product.php' ? 'active' : ''; ?>">
                            <i class="fas fa-plus-circle me-2"></i>Add Product
                        </a>
                        <a href="orders.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
                            <i class="fas fa-shopping-bag me-2"></i>Orders
                            <span class="badge bg-warning float-end">5</span>
                        </a>
                        <a href="earnings.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'earnings.php' ? 'active' : ''; ?>">
                            <i class="fas fa-wallet me-2"></i>Earnings
                        </a>
                        <a href="reviews.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'reviews.php' ? 'active' : ''; ?>">
                            <i class="fas fa-star me-2"></i>Reviews
                            <span class="badge bg-light text-dark float-end">45</span>
                        </a>
                        <a href="profile.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
                            <i class="fas fa-user-edit me-2"></i>Profile Settings
                        </a>
                        <a href="notifications.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'notifications.php' ? 'active' : ''; ?>">
                            <i class="fas fa-bell me-2"></i>Notifications
                            <span class="badge bg-danger float-end">3</span>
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
                <div class="card border-0 shadow-sm mb-4 seller-welcome-card">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h3 class="fw-bold mb-2 text-white">Welcome back, Chef Sarah! 👨‍🍳</h3>
                                <p class="text-white mb-0 opacity-90">You have 5 new orders waiting for confirmation.</p>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <a href="add-product.php" class="btn btn-warning btn-lg">
                                    <i class="fas fa-plus me-2"></i>Add Product
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Stats Cards -->
                <div class="row g-4 mb-4">
                    <!-- Total Products -->
                    <div class="col-lg-3 col-md-6">
                        <div class="card border-0 shadow-sm stat-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1 small">Total Products</p>
                                        <h3 class="fw-bold mb-0">24</h3>
                                    </div>
                                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                                        <i class="fas fa-box"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pending Orders -->
                    <div class="col-lg-3 col-md-6">
                        <div class="card border-0 shadow-sm stat-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1 small">Pending Orders</p>
                                        <h3 class="fw-bold mb-0">5</h3>
                                    </div>
                                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Total Sales -->
                    <div class="col-lg-3 col-md-6">
                        <div class="card border-0 shadow-sm stat-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1 small">Total Sales</p>
                                        <h3 class="fw-bold mb-0">156</h3>
                                    </div>
                                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                                        <i class="fas fa-shopping-bag"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Revenue -->
                    <div class="col-lg-3 col-md-6">
                        <div class="card border-0 shadow-sm stat-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1 small">Revenue</p>
                                        <h3 class="fw-bold mb-0">Rs. 145K</h3>
                                    </div>
                                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                                        <i class="fas fa-dollar-sign"></i>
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
                            <i class="fas fa-shopping-bag text-warning me-2"></i>Recent Orders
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
                                        <th>Customer</th>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Amount</th>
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
                                                <img src="https://i.pravatar.cc/40?img=12" 
                                                     alt="Customer" 
                                                     class="rounded-circle me-2"
                                                     style="width: 30px; height: 30px;">
                                                <span>John Doe</span>
                                            </div>
                                        </td>
                                        <td>Chicken Biryani</td>
                                        <td>x2</td>
                                        <td><strong>Rs. 1,700</strong></td>
                                        <td>
                                            <span class="badge bg-warning">Pending</span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-success me-1" onclick="confirmOrder(12345)">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger" onclick="rejectOrder(12345)">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    
                                    <!-- Order 2 -->
                                    <tr>
                                        <td><strong>#ORD-12344</strong></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://i.pravatar.cc/40?img=25" 
                                                     alt="Customer" 
                                                     class="rounded-circle me-2"
                                                     style="width: 30px; height: 30px;">
                                                <span>Jane Smith</span>
                                            </div>
                                        </td>
                                        <td>Pasta Carbonara</td>
                                        <td>x1</td>
                                        <td><strong>Rs. 980</strong></td>
                                        <td>
                                            <span class="badge bg-info">Preparing</span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" onclick="updateStatus(12344)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    
                                    <!-- Order 3 -->
                                    <tr>
                                        <td><strong>#ORD-12343</strong></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://i.pravatar.cc/40?img=33" 
                                                     alt="Customer" 
                                                     class="rounded-circle me-2"
                                                     style="width: 30px; height: 30px;">
                                                <span>Mike Wilson</span>
                                            </div>
                                        </td>
                                        <td>Caesar Salad</td>
                                        <td>x1</td>
                                        <td><strong>Rs. 650</strong></td>
                                        <td>
                                            <span class="badge bg-success">Completed</span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-success" disabled>
                                                <i class="fas fa-check-double"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Row with 2 cards -->
                <div class="row g-4">
                    <!-- Top Products -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-bottom">
                                <h6 class="mb-0 fw-bold">
                                    <i class="fas fa-fire text-danger me-2"></i>Top Selling Products
                                </h6>
                            </div>
                            <div class="card-body">
                                <!-- Product 1 -->
                                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                    <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=50&h=50&fit=crop" 
                                         alt="Product" 
                                         class="rounded me-3"
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                    <div class="flex-fill">
                                        <h6 class="mb-0 fw-bold">Chicken Biryani</h6>
                                        <small class="text-muted">42 orders</small>
                                    </div>
                                    <div class="text-success fw-bold">
                                        Rs. 35,700
                                    </div>
                                </div>
                                
                                <!-- Product 2 -->
                                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                    <img src="https://images.unsplash.com/photo-1585238341710-489bb2b87e06?w=50&h=50&fit=crop" 
                                         alt="Product" 
                                         class="rounded me-3"
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                    <div class="flex-fill">
                                        <h6 class="mb-0 fw-bold">Pasta Carbonara</h6>
                                        <small class="text-muted">38 orders</small>
                                    </div>
                                    <div class="text-success fw-bold">
                                        Rs. 37,240
                                    </div>
                                </div>
                                
                                <!-- Product 3 -->
                                <div class="d-flex align-items-center">
                                    <img src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=50&h=50&fit=crop" 
                                         alt="Product" 
                                         class="rounded me-3"
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                    <div class="flex-fill">
                                        <h6 class="mb-0 fw-bold">Caesar Salad</h6>
                                        <small class="text-muted">35 orders</small>
                                    </div>
                                    <div class="text-success fw-bold">
                                        Rs. 22,750
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Reviews -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-bottom">
                                <h6 class="mb-0 fw-bold">
                                    <i class="fas fa-star text-warning me-2"></i>Recent Reviews
                                </h6>
                            </div>
                            <div class="card-body">
                                <!-- Review 1 -->
                                <div class="review-item mb-3 pb-3 border-bottom">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="d-flex align-items-center">
                                            <img src="https://i.pravatar.cc/40?img=12" 
                                                 alt="User" 
                                                 class="rounded-circle me-2"
                                                 style="width: 35px; height: 35px;">
                                            <div>
                                                <h6 class="mb-0 fw-bold small">John Doe</h6>
                                                <small class="text-muted">2 days ago</small>
                                            </div>
                                        </div>
                                        <div class="text-warning">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                    </div>
                                    <p class="small mb-0">Amazing biryani! Will order again.</p>
                                </div>
                                
                                <!-- Review 2 -->
                                <div class="review-item mb-3 pb-3 border-bottom">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="d-flex align-items-center">
                                            <img src="https://i.pravatar.cc/40?img=25" 
                                                 alt="User" 
                                                 class="rounded-circle me-2"
                                                 style="width: 35px; height: 35px;">
                                            <div>
                                                <h6 class="mb-0 fw-bold small">Jane Smith</h6>
                                                <small class="text-muted">3 days ago</small>
                                            </div>
                                        </div>
                                        <div class="text-warning">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                        </div>
                                    </div>
                                    <p class="small mb-0">Great pasta! Very creamy and delicious.</p>
                                </div>
                                
                                <!-- Review 3 -->
                                <div class="review-item">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="d-flex align-items-center">
                                            <img src="https://i.pravatar.cc/40?img=33" 
                                                 alt="User" 
                                                 class="rounded-circle me-2"
                                                 style="width: 35px; height: 35px;">
                                            <div>
                                                <h6 class="mb-0 fw-bold small">Mike Wilson</h6>
                                                <small class="text-muted">5 days ago</small>
                                            </div>
                                        </div>
                                        <div class="text-warning">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                    </div>
                                    <p class="small mb-0">Fresh salad, good portion size.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>