<?php
$page_title = "Shopping Cart";
include '../includes/header.php';
include '../includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header bg-success text-white py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 fw-bold mb-2">Shopping Cart</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="../index.php" class="text-white text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item"><a href="../shop.php" class="text-white text-decoration-none">Shop</a></li>
                        <li class="breadcrumb-item text-white active">Cart</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6 text-md-end">
                <i class="fas fa-shopping-cart fa-3x opacity-50"></i>
            </div>
        </div>
    </div>
</section>

<!-- Cart Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Cart Items -->
            <div class="col-lg-8">
                <!-- Cart Header -->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0">
                                <i class="fas fa-shopping-basket text-success me-2"></i>
                                Cart Items (<span id="cartItemCount">3</span>)
                            </h5>
                            <button class="btn btn-outline-danger btn-sm" onclick="clearCart()">
                                <i class="fas fa-trash me-1"></i>Clear Cart
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Cart Items List -->
                <div id="cartItemsContainer">
                    <!-- Cart Item 1 -->
                    <div class="card border-0 shadow-sm mb-3 cart-item" data-item-id="1">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <!-- Product Image -->
                                <div class="col-md-2 col-3 mb-3 mb-md-0">
                                    <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=200&h=200&fit=crop" 
                                         alt="Chicken Biryani" 
                                         class="img-fluid rounded">
                                </div>
                                
                                <!-- Product Info -->
                                <div class="col-md-4 col-9 mb-3 mb-md-0">
                                    <h6 class="fw-bold mb-2">Chicken Biryani</h6>
                                    <p class="text-muted small mb-1">
                                        <i class="fas fa-user me-1"></i>Chef Sarah's Kitchen
                                    </p>
                                    <p class="text-muted small mb-0">
                                        <i class="fas fa-calendar me-1"></i>Delivery: Dec 25, 2024
                                    </p>
                                </div>
                                
                                <!-- Quantity -->
                                <div class="col-md-3 col-6 mb-3 mb-md-0">
                                    <label class="form-label small fw-bold">Quantity</label>
                                    <div class="input-group input-group-sm">
                                        <button class="btn btn-outline-success" type="button" onclick="updateQuantity(1, 'decrease')">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="number" class="form-control text-center" value="2" min="1" max="10" readonly>
                                        <button class="btn btn-outline-success" type="button" onclick="updateQuantity(1, 'increase')">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Price & Remove -->
                                <div class="col-md-3 col-6 text-end">
                                    <p class="fw-bold text-success mb-2 item-price" data-price="850">Rs. 1,700.00</p>
                                    <button class="btn btn-sm btn-outline-danger" onclick="removeItem(1)">
                                        <i class="fas fa-trash me-1"></i>Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cart Item 2 -->
                    <div class="card border-0 shadow-sm mb-3 cart-item" data-item-id="2">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-2 col-3 mb-3 mb-md-0">
                                    <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=200&h=200&fit=crop" 
                                         alt="Margherita Pizza" 
                                         class="img-fluid rounded">
                                </div>
                                
                                <div class="col-md-4 col-9 mb-3 mb-md-0">
                                    <h6 class="fw-bold mb-2">Margherita Pizza</h6>
                                    <p class="text-muted small mb-1">
                                        <i class="fas fa-user me-1"></i>Italian Delights
                                    </p>
                                    <p class="text-muted small mb-0">
                                        <i class="fas fa-calendar me-1"></i>Delivery: Dec 25, 2024
                                    </p>
                                </div>
                                
                                <div class="col-md-3 col-6 mb-3 mb-md-0">
                                    <label class="form-label small fw-bold">Quantity</label>
                                    <div class="input-group input-group-sm">
                                        <button class="btn btn-outline-success" type="button" onclick="updateQuantity(2, 'decrease')">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="number" class="form-control text-center" value="1" min="1" max="10" readonly>
                                        <button class="btn btn-outline-success" type="button" onclick="updateQuantity(2, 'increase')">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="col-md-3 col-6 text-end">
                                    <p class="fw-bold text-success mb-2 item-price" data-price="1200">Rs. 1,200.00</p>
                                    <button class="btn btn-sm btn-outline-danger" onclick="removeItem(2)">
                                        <i class="fas fa-trash me-1"></i>Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cart Item 3 -->
                    <div class="card border-0 shadow-sm mb-3 cart-item" data-item-id="3">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-2 col-3 mb-3 mb-md-0">
                                    <img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=200&h=200&fit=crop" 
                                         alt="Chocolate Cake" 
                                         class="img-fluid rounded">
                                </div>
                                
                                <div class="col-md-4 col-9 mb-3 mb-md-0">
                                    <h6 class="fw-bold mb-2">Chocolate Cake</h6>
                                    <p class="text-muted small mb-1">
                                        <i class="fas fa-user me-1"></i>Sweet Dreams Bakery
                                    </p>
                                    <p class="text-muted small mb-0">
                                        <i class="fas fa-calendar me-1"></i>Delivery: Dec 26, 2024
                                    </p>
                                </div>
                                
                                <div class="col-md-3 col-6 mb-3 mb-md-0">
                                    <label class="form-label small fw-bold">Quantity</label>
                                    <div class="input-group input-group-sm">
                                        <button class="btn btn-outline-success" type="button" onclick="updateQuantity(3, 'decrease')">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="number" class="form-control text-center" value="1" min="1" max="10" readonly>
                                        <button class="btn btn-outline-success" type="button" onclick="updateQuantity(3, 'increase')">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="col-md-3 col-6 text-end">
                                    <p class="fw-bold text-success mb-2 item-price" data-price="950">Rs. 950.00</p>
                                    <button class="btn btn-sm btn-outline-danger" onclick="removeItem(3)">
                                        <i class="fas fa-trash me-1"></i>Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty Cart Message (Hidden by default) -->
                <div id="emptyCartMessage" class="card border-0 shadow-sm text-center py-5" style="display: none;">
                    <div class="card-body">
                        <i class="fas fa-shopping-cart fa-5x text-muted mb-4 opacity-50"></i>
                        <h4 class="fw-bold mb-3">Your Cart is Empty</h4>
                        <p class="text-muted mb-4">Looks like you haven't added any items to your cart yet.</p>
                        <a href="../shop.php" class="btn btn-success btn-lg">
                            <i class="fas fa-shopping-basket me-2"></i>Start Shopping
                        </a>
                    </div>
                </div>

                <!-- Continue Shopping -->
                <div class="mt-3">
                    <a href="../shop.php" class="btn btn-outline-success">
                        <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                    </a>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-receipt me-2"></i>Order Summary
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Subtotal -->
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-bold" id="subtotal">Rs. 3,850.00</span>
                        </div>
                        
                        <!-- Delivery Fee -->
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Delivery Fee</span>
                            <span class="fw-bold" id="deliveryFee">Rs. 200.00</span>
                        </div>
                        
                        <!-- Discount -->
                        <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                            <span class="text-muted">Discount</span>
                            <span class="text-danger fw-bold" id="discount">- Rs. 0.00</span>
                        </div>
                        
                        <!-- Total -->
                        <div class="d-flex justify-content-between mb-4">
                            <h5 class="fw-bold mb-0">Total</h5>
                            <h5 class="fw-bold mb-0 text-success" id="total">Rs. 4,050.00</h5>
                        </div>
                        
                        <!-- Promo Code -->
                        <div class="mb-4">
                            <label class="form-label fw-bold small">Have a promo code?</label>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Enter code" id="promoCode">
                                <button class="btn btn-outline-success" type="button" onclick="applyPromo()">
                                    Apply
                                </button>
                            </div>
                            <small class="text-muted">Try: <span class="badge bg-info text-dark">SAVE10</span></small>
                        </div>
                        
                        <!-- Free Delivery Alert -->
                        <div class="alert alert-info mb-4" id="deliveryAlert">
                            <i class="fas fa-truck me-2"></i>
                            <small>Add Rs. <strong id="amountToFreeDelivery">150.00</strong> more for free delivery!</small>
                        </div>
                        
                        <!-- Checkout Button -->
                        <a href="checkout.php" class="btn btn-success btn-lg w-100 mb-3">
                            <i class="fas fa-lock me-2"></i>Proceed to Checkout
                        </a>
                        
                        <!-- Payment Methods -->
                        <div class="text-center">
                            <small class="text-muted d-block mb-2">We accept:</small>
                            <div class="d-flex justify-content-center gap-2">
                                <i class="fab fa-cc-visa fa-2x text-primary"></i>
                                <i class="fab fa-cc-mastercard fa-2x text-warning"></i>
                                <i class="fab fa-cc-amex fa-2x text-info"></i>
                                <i class="fas fa-money-bill-wave fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Features -->
                <div class="card border-0 shadow-sm mt-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="feature-icon bg-success bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-shield-alt text-success"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Secure Payment</h6>
                                <small class="text-muted">100% secure payment</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center mb-3">
                            <div class="feature-icon bg-success bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-truck text-success"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Free Delivery</h6>
                                <small class="text-muted">On orders over Rs. 2000</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center">
                            <div class="feature-icon bg-success bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-undo text-success"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Easy Returns</h6>
                                <small class="text-muted">Hassle-free returns</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recommended Products -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-4">
            <h3 class="fw-bold">You May Also Like</h3>
            <p class="text-muted">Complete your order with these items</p>
        </div>
        
        <div class="row g-4">
            <!-- Product 1 -->
            <div class="col-lg-3 col-md-6">
                <div class="card product-card border-0 shadow-sm h-100">
                    <div class="product-image" style="height: 200px; overflow: hidden;">
                        <img src="https://images.unsplash.com/photo-1585238341710-489bb2b87e06?w=400&h=300&fit=crop" 
                             alt="Pasta" 
                             class="img-fluid w-100 h-100" 
                             style="object-fit: cover;">
                    </div>
                    <div class="card-body">
                        <h6 class="fw-bold mb-2">Pasta Carbonara</h6>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-success fw-bold">Rs. 980</span>
                            <div class="text-warning small">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>
                        <button class="btn btn-sm btn-success w-100" onclick="quickAdd(4, 'Pasta Carbonara', 980)">
                            <i class="fas fa-plus me-1"></i>Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Product 2 -->
            <div class="col-lg-3 col-md-6">
                <div class="card product-card border-0 shadow-sm h-100">
                    <div class="product-image" style="height: 200px; overflow: hidden;">
                        <img src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=400&h=300&fit=crop" 
                             alt="Salad" 
                             class="img-fluid w-100 h-100" 
                             style="object-fit: cover;">
                    </div>
                    <div class="card-body">
                        <h6 class="fw-bold mb-2">Caesar Salad</h6>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-success fw-bold">Rs. 650</span>
                            <div class="text-warning small">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                            </div>
                        </div>
                        <button class="btn btn-sm btn-success w-100" onclick="quickAdd(5, 'Caesar Salad', 650)">
                            <i class="fas fa-plus me-1"></i>Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Product 3 -->
            <div class="col-lg-3 col-md-6">
                <div class="card product-card border-0 shadow-sm h-100">
                    <div class="product-image" style="height: 200px; overflow: hidden;">
                        <img src="https://images.unsplash.com/photo-1546833999-b9f581a1996d?w=400&h=300&fit=crop" 
                             alt="Waffles" 
                             class="img-fluid w-100 h-100" 
                             style="object-fit: cover;">
                    </div>
                    <div class="card-body">
                        <h6 class="fw-bold mb-2">Belgian Waffles</h6>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-success fw-bold">Rs. 550</span>
                            <div class="text-warning small">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <button class="btn btn-sm btn-success w-100" onclick="quickAdd(6, 'Belgian Waffles', 550)">
                            <i class="fas fa-plus me-1"></i>Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Product 4 -->
            <div class="col-lg-3 col-md-6">
                <div class="card product-card border-0 shadow-sm h-100">
                    <div class="product-image" style="height: 200px; overflow: hidden;">
                        <img src="https://images.unsplash.com/photo-1481931098730-318b6f776db0?w=400&h=300&fit=crop" 
                             alt="Smoothie" 
                             class="img-fluid w-100 h-100" 
                             style="object-fit: cover;">
                    </div>
                    <div class="card-body">
                        <h6 class="fw-bold mb-2">Berry Smoothie</h6>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-success fw-bold">Rs. 450</span>
                            <div class="text-warning small">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <button class="btn btn-sm btn-success w-100" onclick="quickAdd(7, 'Berry Smoothie', 450)">
                            <i class="fas fa-plus me-1"></i>Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>