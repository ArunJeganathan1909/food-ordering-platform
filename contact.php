<?php
$page_title = "Contact Us";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header bg-success text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-3">Get In Touch</h1>
                <p class="lead">We'd love to hear from you! Send us a message and we'll respond as soon as possible.</p>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0">
                        <li class="breadcrumb-item"><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item text-white active">Contact</li>
                    </ol>
                </nav>
            </div>
            <div class="col-lg-6 text-end d-none d-lg-block">
                <i class="fas fa-envelope fa-10x opacity-25"></i>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info Cards -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Phone -->
            <div class="col-lg-4 col-md-6">
                <div class="contact-info-card h-100">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <div class="icon-wrapper bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                 style="width: 70px; height: 70px;">
                                <i class="fas fa-phone-alt fa-2x"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Call Us</h5>
                            <p class="text-muted mb-2">Mon - Fri: 9:00 AM - 8:00 PM</p>
                            <p class="text-muted mb-2">Sat - Sun: 10:00 AM - 6:00 PM</p>
                            <a href="tel:+94771234567" class="text-success fw-bold text-decoration-none fs-5">
                                +94 77 123 4567
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Email -->
            <div class="col-lg-4 col-md-6">
                <div class="contact-info-card h-100">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <div class="icon-wrapper bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                 style="width: 70px; height: 70px;">
                                <i class="fas fa-envelope fa-2x"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Email Us</h5>
                            <p class="text-muted mb-2">For general inquiries:</p>
                            <a href="mailto:info@homemadefoods.lk" class="text-warning fw-bold text-decoration-none d-block mb-2">
                                info@homemadefoods.lk
                            </a>
                            <p class="text-muted mb-2">For support:</p>
                            <a href="mailto:support@homemadefoods.lk" class="text-warning fw-bold text-decoration-none d-block">
                                support@homemadefoods.lk
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Location -->
            <div class="col-lg-4 col-md-6">
                <div class="contact-info-card h-100">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <div class="icon-wrapper bg-danger text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                 style="width: 70px; height: 70px;">
                                <i class="fas fa-map-marker-alt fa-2x"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Visit Us</h5>
                            <p class="text-muted mb-2">
                                123 Main Street,<br>
                                Colombo 03,<br>
                                Sri Lanka
                            </p>
                            <a href="#map" class="text-danger fw-bold text-decoration-none">
                                View on Map <i class="fas fa-arrow-down ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form & Map Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <!-- Contact Form -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-4">Send Us a Message</h3>
                        
                        <form id="contactForm">
                            <!-- Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name" required>
                            </div>
                            
                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="your.email@example.com" required>
                            </div>
                            
                            <!-- Phone -->
                            <div class="mb-3">
                                <label for="phone" class="form-label fw-bold">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="+94 77 123 4567">
                            </div>
                            
                            <!-- Subject -->
                            <div class="mb-3">
                                <label for="subject" class="form-label fw-bold">Subject <span class="text-danger">*</span></label>
                                <select class="form-select" id="subject" name="subject" required>
                                    <option value="">Choose a subject...</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="support">Customer Support</option>
                                    <option value="chef">Become a Chef</option>
                                    <option value="partnership">Partnership Opportunity</option>
                                    <option value="feedback">Feedback</option>
                                    <option value="complaint">Complaint</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            
                            <!-- Message -->
                            <div class="mb-3">
                                <label for="message" class="form-label fw-bold">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="message" name="message" rows="5" placeholder="Tell us what's on your mind..." required></textarea>
                                <small class="text-muted">Please provide as much detail as possible.</small>
                            </div>
                            
                            <!-- Agreement -->
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="agreement" required>
                                <label class="form-check-label small" for="agreement">
                                    I agree to the <a href="#" class="text-success">Privacy Policy</a> and <a href="#" class="text-success">Terms of Service</a>
                                </label>
                            </div>
                            
                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-success btn-lg w-100">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Additional Info & FAQ -->
            <div class="col-lg-6">
                <!-- Quick Contact -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Quick Contact</h5>
                        <div class="quick-contact-item d-flex align-items-start mb-3">
                            <i class="fas fa-question-circle text-success fa-lg me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Have a Question?</h6>
                                <p class="text-muted small mb-0">
                                    Check our <a href="#" class="text-success">FAQ section</a> for quick answers to common questions.
                                </p>
                            </div>
                        </div>
                        
                        <div class="quick-contact-item d-flex align-items-start mb-3">
                            <i class="fas fa-headset text-success fa-lg me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Need Immediate Help?</h6>
                                <p class="text-muted small mb-0">
                                    Call our customer support hotline at <strong>+94 77 123 4567</strong>
                                </p>
                            </div>
                        </div>
                        
                        <div class="quick-contact-item d-flex align-items-start">
                            <i class="fas fa-clock text-success fa-lg me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Response Time</h6>
                                <p class="text-muted small mb-0">
                                    We typically respond to all inquiries within 24 hours during business days.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Social Media -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Connect With Us</h5>
                        <p class="text-muted mb-3">Follow us on social media for the latest updates, promotions, and delicious food inspiration!</p>
                        
                        <div class="row g-3">
                            <div class="col-6">
                                <a href="#" class="social-btn d-flex align-items-center justify-content-center p-3 bg-primary text-white rounded text-decoration-none">
                                    <i class="fab fa-facebook-f fa-2x me-2"></i>
                                    <div class="text-start">
                                        <small class="d-block">Follow on</small>
                                        <strong>Facebook</strong>
                                    </div>
                                </a>
                            </div>
                            
                            <div class="col-6">
                                <a href="#" class="social-btn d-flex align-items-center justify-content-center p-3 text-white rounded text-decoration-none" 
                                   style="background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);">
                                    <i class="fab fa-instagram fa-2x me-2"></i>
                                    <div class="text-start">
                                        <small class="d-block">Follow on</small>
                                        <strong>Instagram</strong>
                                    </div>
                                </a>
                            </div>
                            
                            <div class="col-6">
                                <a href="#" class="social-btn d-flex align-items-center justify-content-center p-3 text-white rounded text-decoration-none" 
                                   style="background: #1DA1F2;">
                                    <i class="fab fa-twitter fa-2x me-2"></i>
                                    <div class="text-start">
                                        <small class="d-block">Follow on</small>
                                        <strong>Twitter</strong>
                                    </div>
                                </a>
                            </div>
                            
                            <div class="col-6">
                                <a href="#" class="social-btn d-flex align-items-center justify-content-center p-3 bg-danger text-white rounded text-decoration-none">
                                    <i class="fab fa-youtube fa-2x me-2"></i>
                                    <div class="text-start">
                                        <small class="d-block">Subscribe on</small>
                                        <strong>YouTube</strong>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-5" id="map">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title">Find Us Here</h2>
            <p class="section-subtitle">Visit our office or contact us for directions</p>
        </div>
        
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <!-- Embedded Google Map -->
                <div class="map-container" style="height: 450px; border-radius: 10px; overflow: hidden;">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63371.80395041226!2d79.82318783413593!3d6.927078750000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae253d10f7a7003%3A0x320b2e4d32d3838d!2sColombo%2C%20Sri%20Lanka!5e0!3m2!1sen!2s!4v1234567890123!5m2!1sen!2s" 
                        width="100%" 
                        height="450" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <p class="section-subtitle">Quick answers to common questions</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <!-- FAQ 1 -->
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                <i class="fas fa-question-circle text-success me-2"></i>
                                How do I place an order?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Simply browse our shop, select your favorite dishes, add them to your cart, and proceed to checkout. 
                                Remember to select your delivery date (at least 1 day in advance) and complete the payment process.
                            </div>
                        </div>
                    </div>
                    
                    <!-- FAQ 2 -->
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                <i class="fas fa-question-circle text-success me-2"></i>
                                How far in advance should I order?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                All orders must be placed at least 24 hours (1 day) in advance. This ensures our chefs have enough 
                                time to prepare fresh, high-quality meals for you.
                            </div>
                        </div>
                    </div>
                    
                    <!-- FAQ 3 -->
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                <i class="fas fa-question-circle text-success me-2"></i>
                                What are your delivery areas?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We currently deliver to most areas within Colombo and surrounding suburbs. Enter your delivery 
                                address during checkout to see if we deliver to your location.
                            </div>
                        </div>
                    </div>
                    
                    <!-- FAQ 4 -->
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                <i class="fas fa-question-circle text-success me-2"></i>
                                Can I become a chef on your platform?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! We're always looking for talented home chefs. Click on "Become a Seller" to register. 
                                All chefs undergo a verification process including background checks and kitchen inspections before approval.
                            </div>
                        </div>
                    </div>
                    
                    <!-- FAQ 5 -->
                    <div class="accordion-item border-0 shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                <i class="fas fa-question-circle text-success me-2"></i>
                                What payment methods do you accept?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We accept all major credit/debit cards, online banking, and cash on delivery. Payment options 
                                will be displayed during the checkout process.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>