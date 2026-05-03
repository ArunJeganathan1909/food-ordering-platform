// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    
    // Seller Dashboard Functions
    window.confirmOrder = function(orderId) {
        if (confirm('Confirm this order?')) {
            showToast('Order #' + orderId + ' confirmed successfully!', 'success');
            // Here you would make an AJAX call to update order status
        }
    };
    
    window.rejectOrder = function(orderId) {
        if (confirm('Are you sure you want to reject this order?')) {
            showToast('Order #' + orderId + ' has been rejected.', 'warning');
            // Here you would make an AJAX call to reject the order
        }
    };
    
    window.updateStatus = function(orderId) {
        showToast('Updating order status...', 'info');
        // Here you would show a modal to update order status
    };
    
    // Profile Picture Preview
    window.previewImage = function(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profilePreview').src = e.target.result;
                showToast('Profile picture updated!', 'success');
            };
            reader.readAsDataURL(input.files[0]);
        }
    };
    
    // Personal Info Form
    const personalInfoForm = document.getElementById('personalInfoForm');
    if (personalInfoForm) {
        personalInfoForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
            submitBtn.disabled = true;
            
            setTimeout(function() {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                showToast('Profile updated successfully!', 'success');
            }, 1500);
        });
    }
    
    // Change Password Form
    const changePasswordForm = document.getElementById('changePasswordForm');
    if (changePasswordForm) {
        changePasswordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmNewPassword').value;
            
            if (newPassword !== confirmPassword) {
                showToast('Passwords do not match!', 'danger');
                return;
            }
            
            if (newPassword.length < 8) {
                showToast('Password must be at least 8 characters!', 'warning');
                return;
            }
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';
            submitBtn.disabled = true;
            
            setTimeout(function() {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                changePasswordForm.reset();
                showToast('Password changed successfully!', 'success');
            }, 1500);
        });
    }
    
    // Delete Account Confirmation
    window.confirmDelete = function() {
        if (confirm('Are you sure you want to delete your account? This action cannot be undone!')) {
            if (confirm('This is your last chance! Are you absolutely sure?')) {
                showToast('Account deletion request submitted. We will process it within 24 hours.', 'warning');
            }
        }
    };
    
    // Login Form Handling
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            
            if (!email || !password) {
                showToast('Please fill in all fields!', 'warning');
                return;
            }
            
            // Show loading
            const submitBtn = loginForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Logging in...';
            submitBtn.disabled = true;
            
            // Simulate login (replace with actual API call)
            setTimeout(function() {
                // Store user data (in real app, get from server)
                const userData = {
                    email: email,
                    name: 'John Doe',
                    userType: 'customer'
                };
                localStorage.setItem('user', JSON.stringify(userData));
                
                showToast('Login successful!', 'success');
                
                // Redirect based on user type
                setTimeout(function() {
                    window.location.href = 'customer/index.php';
                }, 1000);
            }, 1500);
        });
    }
    
    // Register Form Handling
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        // Toggle seller fields based on user type
        const userTypeRadios = document.querySelectorAll('input[name="userType"]');
        userTypeRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                const sellerFields = document.getElementById('sellerFields');
                const sellerAgreement = document.getElementById('sellerAgreement');
                
                if (this.value === 'seller') {
                    sellerFields.style.display = 'block';
                    sellerAgreement.style.display = 'block';
                    document.getElementById('businessName').required = true;
                    document.getElementById('businessAddress').required = true;
                } else {
                    sellerFields.style.display = 'none';
                    sellerAgreement.style.display = 'none';
                    document.getElementById('businessName').required = false;
                    document.getElementById('businessAddress').required = false;
                }
            });
        });
        
        // Password strength indicator
        const passwordInput = document.getElementById('registerPassword');
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                const strengthDiv = document.getElementById('passwordStrength');
                const strengthBar = document.getElementById('strengthBar');
                const strengthText = document.getElementById('strengthText');
                
                if (password.length > 0) {
                    strengthDiv.style.display = 'block';
                    
                    let strength = 0;
                    if (password.length >= 8) strength++;
                    if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
                    if (password.match(/\d/)) strength++;
                    if (password.match(/[^a-zA-Z\d]/)) strength++;
                    
                    strengthBar.className = 'progress-bar';
                    
                    if (strength <= 1) {
                        strengthBar.classList.add('strength-weak');
                        strengthText.textContent = 'Weak';
                        strengthText.className = 'text-danger';
                    } else if (strength <= 2) {
                        strengthBar.classList.add('strength-medium');
                        strengthText.textContent = 'Medium';
                        strengthText.className = 'text-warning';
                    } else {
                        strengthBar.classList.add('strength-strong');
                        strengthText.textContent = 'Strong';
                        strengthText.className = 'text-success';
                    }
                } else {
                    strengthDiv.style.display = 'none';
                }
            });
        }
        
        // Form submission
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const password = document.getElementById('registerPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const agreeTerms = document.getElementById('agreeTerms').checked;
            
            // Validate passwords match
            if (password !== confirmPassword) {
                showToast('Passwords do not match!', 'danger');
                return;
            }
            
            // Validate password strength
            if (password.length < 8) {
                showToast('Password must be at least 8 characters!', 'warning');
                return;
            }
            
            // Validate terms agreement
            if (!agreeTerms) {
                showToast('Please agree to the terms and conditions!', 'warning');
                return;
            }
            
            // Get form data
            const userType = document.querySelector('input[name="userType"]:checked').value;
            const formData = {
                fullName: document.getElementById('registerName').value,
                email: document.getElementById('registerEmail').value,
                phone: document.getElementById('registerPhone').value,
                password: password,
                userType: userType
            };
            
            if (userType === 'seller') {
                formData.businessName = document.getElementById('businessName').value;
                formData.businessAddress = document.getElementById('businessAddress').value;
            }
            
            // Show loading
            const submitBtn = registerForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating Account...';
            submitBtn.disabled = true;
            
            // Simulate registration (replace with actual API call)
            setTimeout(function() {
                if (userType === 'seller') {
                    showToast('Registration successful! Your account is pending approval.', 'success');
                } else {
                    showToast('Registration successful! Redirecting to login...', 'success');
                }
                
                setTimeout(function() {
                    window.location.href = 'login.php';
                }, 2000);
            }, 1500);
        });
    }
    
    // Forgot Password Form
    const forgotPasswordForm = document.getElementById('forgotPasswordForm');
    if (forgotPasswordForm) {
        forgotPasswordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('resetEmail').value;
            
            if (!email) {
                showToast('Please enter your email!', 'warning');
                return;
            }
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            submitBtn.disabled = true;
            
            // Simulate sending reset link
            setTimeout(function() {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                showToast('Password reset link sent to your email!', 'success');
                
                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('forgotPasswordModal'));
                modal.hide();
                
                // Reset form
                forgotPasswordForm.reset();
            }, 1500);
        });
    }
    
    // Checkout Form Handling
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        // Set minimum delivery date (tomorrow)
        const deliveryDateInput = document.getElementById('deliveryDate');
        if (deliveryDateInput) {
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            const minDate = tomorrow.toISOString().split('T')[0];
            deliveryDateInput.setAttribute('min', minDate);
            deliveryDateInput.value = minDate;
        }
        
        // Handle payment method change
        const paymentMethods = document.querySelectorAll('input[name="paymentMethod"]');
        const cardDetails = document.getElementById('cardDetails');
        
        paymentMethods.forEach(method => {
            method.addEventListener('change', function() {
                if (this.value === 'card') {
                    cardDetails.style.display = 'block';
                } else {
                    cardDetails.style.display = 'none';
                }
            });
        });
        
        // Form submission
        checkoutForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate form
            if (!this.checkValidity()) {
                e.stopPropagation();
                this.classList.add('was-validated');
                showToast('Please fill in all required fields!', 'warning');
                return;
            }
            
            // Check terms agreement
            const termsAgree = document.getElementById('termsAgree');
            if (!termsAgree.checked) {
                showToast('Please agree to the terms and conditions!', 'warning');
                return;
            }
            
            // Get form data
            const formData = {
                fullName: document.getElementById('fullName').value,
                phone: document.getElementById('phone').value,
                email: document.getElementById('email').value,
                address: document.getElementById('address').value,
                city: document.getElementById('city').value,
                deliveryDate: document.getElementById('deliveryDate').value,
                deliveryTime: document.getElementById('deliveryTime').value,
                paymentMethod: document.querySelector('input[name="paymentMethod"]:checked').value
            };
            
            // Show loading
            const submitBtn = checkoutForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
            submitBtn.disabled = true;
            
            // Simulate order processing
            setTimeout(function() {
                // Store order data (in real app, send to server)
                localStorage.setItem('lastOrder', JSON.stringify(formData));
                
                // Redirect to success page
                showToast('Order placed successfully!', 'success');
                
                setTimeout(function() {
                    window.location.href = 'order-success.php';
                }, 1000);
                
            }, 2000);
        });
        
        // Format card number input
        const cardNumberInput = document.querySelector('.card-payment-form input[placeholder*="1234"]');
        if (cardNumberInput) {
            cardNumberInput.addEventListener('input', function() {
                let value = this.value.replace(/\s/g, '');
                let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
                this.value = formattedValue;
            });
        }
        
        // Format expiry date input
        const expiryInput = document.querySelector('.card-payment-form input[placeholder="MM/YY"]');
        if (expiryInput) {
            expiryInput.addEventListener('input', function() {
                let value = this.value.replace(/\D/g, '');
                if (value.length >= 2) {
                    value = value.substring(0, 2) + '/' + value.substring(2, 4);
                }
                this.value = value;
            });
        }
    }
    
    // Initialize cart on page load
    if (document.getElementById('cartItemsContainer')) {
        calculateCartTotals();
    }
    
    // Contact Form Submission
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value;
            const agreement = document.getElementById('agreement').checked;
            
            // Validate
            if (!name || !email || !subject || !message) {
                showToast('Please fill in all required fields!', 'warning');
                return;
            }
            
            if (!agreement) {
                showToast('Please agree to the Privacy Policy and Terms of Service!', 'warning');
                return;
            }
            
            // Show loading state
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            submitBtn.disabled = true;
            
            // Simulate form submission (replace with actual AJAX call)
            setTimeout(function() {
                // Reset form
                contactForm.reset();
                
                // Restore button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                // Show success message
                showToast('Thank you! Your message has been sent successfully. We\'ll get back to you soon!', 'success');
            }, 2000);
        });
        
        // Real-time validation for email
        const emailInput = document.getElementById('email');
        if (emailInput) {
            emailInput.addEventListener('blur', function() {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (this.value && !emailRegex.test(this.value)) {
                    this.classList.add('is-invalid');
                    showToast('Please enter a valid email address!', 'warning');
                } else {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                }
            });
        }
        
        // Real-time validation for phone
        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function() {
                // Remove non-numeric characters except + and spaces
                this.value = this.value.replace(/[^\d+\s]/g, '');
            });
        }
    }
    
    // Set minimum date for delivery date picker (tomorrow)
    const deliveryDateInput = document.getElementById('deliveryDate');
    if (deliveryDateInput) {
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        const minDate = tomorrow.toISOString().split('T')[0];
        deliveryDateInput.setAttribute('min', minDate);
        deliveryDateInput.value = minDate;
    }
    
    // Price Range Slider
    const priceRange = document.getElementById('priceRange');
    const priceValue = document.getElementById('priceValue');
    
    if (priceRange && priceValue) {
        priceRange.addEventListener('input', function() {
            priceValue.textContent = 'Rs. ' + parseInt(this.value).toLocaleString();
        });
    }
    
    // Reset Filters Button
    const resetButton = document.getElementById('resetFilters');
    if (resetButton) {
        resetButton.addEventListener('click', function() {
            // Reset all checkboxes
            document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(checkbox => {
                checkbox.checked = false;
            });
            
            // Check "All Items"
            const allItemsCheckbox = document.getElementById('catAll');
            if (allItemsCheckbox) {
                allItemsCheckbox.checked = true;
            }
            
            // Reset radio buttons
            document.querySelectorAll('.form-check-input[type="radio"]').forEach(radio => {
                radio.checked = false;
            });
            
            // Reset price range
            if (priceRange) {
                priceRange.value = 2000;
                priceValue.textContent = 'Rs. 2000';
            }
            
            // Reset search input
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.value = '';
            }
            
            // Reset sort dropdown
            const sortSelect = document.getElementById('sortSelect');
            if (sortSelect) {
                sortSelect.value = 'popular';
            }
            
            // Show success message
            showToast('Filters reset successfully!', 'success');
        });
    }
    
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim();
                if (searchTerm) {
                    showToast('Searching for: ' + searchTerm, 'info');
                    // Here you would typically make an AJAX call to filter products
                }
            }
        });
    }
    
    // Sort dropdown change
    const sortSelect = document.getElementById('sortSelect');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const sortType = this.value;
            showToast('Sorting by: ' + this.options[this.selectedIndex].text, 'info');
            // Here you would typically make an AJAX call to sort products
        });
    }
    
    // Category filter change
    document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            // If "All Items" is checked, uncheck others
            if (this.id === 'catAll' && this.checked) {
                document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(cb => {
                    if (cb.id !== 'catAll') {
                        cb.checked = false;
                    }
                });
            } else if (this.id !== 'catAll' && this.checked) {
                // If any other category is checked, uncheck "All Items"
                const allCheckbox = document.getElementById('catAll');
                if (allCheckbox) {
                    allCheckbox.checked = false;
                }
            }
        });
    });
    
    // Add to Cart button functionality
    document.querySelectorAll('.btn-add-cart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Add animation
            this.innerHTML = '<i class="fas fa-check me-2"></i>Added!';
            this.classList.remove('btn-success');
            this.classList.add('btn-primary');
            
            // Update cart count
            updateCartCount();
            
            // Show toast notification
            showToast('Product added to cart!', 'success');
            
            // Reset button after 2 seconds
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-shopping-cart me-2"></i>Add to Cart';
                this.classList.remove('btn-primary');
                this.classList.add('btn-success');
            }, 2000);
        });
    });
    
    // Smooth scroll for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && document.querySelector(href)) {
                e.preventDefault();
                document.querySelector(href).scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Navbar background on scroll
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (navbar) {
            if (window.scrollY > 100) {
                navbar.classList.add('shadow-lg');
            } else {
                navbar.classList.remove('shadow-lg');
            }
        }
    });
    
});

