<?php
$page_title = "Shop";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header bg-light py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold text-success mb-3">Our Menu</h1>
                <p class="lead text-muted">Discover delicious homemade food from talented local chefs</p>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active">Shop</li>
                    </ol>
                </nav>
            </div>
            <div class="col-lg-6 text-end d-none d-lg-block">
                <i class="fas fa-shopping-basket fa-7x text-success opacity-25"></i>
            </div>
        </div>
    </div>
</section>

<!-- Shop Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3 mb-4">
                <div class="filter-sidebar">
                    <!-- Search Box -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-3">
                                <i class="fas fa-search text-success me-2"></i>Search
                            </h5>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search products..." id="searchInput">
                                <button class="btn btn-success" type="button">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-3">
                                <i class="fas fa-list text-success me-2"></i>Categories
                            </h5>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="all" id="catAll" checked>
                                <label class="form-check-label d-flex justify-content-between" for="catAll">
                                    <span>All Items</span>
                                    <span class="badge bg-success">145</span>
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="breakfast" id="catBreakfast">
                                <label class="form-check-label d-flex justify-content-between" for="catBreakfast">
                                    <span>Breakfast</span>
                                    <span class="badge bg-secondary">45</span>
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="lunch" id="catLunch">
                                <label class="form-check-label d-flex justify-content-between" for="catLunch">
                                    <span>Main Courses</span>
                                    <span class="badge bg-secondary">68</span>
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="dessert" id="catDessert">
                                <label class="form-check-label d-flex justify-content-between" for="catDessert">
                                    <span>Desserts</span>
                                    <span class="badge bg-secondary">32</span>
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="beverage" id="catBeverage">
                                <label class="form-check-label d-flex justify-content-between" for="catBeverage">
                                    <span>Beverages</span>
                                    <span class="badge bg-secondary">28</span>
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="snacks" id="catSnacks">
                                <label class="form-check-label d-flex justify-content-between" for="catSnacks">
                                    <span>Snacks</span>
                                    <span class="badge bg-secondary">42</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Price Range Filter -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-3">
                                <i class="fas fa-dollar-sign text-success me-2"></i>Price Range
                            </h5>
                            <div class="mb-3">
                                <label for="priceRange" class="form-label">
                                    Max Price: <span id="priceValue">Rs. 2000</span>
                                </label>
                                <input type="range" class="form-range" min="0" max="5000" step="100" value="2000" id="priceRange">
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">Rs. 0</small>
                                    <small class="text-muted">Rs. 5000</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Rating Filter -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-3">
                                <i class="fas fa-star text-success me-2"></i>Rating
                            </h5>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="rating" id="rating5" value="5">
                                <label class="form-check-label" for="rating5">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <span class="ms-2 text-muted">(5.0)</span>
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="rating" id="rating4" value="4">
                                <label class="form-check-label" for="rating4">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="far fa-star text-warning"></i>
                                    <span class="ms-2 text-muted">(4.0+)</span>
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="rating" id="rating3" value="3">
                                <label class="form-check-label" for="rating3">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="far fa-star text-warning"></i>
                                    <i class="far fa-star text-warning"></i>
                                    <span class="ms-2 text-muted">(3.0+)</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Preparation Time -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-3">
                                <i class="fas fa-clock text-success me-2"></i>Prep Time
                            </h5>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="quick" id="timeQuick">
                                <label class="form-check-label" for="timeQuick">
                                    Under 30 mins
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="medium" id="timeMedium">
                                <label class="form-check-label" for="timeMedium">
                                    30 - 60 mins
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="long" id="timeLong">
                                <label class="form-check-label" for="timeLong">
                                    Over 60 mins
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Reset Button -->
                    <button class="btn btn-outline-danger w-100" id="resetFilters">
                        <i class="fas fa-redo me-2"></i>Reset Filters
                    </button>
                </div>
            </div>
            
            <!-- Products Grid -->
            <div class="col-lg-9">
                <!-- Toolbar -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <p class="mb-0 text-muted">
                                    Showing <strong>1-12</strong> of <strong>145</strong> products
                                </p>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-md-end align-items-center">
                                    <label class="me-2 mb-0 text-nowrap">Sort by:</label>
                                    <select class="form-select form-select-sm" style="max-width: 200px;" id="sortSelect">
                                        <option value="popular">Most Popular</option>
                                        <option value="newest">Newest First</option>
                                        <option value="price-low">Price: Low to High</option>
                                        <option value="price-high">Price: High to Low</option>
                                        <option value="rating">Top Rated</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Products Grid -->
                <div class="row g-4" id="productsGrid">
                    <!-- Product 1 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card product-card">
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=400&h=300&fit=crop" alt="Chicken Biryani">
                                <span class="product-badge">New</span>
                            </div>
                            <div class="card-body">
                                <h5 class="product-title">Chicken Biryani</h5>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-user me-1"></i>Chef Sarah's Kitchen
                                </p>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-clock me-1"></i>Prep: 2 hours
                                </p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="product-price">Rs. 850</span>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                    </div>
                                </div>
                                <a href="product-details.php" class="btn btn-success btn-add-cart">
                                    <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Product 2 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card product-card">
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400&h=300&fit=crop" alt="Margherita Pizza">
                                <span class="product-badge bg-warning">Popular</span>
                            </div>
                            <div class="card-body">
                                <h5 class="product-title">Margherita Pizza</h5>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-user me-1"></i>Italian Delights
                                </p>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-clock me-1"></i>Prep: 45 mins
                                </p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="product-price">Rs. 1,200</span>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                                <a href="product-details.php" class="btn btn-success btn-add-cart">
                                    <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Product 3 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card product-card">
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=400&h=300&fit=crop" alt="Caesar Salad">
                            </div>
                            <div class="card-body">
                                <h5 class="product-title">Caesar Salad</h5>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-user me-1"></i>Healthy Bites
                                </p>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-clock me-1"></i>Prep: 20 mins
                                </p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="product-price">Rs. 650</span>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                    </div>
                                </div>
                                <a href="product-details.php" class="btn btn-success btn-add-cart">
                                    <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Product 4 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card product-card">
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=400&h=300&fit=crop" alt="Chocolate Cake">
                                <span class="product-badge bg-danger">Hot</span>
                            </div>
                            <div class="card-body">
                                <h5 class="product-title">Chocolate Cake</h5>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-user me-1"></i>Sweet Dreams Bakery
                                </p>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-clock me-1"></i>Prep: 1 hour
                                </p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="product-price">Rs. 950</span>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                                <a href="product-details.php" class="btn btn-success btn-add-cart">
                                    <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Product 5 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card product-card">
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1585238341710-489bb2b87e06?w=400&h=300&fit=crop" alt="Pasta Carbonara">
                            </div>
                            <div class="card-body">
                                <h5 class="product-title">Pasta Carbonara</h5>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-user me-1"></i>Italian Delights
                                </p>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-clock me-1"></i>Prep: 30 mins
                                </p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="product-price">Rs. 980</span>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                    </div>
                                </div>
                                <a href="product-details.php" class="btn btn-success btn-add-cart">
                                    <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Product 6 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card product-card">
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1623428187969-5da2dcea5ebf?w=400&h=300&fit=crop" alt="Kottu Roti">
                            </div>
                            <div class="card-body">
                                <h5 class="product-title">Chicken Kottu</h5>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-user me-1"></i>Ceylon Flavors
                                </p>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-clock me-1"></i>Prep: 40 mins
                                </p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="product-price">Rs. 750</span>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                    </div>
                                </div>
                                <a href="product-details.php" class="btn btn-success btn-add-cart">
                                    <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Product 7 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card product-card">
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1546833999-b9f581a1996d?w=400&h=300&fit=crop" alt="Waffles">
                            </div>
                            <div class="card-body">
                                <h5 class="product-title">Belgian Waffles</h5>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-user me-1"></i>Sweet Dreams Bakery
                                </p>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-clock me-1"></i>Prep: 25 mins
                                </p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="product-price">Rs. 550</span>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                                <a href="product-details.php" class="btn btn-success btn-add-cart">
                                    <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Product 8 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card product-card">
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1572802419224-296b0aeee0d9?w=400&h=300&fit=crop" alt="Sushi">
                            </div>
                            <div class="card-body">
                                <h5 class="product-title">Sushi Platter</h5>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-user me-1"></i>Tokyo Kitchen
                                </p>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-clock me-1"></i>Prep: 1 hour
                                </p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="product-price">Rs. 1,800</span>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                    </div>
                                </div>
                                <a href="product-details.php" class="btn btn-success btn-add-cart">
                                    <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Product 9 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card product-card">
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1481931098730-318b6f776db0?w=400&h=300&fit=crop" alt="Smoothie">
                                <span class="product-badge bg-info">Fresh</span>
                            </div>
                            <div class="card-body">
                                <h5 class="product-title">Mixed Berry Smoothie</h5>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-user me-1"></i>Healthy Bites
                                </p>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-clock me-1"></i>Prep: 10 mins
                                </p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="product-price">Rs. 450</span>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                                <a href="product-details.php" class="btn btn-success btn-add-cart">
                                    <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination -->
                <nav aria-label="Product pagination" class="mt-5">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">4</a></li>
                        <li class="page-item"><a class="page-link" href="#">5</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>