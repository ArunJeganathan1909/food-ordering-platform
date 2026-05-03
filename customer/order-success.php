<?php
$page_title = "Order Confirmed";
include '../includes/header.php';
include '../includes/navbar.php';
?>

<!-- Success Animation Section -->
<section class="success-hero bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <!-- Success Animation -->
                <div class="success-animation mb-4">
                    <div class="success-checkmark">
                        <div class="check-icon">
                            <span class="icon-line line-tip"></span>
                            <span class="icon-line line-long"></span>
                            <div class="icon-circle"></div>
                            <div class="icon-fix"></div>
                        </div>
                    </div>
                </div>
                
                <h1 class="display-4 fw-bold text-success mb-3">Order Placed Successfully!</h1>
                <p class="lead text-muted mb-4">
                    Thank you for your order. We've sent a confirmation email to your inbox.
                </p>
                
                <!-- Order Number -->
                <div class="order-number-box bg-white rounded shadow-sm p-4 mb-4 d-inline-block">
                    <p class="text-muted mb-2 small">Your Order Number</p>
                    <h3 class="fw-bold text-success mb-0" id="orderNumber">#ORD-2024-12345</h3>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Order Details Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Left Column - Order Information -->
            <div class="col-lg-8">
                <!-- Order Items -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-shopping-bag text-success me-2"></i>
                            Order Items
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Chef</th>
                                        <th>Quantity</th>
                                        <th class="text-end">Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Item 1 -->
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=60&h=60&fit=crop" 
                                                     alt="Product" 
                                                     class="rounded me-3"
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                                <span class="fw-bold">Chicken Biryani</span>
                                            </div>
                                        </td>
                                        <td>
                                            <small class="text-muted">Chef Sarah's Kitchen</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">x 2</span>
                                        </td>
                                        <td class="text-end fw-bold">Rs. 1,700.00</td>
                                    </tr>
                                    
                                    <!-- Item 2 -->
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=60&h=60&fit=crop" 
                                                     alt="Product" 
                                                     class="rounded me-3"
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                                <span class="fw-bold">Margherita Pizza</span>
                                            </div>
                                        </td>
                                        <td>
                                            <small class="text-muted">Italian Delights</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">x 1</span>
                                        </td>
                                        <td class="text-end fw-bold">Rs. 1,200.00</td>
                                    </tr>
                                    
                                    <!-- Item 3 -->
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=60&h=60&fit=crop" 
                                                     alt="Product" 
                                                     class="rounded me-3"
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                                <span class="fw-bold">Chocolate Cake</span>
                                            </div>
                                        </td>
                                        <td>
                                            <small class="text-muted">Sweet Dreams Bakery</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">x 1</span>
                                        </td>
                                        <td class="text-end fw-bold">Rs. 950.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Delivery & Payment Info -->
                <div class="row g-4 mb-4">
                    <!-- Delivery Information -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-bottom">
                                <h6 class="mb-0 fw-bold">
                                    <i class="fas fa-map-marker-alt text-success me-2"></i>
                                    Delivery Address
                                </h6>
                            </div>
                            <div class="card-body">
                                <p class="mb-1 fw-bold" id="customerName">John Doe</p>
                                <p class="mb-1 text-muted" id="customerPhone">+94 77 123 4567</p>
                                <p class="mb-1 text-muted" id="customerAddress">123 Main Street, Colombo 03</p>
                                <p class="mb-0 text-muted" id="customerCity">Colombo, 10100</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payment Information -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-bottom">
                                <h6 class="mb-0 fw-bold">
                                    <i class="fas fa-credit-card text-success me-2"></i>
                                    Payment Method
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-money-bill-wave fa-2x text-success me-3"></i>
                                    <div>
                                        <p class="mb-0 fw-bold">Cash on Delivery</p>
                                        <small class="text-muted">Pay when you receive</small>
                                    </div>
                                </div>
                                <div class="alert alert-info mb-0">
                                    <small><i class="fas fa-info-circle me-1"></i>Please keep exact change ready</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delivery Schedule -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h6 class="mb-0 fw-bold">
                            <i class="fas fa-calendar-alt text-success me-2"></i>
                            Delivery Schedule
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <p class="mb-1 text-muted small">Delivery Date</p>
                                <p class="mb-0 fw-bold" id="deliveryDate">December 25, 2024</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1 text-muted small">Preferred Time</p>
                                <p class="mb-0 fw-bold" id="deliveryTime">Evening (3 PM - 6 PM)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Timeline -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h6 class="mb-0 fw-bold">
                            <i class="fas fa-clock text-success me-2"></i>
                            Order Status Timeline
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <!-- Step 1 -->
                            <div class="timeline-item completed">
                                <div class="timeline-marker">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6 class="fw-bold mb-1">Order Placed</h6>
                                    <p class="text-muted small mb-0">Today at 2:30 PM</p>
                                </div>
                            </div>
                            
                            <!-- Step 2 -->
                            <div class="timeline-item pending">
                                <div class="timeline-marker">
                                    <i class="fas fa-hourglass-half"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6 class="fw-bold mb-1">Order Confirmed</h6>
                                    <p class="text-muted small mb-0">Waiting for chef confirmation</p>
                                </div>
                            </div>
                            
                            <!-- Step 3 -->
                            <div class="timeline-item pending">
                                <div class="timeline-marker">
                                    <i class="fas fa-utensils"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6 class="fw-bold mb-1">Preparing</h6>
                                    <p class="text-muted small mb-0">Chef will start preparing</p>
                                </div>
                            </div>
                            
                            <!-- Step 4 -->
                            <div class="timeline-item pending">
                                <div class="timeline-marker">
                                    <i class="fas fa-truck"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6 class="fw-bold mb-1">Out for Delivery</h6>
                                    <p class="text-muted small mb-0">On the way to you</p>
                                </div>
                            </div>
                            
                            <!-- Step 5 -->
                            <div class="timeline-item pending">
                                <div class="timeline-marker">
                                    <i class="fas fa-box-open"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6 class="fw-bold mb-1">Delivered</h6>
                                    <p class="text-muted small mb-0">Order completed</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Order Summary & Actions -->
            <div class="col-lg-4">
                <!-- Order Summary -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0 fw-bold">
                            <i class="fas fa-receipt me-2"></i>
                            Order Summary
                        </h6>
                    </div>
                    <div class="card-body">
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
                        
                        <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                            <span class="text-muted">Tax (5%)</span>
                            <span class="fw-bold">Rs. 173.25</span>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <h6 class="fw-bold mb-0">Total Paid</h6>
                            <h6 class="fw-bold mb-0 text-success">Rs. 3,638.25</h6>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <a href="orders.php" class="btn btn-success w-100 mb-2">
                            <i class="fas fa-box me-2"></i>Track Your Order
                        </a>
                        <a href="../shop.php" class="btn btn-outline-success w-100 mb-2">
                            <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                        </a>
                        <button class="btn btn-outline-secondary w-100" onclick="window.print()">
                            <i class="fas fa-print me-2"></i>Print Receipt
                        </button>
                    </div>
                </div>

                <!-- Help & Support -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-headset text-success me-2"></i>
                            Need Help?
                        </h6>
                        
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-phone text-success me-3"></i>
                            <div>
                                <p class="mb-0 small fw-bold">Call Us</p>
                                <a href="tel:+94771234567" class="text-success text-decoration-none">+94 77 123 4567</a>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-envelope text-success me-3"></i>
                            <div>
                                <p class="mb-0 small fw-bold">Email Us</p>
                                <a href="mailto:support@homemadefoods.lk" class="text-success text-decoration-none">support@homemadefoods.lk</a>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center">
                            <i class="fas fa-comment text-success me-3"></i>
                            <div>
                                <p class="mb-0 small fw-bold">Live Chat</p>
                                <a href="#" class="text-success text-decoration-none">Chat with us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- What's Next Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-4">
            <h3 class="fw-bold">What Happens Next?</h3>
            <p class="text-muted">Here's what to expect with your order</p>
        </div>
        
        <div class="row g-4">
            <!-- Step 1 -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body p-4">
                        <div class="step-icon bg-success bg-opacity-10 rounded-circle mx-auto mb-3" 
                             style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                        <h6 class="fw-bold mb-2">Chef Confirms</h6>
                        <p class="text-muted small mb-0">
                            Your chef will confirm the order within 2 hours
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Step 2 -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body p-4">
                        <div class="step-icon bg-warning bg-opacity-10 rounded-circle mx-auto mb-3" 
                             style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-utensils fa-2x text-warning"></i>
                        </div>
                        <h6 class="fw-bold mb-2">Fresh Preparation</h6>
                        <p class="text-muted small mb-0">
                            Your meal will be freshly prepared on delivery day
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Step 3 -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body p-4">
                        <div class="step-icon bg-info bg-opacity-10 rounded-circle mx-auto mb-3" 
                             style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-truck fa-2x text-info"></i>
                        </div>
                        <h6 class="fw-bold mb-2">Safe Delivery</h6>
                        <p class="text-muted small mb-0">
                            Delivered fresh and hot to your doorstep
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Step 4 -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body p-4">
                        <div class="step-icon bg-danger bg-opacity-10 rounded-circle mx-auto mb-3" 
                             style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-heart fa-2x text-danger"></i>
                        </div>
                        <h6 class="fw-bold mb-2">Enjoy & Review</h6>
                        <p class="text-muted small mb-0">
                            Enjoy your meal and share your feedback
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>