// Toggle password visibility
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(inputId + 'Icon');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Cart Management Functions
    window.previewImage = function(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profilePreview').src = e.target.result;
                showToast('Profile picture updated!', 'success');
            };
            reader.readAsDataURL(input.files[0]);
        }
    };
    
    // Personal Info Form
    const personalInfoForm = document.getElementById('personalInfoForm');
    if (personalInfoForm) {
        personalInfoForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
            submitBtn.disabled = true;
            
            setTimeout(function() {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                showToast('Profile updated successfully!', 'success');
            }, 1500);
        });
    }
    
    // Change Password Form
    const changePasswordForm = document.getElementById('changePasswordForm');
    if (changePasswordForm) {
        changePasswordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmNewPassword').value;
            
            if (newPassword !== confirmPassword) {
                showToast('Passwords do not match!', 'danger');
                return;
            }
            
            if (newPassword.length < 8) {
                showToast('Password must be at least 8 characters!', 'warning');
                return;
            }
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';
            submitBtn.disabled = true;
            
            setTimeout(function() {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                changePasswordForm.reset();
                showToast('Password changed successfully!', 'success');
            }, 1500);
        });
    }
    
    // Delete Account Confirmation
    window.confirmDelete = function() {
        if (confirm('Are you sure you want to delete your account? This action cannot be undone!')) {
            if (confirm('This is your last chance! Are you absolutely sure?')) {
                showToast('Account deletion request submitted. We will process it within 24 hours.', 'warning');
            }
        }
    };
    
    // Login Form Handling
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            
            if (!email || !password) {
                showToast('Please fill in all fields!', 'warning');
                return;
            }
            
            // Show loading
            const submitBtn = loginForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Logging in...';
            submitBtn.disabled = true;
            
            // Simulate login (replace with actual API call)
            setTimeout(function() {
                // Store user data (in real app, get from server)
                const userData = {
                    email: email,
                    name: 'John Doe',
                    userType: 'customer'
                };
                localStorage.setItem('user', JSON.stringify(userData));
                
                showToast('Login successful!', 'success');
                
                // Redirect based on user type
                setTimeout(function() {
                    window.location.href = 'customer/index.php';
                }, 1000);
            }, 1500);
        });
    }
    
    // Register Form Handling
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        // Toggle seller fields based on user type
        const userTypeRadios = document.querySelectorAll('input[name="userType"]');
        userTypeRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                const sellerFields = document.getElementById('sellerFields');
                const sellerAgreement = document.getElementById('sellerAgreement');
                
                if (this.value === 'seller') {
                    sellerFields.style.display = 'block';
                    sellerAgreement.style.display = 'block';
                    document.getElementById('businessName').required = true;
                    document.getElementById('businessAddress').required = true;
                } else {
                    sellerFields.style.display = 'none';
                    sellerAgreement.style.display = 'none';
                    document.getElementById('businessName').required = false;
                    document.getElementById('businessAddress').required = false;
                }
            });
        });
        
        // Password strength indicator
        const passwordInput = document.getElementById('registerPassword');
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                const strengthDiv = document.getElementById('passwordStrength');
                const strengthBar = document.getElementById('strengthBar');
                const strengthText = document.getElementById('strengthText');
                
                if (password.length > 0) {
                    strengthDiv.style.display = 'block';
                    
                    let strength = 0;
                    if (password.length >= 8) strength++;
                    if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
                    if (password.match(/\d/)) strength++;
                    if (password.match(/[^a-zA-Z\d]/)) strength++;
                    
                    strengthBar.className = 'progress-bar';
                    
                    if (strength <= 1) {
                        strengthBar.classList.add('strength-weak');
                        strengthText.textContent = 'Weak';
                        strengthText.className = 'text-danger';
                    } else if (strength <= 2) {
                        strengthBar.classList.add('strength-medium');
                        strengthText.textContent = 'Medium';
                        strengthText.className = 'text-warning';
                    } else {
                        strengthBar.classList.add('strength-strong');
                        strengthText.textContent = 'Strong';
                        strengthText.className = 'text-success';
                    }
                } else {
                    strengthDiv.style.display = 'none';
                }
            });
        }
        
        // Form submission
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const password = document.getElementById('registerPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const agreeTerms = document.getElementById('agreeTerms').checked;
            
            // Validate passwords match
            if (password !== confirmPassword) {
                showToast('Passwords do not match!', 'danger');
                return;
            }
            
            // Validate password strength
            if (password.length < 8) {
                showToast('Password must be at least 8 characters!', 'warning');
                return;
            }
            
            // Validate terms agreement
            if (!agreeTerms) {
                showToast('Please agree to the terms and conditions!', 'warning');
                return;
            }
            
            // Get form data
            const userType = document.querySelector('input[name="userType"]:checked').value;
            const formData = {
                fullName: document.getElementById('registerName').value,
                email: document.getElementById('registerEmail').value,
                phone: document.getElementById('registerPhone').value,
                password: password,
                userType: userType
            };
            
            if (userType === 'seller') {
                formData.businessName = document.getElementById('businessName').value;
                formData.businessAddress = document.getElementById('businessAddress').value;
            }
            
            // Show loading
            const submitBtn = registerForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating Account...';
            submitBtn.disabled = true;
            
            // Simulate registration (replace with actual API call)
            setTimeout(function() {
                if (userType === 'seller') {
                    showToast('Registration successful! Your account is pending approval.', 'success');
                } else {
                    showToast('Registration successful! Redirecting to login...', 'success');
                }
                
                setTimeout(function() {
                    window.location.href = 'login.php';
                }, 2000);
            }, 1500);
        });
    }
    
    // Forgot Password Form
    const forgotPasswordForm = document.getElementById('forgotPasswordForm');
    if (forgotPasswordForm) {
        forgotPasswordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('resetEmail').value;
            
            if (!email) {
                showToast('Please enter your email!', 'warning');
                return;
            }
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            submitBtn.disabled = true;
            
            // Simulate sending reset link
            setTimeout(function() {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                showToast('Password reset link sent to your email!', 'success');
                
                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('forgotPasswordModal'));
                modal.hide();
                
                // Reset form
                forgotPasswordForm.reset();
            }, 1500);
        });
    }
    
    // Checkout Form Handling
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        // Set minimum delivery date (tomorrow)
        const deliveryDateInput = document.getElementById('deliveryDate');
        if (deliveryDateInput) {
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            const minDate = tomorrow.toISOString().split('T')[0];
            deliveryDateInput.setAttribute('min', minDate);
            deliveryDateInput.value = minDate;
        }
        
        // Handle payment method change
        const paymentMethods = document.querySelectorAll('input[name="paymentMethod"]');
        const cardDetails = document.getElementById('cardDetails');
        
        paymentMethods.forEach(method => {
            method.addEventListener('change', function() {
                if (this.value === 'card') {
                    cardDetails.style.display = 'block';
                } else {
                    cardDetails.style.display = 'none';
                }
            });
        });
        
        // Form submission
        checkoutForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate form
            if (!this.checkValidity()) {
                e.stopPropagation();
                this.classList.add('was-validated');
                showToast('Please fill in all required fields!', 'warning');
                return;
            }
            
            // Check terms agreement
            const termsAgree = document.getElementById('termsAgree');
            if (!termsAgree.checked) {
                showToast('Please agree to the terms and conditions!', 'warning');
                return;
            }
            
            // Get form data
            const formData = {
                fullName: document.getElementById('fullName').value,
                phone: document.getElementById('phone').value,
                email: document.getElementById('email').value,
                address: document.getElementById('address').value,
                city: document.getElementById('city').value,
                deliveryDate: document.getElementById('deliveryDate').value,
                deliveryTime: document.getElementById('deliveryTime').value,
                paymentMethod: document.querySelector('input[name="paymentMethod"]:checked').value
            };
            
            // Show loading
            const submitBtn = checkoutForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
            submitBtn.disabled = true;
            
            // Simulate order processing
            setTimeout(function() {
                // Store order data (in real app, send to server)
                localStorage.setItem('lastOrder', JSON.stringify(formData));
                
                // Redirect to success page
                showToast('Order placed successfully!', 'success');
                
                setTimeout(function() {
                    window.location.href = 'order-success.php';
                }, 1000);
                
            }, 2000);
        });
        
        // Format card number input
        const cardNumberInput = document.querySelector('.card-payment-form input[placeholder*="1234"]');
        if (cardNumberInput) {
            cardNumberInput.addEventListener('input', function() {
                let value = this.value.replace(/\s/g, '');
                let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
                this.value = formattedValue;
            });
        }
        
        // Format expiry date input
        const expiryInput = document.querySelector('.card-payment-form input[placeholder="MM/YY"]');
        if (expiryInput) {
            expiryInput.addEventListener('input', function() {
                let value = this.value.replace(/\D/g, '');
                if (value.length >= 2) {
                    value = value.substring(0, 2) + '/' + value.substring(2, 4);
                }
                this.value = value;
            });
        }
    }
    
    // Initialize cart on page load
    if (document.getElementById('cartItemsContainer')) {
        calculateCartTotals();
    }
    
    // Contact Form Submission
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value;
            const agreement = document.getElementById('agreement').checked;
            
            // Validate
            if (!name || !email || !subject || !message) {
                showToast('Please fill in all required fields!', 'warning');
                return;
            }
            
            if (!agreement) {
                showToast('Please agree to the Privacy Policy and Terms of Service!', 'warning');
                return;
            }
            
            // Show loading state
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            submitBtn.disabled = true;
            
            // Simulate form submission (replace with actual AJAX call)
            setTimeout(function() {
                // Reset form
                contactForm.reset();
                
                // Restore button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                // Show success message
                showToast('Thank you! Your message has been sent successfully. We\'ll get back to you soon!', 'success');
            }, 2000);
        });
        
        // Real-time validation for email
        const emailInput = document.getElementById('email');
        if (emailInput) {
            emailInput.addEventListener('blur', function() {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (this.value && !emailRegex.test(this.value)) {
                    this.classList.add('is-invalid');
                    showToast('Please enter a valid email address!', 'warning');
                } else {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                }
            });
        }
        
        // Real-time validation for phone
        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function() {
                // Remove non-numeric characters except + and spaces
                this.value = this.value.replace(/[^\d+\s]/g, '');
            });
        }
    }
    
    // Set minimum date for delivery date picker (tomorrow)
    const deliveryDateInput = document.getElementById('deliveryDate');
    if (deliveryDateInput) {
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        const minDate = tomorrow.toISOString().split('T')[0];
        deliveryDateInput.setAttribute('min', minDate);
        deliveryDateInput.value = minDate;
    }
    
    // Price Range Slider
    const priceRange = document.getElementById('priceRange');
    const priceValue = document.getElementById('priceValue');
    
    if (priceRange && priceValue) {
        priceRange.addEventListener('input', function() {
            priceValue.textContent = 'Rs. ' + parseInt(this.value).toLocaleString();
        });
    }
    
    // Reset Filters Button
    const resetButton = document.getElementById('resetFilters');
    if (resetButton) {
        resetButton.addEventListener('click', function() {
            // Reset all checkboxes
            document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(checkbox => {
                checkbox.checked = false;
            });
            
            // Check "All Items"
            const allItemsCheckbox = document.getElementById('catAll');
            if (allItemsCheckbox) {
                allItemsCheckbox.checked = true;
            }
            
            // Reset radio buttons
            document.querySelectorAll('.form-check-input[type="radio"]').forEach(radio => {
                radio.checked = false;
            });
            
            // Reset price range
            if (priceRange) {
                priceRange.value = 2000;
                priceValue.textContent = 'Rs. 2000';
            }
            
            // Reset search input
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.value = '';
            }
            
            // Reset sort dropdown
            const sortSelect = document.getElementById('sortSelect');
            if (sortSelect) {
                sortSelect.value = 'popular';
            }
            
            // Show success message
            showToast('Filters reset successfully!', 'success');
        });
    }
    
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim();
                if (searchTerm) {
                    showToast('Searching for: ' + searchTerm, 'info');
                    // Here you would typically make an AJAX call to filter products
                }
            }
        });
    }
    
    // Sort dropdown change
    const sortSelect = document.getElementById('sortSelect');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const sortType = this.value;
            showToast('Sorting by: ' + this.options[this.selectedIndex].text, 'info');
            // Here you would typically make an AJAX call to sort products
        });
    }
    
    // Category filter change
    document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            // If "All Items" is checked, uncheck others
            if (this.id === 'catAll' && this.checked) {
                document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(cb => {
                    if (cb.id !== 'catAll') {
                        cb.checked = false;
                    }
                });
            } else if (this.id !== 'catAll' && this.checked) {
                // If any other category is checked, uncheck "All Items"
                const allCheckbox = document.getElementById('catAll');
                if (allCheckbox) {
                    allCheckbox.checked = false;
                }
            }
        });
    });
    
    // Add to Cart button functionality
    document.querySelectorAll('.btn-add-cart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Add animation
            this.innerHTML = '<i class="fas fa-check me-2"></i>Added!';
            this.classList.remove('btn-success');
            this.classList.add('btn-primary');
            
            // Update cart count
            updateCartCount();
            
            // Show toast notification
            showToast('Product added to cart!', 'success');
            
            // Reset button after 2 seconds
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-shopping-cart me-2"></i>Add to Cart';
                this.classList.remove('btn-primary');
                this.classList.add('btn-success');
            }, 2000);
        });
    });
    
    // Smooth scroll for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && document.querySelector(href)) {
                e.preventDefault();
                document.querySelector(href).scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Navbar background on scroll
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (navbar) {
            if (window.scrollY > 100) {
                navbar.classList.add('shadow-lg');
            } else {
                navbar.classList.remove('shadow-lg');
            }
        }
    });
    
});

