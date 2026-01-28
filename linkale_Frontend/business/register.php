<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

$auth = new Auth();
$error = '';
$success = '';

// Get categories for dropdown
$conn = getConnection();
$categories_result = $conn->query("SELECT name FROM categories ORDER BY name");
$categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $categories[] = $row['name'];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $business_name = trim($_POST['business_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $location = trim($_POST['location'] ?? 'Abuja');
    $website = trim($_POST['website'] ?? '');
    $contact_phone = trim($_POST['contact_phone'] ?? '');
    $accept_terms = isset($_POST['accept_terms']);
    
    // Validation
    $errors = [];
    
    if (empty($business_name)) {
        $errors[] = 'Business name is required';
    } elseif (strlen($business_name) < 2) {
        $errors[] = 'Business name must be at least 2 characters';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    } elseif ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match';
    }
    
    if (empty($description)) {
        $errors[] = 'Business description is required';
    } elseif (strlen($description) < 20) {
        $errors[] = 'Description must be at least 20 characters';
    }
    
    if (empty($category)) {
        $errors[] = 'Category is required';
    }
    
    if (empty($contact_phone)) {
        $errors[] = 'Contact phone is required';
    }
    
    if (!$accept_terms) {
        $errors[] = 'You must accept the terms and conditions';
    }
    
    // Website validation (optional)
    if (!empty($website) && !filter_var($website, FILTER_VALIDATE_URL)) {
        $errors[] = 'Invalid website URL';
    }
    
    if (empty($errors)) {
        $result = $auth->registerBusiness(
            $business_name,
            $email,
            $password,
            $description,
            $category,
            $location,
            $website,
            $contact_phone
        );
        
        if ($result['success']) {
            $success = $result['message'];
            
            // Clear form data
            $_POST = [];
        } else {
            $error = $result['message'];
        }
    } else {
        $error = implode('<br>', $errors);
    }
}

// Set page title
$page_title = "Register Your Business - Linkale";
$show_page_header = true;
$page_subtitle = "Join thousands of businesses reaching customers in Abuja";

