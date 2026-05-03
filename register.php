<?php
$page_title = "Register";
include 'includes/header.php';
include 'includes/navbar.php';

// Get user type from URL (default to customer)
$userType = isset($_GET['type']) ? $_GET['type'] : 'customer';
?>

<!-- Register Section -->
<section class="auth-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <!-- Register Card -->
                <div class="card border-0 shadow-lg auth-card">
                    <div class="card-body p-5">
                        <!-- Logo/Title -->
                        <div class="text-center mb-4">
                            <div class="auth-icon mb-3">
                                <i class="fas fa-user-plus fa-4x text-success"></i>
                            </div>
                            <h2 class="fw-bold mb-2">Create Account</h2>
                            <p class="text-muted">Join our food community</p>
                        </div>

                        <!-- User Type Selector -->
                        <div class="user-type-selector mb-4">
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="userType" id="typeCustomer" value="customer" <?php echo $userType === 'customer' ? 'checked' : ''; ?>>
                                <label class="btn btn-outline-success" for="typeCustomer">
                                    <i class="fas fa-user me-2"></i>Customer
                                </label>

                                <input type="radio" class="btn-check" name="userType" id="typeSeller" value="seller" <?php echo $userType === 'seller' ? 'checked' : ''; ?>>
                                <label class="btn btn-outline-success" for="typeSeller">
                                    <i class="fas fa-store me-2"></i>Seller
                                </label>
                            </div>
                        </div>

                        <!-- Register Form -->
                        <form id="registerForm">
                            <div class="row g-3">
                                <!-- Full Name -->
                                <div class="col-12">
                                    <label for="registerName" class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-user text-muted"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control border-start-0" 
                                               id="registerName" 
                                               name="fullName" 
                                               placeholder="Enter your full name"
                                               required>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="col-12">
                                    <label for="registerEmail" class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-envelope text-muted"></i>
                                        </span>
                                        <input type="email" 
                                               class="form-control border-start-0" 
                                               id="registerEmail" 
                                               name="email" 
                                               placeholder="Enter your email"
                                               required>
                                    </div>
                                </div>

                                <!-- Phone -->
                                <div class="col-12">
                                    <label for="registerPhone" class="form-label fw-bold">Phone Number <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-phone text-muted"></i>
                                        </span>
                                        <input type="tel" 
                                               class="form-control border-start-0" 
                                               id="registerPhone" 
                                               name="phone" 
                                               placeholder="+94 77 123 4567"
                                               required>
                                    </div>
                                </div>

                                <!-- Seller-specific fields -->
                                <div id="sellerFields" style="display: <?php echo $userType === 'seller' ? 'block' : 'none'; ?>;">
                                    <!-- Business Name -->
                                    <div class="col-12 mb-3">
                                        <label for="businessName" class="form-label fw-bold">Business Name <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="fas fa-store text-muted"></i>
                                            </span>
                                            <input type="text" 
                                                   class="form-control border-start-0" 
                                                   id="businessName" 
                                                   name="businessName" 
                                                   placeholder="Your kitchen/business name">
                                        </div>
                                    </div>

                                    <!-- Address -->
                                    <div class="col-12 mb-3">
                                        <label for="businessAddress" class="form-label fw-bold">Business Address <span class="text-danger">*</span></label>
                                        <textarea class="form-control" 
                                                  id="businessAddress" 
                                                  name="businessAddress" 
                                                  rows="2"
                                                  placeholder="Enter your business address"></textarea>
                                    </div>
                                </div>

                                <!-- Password -->
                                <div class="col-md-6">
                                    <label for="registerPassword" class="form-label fw-bold">Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-lock text-muted"></i>
                                        </span>
                                        <input type="password" 
                                               class="form-control border-start-0 border-end-0" 
                                               id="registerPassword" 
                                               name="password" 
                                               placeholder="Create password"
                                               required>
                                        <button class="btn btn-outline-secondary border-start-0" 
                                                type="button" 
                                                onclick="togglePassword('registerPassword')">
                                            <i class="fas fa-eye" id="registerPasswordIcon"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted">Minimum 8 characters</small>
                                </div>

                                <!-- Confirm Password -->
                                <div class="col-md-6">
                                    <label for="confirmPassword" class="form-label fw-bold">Confirm Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-lock text-muted"></i>
                                        </span>
                                        <input type="password" 
                                               class="form-control border-start-0 border-end-0" 
                                               id="confirmPassword" 
                                               name="confirmPassword" 
                                               placeholder="Confirm password"
                                               required>
                                        <button class="btn btn-outline-secondary border-start-0" 
                                                type="button" 
                                                onclick="togglePassword('confirmPassword')">
                                            <i class="fas fa-eye" id="confirmPasswordIcon"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Password Strength Indicator -->
                                <div class="col-12">
                                    <div class="password-strength" id="passwordStrength" style="display: none;">
                                        <small class="text-muted">Password Strength: </small>
                                        <div class="progress" style="height: 5px;">
                                            <div class="progress-bar" id="strengthBar"></div>
                                        </div>
                                        <small id="strengthText"></small>
                                    </div>
                                </div>

                                <!-- Terms & Conditions -->
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                                        <label class="form-check-label" for="agreeTerms">
                                            I agree to the <a href="#" class="text-success">Terms & Conditions</a> and <a href="#" class="text-success">Privacy Policy</a>
                                        </label>
                                    </div>
                                </div>

                                <!-- Seller Agreement -->
                                <div id="sellerAgreement" class="col-12" style="display: <?php echo $userType === 'seller' ? 'block' : 'none'; ?>;">
                                    <div class="alert alert-info">
                                        <small>
                                            <i class="fas fa-info-circle me-1"></i>
                                            <strong>Seller Note:</strong> Your account will be reviewed and approved by our admin team within 24-48 hours.
                                        </small>
                                    </div>
                                </div>

                                <!-- Register Button -->
                                <div class="col-12">
                                    <button type="submit" class="btn btn-success btn-lg w-100 mb-3">
                                        <i class="fas fa-user-plus me-2"></i>Create Account
                                    </button>
                                </div>
                            </div>

                            <!-- Divider -->
                            <div class="divider mb-3">
                                <span class="divider-text">OR</span>
                            </div>

                            <!-- Social Register -->
                            <div class="row g-2 mb-4">
                                <div class="col-6">
                                    <button type="button" class="btn btn-outline-primary w-100">
                                        <i class="fab fa-facebook-f me-2"></i>Facebook
                                    </button>
                                </div>
                                <div class="col-6">
                                    <button type="button" class="btn btn-outline-danger w-100">
                                        <i class="fab fa-google me-2"></i>Google
                                    </button>
                                </div>
                            </div>

                            <!-- Login Link -->
                            <div class="text-center">
                                <p class="mb-0 text-muted">
                                    Already have an account? 
                                    <a href="login.php" class="text-success fw-bold text-decoration-none">Login Here</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>