// Toggle password visibility
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(inputId + 'Icon');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Cart Management Functions
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            
            if (!email || !password) {
                showToast('Please fill in all fields!', 'warning');
                return;
            }
            
            // Show loading
            const submitBtn = loginForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Logging in...';
            submitBtn.disabled = true;
            
            // Simulate login (replace with actual API call)
            setTimeout(function() {
                // Store user data (in real app, get from server)
                const userData = {
                    email: email,
                    name: 'John Doe',
                    userType: 'customer'
                };
                localStorage.setItem('user', JSON.stringify(userData));
                
                showToast('Login successful!', 'success');
                
                // Redirect based on user type
                setTimeout(function() {
                    window.location.href = 'customer/index.php';
                }, 1000);
            }, 1500);
        });
    }
    
    // Register Form Handling
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        // Toggle seller fields based on user type
        const userTypeRadios = document.querySelectorAll('input[name="userType"]');
        userTypeRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                const sellerFields = document.getElementById('sellerFields');
                const sellerAgreement = document.getElementById('sellerAgreement');
                
                if (this.value === 'seller') {
                    sellerFields.style.display = 'block';
                    sellerAgreement.style.display = 'block';
                    document.getElementById('businessName').required = true;
                    document.getElementById('businessAddress').required = true;
                } else {
                    sellerFields.style.display = 'none';
                    sellerAgreement.style.display = 'none';
                    document.getElementById('businessName').required = false;
                    document.getElementById('businessAddress').required = false;
                }
            });
        });
        
        // Password strength indicator
        const passwordInput = document.getElementById('registerPassword');
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                const strengthDiv = document.getElementById('passwordStrength');
                const strengthBar = document.getElementById('strengthBar');
                const strengthText = document.getElementById('strengthText');
                
                if (password.length > 0) {
                    strengthDiv.style.display = 'block';
                    
                    let strength = 0;
                    if (password.length >= 8) strength++;
                    if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
                    if (password.match(/\d/)) strength++;
                    if (password.match(/[^a-zA-Z\d]/)) strength++;
                    
                    strengthBar.className = 'progress-bar';
                    
                    if (strength <= 1) {
                        strengthBar.classList.add('strength-weak');
                        strengthText.textContent = 'Weak';
                        strengthText.className = 'text-danger';
                    } else if (strength <= 2) {
                        strengthBar.classList.add('strength-medium');
                        strengthText.textContent = 'Medium';
                        strengthText.className = 'text-warning';
                    } else {
                        strengthBar.classList.add('strength-strong');
                        strengthText.textContent = 'Strong';
                        strengthText.className = 'text-success';
                    }
                } else {
                    strengthDiv.style.display = 'none';
                }
            });
        }
        
        // Form submission
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const password = document.getElementById('registerPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const agreeTerms = document.getElementById('agreeTerms').checked;
            
            // Validate passwords match
            if (password !== confirmPassword) {
                showToast('Passwords do not match!', 'danger');
                return;
            }
            
            // Validate password strength
            if (password.length < 8) {
                showToast('Password must be at least 8 characters!', 'warning');
                return;
            }
            
            // Validate terms agreement
            if (!agreeTerms) {
                showToast('Please agree to the terms and conditions!', 'warning');
                return;
            }
            
            // Get form data
            const userType = document.querySelector('input[name="userType"]:checked').value;
            const formData = {
                fullName: document.getElementById('registerName').value,
                email: document.getElementById('registerEmail').value,
                phone: document.getElementById('registerPhone').value,
                password: password,
                userType: userType
            };
            
            if (userType === 'seller') {
                formData.businessName = document.getElementById('businessName').value;
                formData.businessAddress = document.getElementById('businessAddress').value;
            }
            
            // Show loading
            const submitBtn = registerForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating Account...';
            submitBtn.disabled = true;
            
            // Simulate registration (replace with actual API call)
            setTimeout(function() {
                if (userType === 'seller') {
                    showToast('Registration successful! Your account is pending approval.', 'success');
                } else {
                    showToast('Registration successful! Redirecting to login...', 'success');
                }
                
                setTimeout(function() {
                    window.location.href = 'login.php';
                }, 2000);
            }, 1500);
        });
    }
    
    // Forgot Password Form
    const forgotPasswordForm = document.getElementById('forgotPasswordForm');
    if (forgotPasswordForm) {
        forgotPasswordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('resetEmail').value;
            
            if (!email) {
                showToast('Please enter your email!', 'warning');
                return;
            }
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            submitBtn.disabled = true;
            
            // Simulate sending reset link
            setTimeout(function() {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                showToast('Password reset link sent to your email!', 'success');
                
                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('forgotPasswordModal'));
                modal.hide();
                
                // Reset form
                forgotPasswordForm.reset();
            }, 1500);
        });
    }
    
    // Checkout Form Handling
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        // Set minimum delivery date (tomorrow)
        const deliveryDateInput = document.getElementById('deliveryDate');
        if (deliveryDateInput) {
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            const minDate = tomorrow.toISOString().split('T')[0];
            deliveryDateInput.setAttribute('min', minDate);
            deliveryDateInput.value = minDate;
        }
        
        // Handle payment method change
        const paymentMethods = document.querySelectorAll('input[name="paymentMethod"]');
        const cardDetails = document.getElementById('cardDetails');
        
        paymentMethods.forEach(method => {
            method.addEventListener('change', function() {
                if (this.value === 'card') {
                    cardDetails.style.display = 'block';
                } else {
                    cardDetails.style.display = 'none';
                }
            });
        });
        
        // Form submission
        checkoutForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate form
            if (!this.checkValidity()) {
                e.stopPropagation();
                this.classList.add('was-validated');
                showToast('Please fill in all required fields!', 'warning');
                return;
            }
            
            // Check terms agreement
            const termsAgree = document.getElementById('termsAgree');
            if (!termsAgree.checked) {
                showToast('Please agree to the terms and conditions!', 'warning');
                return;
            }
            
            // Get form data
            const formData = {
                fullName: document.getElementById('fullName').value,
                phone: document.getElementById('phone').value,
                email: document.getElementById('email').value,
                address: document.getElementById('address').value,
                city: document.getElementById('city').value,
                deliveryDate: document.getElementById('deliveryDate').value,
                deliveryTime: document.getElementById('deliveryTime').value,
                paymentMethod: document.querySelector('input[name="paymentMethod"]:checked').value
            };
            
            // Show loading
            const submitBtn = checkoutForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
            submitBtn.disabled = true;
            
            // Simulate order processing
            setTimeout(function() {
                // Store order data (in real app, send to server)
                localStorage.setItem('lastOrder', JSON.stringify(formData));
                
                // Redirect to success page
                showToast('Order placed successfully!', 'success');
                
                setTimeout(function() {
                    window.location.href = 'order-success.php';
                }, 1000);
                
            }, 2000);
        });
        
        // Format card number input
        const cardNumberInput = document.querySelector('.card-payment-form input[placeholder*="1234"]');
        if (cardNumberInput) {
            cardNumberInput.addEventListener('input', function() {
                let value = this.value.replace(/\s/g, '');
                let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
                this.value = formattedValue;
            });
        }
        
        // Format expiry date input
        const expiryInput = document.querySelector('.card-payment-form input[placeholder="MM/YY"]');
        if (expiryInput) {
            expiryInput.addEventListener('input', function() {
                let value = this.value.replace(/\D/g, '');
                if (value.length >= 2) {
                    value = value.substring(0, 2) + '/' + value.substring(2, 4);
                }
                this.value = value;
            });
        }
    }
    
    // Initialize cart on page load
    if (document.getElementById('cartItemsContainer')) {
        calculateCartTotals();
    }
    
    // Contact Form Submission
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value;
            const agreement = document.getElementById('agreement').checked;
            
            // Validate
            if (!name || !email || !subject || !message) {
                showToast('Please fill in all required fields!', 'warning');
                return;
            }
            
            if (!agreement) {
                showToast('Please agree to the Privacy Policy and Terms of Service!', 'warning');
                return;
            }
            
            // Show loading state
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            submitBtn.disabled = true;
            
            // Simulate form submission (replace with actual AJAX call)
            setTimeout(function() {
                // Reset form
                contactForm.reset();
                
                // Restore button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                // Show success message
                showToast('Thank you! Your message has been sent successfully. We\'ll get back to you soon!', 'success');
            }, 2000);
        });
        
        // Real-time validation for email
        const emailInput = document.getElementById('email');
        if (emailInput) {
            emailInput.addEventListener('blur', function() {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (this.value && !emailRegex.test(this.value)) {
                    this.classList.add('is-invalid');
                    showToast('Please enter a valid email address!', 'warning');
                } else {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                }
            });
        }
        
        // Real-time validation for phone
        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function() {
                // Remove non-numeric characters except + and spaces
                this.value = this.value.replace(/[^\d+\s]/g, '');
            });
        }
    }
    
    // Set minimum date for delivery date picker (tomorrow)
    const deliveryDateInput = document.getElementById('deliveryDate');
    if (deliveryDateInput) {
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        const minDate = tomorrow.toISOString().split('T')[0];
        deliveryDateInput.setAttribute('min', minDate);
        deliveryDateInput.value = minDate;
    }
    
    // Price Range Slider
    const priceRange = document.getElementById('priceRange');
    const priceValue = document.getElementById('priceValue');
    
    if (priceRange && priceValue) {
        priceRange.addEventListener('input', function() {
            priceValue.textContent = 'Rs. ' + parseInt(this.value).toLocaleString();
        });
    }
    
    // Reset Filters Button
    const resetButton = document.getElementById('resetFilters');
    if (resetButton) {
        resetButton.addEventListener('click', function() {
            // Reset all checkboxes
            document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(checkbox => {
                checkbox.checked = false;
            });
            
            // Check "All Items"
            const allItemsCheckbox = document.getElementById('catAll');
            if (allItemsCheckbox) {
                allItemsCheckbox.checked = true;
            }
            
            // Reset radio buttons
            document.querySelectorAll('.form-check-input[type="radio"]').forEach(radio => {
                radio.checked = false;
            });
            
            // Reset price range
            if (priceRange) {
                priceRange.value = 2000;
                priceValue.textContent = 'Rs. 2000';
            }
            
            // Reset search input
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.value = '';
            }
            
            // Reset sort dropdown
            const sortSelect = document.getElementById('sortSelect');
            if (sortSelect) {
                sortSelect.value = 'popular';
            }
            
            // Show success message
            showToast('Filters reset successfully!', 'success');
        });
    }
    
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim();
                if (searchTerm) {
                    showToast('Searching for: ' + searchTerm, 'info');
                    // Here you would typically make an AJAX call to filter products
                }
            }
        });
    }
    
    // Sort dropdown change
    const sortSelect = document.getElementById('sortSelect');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const sortType = this.value;
            showToast('Sorting by: ' + this.options[this.selectedIndex].text, 'info');
            // Here you would typically make an AJAX call to sort products
        });
    }
    
    // Category filter change
    document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            // If "All Items" is checked, uncheck others
            if (this.id === 'catAll' && this.checked) {
                document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(cb => {
                    if (cb.id !== 'catAll') {
                        cb.checked = false;
                    }
                });
            } else if (this.id !== 'catAll' && this.checked) {
                // If any other category is checked, uncheck "All Items"
                const allCheckbox = document.getElementById('catAll');
                if (allCheckbox) {
                    allCheckbox.checked = false;
                }
            }
        });
    });
    
    // Add to Cart button functionality
    document.querySelectorAll('.btn-add-cart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Add animation
            this.innerHTML = '<i class="fas fa-check me-2"></i>Added!';
            this.classList.remove('btn-success');
            this.classList.add('btn-primary');
            
            // Update cart count
            updateCartCount();
            
            // Show toast notification
            showToast('Product added to cart!', 'success');
            
            // Reset button after 2 seconds
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-shopping-cart me-2"></i>Add to Cart';
                this.classList.remove('btn-primary');
                this.classList.add('btn-success');
            }, 2000);
        });
    });
    
    // Smooth scroll for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && document.querySelector(href)) {
                e.preventDefault();
                document.querySelector(href).scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Navbar background on scroll
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (navbar) {
            if (window.scrollY > 100) {
                navbar.classList.add('shadow-lg');
            } else {
                navbar.classList.remove('shadow-lg');
            }
        }
    });
    
});

