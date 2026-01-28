<?php
// Get current year for copyright
$current_year = date('Y');

// Determine if we're in admin or business section for proper links
$is_admin_section = strpos($_SERVER['PHP_SELF'], '/admin/') !== false;
$is_business_section = strpos($_SERVER['PHP_SELF'], '/business/') !== false;

// Base URL for links
$base_url = 'http://' . $_SERVER['HTTP_HOST'] . '/linkale/';
$relative_path = $is_admin_section ? '../' : ($is_business_section ? '../' : '');
?>
    <!-- Main Content Wrapper End -->
    </div><!-- End of main content wrapper (if used) -->

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-content">
                <!-- About Section -->
                <div class="footer-section">
                    <div class="footer-logo">
                        <i class="fas fa-link"></i>
                        <span>Linkale</span>
                    </div>
                    <p class="footer-description">
                        Your gateway to the best deals and discounts in Abuja. 
                        Connecting businesses with savvy shoppers through amazing promotions.
                    </p>
                    <div class="footer-social">
                        <a href="#" class="social-link" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-link" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="social-link" title="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links Section -->
                <div class="footer-section">
                    <h3 class="footer-heading">Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo $relative_path; ?>index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                        <li><a href="<?php echo $relative_path; ?>deals.php"><i class="fas fa-chevron-right"></i> All Deals</a></li>
                        <li><a href="<?php echo $relative_path; ?>categories.php"><i class="fas fa-chevron-right"></i> Categories</a></li>
                        <li><a href="<?php echo $relative_path; ?>trending.php"><i class="fas fa-chevron-right"></i> Trending</a></li>
                        <li><a href="<?php echo $relative_path; ?>about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                    </ul>
                </div>

                <!-- For Businesses Section -->
                <div class="footer-section">
                    <h3 class="footer-heading">For Businesses</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo $relative_path; ?>business/register.php"><i class="fas fa-chevron-right"></i> Register Business</a></li>
                        <li><a href="<?php echo $relative_path; ?>business/login.php"><i class="fas fa-chevron-right"></i> Business Login</a></li>
                        <li><a href="<?php echo $relative_path; ?>business/benefits.php"><i class="fas fa-chevron-right"></i> Benefits</a></li>
                        <li><a href="<?php echo $relative_path; ?>business/pricing.php"><i class="fas fa-chevron-right"></i> Pricing</a></li>
                        <li><a href="<?php echo $relative_path; ?>business/support.php"><i class="fas fa-chevron-right"></i> Business Support</a></li>
                    </ul>
                </div>

                <!-- Contact & Legal Section -->
                <div class="footer-section">
                    <h3 class="footer-heading">Contact & Legal</h3>
                    <div class="footer-contact">
                        <p><i class="fas fa-map-marker-alt"></i> FCT Abuja, Nigeria</p>
                        <p><i class="fas fa-envelope"></i> support@linkale.com</p>
                        <p><i class="fas fa-phone"></i> +234 800 000 0000</p>
                        <p><i class="fas fa-clock"></i> Mon - Fri: 9:00 AM - 6:00 PM</p>
                    </div>
                    <div class="footer-legal">
                        <a href="<?php echo $relative_path; ?>privacy.php">Privacy Policy</a> | 
                        <a href="<?php echo $relative_path; ?>terms.php">Terms of Service</a>
                    </div>
                </div>
            </div>

            <!-- Newsletter Subscription -->
            <div class="footer-newsletter">
                <h3>Stay Updated with Best Deals</h3>
                <p>Subscribe to our newsletter and never miss a deal!</p>
                <form class="newsletter-form" id="newsletterForm">
                    <input type="email" placeholder="Enter your email address" required>
                    <button type="submit" class="btn-subscribe">
                        <i class="fas fa-paper-plane"></i> Subscribe
                    </button>
                </form>
                <p class="newsletter-note">We respect your privacy. Unsubscribe at any time.</p>
            </div>

            <!-- Copyright Section -->
            <div class="footer-bottom">
                <div class="copyright">
                    <p>&copy; <?php echo $current_year; ?> Linkale. All rights reserved.</p>
                    <p>Designed with <i class="fas fa-heart" style="color: #e74c3c;"></i> for Abuja shoppers</p>
                </div>
                <div class="footer-extra">
                    <p>
                        <a href="<?php echo $relative_path; ?>sitemap.php">Sitemap</a> | 
                        <a href="<?php echo $relative_path; ?>faq.php">FAQ</a> | 
                        <a href="<?php echo $relative_path; ?>contact.php">Contact Us</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top" title="Go to top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Loading Spinner (for AJAX operations) -->
    <div id="loadingSpinner" class="loading-spinner">
        <div class="spinner"></div>
        <p>Loading...</p>
    </div>

    <!-- Success/Error Modal -->
    <div id="messageModal" class="modal">
        <div class="modal-content">
            <span class="modal-close">&times;</span>
            <div class="modal-icon">
                <i class="fas fa-check-circle success-icon"></i>
                <i class="fas fa-exclamation-circle error-icon"></i>
            </div>
            <h3 class="modal-title">Success!</h3>
            <p class="modal-message">Your action was completed successfully.</p>
            <button class="modal-button btn-primary">OK</button>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Main JavaScript File -->
    <script src="<?php echo $relative_path; ?>assets/js/script.js"></script>
    
    <!-- Additional Page-specific JavaScript -->
    <?php if (isset($page_scripts)): ?>
        <?php echo $page_scripts; ?>
    <?php endif; ?>

    <!-- Inline JavaScript for Footer Functionality -->
    <script>
        // Back to Top Button
        const backToTopButton = document.getElementById('backToTop');
        
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopButton.style.display = 'block';
                setTimeout(() => {
                    backToTopButton.style.opacity = '1';
                    backToTopButton.style.transform = 'translateY(0)';
                }, 10);
            } else {
                backToTopButton.style.opacity = '0';
                backToTopButton.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    backToTopButton.style.display = 'none';
                }, 300);
            }
        });

        backToTopButton.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Newsletter Form Submission
        const newsletterForm = document.getElementById('newsletterForm');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const email = this.querySelector('input[type="email"]').value;
                
                // Simple email validation
                if (!validateEmail(email)) {
                    showMessage('Please enter a valid email address.', 'error');
                    return;
                }
                
                // Show loading
                showLoading();
                
                // Simulate API call
                setTimeout(() => {
                    hideLoading();
                    showMessage('Thank you for subscribing to our newsletter!', 'success');
                    newsletterForm.reset();
                }, 1500);
            });
        }

        // Modal functionality
        const modal = document.getElementById('messageModal');
        const modalClose = document.querySelector('.modal-close');
        const modalButton = document.querySelector('.modal-button');
        
        function showMessage(message, type = 'success') {
            const modalTitle = modal.querySelector('.modal-title');
            const modalMessage = modal.querySelector('.modal-message');
            const successIcon = modal.querySelector('.success-icon');
            const errorIcon = modal.querySelector('.error-icon');
            
            if (type === 'success') {
                modalTitle.textContent = 'Success!';
                modalTitle.style.color = '#27ae60';
                successIcon.style.display = 'block';
                errorIcon.style.display = 'none';
            } else {
                modalTitle.textContent = 'Error!';
                modalTitle.style.color = '#e74c3c';
                successIcon.style.display = 'none';
                errorIcon.style.display = 'block';
            }
            
            modalMessage.textContent = message;
            modal.style.display = 'block';
        }
        
        if (modalClose) {
            modalClose.addEventListener('click', function() {
                modal.style.display = 'none';
            });
        }
        
        if (modalButton) {
            modalButton.addEventListener('click', function() {
                modal.style.display = 'none';
            });
        }
        
        // Close modal when clicking outside
        window.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });

        // Loading spinner functions
        function showLoading() {
            document.getElementById('loadingSpinner').style.display = 'flex';
        }
        
        function hideLoading() {
            document.getElementById('loadingSpinner').style.display = 'none';
        }

        // Email validation helper
        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        // Current year update (in case of caching)
        document.addEventListener('DOMContentLoaded', function() {
            const yearElements = document.querySelectorAll('.current-year');
            yearElements.forEach(element => {
                element.textContent = new Date().getFullYear();
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add active class to current page in footer links
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname.split('/').pop();
            const footerLinks = document.querySelectorAll('.footer-links a');
            
            footerLinks.forEach(link => {
                const linkHref = link.getAttribute('href');
                if (linkHref && linkHref.includes(currentPage)) {
                    link.classList.add('active');
                    link.innerHTML = '<i class="fas fa-chevron-right"></i> ' + link.textContent + ' <i class="fas fa-arrow-left current-page-indicator"></i>';
                }
            });
        });

        // Tooltip initialization
        document.querySelectorAll('[title]').forEach(element => {
            element.addEventListener('mouseenter', function(e) {
                const tooltip = document.createElement('div');
                tooltip.className = 'tooltip';
                tooltip.textContent = this.getAttribute('title');
                document.body.appendChild(tooltip);
                
                const rect = this.getBoundingClientRect();
                tooltip.style.top = (rect.top - tooltip.offsetHeight - 10) + 'px';
                tooltip.style.left = (rect.left + rect.width/2 - tooltip.offsetWidth/2) + 'px';
                
                this._tooltip = tooltip;
            });
            
            element.addEventListener('mouseleave', function() {
                if (this._tooltip) {
                    this._tooltip.remove();
                    delete this._tooltip;
                }
            });
        });
    </script>
</body>
</html>