<?php
$page_title = "Product Details";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Breadcrumb -->
<section class="bg-light py-3">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="shop.php" class="text-decoration-none">Shop</a></li>
                <li class="breadcrumb-item active">Chicken Biryani</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Product Details Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Product Images -->
            <div class="col-lg-6 mb-4">
                <!-- Main Image -->
                <div class="product-main-image mb-3">
                    <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=800&h=600&fit=crop" 
                         alt="Chicken Biryani" 
                         class="img-fluid rounded shadow" 
                         id="mainImage">
                    <span class="badge bg-success position-absolute top-0 start-0 m-3 fs-6">
                        <i class="fas fa-check-circle me-1"></i>Approved Chef
                    </span>
                </div>
                
                <!-- Thumbnail Images -->
                <div class="row g-2">
                    <div class="col-3">
                        <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=200&h=200&fit=crop" 
                             class="img-fluid rounded shadow-sm thumbnail-image active" 
                             alt="Thumbnail 1"
                             onclick="changeImage(this)">
                    </div>
                    <div class="col-3">
                        <img src="https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=200&h=200&fit=crop" 
                             class="img-fluid rounded shadow-sm thumbnail-image" 
                             alt="Thumbnail 2"
                             onclick="changeImage(this)">
                    </div>
                    <div class="col-3">
                        <img src="https://images.unsplash.com/photo-1596797038530-2c107229654b?w=200&h=200&fit=crop" 
                             class="img-fluid rounded shadow-sm thumbnail-image" 
                             alt="Thumbnail 3"
                             onclick="changeImage(this)">
                    </div>
                    <div class="col-3">
                        <img src="https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=200&h=200&fit=crop" 
                             class="img-fluid rounded shadow-sm thumbnail-image" 
                             alt="Thumbnail 4"
                             onclick="changeImage(this)">
                    </div>
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="col-lg-6">
                <div class="product-info">
                    <h1 class="product-title-large mb-2">Authentic Chicken Biryani</h1>
                    
                    <!-- Rating -->
                    <div class="d-flex align-items-center mb-3">
                        <div class="text-warning me-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <span class="text-muted">(4.5 stars - 128 reviews)</span>
                    </div>
                    
                    <!-- Price -->
                    <div class="mb-4">
                        <h2 class="text-success mb-0">Rs. 850.00</h2>
                        <small class="text-muted"><del>Rs. 1,000.00</del> <span class="badge bg-danger">15% OFF</span></small>
                    </div>
                    
                    <!-- Description -->
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">Description</h5>
                        <p class="text-muted">
                            Indulge in our authentic Chicken Biryani made with premium basmati rice, tender chicken pieces, 
                            and a perfect blend of aromatic spices. Slow-cooked to perfection using traditional dum method, 
                            this dish brings the authentic flavors of home-style cooking right to your doorstep.
                        </p>
                    </div>
                    
                    <!-- Product Details -->
                    <div class="product-details-box mb-4">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="detail-item">
                                    <i class="fas fa-user-chef text-success me-2"></i>
                                    <strong>Chef:</strong> Sarah's Kitchen
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="detail-item">
                                    <i class="fas fa-clock text-success me-2"></i>
                                    <strong>Prep Time:</strong> 2 hours
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="detail-item">
                                    <i class="fas fa-utensils text-success me-2"></i>
                                    <strong>Serves:</strong> 2-3 people
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="detail-item">
                                    <i class="fas fa-fire text-success me-2"></i>
                                    <strong>Spice Level:</strong> Medium
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="detail-item">
                                    <i class="fas fa-leaf text-success me-2"></i>
                                    <strong>Category:</strong> Main Course
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="detail-item">
                                    <i class="fas fa-box text-success me-2"></i>
                                    <strong>Available:</strong> In Stock
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Delivery Date -->
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">Select Delivery Date</h5>
                        <input type="date" class="form-control" id="deliveryDate" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                        <small class="text-muted">* Orders must be placed at least 1 day in advance</small>
                    </div>
                    
                    <!-- Quantity -->
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">Quantity</h5>
                        <div class="input-group quantity-selector" style="max-width: 150px;">
                            <button class="btn btn-outline-success" type="button" onclick="decreaseQty()">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" class="form-control text-center" value="1" min="1" max="10" id="quantity">
                            <button class="btn btn-outline-success" type="button" onclick="increaseQty()">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-flex gap-3 mb-4">
                        <button class="btn btn-success btn-lg flex-fill" onclick="addToCart()">
                            <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                        </button>
                        <button class="btn btn-outline-danger btn-lg" onclick="toggleWishlist(this)">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    
                    <!-- Additional Info -->
                    <div class="additional-info">
                        <p class="mb-2"><i class="fas fa-truck text-success me-2"></i> Free delivery on orders over Rs. 2000</p>
                        <p class="mb-2"><i class="fas fa-shield-alt text-success me-2"></i> 100% Hygienic & Fresh</p>
                        <p class="mb-0"><i class="fas fa-undo text-success me-2"></i> Easy refund policy</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Tabs -->