// Toggle password visibility
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(inputId + 'Icon');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Cart Management Functions

    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        // Set minimum delivery date (tomorrow)
        const deliveryDateInput = document.getElementById('deliveryDate');
        if (deliveryDateInput) {
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            const minDate = tomorrow.toISOString().split('T')[0];
            deliveryDateInput.setAttribute('min', minDate);
            deliveryDateInput.value = minDate;
        }
        
        // Handle payment method change
        const paymentMethods = document.querySelectorAll('input[name="paymentMethod"]');
        const cardDetails = document.getElementById('cardDetails');
        
        paymentMethods.forEach(method => {
            method.addEventListener('change', function() {
                if (this.value === 'card') {
                    cardDetails.style.display = 'block';
                } else {
                    cardDetails.style.display = 'none';
                }
            });
        });
        
        // Form submission
        checkoutForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate form
            if (!this.checkValidity()) {
                e.stopPropagation();
                this.classList.add('was-validated');
                showToast('Please fill in all required fields!', 'warning');
                return;
            }
            
            // Check terms agreement
            const termsAgree = document.getElementById('termsAgree');
            if (!termsAgree.checked) {
                showToast('Please agree to the terms and conditions!', 'warning');
                return;
            }
            
            // Get form data
            const formData = {
                fullName: document.getElementById('fullName').value,
                phone: document.getElementById('phone').value,
                email: document.getElementById('email').value,
                address: document.getElementById('address').value,
                city: document.getElementById('city').value,
                deliveryDate: document.getElementById('deliveryDate').value,
                deliveryTime: document.getElementById('deliveryTime').value,
                paymentMethod: document.querySelector('input[name="paymentMethod"]:checked').value
            };
            
            // Show loading
            const submitBtn = checkoutForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
            submitBtn.disabled = true;
            
            // Simulate order processing
            setTimeout(function() {
                // Store order data (in real app, send to server)
                localStorage.setItem('lastOrder', JSON.stringify(formData));
                
                // Redirect to success page
                showToast('Order placed successfully!', 'success');
                
                setTimeout(function() {
                    window.location.href = 'order-success.php';
                }, 1000);
                
            }, 2000);
        });
        
        // Format card number input
        const cardNumberInput = document.querySelector('.card-payment-form input[placeholder*="1234"]');
        if (cardNumberInput) {
            cardNumberInput.addEventListener('input', function() {
                let value = this.value.replace(/\s/g, '');
                let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
                this.value = formattedValue;
            });
        }
        
        // Format expiry date input
        const expiryInput = document.querySelector('.card-payment-form input[placeholder="MM/YY"]');
        if (expiryInput) {
            expiryInput.addEventListener('input', function() {
                let value = this.value.replace(/\D/g, '');
                if (value.length >= 2) {
                    value = value.substring(0, 2) + '/' + value.substring(2, 4);
                }
                this.value = value;
            });
        }
    }
    
    // Initialize cart on page load
    if (document.getElementById('cartItemsContainer')) {
        calculateCartTotals();
    }
    
    // Contact Form Submission
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value;
            const agreement = document.getElementById('agreement').checked;
            
            // Validate
            if (!name || !email || !subject || !message) {
                showToast('Please fill in all required fields!', 'warning');
                return;
            }
            
            if (!agreement) {
                showToast('Please agree to the Privacy Policy and Terms of Service!', 'warning');
                return;
            }
            
            // Show loading state
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            submitBtn.disabled = true;
            
            // Simulate form submission (replace with actual AJAX call)
            setTimeout(function() {
                // Reset form
                contactForm.reset();
                
                // Restore button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                // Show success message
                showToast('Thank you! Your message has been sent successfully. We\'ll get back to you soon!', 'success');
            }, 2000);
        });
        
        // Real-time validation for email
        const emailInput = document.getElementById('email');
        if (emailInput) {
            emailInput.addEventListener('blur', function() {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (this.value && !emailRegex.test(this.value)) {
                    this.classList.add('is-invalid');
                    showToast('Please enter a valid email address!', 'warning');
                } else {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                }
            });
        }
        
        // Real-time validation for phone
        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function() {
                // Remove non-numeric characters except + and spaces
                this.value = this.value.replace(/[^\d+\s]/g, '');
            });
        }
    }
    
    // Set minimum date for delivery date picker (tomorrow)
    const deliveryDateInput = document.getElementById('deliveryDate');
    if (deliveryDateInput) {
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        const minDate = tomorrow.toISOString().split('T')[0];
        deliveryDateInput.setAttribute('min', minDate);
        deliveryDateInput.value = minDate;
    }
    
    // Price Range Slider
    const priceRange = document.getElementById('priceRange');
    const priceValue = document.getElementById('priceValue');
    
    if (priceRange && priceValue) {
        priceRange.addEventListener('input', function() {
            priceValue.textContent = 'Rs. ' + parseInt(this.value).toLocaleString();
        });
    }
    
    // Reset Filters Button
    const resetButton = document.getElementById('resetFilters');
    if (resetButton) {
        resetButton.addEventListener('click', function() {
            // Reset all checkboxes
            document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(checkbox => {
                checkbox.checked = false;
            });
            
            // Check "All Items"
            const allItemsCheckbox = document.getElementById('catAll');
            if (allItemsCheckbox) {
                allItemsCheckbox.checked = true;
            }
            
            // Reset radio buttons
            document.querySelectorAll('.form-check-input[type="radio"]').forEach(radio => {
                radio.checked = false;
            });
            
            // Reset price range
            if (priceRange) {
                priceRange.value = 2000;
                priceValue.textContent = 'Rs. 2000';
            }
            
            // Reset search input
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.value = '';
            }
            
            // Reset sort dropdown
            const sortSelect = document.getElementById('sortSelect');
            if (sortSelect) {
                sortSelect.value = 'popular';
            }
            
            // Show success message
            showToast('Filters reset successfully!', 'success');
        });
    }
    
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim();
                if (searchTerm) {
                    showToast('Searching for: ' + searchTerm, 'info');
                    // Here you would typically make an AJAX call to filter products
                }
            }
        });
    }
    
    // Sort dropdown change
    const sortSelect = document.getElementById('sortSelect');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const sortType = this.value;
            showToast('Sorting by: ' + this.options[this.selectedIndex].text, 'info');
            // Here you would typically make an AJAX call to sort products
        });
    }
    
    // Category filter change
    document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            // If "All Items" is checked, uncheck others
            if (this.id === 'catAll' && this.checked) {
                document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(cb => {
                    if (cb.id !== 'catAll') {
                        cb.checked = false;
                    }
                });
            } else if (this.id !== 'catAll' && this.checked) {
                // If any other category is checked, uncheck "All Items"
                const allCheckbox = document.getElementById('catAll');
                if (allCheckbox) {
                    allCheckbox.checked = false;
                }
            }
        });
    });
    
    // Add to Cart button functionality
    document.querySelectorAll('.btn-add-cart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Add animation
            this.innerHTML = '<i class="fas fa-check me-2"></i>Added!';
            this.classList.remove('btn-success');
            this.classList.add('btn-primary');
            
            // Update cart count
            updateCartCount();
            
            // Show toast notification
            showToast('Product added to cart!', 'success');
            
            // Reset button after 2 seconds
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-shopping-cart me-2"></i>Add to Cart';
                this.classList.remove('btn-primary');
                this.classList.add('btn-success');
            }, 2000);
        });
    });
    
    // Smooth scroll for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && document.querySelector(href)) {
                e.preventDefault();
                document.querySelector(href).scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Navbar background on scroll
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (navbar) {
            if (window.scrollY > 100) {
                navbar.classList.add('shadow-lg');
            } else {
                navbar.classList.remove('shadow-lg');
            }
        }
    });
    
});