// Add specific CSS for business registration
$page_styles = '
    <style>
        .registration-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .registration-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .registration-header h1 {
            color: #2c3e50;
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .registration-header p {
            color: #666;
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto;
        }
        
        .registration-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 40px;
        }
        
        .registration-tabs {
            display: flex;
            background: #f8f9fa;
            border-bottom: 1px solid #eee;
        }
        
        .registration-tab {
            flex: 1;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            border-right: 1px solid #eee;
            transition: all 0.3s;
            font-weight: 600;
            color: #666;
        }
        
        .registration-tab:last-child {
            border-right: none;
        }
        
        .registration-tab:hover {
            background: #e9ecef;
        }
        
        .registration-tab.active {
            background: #3498db;
            color: white;
        }
        
        .registration-content {
            padding: 40px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.95rem;
        }
        
        .form-label .required {
            color: #e74c3c;
        }
        
        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            background: white;
        }
        
        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .form-input.error,
        .form-select.error,
        .form-textarea.error {
            border-color: #e74c3c;
        }
        
        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .form-help {
            display: block;
            margin-top: 6px;
            font-size: 0.85rem;
            color: #666;
        }
        
        .password-strength {
            margin-top: 10px;
        }
        
        .strength-meter {
            height: 4px;
            background: #eee;
            border-radius: 2px;
            margin-top: 5px;
            overflow: hidden;
        }
        
        .strength-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s;
        }
        
        .strength-weak .strength-fill {
            background: #e74c3c;
            width: 33%;
        }
        
        .strength-medium .strength-fill {
            background: #f39c12;
            width: 66%;
        }
        
        .strength-strong .strength-fill {
            background: #2ecc71;
            width: 100%;
        }
        
        .strength-text {
            font-size: 0.85rem;
            margin-top: 5px;
        }
        
        .terms-container {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 30px 0;
            max-height: 200px;
            overflow-y: auto;
        }
        
        .terms-content {
            font-size: 0.9rem;
            line-height: 1.6;
            color: #666;
        }
        
        .terms-checkbox {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 30px;
        }
        
        .terms-checkbox input {
            margin-top: 3px;
        }
        
        .terms-checkbox label {
            color: #666;
            line-height: 1.5;
        }
        
        .terms-checkbox a {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
        }
        
        .terms-checkbox a:hover {
            text-decoration: underline;
        }
        
        .submit-section {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #eee;
        }
        
        .btn-register {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(52, 152, 219, 0.3);
        }
        
        .btn-register:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none !important;
        }
        
        .login-redirect {
            text-align: center;
            margin-top: 25px;
            color: #666;
        }
        
        .login-redirect a {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-redirect a:hover {
            text-decoration: underline;
        }
        
        .benefits-section {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 60px 40px;
            border-radius: 15px;
            margin-top: 40px;
        }
        
        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        .benefit-card {
            text-align: center;
            padding: 30px 20px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            backdrop-filter: blur(10px);
            transition: all 0.3s;
        }
        
        .benefit-card:hover {
            transform: translateY(-5px);
            background: rgba(255,255,255,0.15);
        }
        
        .benefit-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            color: #3498db;
        }
        
        .benefit-card h3 {
            margin-bottom: 10px;
            font-size: 1.3rem;
        }
        
        .benefit-card p {
            color: rgba(255,255,255,0.9);
            font-size: 0.95rem;
            line-height: 1.6;
        }
        
        .feature-highlights {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #666;
            font-size: 0.95rem;
        }
        
        .feature-item i {
            color: #2ecc71;
            font-size: 1.2rem;
        }
        
        .progress-steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 40px 0 60px;
        }
        
        .progress-steps::before {
            content: "";
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 3px;
            background: #e0e0e0;
            z-index: 1;
        }
        
        .progress-step {
            position: relative;
            z-index: 2;
            text-align: center;
            flex: 1;
        }
        
        .step-circle {
            width: 40px;
            height: 40px;
            background: white;
            border: 3px solid #e0e0e0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: 600;
            color: #666;
            transition: all 0.3s;
        }
        
        .progress-step.active .step-circle {
            background: #3498db;
            border-color: #3498db;
            color: white;
        }
        
        .step-label {
            font-size: 0.9rem;
            color: #666;
            font-weight: 500;
        }
        
        .progress-step.active .step-label {
            color: #3498db;
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .registration-content {
                padding: 25px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .benefits-grid {
                grid-template-columns: 1fr;
            }
            
            .registration-tabs {
                flex-direction: column;
            }
            
            .registration-tab {
                border-right: none;
                border-bottom: 1px solid #eee;
            }
            
            .progress-steps {
                flex-direction: column;
                gap: 30px;
            }
            
            .progress-steps::before {
                display: none;
            }
        }
    </style>
';
?>

<div class="registration-container">
    <!-- Header -->
    <div class="registration-header">
        <h1>Register Your Business</h1>
        <p>Join Linkale and start reaching thousands of deal-seeking customers in Abuja today!</p>
    </div>

    <!-- Progress Steps -->
    <div class="progress-steps">
        <div class="progress-step active">
            <div class="step-circle">1</div>
            <div class="step-label">Business Info</div>
        </div>
        <div class="progress-step">
            <div class="step-circle">2</div>
            <div class="step-label">Account Setup</div>
        </div>
        <div class="progress-step">
            <div class="step-circle">3</div>
            <div class="step-label">Verification</div>
        </div>
        <div class="progress-step">
            <div class="step-circle">4</div>
            <div class="step-label">Get Started</div>
        </div>
    </div>

    <!-- Error/Success Messages -->
    <?php if ($error): ?>
    <div class="error-message" style="margin-bottom: 30px;">
        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
    </div>
    <?php endif; ?>

    <?php if ($success): ?>
    <div class="success-message" style="margin-bottom: 30px;">
        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
        <p style="margin-top: 10px; font-size: 0.95rem;">
            Your registration has been submitted for review. You will receive an email once your account is approved.
            This usually takes 1-2 business days.
        </p>
        <div style="margin-top: 20px;">
            <a href="../index.php" class="btn-primary">Return to Homepage</a>
            <a href="login.php" class="btn-secondary" style="margin-left: 10px;">Go to Login</a>
        </div>
    </div>
    <?php endif; ?>

    <?php if (!$success): ?>
    <!-- Registration Form -->
    <div class="registration-card">
        <!-- Tabs (optional - for future expansion) -->
        <div class="registration-tabs">
            <div class="registration-tab active">Business Information</div>
            <div class="registration-tab">Contact Details</div>
            <div class="registration-tab">Account Setup</div>
        </div>

        <form method="POST" action="" id="businessRegistrationForm" class="registration-content">
            <!-- Business Information Section -->
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">
                        Business Name <span class="required">*</span>
                    </label>
                    <input type="text" 
                           name="business_name" 
                           class="form-input <?php echo isset($_POST['business_name']) && empty($_POST['business_name']) ? 'error' : ''; ?>"
                           value="<?php echo htmlspecialchars($_POST['business_name'] ?? ''); ?>"
                           required
                           placeholder="Enter your business name"
                           minlength="2"
                           maxlength="100">
                    <span class="form-help">Official name of your business</span>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Category <span class="required">*</span>
                    </label>
                    <select name="category" 
                            class="form-select <?php echo isset($_POST['category']) && empty($_POST['category']) ? 'error' : ''; ?>"
                            required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>" 
                                <?php echo ($_POST['category'] ?? '') === $cat ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="form-help">What type of business do you run?</span>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">
                    Business Description <span class="required">*</span>
                </label>
                <textarea name="description" 
                          class="form-textarea <?php echo isset($_POST['description']) && empty($_POST['description']) ? 'error' : ''; ?>"
                          required
                          placeholder="Tell us about your business, products, and services..."
                          minlength="20"
                          maxlength="1000"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                <span class="form-help">Minimum 20 characters. Include what makes your business unique.</span>
            </div>

            <!-- Contact Information Section -->
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">
                        Contact Phone <span class="required">*</span>
                    </label>
                    <input type="tel" 
                           name="contact_phone" 
                           class="form-input <?php echo isset($_POST['contact_phone']) && empty($_POST['contact_phone']) ? 'error' : ''; ?>"
                           value="<?php echo htmlspecialchars($_POST['contact_phone'] ?? ''); ?>"
                           required
                           placeholder="+234 800 000 0000">
                    <span class="form-help">We'll use this for important notifications</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Location</label>
                    <select name="location" class="form-select">
                        <option value="Abuja" <?php echo ($_POST['location'] ?? 'Abuja') === 'Abuja' ? 'selected' : ''; ?>>Abuja Central</option>
                        <option value="Garki" <?php echo ($_POST['location'] ?? '') === 'Garki' ? 'selected' : ''; ?>>Garki</option>
                        <option value="Wuse" <?php echo ($_POST['location'] ?? '') === 'Wuse' ? 'selected' : ''; ?>>Wuse</option>
                        <option value="Maitama" <?php echo ($_POST['location'] ?? '') === 'Maitama' ? 'selected' : ''; ?>>Maitama</option>
                        <option value="Asokoro" <?php echo ($_POST['location'] ?? '') === 'Asokoro' ? 'selected' : ''; ?>>Asokoro</option>
                        <option value="Gwarimpa" <?php echo ($_POST['location'] ?? '') === 'Gwarimpa' ? 'selected' : ''; ?>>Gwarimpa</option>
                        <option value="Kubwa" <?php echo ($_POST['location'] ?? '') === 'Kubwa' ? 'selected' : ''; ?>>Kubwa</option>
                        <option value="Nyanya" <?php echo ($_POST['location'] ?? '') === 'Nyanya' ? 'selected' : ''; ?>>Nyanya</option>
                        <option value="Other" <?php echo ($_POST['location'] ?? '') === 'Other' ? 'selected' : ''; ?>>Other Abuja Area</option>
                    </select>
                    <span class="form-help">Where is your business located?</span>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Website (Optional)</label>
                    <input type="url" 
                           name="website" 
                           class="form-input"
                           value="<?php echo htmlspecialchars($_POST['website'] ?? ''); ?>"
                           placeholder="https://yourbusiness.com">
                    <span class="form-help">Your business website or social media page</span>
                </div>
            </div>

            <!-- Account Information Section -->
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">
                        Email Address <span class="required">*</span>
                    </label>
                    <input type="email" 
                           name="email" 
                           class="form-input <?php echo isset($_POST['email']) && empty($_POST['email']) ? 'error' : ''; ?>"
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                           required
                           placeholder="your@business.com">
                    <span class="form-help">This will be your login username</span>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Password <span class="required">*</span>
                    </label>
                    <input type="password" 
                           name="password" 
                           id="password"
                           class="form-input <?php echo isset($_POST['password']) && empty($_POST['password']) ? 'error' : ''; ?>"
                           required
                           minlength="6"
                           placeholder="Create a strong password">
                    <div class="password-strength">
                        <div class="strength-meter">
                            <div class="strength-fill"></div>
                        </div>
                        <div class="strength-text"></div>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">
                        Confirm Password <span class="required">*</span>
                    </label>
                    <input type="password" 
                           name="confirm_password" 
                           id="confirm_password"
                           class="form-input <?php echo isset($_POST['confirm_password']) && empty($_POST['confirm_password']) ? 'error' : ''; ?>"
                           required
                           placeholder="Confirm your password">
                    <span class="form-help" id="passwordMatch"></span>
                </div>
            </div>

            <!-- Feature Highlights -->
            <div class="feature-highlights">
                <div class="feature-item">
                    <i class="fas fa-check-circle"></i>
                    <span>Free to register and list deals</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-check-circle"></i>
                    <span>Reach thousands of customers</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-check-circle"></i>
                    <span>Easy deal management dashboard</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-check-circle"></i>
                    <span>24/7 customer support</span>
                </div>
            </div>

            <!-- Terms and Conditions -->
            <div class="terms-container">
                <div class="terms-content">
                    <h4 style="margin-bottom: 15px; color: #2c3e50;">Terms & Conditions</h4>
                    <p>By registering your business on Linkale, you agree to:</p>
                    <ul style="margin-left: 20px; margin-top: 10px;">
                        <li>Provide accurate and truthful business information</li>
                        <li>Maintain active and valid discount offers</li>
                        <li>Respond to customer inquiries promptly</li>
                        <li>Honor all published deals and promotions</li>
                        <li>Update or remove expired deals regularly</li>
                        <li>Comply with all applicable laws and regulations</li>
                        <li>Not engage in fraudulent or misleading practices</li>
                    </ul>
                    <p style="margin-top: 15px;">
                        Linkale reserves the right to suspend or terminate accounts that violate these terms.
                        All deals are subject to approval by our moderation team.
                    </p>
                </div>
            </div>

            <div class="terms-checkbox">
                <input type="checkbox" 
                       name="accept_terms" 
                       id="accept_terms"
                       required
                       <?php echo isset($_POST['accept_terms']) ? 'checked' : ''; ?>>
                <label for="accept_terms">
                    I have read and agree to the <a href="../terms.php" target="_blank">Terms & Conditions</a>
                    and <a href="../privacy.php" target="_blank">Privacy Policy</a> <span class="required">*</span>
                </label>
            </div>

            <!-- Submit Section -->
            <div class="submit-section">
                <button type="submit" class="btn-register" id="submitButton">
                    <i class="fas fa-store"></i> Register My Business
                </button>
                <p class="login-redirect">
                    Already have a business account? <a href="login.php">Login here</a>
                </p>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- Benefits Section -->
    <div class="benefits-section">
        <h2 style="text-align: center; margin-bottom: 20px; color: white;">Why Choose Linkale?</h2>
        <p style="text-align: center; color: rgba(255,255,255,0.9); max-width: 800px; margin: 0 auto;">
            Join the leading platform for businesses in Abuja to promote deals and grow their customer base.
        </p>

        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Reach More Customers</h3>
                <p>Access thousands of active deal-seekers in Abuja looking for great offers.</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Boost Sales</h3>
                <p>Increase foot traffic and online sales with attractive discount offers.</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-tachometer-alt"></i>
                </div>
                <h3>Easy Management</h3>
                <p>Simple dashboard to create, edit, and track your deals in real-time.</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Trust & Security</h3>
                <p>Verified business profiles build trust with potential customers.</p>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div style="margin-top: 60px; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; margin-bottom: 40px; color: #2c3e50;">Frequently Asked Questions</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <div>
                <h4 style="color: #3498db; margin-bottom: 10px;"><i class="fas fa-question-circle"></i> Is it free to register?</h4>
                <p style="color: #666; line-height: 1.6;">Yes! Registering your business and listing deals on Linkale is completely free.</p>
            </div>
            
            <div>
                <h4 style="color: #3498db; margin-bottom: 10px;"><i class="fas fa-question-circle"></i> How long does approval take?</h4>
                <p style="color: #666; line-height: 1.6;">Business registrations are typically approved within 1-2 business days.</p>
            </div>
            
            <div>
                <h4 style="color: #3498db; margin-bottom: 10px;"><i class="fas fa-question-circle"></i> Can I edit my deals?</h4>
                <p style="color: #666; line-height: 1.6;">Yes, you can edit, update, or remove your deals anytime from your dashboard.</p>
            </div>
            
            <div>
                <h4 style="color: #3498db; margin-bottom: 10px;"><i class="fas fa-question-circle"></i> Who sees my deals?</h4>
                <p style="color: #666; line-height: 1.6;">Your deals are visible to all Linkale users and appear in search results.</p>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 40px;">
            <a href="../contact.php" class="btn-secondary">
                <i class="fas fa-question-circle"></i> Need Help? Contact Support
            </a>
        </div>
    </div>
</div>


<?php echo $page_styles; ?>

<script>
    // Password strength checker
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    const passwordMatchSpan = document.getElementById('passwordMatch');
    const strengthMeter = document.querySelector('.password-strength');
    const strengthFill = document.querySelector('.strength-fill');
    const strengthText = document.querySelector('.strength-text');
    const submitButton = document.getElementById('submitButton');
    const registrationForm = document.getElementById('businessRegistrationForm');

    function checkPasswordStrength(password) {
        let strength = 0;
        
        // Length check
        if (password.length >= 8) strength++;
        if (password.length >= 12) strength++;
        
        // Character variety checks
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^a-zA-Z0-9]/.test(password)) strength++;
        
        return Math.min(strength, 5); // Cap at 5
    }

    function updatePasswordStrength() {
        const password = passwordInput.value;
        const strength = checkPasswordStrength(password);
        
        // Update visual indicator
        strengthMeter.className = 'password-strength';
        let strengthClass = '';
        let text = '';
        let percentage = 0;
        
        if (password.length === 0) {
            text = 'Enter a password';
            percentage = 0;
        } else if (strength <= 2) {
            strengthClass = 'strength-weak';
            text = 'Weak password';
            percentage = 33;
        } else if (strength <= 4) {
            strengthClass = 'strength-medium';
            text = 'Medium strength';
            percentage = 66;
        } else {
            strengthClass = 'strength-strong';
            text = 'Strong password';
            percentage = 100;
        }
        
        strengthMeter.classList.add(strengthClass);
        strengthFill.style.width = percentage + '%';
        strengthText.textContent = text;
        strengthText.style.color = getStrengthColor(strength);
    }

    function getStrengthColor(strength) {
        if (strength <= 2) return '#e74c3c';
        if (strength <= 4) return '#f39c12';
        return '#2ecc71';
    }

    function checkPasswordMatch() {
        const password = passwordInput.value;
        const confirmPassword = confirmPasswordInput.value;
        
        if (confirmPassword.length === 0) {
            passwordMatchSpan.textContent = '';
            passwordMatchSpan.style.color = '';
            confirmPasswordInput.classList.remove('error');
            return;
        }
        
        if (password === confirmPassword) {
            passwordMatchSpan.textContent = '✓ Passwords match';
            passwordMatchSpan.style.color = '#2ecc71';
            confirmPasswordInput.classList.remove('error');
        } else {
            passwordMatchSpan.textContent = '✗ Passwords do not match';
            passwordMatchSpan.style.color = '#e74c3c';
            confirmPasswordInput.classList.add('error');
        }
    }

    // Event listeners
    passwordInput.addEventListener('input', updatePasswordStrength);
    passwordInput.addEventListener('input', checkPasswordMatch);
    confirmPasswordInput.addEventListener('input', checkPasswordMatch);

    // Form validation
    registrationForm.addEventListener('submit', function(e) {
        let isValid = true;
        const requiredFields = this.querySelectorAll('[required]');
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('error');
                
                // Scroll to first error
                if (isValid === false) {
                    field.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            } else {
                field.classList.remove('error');
            }
        });
        
        // Check password match
        if (passwordInput.value !== confirmPasswordInput.value) {
            isValid = false;
            confirmPasswordInput.classList.add('error');
            passwordMatchSpan.textContent = 'Passwords must match';
            passwordMatchSpan.style.color = '#e74c3c';
            confirmPasswordInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        
        // Check terms acceptance
        const termsCheckbox = document.getElementById('accept_terms');
        if (!termsCheckbox.checked) {
            isValid = false;
            termsCheckbox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        
        if (!isValid) {
            e.preventDefault();
            showMessage('Please fill in all required fields correctly.', 'error');
        } else {
            // Disable submit button to prevent double submission
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        }
    });

    // Show message function
    function showMessage(message, type) {
        // Remove existing messages
        const existingMessages = document.querySelectorAll('.form-message');
        existingMessages.forEach(msg => msg.remove());
        
        const messageDiv = document.createElement('div');
        messageDiv.className = `form-message ${type}`;
        messageDiv.style.cssText = `
            padding: 15px;
            margin: 20px 0;
            border-radius: 8px;
            background: ${type === 'error' ? '#f8d7da' : '#d4edda'};
            color: ${type === 'error' ? '#721c24' : '#155724'};
            border: 1px solid ${type === 'error' ? '#f5c6cb' : '#c3e6cb'};
            animation: slideDown 0.3s ease;
        `;
        messageDiv.innerHTML = `
            <i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'}"></i>
            ${message}
        `;
        
        registrationForm.prepend(messageDiv);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            messageDiv.style.animation = 'slideUp 0.3s ease';
            setTimeout(() => messageDiv.remove(), 300);
        }, 5000);
    }

    // Add CSS animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideDown {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        @keyframes slideUp {
            from { transform: translateY(0); opacity: 1; }
            to { transform: translateY(-20px); opacity: 0; }
        }
    `;
    document.head.appendChild(style);

    // Tab switching functionality
    const tabs = document.querySelectorAll('.registration-tab');
    tabs.forEach((tab, index) => {
        tab.addEventListener('click', function() {
            // Remove active class from all tabs
            tabs.forEach(t => t.classList.remove('active'));
            // Add active class to clicked tab
            this.classList.add('active');
            // Update progress steps
            updateProgressSteps(index + 1);
        });
    });

    function updateProgressSteps(activeStep) {
        const steps = document.querySelectorAll('.progress-step');
        steps.forEach((step, index) => {
            if (index < activeStep) {
                step.classList.add('active');
            } else {
                step.classList.remove('active');
            }
        });
    }

    // Initialize
    updatePasswordStrength();
    checkPasswordMatch();

    // Business name availability check (simulated)
    const businessNameInput = document.querySelector('input[name="business_name"]');
    let businessNameTimeout;
    
    businessNameInput.addEventListener('input', function() {
        clearTimeout(businessNameTimeout);
        const businessName = this.value.trim();
        
        if (businessName.length >= 2) {
            businessNameTimeout = setTimeout(() => {
                // Simulate API call to check business name availability
                console.log('Checking availability for:', businessName);
                // In a real implementation, this would be an AJAX call
            }, 500);
        }
    });

    // Character counters
    const descriptionTextarea = document.querySelector('textarea[name="description"]');
    
    descriptionTextarea.addEventListener('input', function() {
        const length = this.value.length;
        const min = 20;
        const max = 1000;
        
        // Update help text
        const helpText = this.parentNode.querySelector('.form-help');
        if (helpText) {
            let message = `${length}/${max} characters`;
            if (length < min) {
                message += ` (minimum ${min})`;
                this.classList.add('error');
            } else {
                this.classList.remove('error');
            }
            helpText.textContent = message;
        }
    });

    // Initialize description counter
    if (descriptionTextarea.value) {
        descriptionTextarea.dispatchEvent(new Event('input'));
    }
</script>