<section class="py-5 bg-light">
    <div class="container">
        <ul class="nav nav-tabs nav-fill mb-4" id="productTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="ingredients-tab" data-bs-toggle="tab" data-bs-target="#ingredients" type="button">
                    <i class="fas fa-list-ul me-2"></i>Ingredients
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="nutrition-tab" data-bs-toggle="tab" data-bs-target="#nutrition" type="button">
                    <i class="fas fa-heartbeat me-2"></i>Nutrition
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="chef-tab" data-bs-toggle="tab" data-bs-target="#chef" type="button">
                    <i class="fas fa-user-chef me-2"></i>About Chef
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button">
                    <i class="fas fa-star me-2"></i>Reviews (128)
                </button>
            </li>
        </ul>
        
        <div class="tab-content" id="productTabsContent">
            <!-- Ingredients Tab -->
            <div class="tab-pane fade show active" id="ingredients">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Main Ingredients</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Premium Basmati Rice</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Fresh Chicken (500g)</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Yogurt</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Onions & Tomatoes</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Ginger-Garlic Paste</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Saffron & Bay Leaves</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Mixed Spices (Garam Masala)</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Fresh Mint & Coriander</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Ghee (Clarified Butter)</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Rose Water</li>
                                </ul>
                            </div>
                        </div>
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Note:</strong> All ingredients are fresh and sourced from trusted suppliers.
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Nutrition Tab -->
            <div class="tab-pane fade" id="nutrition">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Nutritional Information (Per Serving)</h5>
                        <div class="row g-4">
                            <div class="col-md-3 col-6">
                                <div class="nutrition-box text-center p-3 bg-light rounded">
                                    <h3 class="text-success mb-0">520</h3>
                                    <small class="text-muted">Calories</small>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="nutrition-box text-center p-3 bg-light rounded">
                                    <h3 class="text-success mb-0">28g</h3>
                                    <small class="text-muted">Protein</small>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="nutrition-box text-center p-3 bg-light rounded">
                                    <h3 class="text-success mb-0">65g</h3>
                                    <small class="text-muted">Carbs</small>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="nutrition-box text-center p-3 bg-light rounded">
                                    <h3 class="text-success mb-0">18g</h3>
                                    <small class="text-muted">Fat</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Chef Tab -->
            <div class="tab-pane fade" id="chef">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-3 text-center mb-3 mb-md-0">
                                <img src="https://i.pravatar.cc/150?img=5" alt="Chef Sarah" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                                <h5 class="fw-bold">Chef Sarah</h5>
                                <p class="text-muted mb-0">Master Chef</p>
                                <div class="text-warning mt-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <span class="text-muted ms-2">(5.0)</span>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <h5 class="fw-bold mb-3">About Chef Sarah's Kitchen</h5>
                                <p class="text-muted">
                                    With over 15 years of experience in traditional South Asian cuisine, Chef Sarah has mastered 
                                    the art of creating authentic homemade meals. Her passion for cooking began in her grandmother's 
                                    kitchen, where she learned the secret recipes passed down through generations.
                                </p>
                                <div class="row g-3 mt-3">
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-award text-success fa-2x me-3"></i>
                                            <div>
                                                <h6 class="mb-0">250+</h6>
                                                <small class="text-muted">Products</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-users text-success fa-2x me-3"></i>
                                            <div>
                                                <h6 class="mb-0">5,000+</h6>
                                                <small class="text-muted">Happy Customers</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-calendar text-success fa-2x me-3"></i>
                                            <div>
                                                <h6 class="mb-0">3 Years</h6>
                                                <small class="text-muted">On Platform</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <a href="#" class="btn btn-outline-success">
                                        <i class="fas fa-store me-2"></i>Visit Chef's Store
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Reviews Tab -->
            <div class="tab-pane fade" id="reviews">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <!-- Rating Summary -->
                        <div class="row mb-4">
                            <div class="col-md-4 text-center border-end">
                                <h1 class="display-2 fw-bold text-success mb-0">4.5</h1>
                                <div class="text-warning mb-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                                <p class="text-muted">Based on 128 reviews</p>
                            </div>
                            <div class="col-md-8">
                                <div class="rating-bars">
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="me-2">5 <i class="fas fa-star text-warning"></i></span>
                                        <div class="progress flex-fill me-2" style="height: 10px;">
                                            <div class="progress-bar bg-success" style="width: 75%"></div>
                                        </div>
                                        <span class="text-muted">96</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="me-2">4 <i class="fas fa-star text-warning"></i></span>
                                        <div class="progress flex-fill me-2" style="height: 10px;">
                                            <div class="progress-bar bg-success" style="width: 15%"></div>
                                        </div>
                                        <span class="text-muted">20</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="me-2">3 <i class="fas fa-star text-warning"></i></span>
                                        <div class="progress flex-fill me-2" style="height: 10px;">
                                            <div class="progress-bar bg-success" style="width: 7%"></div>
                                        </div>
                                        <span class="text-muted">9</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="me-2">2 <i class="fas fa-star text-warning"></i></span>
                                        <div class="progress flex-fill me-2" style="height: 10px;">
                                            <div class="progress-bar bg-warning" style="width: 2%"></div>
                                        </div>
                                        <span class="text-muted">2</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="me-2">1 <i class="fas fa-star text-warning"></i></span>
                                        <div class="progress flex-fill me-2" style="height: 10px;">
                                            <div class="progress-bar bg-danger" style="width: 1%"></div>
                                        </div>
                                        <span class="text-muted">1</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <!-- Individual Reviews -->
                        <h5 class="fw-bold mb-4">Customer Reviews</h5>
                        
                        <!-- Review 1 -->
                        <div class="review-item mb-4 pb-4 border-bottom">
                            <div class="d-flex align-items-start">
                                <img src="https://i.pravatar.cc/60?img=12" alt="User" class="rounded-circle me-3" style="width: 50px; height: 50px;">
                                <div class="flex-fill">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="mb-0">Amal Perera</h6>
                                            <small class="text-muted">Verified Purchase</small>
                                        </div>
                                        <small class="text-muted">2 days ago</small>
                                    </div>
                                    <div class="text-warning mb-2">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <p class="mb-2">
                                        Absolutely amazing! The biryani was perfectly cooked with just the right amount of spices. 
                                        The chicken was tender and flavorful. Best homemade biryani I've ever had!
                                    </p>
                                    <div class="review-actions">
                                        <button class="btn btn-sm btn-outline-secondary me-2">
                                            <i class="far fa-thumbs-up me-1"></i>Helpful (15)
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary">
                                            <i class="far fa-comment me-1"></i>Reply
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Review 2 -->
                        <div class="review-item mb-4 pb-4 border-bottom">
                            <div class="d-flex align-items-start">
                                <img src="https://i.pravatar.cc/60?img=25" alt="User" class="rounded-circle me-3" style="width: 50px; height: 50px;">
                                <div class="flex-fill">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="mb-0">Nisha Fernando</h6>
                                            <small class="text-muted">Verified Purchase</small>
                                        </div>
                                        <small class="text-muted">1 week ago</small>
                                    </div>
                                    <div class="text-warning mb-2">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                    </div>
                                    <p class="mb-2">
                                        Great taste and generous portions! The delivery was on time and the packaging was excellent. 
                                        Will definitely order again. Highly recommended!
                                    </p>
                                    <div class="review-actions">
                                        <button class="btn btn-sm btn-outline-secondary me-2">
                                            <i class="far fa-thumbs-up me-1"></i>Helpful (8)
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary">
                                            <i class="far fa-comment me-1"></i>Reply
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Review 3 -->
                        <div class="review-item mb-4">
                            <div class="d-flex align-items-start">
                                <img src="https://i.pravatar.cc/60?img=33" alt="User" class="rounded-circle me-3" style="width: 50px; height: 50px;">
                                <div class="flex-fill">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="mb-0">Ravi Silva</h6>
                                            <small class="text-muted">Verified Purchase</small>
                                        </div>
                                        <small class="text-muted">2 weeks ago</small>
                                    </div>
                                    <div class="text-warning mb-2">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                    </div>
                                    <p class="mb-2">
                                        Very good biryani! Authentic taste and good quality. The only reason for 4 stars is that 
                                        I would have preferred a bit more spice, but that's just personal preference.
                                    </p>
                                    <div class="review-actions">
                                        <button class="btn btn-sm btn-outline-secondary me-2">
                                            <i class="far fa-thumbs-up me-1"></i>Helpful (5)
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary">
                                            <i class="far fa-comment me-1"></i>Reply
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Load More -->
                        <div class="text-center mt-4">
                            <button class="btn btn-outline-success">
                                <i class="fas fa-chevron-down me-2"></i>Load More Reviews
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">You May Also Like</h2>
            <p class="section-subtitle">More delicious options from our menu</p>
        </div>
        
        <div class="row g-4">
            <!-- Related Product 1 -->
            <div class="col-lg-3 col-md-6">
                <div class="card product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1585238341710-489bb2b87e06?w=400&h=300&fit=crop" alt="Pasta">
                    </div>
                    <div class="card-body">
                        <h5 class="product-title">Pasta Carbonara</h5>
                        <p class="text-muted small mb-2">
                            <i class="fas fa-user me-1"></i>Italian Delights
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
                        <a href="product-details.php" class="btn btn-success btn-add-cart btn-sm">
                            <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Related Product 2 -->
            <div class="col-lg-3 col-md-6">
                <div class="card product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1623428187969-5da2dcea5ebf?w=400&h=300&fit=crop" alt="Kottu">
                    </div>
                    <div class="card-body">
                        <h5 class="product-title">Chicken Kottu</h5>
                        <p class="text-muted small mb-2">
                            <i class="fas fa-user me-1"></i>Ceylon Flavors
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
                        <a href="product-details.php" class="btn btn-success btn-add-cart btn-sm">
                            <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Related Product 3 -->
            <div class="col-lg-3 col-md-6">
                <div class="card product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400&h=300&fit=crop" alt="Pizza">
                    </div>
                    <div class="card-body">
                        <h5 class="product-title">Margherita Pizza</h5>
                        <p class="text-muted small mb-2">
                            <i class="fas fa-user me-1"></i>Italian Delights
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
                        <a href="product-details.php" class="btn btn-success btn-add-cart btn-sm">
                            <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Related Product 4 -->
            <div class="col-lg-3 col-md-6">
                <div class="card product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=400&h=300&fit=crop" alt="Cake">
                    </div>
                    <div class="card-body">
                        <h5 class="product-title">Chocolate Cake</h5>
                        <p class="text-muted small mb-2">
                            <i class="fas fa-user me-1"></i>Sweet Dreams Bakery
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
                        <a href="product-details.php" class="btn btn-success btn-add-cart btn-sm">
                            <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>