// Cart Management Functions

// Update quantity in cart
function updateQuantity(itemId, action) {
    const cartItem = document.querySelector(`.cart-item[data-item-id="${itemId}"]`);
    if (!cartItem) return;
    
    const qtyInput = cartItem.querySelector('input[type="number"]');
    const priceElement = cartItem.querySelector('.item-price');
    const unitPrice = parseFloat(priceElement.dataset.price);
    
    let currentQty = parseInt(qtyInput.value);
    
    if (action === 'increase' && currentQty < 10) {
        currentQty++;
        showToast('Quantity increased!', 'success');
    } else if (action === 'decrease' && currentQty > 1) {
        currentQty--;
        showToast('Quantity decreased!', 'info');
    } else {
        return;
    }
    
    qtyInput.value = currentQty;
    
    // Update price
    const newPrice = unitPrice * currentQty;
    priceElement.textContent = 'Rs. ' + newPrice.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    
    // Recalculate totals
    calculateCartTotals();
}

// Remove item from cart
function removeItem(itemId) {
    if (!confirm('Are you sure you want to remove this item from your cart?')) {
        return;
    }
    
    const cartItem = document.querySelector(`.cart-item[data-item-id="${itemId}"]`);
    if (!cartItem) return;
    
    // Add remove animation
    cartItem.classList.add('cart-item-remove');
    
    setTimeout(() => {
        cartItem.remove();
        showToast('Item removed from cart!', 'warning');
        
        // Check if cart is empty
        const remainingItems = document.querySelectorAll('.cart-item').length;
        if (remainingItems === 0) {
            showEmptyCart();
        } else {
            calculateCartTotals();
        }
    }, 300);
}

// Clear entire cart
function clearCart() {
    if (!confirm('Are you sure you want to clear your entire cart?')) {
        return;
    }
    
    const allItems = document.querySelectorAll('.cart-item');
    allItems.forEach((item, index) => {
        setTimeout(() => {
            item.classList.add('cart-item-remove');
            setTimeout(() => item.remove(), 300);
        }, index * 100);
    });
    
    setTimeout(() => {
        showEmptyCart();
        showToast('Cart cleared!', 'warning');
    }, allItems.length * 100 + 300);
}

// Show empty cart message
function showEmptyCart() {
    document.getElementById('cartItemsContainer').style.display = 'none';
    document.getElementById('emptyCartMessage').style.display = 'block';
    
    // Update cart count
    const cartCount = document.getElementById('cartItemCount');
    if (cartCount) cartCount.textContent = '0';
    
    // Update navbar cart badge
    const navCartBadge = document.querySelector('.navbar .badge');
    if (navCartBadge) navCartBadge.textContent = '0';
}

