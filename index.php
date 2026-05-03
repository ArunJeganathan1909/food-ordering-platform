<?php
$page_title = "Home";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center hero-content">
            <div class="col-lg-6">
                <h1 class="animate__animated animate__fadeInLeft">Delicious Homemade Food, Delivered Fresh</h1>
                <p class="animate__animated animate__fadeInLeft animate__delay-1s">
                    Order authentic homemade meals from talented home chefs in your neighborhood. Pre-order for tomorrow and enjoy fresh, tasty food!
                </p>
                <div class="animate__animated animate__fadeInLeft animate__delay-2s">
                    <a href="shop.php" class="btn btn-warning btn-hero me-3">Order Now</a>
                    <a href="about.php" class="btn btn-outline-light btn-hero">Learn More</a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&h=600&fit=crop" alt="Homemade Food" class="img-fluid rounded-circle shadow-lg animate__animated animate__fadeInRight" style="max-width: 500px;">
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Browse by Category</h2>
            <p class="section-subtitle">Explore our wide variety of homemade delights</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="card category-card text-center p-4">
                    <div class="category-icon text-warning">
                        <i class="fas fa-pizza-slice"></i>
                    </div>
                    <h5 class="fw-bold">Breakfast</h5>
                    <p class="text-muted mb-0">45 Items</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card category-card text-center p-4">
                    <div class="category-icon text-success">
                        <i class="fas fa-burger"></i>
                    </div>
                    <h5 class="fw-bold">Main Courses</h5>
                    <p class="text-muted mb-0">68 Items</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card category-card text-center p-4">
                    <div class="category-icon text-danger">
                        <i class="fas fa-ice-cream"></i>
                    </div>
                    <h5 class="fw-bold">Desserts</h5>
                    <p class="text-muted mb-0">32 Items</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card category-card text-center p-4">
                    <div class="category-icon text-info">
                        <i class="fas fa-mug-hot"></i>
                    </div>
                    <h5 class="fw-bold">Beverages</h5>
                    <p class="text-muted mb-0">28 Items</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Featured Today</h2>
            <p class="section-subtitle">Fresh homemade delicacies from our talented chefs</p>
        </div>
        
        <div class="row g-4">
            <!-- Product 1 -->
            <div class="col-lg-3 col-md-6">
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
            <div class="col-lg-3 col-md-6">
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
            <div class="col-lg-3 col-md-6">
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
            <div class="col-lg-3 col-md-6">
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
        </div>
        
        <div class="text-center mt-5">
            <a href="shop.php" class="btn btn-success btn-lg">
                View All Products <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">How It Works</h2>
            <p class="section-subtitle">Simple steps to enjoy delicious homemade food</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="feature-box text-center">
                    <div class="feature-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h5 class="feature-title">Browse Menu</h5>
                    <p class="text-muted">Explore hundreds of homemade dishes from local chefs</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="feature-box text-center">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h5 class="feature-title">Pre-Order</h5>
                    <p class="text-muted">Book your meal one day in advance for freshness</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="feature-box text-center">
                    <div class="feature-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h5 class="feature-title">Chef Prepares</h5>
                    <p class="text-muted">Your meal is prepared fresh by talented home chefs</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="feature-box text-center">
                    <div class="feature-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h5 class="feature-title">Get Delivered</h5>
                    <p class="text-muted">Enjoy hot, delicious homemade food at your doorstep</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-6 mb-4">
                <div class="stat-box">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Home Chefs</div>
                </div>
            </div>
            
            <div class="col-lg-3 col-6 mb-4">
                <div class="stat-box">
                    <div class="stat-number">10K+</div>
                    <div class="stat-label">Happy Customers</div>
                </div>
            </div>
            
            <div class="col-lg-3 col-6 mb-4">
                <div class="stat-box">
                    <div class="stat-number">1200+</div>
                    <div class="stat-label">Food Items</div>
                </div>
            </div>
            
            <div class="col-lg-3 col-6 mb-4">
                <div class="stat-box">
                    <div class="stat-number">25K+</div>
                    <div class="stat-label">Orders Delivered</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">What Our Customers Say</h2>
            <p class="section-subtitle">Real reviews from real food lovers</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="text-warning mb-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">
                        "The biryani from Chef Sarah is absolutely amazing! Tastes just like my grandmother used to make. Will definitely order again!"
                    </p>
                    <div class="testimonial-author">
                        <img src="https://i.pravatar.cc/60?img=1" alt="Customer" class="author-image">
                        <div>
                            <p class="author-name">Ravi Perera</p>
                            <p class="author-role">Food Enthusiast</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="text-warning mb-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">
                        "Love the pre-order system! I can plan my meals ahead and everything arrives fresh and hot. Such a convenient service!"
                    </p>
                    <div class="testimonial-author">
                        <img src="https://i.pravatar.cc/60?img=5" alt="Customer" class="author-image">
                        <div>
                            <p class="author-name">Nisha Fernando</p>
                            <p class="author-role">Working Professional</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="text-warning mb-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="testimonial-text">
                        "Great platform for discovering local home chefs! The quality is consistently excellent and prices are very reasonable."
                    </p>
                    <div class="testimonial-author">
                        <img src="https://i.pravatar.cc/60?img=12" alt="Customer" class="author-image">
                        <div>
                            <p class="author-name">Amal Silva</p>
                            <p class="author-role">Regular Customer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container text-center">
        <h2>Are You a Home Chef?</h2>
        <p class="lead mb-4">Join our platform and start selling your delicious homemade creations!</p>
        <a href="register.php?type=seller" class="btn btn-dark btn-lg">
            <i class="fas fa-user-plus me-2"></i>Become a Seller
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>