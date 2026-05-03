<?php
$page_title = "Checkout";
include '../includes/header.php';
include '../includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header bg-success text-white py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="h3 fw-bold mb-2">Checkout</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="../index.php" class="text-white text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item"><a href="cart.php" class="text-white text-decoration-none">Cart</a></li>
                        <li class="breadcrumb-item text-white active">Checkout</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-4 text-md-end">
                <i class="fas fa-credit-card fa-3x opacity-50"></i>
            </div>
        </div>
    </div>
</section>

<!-- Checkout Progress -->
<section class="py-3 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="checkout-progress">
                    <div class="progress-step completed">
                        <div class="step-circle">
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="step-label">Cart</span>
                    </div>
                    <div class="progress-line completed"></div>
                    <div class="progress-step active">
                        <div class="step-circle">2</div>
                        <span class="step-label">Checkout</span>
                    </div>
                    <div class="progress-line"></div>
                    <div class="progress-step">
                        <div class="step-circle">3</div>
                        <span class="step-label">Payment</span>
                    </div>
                    <div class="progress-line"></div>
                    <div class="progress-step">
                        <div class="step-circle">4</div>
                        <span class="step-label">Complete</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Checkout Form -->
<section class="py-5">
    <div class="container">
        <form id="checkoutForm">
            <div class="row g-4">
                <!-- Left Column - Forms -->
                <div class="col-lg-8">
                    
                    <!-- Delivery Information -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-map-marker-alt text-success me-2"></i>
                                Delivery Information
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <!-- Full Name -->
                                <div class="col-md-6">
                                    <label for="fullName" class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="fullName" name="fullName" placeholder="John Doe" required>
                                </div>
                                
                                <!-- Phone Number -->
                                <div class="col-md-6">
                                    <label for="phone" class="form-label fw-bold">Phone Number <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="+94 77 123 4567" required>
                                </div>
                                
                                <!-- Email -->
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="john@example.com" required>
                                </div>
                                
                                <!-- Alternative Phone -->
                                <div class="col-md-6">
                                    <label for="altPhone" class="form-label fw-bold">Alternative Phone</label>
                                    <input type="tel" class="form-control" id="altPhone" name="altPhone" placeholder="+94 11 234 5678">
                                </div>
                                
                                <!-- Address -->
                                <div class="col-12">
                                    <label for="address" class="form-label fw-bold">Delivery Address <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="address" name="address" rows="2" placeholder="Street address, house/apartment number" required></textarea>
                                </div>
                                
                                <!-- City -->
                                <div class="col-md-6">
                                    <label for="city" class="form-label fw-bold">City <span class="text-danger">*</span></label>
                                    <select class="form-select" id="city" name="city" required>
                                        <option value="">Select City</option>
                                        <option value="colombo">Colombo</option>
                                        <option value="mount_lavinia">Mount Lavinia</option>
                                        <option value="dehiwala">Dehiwala</option>
                                        <option value="maharagama">Maharagama</option>
                                        <option value="kotte">Kotte</option>
                                        <option value="moratuwa">Moratuwa</option>
                                    </select>
                                </div>
                                
                                <!-- Postal Code -->
                                <div class="col-md-6">
                                    <label for="postalCode" class="form-label fw-bold">Postal Code <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="postalCode" name="postalCode" placeholder="10100" required>
                                </div>
                                
                                <!-- Special Instructions -->
                                <div class="col-12">
                                    <label for="specialInstructions" class="form-label fw-bold">Special Instructions (Optional)</label>
                                    <textarea class="form-control" id="specialInstructions" name="specialInstructions" rows="2" placeholder="Any special delivery instructions, landmarks, etc."></textarea>
                                </div>
                                
                                <!-- Save Address Checkbox -->
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="saveAddress" name="saveAddress">
                                        <label class="form-check-label" for="saveAddress">
                                            Save this address for future orders
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Date & Time -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-calendar-alt text-success me-2"></i>
                                Delivery Schedule
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <!-- Delivery Date -->
                                <div class="col-md-6">
                                    <label for="deliveryDate" class="form-label fw-bold">Delivery Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="deliveryDate" name="deliveryDate" required>
                                    <small class="text-muted">Orders must be placed 24 hours in advance</small>
                                </div>
                                
                                <!-- Delivery Time -->
                                <div class="col-md-6">
                                    <label for="deliveryTime" class="form-label fw-bold">Preferred Time <span class="text-danger">*</span></label>
                                    <select class="form-select" id="deliveryTime" name="deliveryTime" required>
                                        <option value="">Select Time</option>
                                        <option value="morning">Morning (9 AM - 12 PM)</option>
                                        <option value="afternoon">Afternoon (12 PM - 3 PM)</option>
                                        <option value="evening">Evening (3 PM - 6 PM)</option>
                                        <option value="night">Night (6 PM - 9 PM)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-credit-card text-success me-2"></i>
                                Payment Method
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <!-- Payment Options -->
                            <div class="payment-methods">
                                <!-- Credit/Debit Card -->
                                <div class="form-check payment-option mb-3">
                                    <input class="form-check-input" type="radio" name="paymentMethod" id="paymentCard" value="card" checked>
                                    <label class="form-check-label w-100" for="paymentCard">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <i class="fas fa-credit-card text-primary fa-lg me-2"></i>
                                                <strong>Credit / Debit Card</strong>
                                                <p class="mb-0 small text-muted">Pay securely with your card</p>
                                            </div>
                                            <div>
                                                <i class="fab fa-cc-visa fa-2x text-primary me-1"></i>
                                                <i class="fab fa-cc-mastercard fa-2x text-warning me-1"></i>
                                                <i class="fab fa-cc-amex fa-2x text-info"></i>
                                            </div>
                                        </div>
                                    </label>
                                </div>

                                <!-- Card Details (Shows when card is selected) -->
                                <div id="cardDetails" class="card-payment-form bg-light p-3 rounded mb-3">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label fw-bold">Card Number</label>
                                            <input type="text" class="form-control" placeholder="1234 5678 9012 3456" maxlength="19">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Expiry</label>
                                            <input type="text" class="form-control" placeholder="MM/YY" maxlength="5">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">CVV</label>
                                            <input type="text" class="form-control" placeholder="123" maxlength="4">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">ZIP</label>
                                            <input type="text" class="form-control" placeholder="10100">
                                        </div>
                                    </div>
                                </div>

                                <!-- Online Banking -->
                                <div class="form-check payment-option mb-3">
                                    <input class="form-check-input" type="radio" name="paymentMethod" id="paymentBank" value="bank">
                                    <label class="form-check-label w-100" for="paymentBank">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <i class="fas fa-university text-info fa-lg me-2"></i>
                                                <strong>Online Banking</strong>
                                                <p class="mb-0 small text-muted">Transfer via your bank</p>
                                            </div>
                                        </div>
                                    </label>
                                </div>

                                <!-- Cash on Delivery -->
                                <div class="form-check payment-option">
                                    <input class="form-check-input" type="radio" name="paymentMethod" id="paymentCOD" value="cod">
                                    <label class="form-check-label w-100" for="paymentCOD">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <i class="fas fa-money-bill-wave text-success fa-lg me-2"></i>
                                                <strong>Cash on Delivery</strong>
                                                <p class="mb-0 small text-muted">Pay when you receive</p>
                                            </div>
                                            <span class="badge bg-success">Available</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="termsAgree" required>
                                <label class="form-check-label" for="termsAgree">
                                    I agree to the <a href="#" class="text-success">Terms & Conditions</a> and <a href="#" class="text-success">Privacy Policy</a>
                                </label>
                            </div>
                            
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                <small>Your personal data will be used to process your order and support your experience throughout this website.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Order Summary -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-receipt me-2"></i>
                                Order Summary
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <!-- Order Items -->
                            <div class="order-items mb-3">
                                <h6 class="fw-bold mb-3">Items (3)</h6>
                                
                                <!-- Item 1 -->
                                <div class="d-flex align-items-center mb-3">
                                    <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=60&h=60&fit=crop" 
                                         alt="Product" 
                                         class="rounded me-3" 
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                    <div class="flex-fill">
                                        <p class="mb-0 fw-bold small">Chicken Biryani</p>
                                        <small class="text-muted">Qty: 2</small>
                                    </div>
                                    <span class="fw-bold">Rs. 1,700</span>
                                </div>
                                
                                <!-- Item 2 -->
                                <div class="d-flex align-items-center mb-3">
                                    <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=60&h=60&fit=crop" 
                                         alt="Product" 
                                         class="rounded me-3" 
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                    <div class="flex-fill">
                                        <p class="mb-0 fw-bold small">Margherita Pizza</p>
                                        <small class="text-muted">Qty: 1</small>
                                    </div>
                                    <span class="fw-bold">Rs. 1,200</span>
                                </div>
                                
                                <!-- Item 3 -->
                                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                    <img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=60&h=60&fit=crop" 
                                         alt="Product" 
                                         class="rounded me-3" 
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                    <div class="flex-fill">
                                        <p class="mb-0 fw-bold small">Chocolate Cake</p>
                                        <small class="text-muted">Qty: 1</small>
                                    </div>
                                    <span class="fw-bold">Rs. 950</span>
                                </div>
                            </div>

                            <!-- Price Breakdown -->
                            <div class="price-breakdown">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Subtotal</span>
                                    <span class="fw-bold">Rs. 3,850.00</span>
                                </div>
                                
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Delivery Fee</span>
                                    <span class="fw-bold text-success">FREE</span>
                                </div>
                                
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Discount</span>
                                    <span class="fw-bold text-danger">- Rs. 385.00</span>
                                </div>
                                
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Tax (5%)</span>
                                    <span class="fw-bold">Rs. 173.25</span>
                                </div>
                                
                                <hr class="my-3">
                                
                                <div class="d-flex justify-content-between mb-4">
                                    <h5 class="fw-bold mb-0">Total</h5>
                                    <h5 class="fw-bold mb-0 text-success">Rs. 3,638.25</h5>
                                </div>
                            </div>

                            <!-- Place Order Button -->
                            <button type="submit" class="btn btn-success btn-lg w-100 mb-3">
                                <i class="fas fa-check-circle me-2"></i>Place Order
                            </button>

                            <!-- Back to Cart -->
                            <a href="cart.php" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-arrow-left me-2"></i>Back to Cart
                            </a>
                        </div>
                    </div>

                    <!-- Security Badge -->
                    <div class="card border-0 shadow-sm mt-3">
                        <div class="card-body p-3 text-center">
                            <i class="fas fa-lock fa-2x text-success mb-2"></i>
                            <p class="mb-0 small fw-bold">Secure Checkout</p>
                            <p class="mb-0 small text-muted">Your payment information is encrypted</p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?php include '../includes/footer.php'; ?>