// Calculate cart totals
function calculateCartTotals() {
    const cartItems = document.querySelectorAll('.cart-item');
    let subtotal = 0;
    let itemCount = 0;
    
    cartItems.forEach(item => {
        const priceElement = item.querySelector('.item-price');
        const qtyInput = item.querySelector('input[type="number"]');
        
        const unitPrice = parseFloat(priceElement.dataset.price);
        const quantity = parseInt(qtyInput.value);
        
        subtotal += unitPrice * quantity;
        itemCount++;
    });
    
    // Update item count
    const cartCount = document.getElementById('cartItemCount');
    if (cartCount) cartCount.textContent = itemCount;
    
    // Calculate delivery fee
    let deliveryFee = subtotal >= 2000 ? 0 : 200;
    
    // Get discount
    let discount = parseFloat(document.getElementById('discount').textContent.replace('- Rs. ', '').replace(',', '')) || 0;
    
    // Calculate total
    const total = subtotal + deliveryFee - discount;
    
    // Update display
    document.getElementById('subtotal').textContent = 'Rs. ' + subtotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    document.getElementById('deliveryFee').textContent = deliveryFee === 0 ? 'FREE' : 'Rs. ' + deliveryFee.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    document.getElementById('total').textContent = 'Rs. ' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    
    // Update free delivery alert
    const deliveryAlert = document.getElementById('deliveryAlert');
    const amountToFreeDelivery = document.getElementById('amountToFreeDelivery');
    
    if (subtotal >= 2000) {
        deliveryAlert.classList.remove('alert-info');
        deliveryAlert.classList.add('alert-success');
        deliveryAlert.innerHTML = '<i class="fas fa-check-circle me-2"></i><small>You qualified for <strong>FREE DELIVERY!</strong></small>';
    } else {
        deliveryAlert.classList.remove('alert-success');
        deliveryAlert.classList.add('alert-info');
        const remaining = 2000 - subtotal;
        amountToFreeDelivery.textContent = remaining.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
}

// Apply promo code
function applyPromo() {
    const promoInput = document.getElementById('promoCode');
    const promoCode = promoInput.value.trim().toUpperCase();
    
    if (!promoCode) {
        showToast('Please enter a promo code!', 'warning');
        return;
    }
    
    // Predefined promo codes
    const promoCodes = {
        'SAVE10': { type: 'percentage', value: 10, description: '10% off' },
        'FLAT200': { type: 'fixed', value: 200, description: 'Rs. 200 off' },
        'FIRST50': { type: 'fixed', value: 50, description: 'Rs. 50 off first order' }
    };
    
    if (promoCodes[promoCode]) {
        const promo = promoCodes[promoCode];
        const subtotalText = document.getElementById('subtotal').textContent;
        const subtotal = parseFloat(subtotalText.replace('Rs. ', '').replace(',', ''));
        
        let discountAmount = 0;
        if (promo.type === 'percentage') {
            discountAmount = subtotal * (promo.value / 100);
        } else {
            discountAmount = promo.value;
        }
        
        // Update discount
        document.getElementById('discount').textContent = '- Rs. ' + discountAmount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('discount').classList.add('promo-success');
        
        // Recalculate totals
        calculateCartTotals();
        
        showToast(`Promo code applied! ${promo.description}`, 'success');
        promoInput.value = '';
        promoInput.disabled = true;
    } else {
        showToast('Invalid promo code!', 'danger');
    }
}

// Quick add from recommended products
function quickAdd(itemId, productName, price) {
    showToast(`${productName} added to cart!`, 'success');
    
    // Update cart count
    const cartCount = document.getElementById('cartItemCount');
    if (cartCount) {
        const current = parseInt(cartCount.textContent);
        cartCount.textContent = current + 1;
    }
    
    // Update navbar cart badge
    const navCartBadge = document.querySelector('.navbar .badge');
    if (navCartBadge) {
        const current = parseInt(navCartBadge.textContent);
        navCartBadge.textContent = current + 1;
    }
    
    // Recalculate totals if on cart page
    if (document.getElementById('cartItemsContainer')) {
        calculateCartTotals();
    }
}

// Product Details Page Functions

// Change main product image
function changeImage(thumbnail) {
    const mainImage = document.getElementById('mainImage');
    if (mainImage && thumbnail) {
        // Get the src from thumbnail and replace size parameters
        const newSrc = thumbnail.src.replace('w=200&h=200', 'w=800&h=600');
        mainImage.src = newSrc;
        
        // Update active thumbnail
        document.querySelectorAll('.thumbnail-image').forEach(img => {
            img.classList.remove('active');
        });
        thumbnail.classList.add('active');
    }
}

// Increase quantity
function increaseQty() {
    const qtyInput = document.getElementById('quantity');
    if (qtyInput) {
        let currentValue = parseInt(qtyInput.value) || 1;
        const maxValue = parseInt(qtyInput.max) || 10;
        if (currentValue < maxValue) {
            qtyInput.value = currentValue + 1;
        }
    }
}

// Decrease quantity
function decreaseQty() {
    const qtyInput = document.getElementById('quantity');
    if (qtyInput) {
        let currentValue = parseInt(qtyInput.value) || 1;
        const minValue = parseInt(qtyInput.min) || 1;
        if (currentValue > minValue) {
            qtyInput.value = currentValue - 1;
        }
    }
}

// Add to cart with quantity and delivery date
function addToCart() {
    const quantity = document.getElementById('quantity').value;
    const deliveryDate = document.getElementById('deliveryDate').value;
    
    if (!deliveryDate) {
        showToast('Please select a delivery date!', 'warning');
        return;
    }
    
    // Update cart count
    updateCartCount(parseInt(quantity));
    
    // Show success message
    showToast(`Added ${quantity} item(s) to cart for delivery on ${deliveryDate}!`, 'success');
    
    // Here you would typically make an AJAX call to add to cart
}

// Toggle wishlist
function toggleWishlist(button) {
    const icon = button.querySelector('i');
    if (icon.classList.contains('far')) {
        icon.classList.remove('far');
        icon.classList.add('fas');
        button.classList.remove('btn-outline-danger');
        button.classList.add('btn-danger');
        showToast('Added to wishlist!', 'success');
    } else {
        icon.classList.remove('fas');
        icon.classList.add('far');
        button.classList.remove('btn-danger');
        button.classList.add('btn-outline-danger');
        showToast('Removed from wishlist!', 'info');
    }
}

// Helper function to update cart count
function updateCartCount(quantity = 1) {
    const cartBadge = document.querySelector('.badge.bg-danger');
    if (cartBadge) {
        let currentCount = parseInt(cartBadge.textContent) || 0;
        cartBadge.textContent = currentCount + quantity;
        
        // Add bounce animation
        cartBadge.style.animation = 'none';
        setTimeout(() => {
            cartBadge.style.animation = 'bounce 0.5s ease';
        }, 10);
    }
}

// Toast notification function
function showToast(message, type = 'info') {
    // Create toast container if it doesn't exist
    let toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toastContainer';
        toastContainer.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999;';
        document.body.appendChild(toastContainer);
    }
    
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `alert alert-${type} alert-dismissible fade show shadow`;
    toast.style.cssText = 'min-width: 250px; margin-bottom: 10px;';
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    toastContainer.appendChild(toast);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 150);
    }, 3000);
}

// Add CSS animation for cart badge bounce
const style = document.createElement('style');
style.textContent = `
    @keyframes bounce {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.3); }
    }
`;
document.head.appendChild(style);
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value;
            const agreement = document.getElementById('agreement').checked;
            
            // Validate
            if (!name || !email || !subject || !message) {
                showToast('Please fill in all required fields!', 'warning');
                return;
            }
            
            if (!agreement) {
                showToast('Please agree to the Privacy Policy and Terms of Service!', 'warning');
                return;
            }
            
            // Show loading state
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            submitBtn.disabled = true;
            
            // Simulate form submission (replace with actual AJAX call)
            setTimeout(function() {
                // Reset form
                contactForm.reset();
                
                // Restore button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                // Show success message
                showToast('Thank you! Your message has been sent successfully. We\'ll get back to you soon!', 'success');
            }, 2000);
        });
        
        // Real-time validation for email
        const emailInput = document.getElementById('email');
        if (emailInput) {
            emailInput.addEventListener('blur', function() {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (this.value && !emailRegex.test(this.value)) {
                    this.classList.add('is-invalid');
                    showToast('Please enter a valid email address!', 'warning');
                } else {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                }
            });
        }
        
        // Real-time validation for phone
        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function() {
                // Remove non-numeric characters except + and spaces
                this.value = this.value.replace(/[^\d+\s]/g, '');
            });
        }
    }
    
    // Set minimum date for delivery date picker (tomorrow)
    const deliveryDateInput = document.getElementById('deliveryDate');
    if (deliveryDateInput) {
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        const minDate = tomorrow.toISOString().split('T')[0];
        deliveryDateInput.setAttribute('min', minDate);
        deliveryDateInput.value = minDate;
    }
    
    // Price Range Slider
    const priceRange = document.getElementById('priceRange');
    const priceValue = document.getElementById('priceValue');
    
    if (priceRange && priceValue) {
        priceRange.addEventListener('input', function() {
            priceValue.textContent = 'Rs. ' + parseInt(this.value).toLocaleString();
        });
    }
    
    // Reset Filters Button
    const resetButton = document.getElementById('resetFilters');
    if (resetButton) {
        resetButton.addEventListener('click', function() {
            // Reset all checkboxes
            document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(checkbox => {
                checkbox.checked = false;
            });
            
            // Check "All Items"
            const allItemsCheckbox = document.getElementById('catAll');
            if (allItemsCheckbox) {
                allItemsCheckbox.checked = true;
            }
            
            // Reset radio buttons
            document.querySelectorAll('.form-check-input[type="radio"]').forEach(radio => {
                radio.checked = false;
            });
            
            // Reset price range
            if (priceRange) {
                priceRange.value = 2000;
                priceValue.textContent = 'Rs. 2000';
            }
            
            // Reset search input
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.value = '';
            }
            
            // Reset sort dropdown
            const sortSelect = document.getElementById('sortSelect');
            if (sortSelect) {
                sortSelect.value = 'popular';
            }
            
            // Show success message
            showToast('Filters reset successfully!', 'success');
        });
    }
    
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim();
                if (searchTerm) {
                    showToast('Searching for: ' + searchTerm, 'info');
                    // Here you would typically make an AJAX call to filter products
                }
            }
        });
    }
    
    // Sort dropdown change
    const sortSelect = document.getElementById('sortSelect');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const sortType = this.value;
            showToast('Sorting by: ' + this.options[this.selectedIndex].text, 'info');
            // Here you would typically make an AJAX call to sort products
        });
    }
    
    // Category filter change
    document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            // If "All Items" is checked, uncheck others
            if (this.id === 'catAll' && this.checked) {
                document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(cb => {
                    if (cb.id !== 'catAll') {
                        cb.checked = false;
                    }
                });
            } else if (this.id !== 'catAll' && this.checked) {
                // If any other category is checked, uncheck "All Items"
                const allCheckbox = document.getElementById('catAll');
                if (allCheckbox) {
                    allCheckbox.checked = false;
                }
            }
        });
    });
    
    // Add to Cart button functionality
    document.querySelectorAll('.btn-add-cart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Add animation
            this.innerHTML = '<i class="fas fa-check me-2"></i>Added!';
            this.classList.remove('btn-success');
            this.classList.add('btn-primary');
            
            // Update cart count
            updateCartCount();
            
            // Show toast notification
            showToast('Product added to cart!', 'success');
            
            // Reset button after 2 seconds
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-shopping-cart me-2"></i>Add to Cart';
                this.classList.remove('btn-primary');
                this.classList.add('btn-success');
            }, 2000);
        });
    });
    
    // Smooth scroll for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && document.querySelector(href)) {
                e.preventDefault();
                document.querySelector(href).scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Navbar background on scroll
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (navbar) {
            if (window.scrollY > 100) {
                navbar.classList.add('shadow-lg');
            } else {
                navbar.classList.remove('shadow-lg');
            }
        }
    });
    
});

