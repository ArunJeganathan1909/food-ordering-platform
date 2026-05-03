<?php
$page_title = "Profile Settings";
include '../includes/header.php';
include '../includes/navbar.php';
?>

<!-- Profile Section -->
<section class="dashboard-section py-4 bg-light">
    <div class="container">
        <div class="row">
            <!-- Sidebar (same as dashboard) -->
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
                        <a href="index.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                        <a href="orders.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
                            <i class="fas fa-shopping-bag me-2"></i>My Orders
                            <span class="badge bg-success float-end">3</span>
                        </a>
                        <a href="profile.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
                            <i class="fas fa-user-edit me-2"></i>Profile Settings
                        </a>
                        <a href="cart.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'cart.php' ? 'active' : ''; ?>">
                            <i class="fas fa-shopping-cart me-2"></i>Shopping Cart
                            <span class="badge bg-danger float-end">2</span>
                        </a>
                        <a href="wishlist.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'wishlist.php' ? 'active' : ''; ?>">
                            <i class="fas fa-heart me-2"></i>Wishlist
                            <span class="badge bg-light text-dark float-end">5</span>
                        </a>
                        <a href="addresses.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'addresses.php' ? 'active' : ''; ?>">
                            <i class="fas fa-map-marker-alt me-2"></i>Addresses
                        </a>
                        <a href="notifications.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'notifications.php' ? 'active' : ''; ?>">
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
                <h3 class="fw-bold mb-4">Profile Settings</h3>
                
                <!-- Profile Picture Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-image text-success me-2"></i>Profile Picture
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center mb-3 mb-md-0">
                                <img src="https://i.pravatar.cc/120?img=12" 
                                     alt="Profile" 
                                     class="rounded-circle"
                                     id="profilePreview"
                                     style="width: 100px; height: 100px; object-fit: cover;">
                            </div>
                            <div class="col-md-10">
                                <h6 class="fw-bold mb-2">Upload New Photo</h6>
                                <p class="text-muted small mb-3">Allowed JPG, PNG. Max size of 2MB</p>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-success" onclick="document.getElementById('profilePicture').click()">
                                        <i class="fas fa-upload me-2"></i>Upload Photo
                                    </button>
                                    <button class="btn btn-outline-danger">
                                        <i class="fas fa-trash me-2"></i>Remove
                                    </button>
                                    <input type="file" id="profilePicture" class="d-none" accept="image/*" onchange="previewImage(this)">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Personal Information -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-user text-success me-2"></i>Personal Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="personalInfoForm">
                            <div class="row g-3">
                                <!-- Full Name -->
                                <div class="col-md-6">
                                    <label for="fullName" class="form-label fw-bold">Full Name</label>
                                    <input type="text" class="form-control" id="fullName" value="John Doe" required>
                                </div>
                                
                                <!-- Email -->
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-bold">Email Address</label>
                                    <input type="email" class="form-control" id="email" value="john.doe@email.com" required>
                                </div>
                                
                                <!-- Phone -->
                                <div class="col-md-6">
                                    <label for="phone" class="form-label fw-bold">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" value="+94 77 123 4567" required>
                                </div>
                                
                                <!-- Date of Birth -->
                                <div class="col-md-6">
                                    <label for="dob" class="form-label fw-bold">Date of Birth</label>
                                    <input type="date" class="form-control" id="dob" value="1990-01-15">
                                </div>
                                
                                <!-- Gender -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Gender</label>
                                    <div class="d-flex gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="gender" id="male" value="male" checked>
                                            <label class="form-check-label" for="male">Male</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="gender" id="female" value="female">
                                            <label class="form-check-label" for="female">Female</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="gender" id="other" value="other">
                                            <label class="form-check-label" for="other">Other</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Address -->
                                <div class="col-12">
                                    <label for="address" class="form-label fw-bold">Address</label>
                                    <textarea class="form-control" id="address" rows="2" placeholder="Enter your address">123 Main Street, Colombo 03</textarea>
                                </div>
                                
                                <!-- Save Button -->
                                <div class="col-12">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save me-2"></i>Save Changes
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Change Password -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-lock text-success me-2"></i>Change Password
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="changePasswordForm">
                            <div class="row g-3">
                                <!-- Current Password -->
                                <div class="col-md-12">
                                    <label for="currentPassword" class="form-label fw-bold">Current Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="currentPassword" required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('currentPassword')">
                                            <i class="fas fa-eye" id="currentPasswordIcon"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- New Password -->
                                <div class="col-md-6">
                                    <label for="newPassword" class="form-label fw-bold">New Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="newPassword" required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('newPassword')">
                                            <i class="fas fa-eye" id="newPasswordIcon"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted">Minimum 8 characters</small>
                                </div>
                                
                                <!-- Confirm Password -->
                                <div class="col-md-6">
                                    <label for="confirmNewPassword" class="form-label fw-bold">Confirm New Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="confirmNewPassword" required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirmNewPassword')">
                                            <i class="fas fa-eye" id="confirmNewPasswordIcon"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Change Password Button -->
                                <div class="col-12">
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-key me-2"></i>Update Password
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Email Preferences -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-bell text-success me-2"></i>Email Preferences
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="orderUpdates" checked>
                            <label class="form-check-label" for="orderUpdates">
                                <strong>Order Updates</strong>
                                <p class="text-muted small mb-0">Receive notifications about your order status</p>
                            </label>
                        </div>
                        
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="promotions" checked>
                            <label class="form-check-label" for="promotions">
                                <strong>Promotional Emails</strong>
                                <p class="text-muted small mb-0">Receive special offers and discounts</p>
                            </label>
                        </div>
                        
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="newsletter">
                            <label class="form-check-label" for="newsletter">
                                <strong>Newsletter</strong>
                                <p class="text-muted small mb-0">Weekly food and recipe updates</p>
                            </label>
                        </div>
                        
                        <button class="btn btn-success">
                            <i class="fas fa-save me-2"></i>Save Preferences
                        </button>
                    </div>
                </div>
                
                <!-- Delete Account -->
                <div class="card border-0 shadow-sm border-danger">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-bold text-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>Danger Zone
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">
                            Once you delete your account, there is no going back. Please be certain.
                        </p>
                        <button class="btn btn-outline-danger" onclick="confirmDelete()">
                            <i class="fas fa-trash me-2"></i>Delete Account
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>