// Cart Management Functions

// Update quantity in cart
function updateQuantity(itemId, action) {
    const cartItem = document.querySelector(`.cart-item[data-item-id="${itemId}"]`);
    if (!cartItem) return;
    
    const qtyInput = cartItem.querySelector('input[type="number"]');
    const priceElement = cartItem.querySelector('.item-price');
    const unitPrice = parseFloat(priceElement.dataset.price);
    
    let currentQty = parseInt(qtyInput.value);
    
    if (action === 'increase' && currentQty < 10) {
        currentQty++;
        showToast('Quantity increased!', 'success');
    } else if (action === 'decrease' && currentQty > 1) {
        currentQty--;
        showToast('Quantity decreased!', 'info');
    } else {
        return;
    }
    
    qtyInput.value = currentQty;
    
    // Update price
    const newPrice = unitPrice * currentQty;
    priceElement.textContent = 'Rs. ' + newPrice.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    
    // Recalculate totals
    calculateCartTotals();
}

// Remove item from cart
function removeItem(itemId) {
    if (!confirm('Are you sure you want to remove this item from your cart?')) {
        return;
    }
    
    const cartItem = document.querySelector(`.cart-item[data-item-id="${itemId}"]`);
    if (!cartItem) return;
    
    // Add remove animation
    cartItem.classList.add('cart-item-remove');
    
    setTimeout(() => {
        cartItem.remove();
        showToast('Item removed from cart!', 'warning');
        
        // Check if cart is empty
        const remainingItems = document.querySelectorAll('.cart-item').length;
        if (remainingItems === 0) {
            showEmptyCart();
        } else {
            calculateCartTotals();
        }
    }, 300);
}

// Clear entire cart
function clearCart() {
    if (!confirm('Are you sure you want to clear your entire cart?')) {
        return;
    }
    
    const allItems = document.querySelectorAll('.cart-item');
    allItems.forEach((item, index) => {
        setTimeout(() => {
            item.classList.add('cart-item-remove');
            setTimeout(() => item.remove(), 300);
        }, index * 100);
    });
    
    setTimeout(() => {
        showEmptyCart();
        showToast('Cart cleared!', 'warning');
    }, allItems.length * 100 + 300);
}

// Show empty cart message
function showEmptyCart() {
    document.getElementById('cartItemsContainer').style.display = 'none';
    document.getElementById('emptyCartMessage').style.display = 'block';
    
    // Update cart count
    const cartCount = document.getElementById('cartItemCount');
    if (cartCount) cartCount.textContent = '0';
    
    // Update navbar cart badge
    const navCartBadge = document.querySelector('.navbar .badge');
    if (navCartBadge) navCartBadge.textContent = '0';
}

// Calculate cart totals
function calculateCartTotals() {
    const cartItems = document.querySelectorAll('.cart-item');
    let subtotal = 0;
    let itemCount = 0;
    
    cartItems.forEach(item => {
        const priceElement = item.querySelector('.item-price');
        const qtyInput = item.querySelector('input[type="number"]');
        
        const unitPrice = parseFloat(priceElement.dataset.price);
        const quantity = parseInt(qtyInput.value);
        
        subtotal += unitPrice * quantity;
        itemCount++;
    });
    
    // Update item count
    const cartCount = document.getElementById('cartItemCount');
    if (cartCount) cartCount.textContent = itemCount;
    
    // Calculate delivery fee
    let deliveryFee = subtotal >= 2000 ? 0 : 200;
    
    // Get discount
    let discount = parseFloat(document.getElementById('discount').textContent.replace('- Rs. ', '').replace(',', '')) || 0;
    
    // Calculate total
    const total = subtotal + deliveryFee - discount;
    
    // Update display
    document.getElementById('subtotal').textContent = 'Rs. ' + subtotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    document.getElementById('deliveryFee').textContent = deliveryFee === 0 ? 'FREE' : 'Rs. ' + deliveryFee.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    document.getElementById('total').textContent = 'Rs. ' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    
    // Update free delivery alert
    const deliveryAlert = document.getElementById('deliveryAlert');
    const amountToFreeDelivery = document.getElementById('amountToFreeDelivery');
    
    if (subtotal >= 2000) {
        deliveryAlert.classList.remove('alert-info');
        deliveryAlert.classList.add('alert-success');
        deliveryAlert.innerHTML = '<i class="fas fa-check-circle me-2"></i><small>You qualified for <strong>FREE DELIVERY!</strong></small>';
    } else {
        deliveryAlert.classList.remove('alert-success');
        deliveryAlert.classList.add('alert-info');
        const remaining = 2000 - subtotal;
        amountToFreeDelivery.textContent = remaining.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
}

// Apply promo code
function applyPromo() {
    const promoInput = document.getElementById('promoCode');
    const promoCode = promoInput.value.trim().toUpperCase();
    
    if (!promoCode) {
        showToast('Please enter a promo code!', 'warning');
        return;
    }
    
    // Predefined promo codes
    const promoCodes = {
        'SAVE10': { type: 'percentage', value: 10, description: '10% off' },
        'FLAT200': { type: 'fixed', value: 200, description: 'Rs. 200 off' },
        'FIRST50': { type: 'fixed', value: 50, description: 'Rs. 50 off first order' }
    };
    
    if (promoCodes[promoCode]) {
        const promo = promoCodes[promoCode];
        const subtotalText = document.getElementById('subtotal').textContent;
        const subtotal = parseFloat(subtotalText.replace('Rs. ', '').replace(',', ''));
        
        let discountAmount = 0;
        if (promo.type === 'percentage') {
            discountAmount = subtotal * (promo.value / 100);
        } else {
            discountAmount = promo.value;
        }
        
        // Update discount
        document.getElementById('discount').textContent = '- Rs. ' + discountAmount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('discount').classList.add('promo-success');
        
        // Recalculate totals
        calculateCartTotals();
        
        showToast(`Promo code applied! ${promo.description}`, 'success');
        promoInput.value = '';
        promoInput.disabled = true;
    } else {
        showToast('Invalid promo code!', 'danger');
    }
}

// Quick add from recommended products
function quickAdd(itemId, productName, price) {
    showToast(`${productName} added to cart!`, 'success');
    
    // Update cart count
    const cartCount = document.getElementById('cartItemCount');
    if (cartCount) {
        const current = parseInt(cartCount.textContent);
        cartCount.textContent = current + 1;
    }
    
    // Update navbar cart badge
    const navCartBadge = document.querySelector('.navbar .badge');
    if (navCartBadge) {
        const current = parseInt(navCartBadge.textContent);
        navCartBadge.textContent = current + 1;
    }
    
    // Recalculate totals if on cart page
    if (document.getElementById('cartItemsContainer')) {
        calculateCartTotals();
    }
}

// Product Details Page Functions

// Change main product image
function changeImage(thumbnail) {
    const mainImage = document.getElementById('mainImage');
    if (mainImage && thumbnail) {
        // Get the src from thumbnail and replace size parameters
        const newSrc = thumbnail.src.replace('w=200&h=200', 'w=800&h=600');
        mainImage.src = newSrc;
        
        // Update active thumbnail
        document.querySelectorAll('.thumbnail-image').forEach(img => {
            img.classList.remove('active');
        });
        thumbnail.classList.add('active');
    }
}

// Increase quantity
function increaseQty() {
    const qtyInput = document.getElementById('quantity');
    if (qtyInput) {
        let currentValue = parseInt(qtyInput.value) || 1;
        const maxValue = parseInt(qtyInput.max) || 10;
        if (currentValue < maxValue) {
            qtyInput.value = currentValue + 1;
        }
    }
}

// Decrease quantity
function decreaseQty() {
    const qtyInput = document.getElementById('quantity');
    if (qtyInput) {
        let currentValue = parseInt(qtyInput.value) || 1;
        const minValue = parseInt(qtyInput.min) || 1;
        if (currentValue > minValue) {
            qtyInput.value = currentValue - 1;
        }
    }
}

// Add to cart with quantity and delivery date
function addToCart() {
    const quantity = document.getElementById('quantity').value;
    const deliveryDate = document.getElementById('deliveryDate').value;
    
    if (!deliveryDate) {
        showToast('Please select a delivery date!', 'warning');
        return;
    }
    
    // Update cart count
    updateCartCount(parseInt(quantity));
    
    // Show success message
    showToast(`Added ${quantity} item(s) to cart for delivery on ${deliveryDate}!`, 'success');
    
    // Here you would typically make an AJAX call to add to cart
}

// Toggle wishlist
function toggleWishlist(button) {
    const icon = button.querySelector('i');
    if (icon.classList.contains('far')) {
        icon.classList.remove('far');
        icon.classList.add('fas');
        button.classList.remove('btn-outline-danger');
        button.classList.add('btn-danger');
        showToast('Added to wishlist!', 'success');
    } else {
        icon.classList.remove('fas');
        icon.classList.add('far');
        button.classList.remove('btn-danger');
        button.classList.add('btn-outline-danger');
        showToast('Removed from wishlist!', 'info');
    }
}

// Helper function to update cart count
function updateCartCount(quantity = 1) {
    const cartBadge = document.querySelector('.badge.bg-danger');
    if (cartBadge) {
        let currentCount = parseInt(cartBadge.textContent) || 0;
        cartBadge.textContent = currentCount + quantity;
        
        // Add bounce animation
        cartBadge.style.animation = 'none';
        setTimeout(() => {
            cartBadge.style.animation = 'bounce 0.5s ease';
        }, 10);
    }
}

// Toast notification function
function showToast(message, type = 'info') {
    // Create toast container if it doesn't exist
    let toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toastContainer';
        toastContainer.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999;';
        document.body.appendChild(toastContainer);
    }
    
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `alert alert-${type} alert-dismissible fade show shadow`;
    toast.style.cssText = 'min-width: 250px; margin-bottom: 10px;';
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    toastContainer.appendChild(toast);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 150);
    }, 3000);
}

// Add CSS animation for cart badge bounce
const style = document.createElement('style');
style.textContent = `
    @keyframes bounce {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.3); }
    }
`;
document.head.appendChild(style);
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value;
            const agreement = document.getElementById('agreement').checked;
            
            // Validate
            if (!name || !email || !subject || !message) {
                showToast('Please fill in all required fields!', 'warning');
                return;
            }
            
            if (!agreement) {
                showToast('Please agree to the Privacy Policy and Terms of Service!', 'warning');
                return;
            }
            
            // Show loading state
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            submitBtn.disabled = true;
            
            // Simulate form submission (replace with actual AJAX call)
            setTimeout(function() {
                // Reset form
                contactForm.reset();
                
                // Restore button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                // Show success message
                showToast('Thank you! Your message has been sent successfully. We\'ll get back to you soon!', 'success');
                
                // Here you would typically make an AJAX call to submit the form data
                // Example:
                /*
                fetch('process-contact.php', {
                    method: 'POST',
                    body: new FormData(contactForm)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        contactForm.reset();
                        showToast(data.message, 'success');
                    } else {
                        showToast(data.message, 'danger');
                    }
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
                */
            }, 2000);
        });
        
        // Real-time validation for email
        const emailInput = document.getElementById('email');
        if (emailInput) {
            emailInput.addEventListener('blur', function() {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (this.value && !emailRegex.test(this.value)) {
                    this.classList.add('is-invalid');
                    showToast('Please enter a valid email address!', 'warning');
                } else {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                }
            });
        }
        
        // Real-time validation for phone
        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function() {
                // Remove non-numeric characters except + and spaces
                this.value = this.value.replace(/[^\d+\s]/g, '');
            });
        }
    }
    
    // Set minimum date for delivery date picker (tomorrow)
    const deliveryDateInput = document.getElementById('deliveryDate');
    if (deliveryDateInput) {
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        const minDate = tomorrow.toISOString().split('T')[0];
        deliveryDateInput.setAttribute('min', minDate);
        deliveryDateInput.value = minDate;
    }
    
    // Price Range Slider
    const priceRange = document.getElementById('priceRange');
    const priceValue = document.getElementById('priceValue');
    
    if (priceRange && priceValue) {
        priceRange.addEventListener('input', function() {
            priceValue.textContent = 'Rs. ' + parseInt(this.value).toLocaleString();
        });
    }
    
    // Reset Filters Button
    const resetButton = document.getElementById('resetFilters');
    if (resetButton) {
        resetButton.addEventListener('click', function() {
            // Reset all checkboxes
            document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(checkbox => {
                checkbox.checked = false;
            });
            
            // Check "All Items"
            const allItemsCheckbox = document.getElementById('catAll');
            if (allItemsCheckbox) {
                allItemsCheckbox.checked = true;
            }
            
            // Reset radio buttons
            document.querySelectorAll('.form-check-input[type="radio"]').forEach(radio => {
                radio.checked = false;
            });
            
            // Reset price range
            if (priceRange) {
                priceRange.value = 2000;
                priceValue.textContent = 'Rs. 2000';
            }
            
            // Reset search input
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.value = '';
            }
            
            // Reset sort dropdown
            const sortSelect = document.getElementById('sortSelect');
            if (sortSelect) {
                sortSelect.value = 'popular';
            }
            
            // Show success message
            showToast('Filters reset successfully!', 'success');
        });
    }
    
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim();
                if (searchTerm) {
                    showToast('Searching for: ' + searchTerm, 'info');
                    // Here you would typically make an AJAX call to filter products
                }
            }
        });
    }
    
    // Sort dropdown change
    const sortSelect = document.getElementById('sortSelect');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const sortType = this.value;
            showToast('Sorting by: ' + this.options[this.selectedIndex].text, 'info');
            // Here you would typically make an AJAX call to sort products
        });
    }
    
    // Category filter change
    document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            // If "All Items" is checked, uncheck others
            if (this.id === 'catAll' && this.checked) {
                document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(cb => {
                    if (cb.id !== 'catAll') {
                        cb.checked = false;
                    }
                });
            } else if (this.id !== 'catAll' && this.checked) {
                // If any other category is checked, uncheck "All Items"
                const allCheckbox = document.getElementById('catAll');
                if (allCheckbox) {
                    allCheckbox.checked = false;
                }
            }
        });
    });
    
    // Add to Cart button functionality
    document.querySelectorAll('.btn-add-cart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Add animation
            this.innerHTML = '<i class="fas fa-check me-2"></i>Added!';
            this.classList.remove('btn-success');
            this.classList.add('btn-primary');
            
            // Update cart count
            updateCartCount();
            
            // Show toast notification
            showToast('Product added to cart!', 'success');
            
            // Reset button after 2 seconds
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-shopping-cart me-2"></i>Add to Cart';
                this.classList.remove('btn-primary');
                this.classList.add('btn-success');
            }, 2000);
        });
    });
    
    // Smooth scroll for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && document.querySelector(href)) {
                e.preventDefault();
                document.querySelector(href).scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Navbar background on scroll
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (navbar) {
            if (window.scrollY > 100) {
                navbar.classList.add('shadow-lg');
            } else {
                navbar.classList.remove('shadow-lg');
            }
        }
    });
    
});

// Product Details Page Functions

// Change main product image
function changeImage(thumbnail) {
    const mainImage = document.getElementById('mainImage');
    if (mainImage && thumbnail) {
        // Get the src from thumbnail and replace size parameters
        const newSrc = thumbnail.src.replace('w=200&h=200', 'w=800&h=600');
        mainImage.src = newSrc;
        
        // Update active thumbnail
        document.querySelectorAll('.thumbnail-image').forEach(img => {
            img.classList.remove('active');
        });
        thumbnail.classList.add('active');
    }
}

// Increase quantity
function increaseQty() {
    const qtyInput = document.getElementById('quantity');
    if (qtyInput) {
        let currentValue = parseInt(qtyInput.value) || 1;
        const maxValue = parseInt(qtyInput.max) || 10;
        if (currentValue < maxValue) {
            qtyInput.value = currentValue + 1;
        }
    }
}

// Decrease quantity
function decreaseQty() {
    const qtyInput = document.getElementById('quantity');
    if (qtyInput) {
        let currentValue = parseInt(qtyInput.value) || 1;
        const minValue = parseInt(qtyInput.min) || 1;
        if (currentValue > minValue) {
            qtyInput.value = currentValue - 1;
        }
    }
}

// Add to cart with quantity and delivery date
function addToCart() {
    const quantity = document.getElementById('quantity').value;
    const deliveryDate = document.getElementById('deliveryDate').value;
    
    if (!deliveryDate) {
        showToast('Please select a delivery date!', 'warning');
        return;
    }
    
    // Update cart count
    updateCartCount(parseInt(quantity));
    
    // Show success message
    showToast(`Added ${quantity} item(s) to cart for delivery on ${deliveryDate}!`, 'success');
    
    // Here you would typically make an AJAX call to add to cart
}

// Toggle wishlist
function toggleWishlist(button) {
    const icon = button.querySelector('i');
    if (icon.classList.contains('far')) {
        icon.classList.remove('far');
        icon.classList.add('fas');
        button.classList.remove('btn-outline-danger');
        button.classList.add('btn-danger');
        showToast('Added to wishlist!', 'success');
    } else {
        icon.classList.remove('fas');
        icon.classList.add('far');
        button.classList.remove('btn-danger');
        button.classList.add('btn-outline-danger');
        showToast('Removed from wishlist!', 'info');
    }
}

// Helper function to update cart count
function updateCartCount(quantity = 1) {
    const cartBadge = document.querySelector('.badge.bg-danger');
    if (cartBadge) {
        let currentCount = parseInt(cartBadge.textContent) || 0;
        cartBadge.textContent = currentCount + quantity;
        
        // Add bounce animation
        cartBadge.style.animation = 'none';
        setTimeout(() => {
            cartBadge.style.animation = 'bounce 0.5s ease';
        }, 10);
    }
}

// Toast notification function
function showToast(message, type = 'info') {
    // Create toast container if it doesn't exist
    let toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toastContainer';
        toastContainer.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999;';
        document.body.appendChild(toastContainer);
    }
    
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `alert alert-${type} alert-dismissible fade show shadow`;
    toast.style.cssText = 'min-width: 250px; margin-bottom: 10px;';
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    toastContainer.appendChild(toast);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 150);
    }, 3000);
}

// Add CSS animation for cart badge bounce
const style = document.createElement('style');
style.textContent = `
    @keyframes bounce {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.3); }
    }
`;
document.head.appendChild(style);