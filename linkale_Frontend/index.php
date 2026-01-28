<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/deals.php';

$dealManager = new DealManager();
$auth = new Auth();

// Update expired deals on homepage load
$dealManager->updateExpiredDeals();

// Get categories for filtering
$categories = $dealManager->getCategories();

// Get active deals
$category_filter = isset($_GET['category']) ? intval($_GET['category']) : null;
$deals = $dealManager->getActiveDeals(20, $category_filter);

// If user is logged in and is a regular user, get personalized deals
$personalized_deals = [];
if (Auth::isLoggedIn() && Auth::getUserType() === 'user') {
    $personalized_deals = $dealManager->getPersonalizedDeals($_SESSION['user_id'], 10);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Linkale - Find the Best Deals in Abuja</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">Linkale</a>
            
            <div class="nav-links">
                <a href="index.php" class="active"><i class="fas fa-home"></i> Home</a>
                <a href="deals.php"><i class="fas fa-tag"></i> All Deals</a>
                <a href="categories.php"><i class="fas fa-list"></i> Categories</a>
                
                <?php if (Auth::isLoggedIn()): ?>
                    <?php if (Auth::getUserType() === 'user'): ?>
                        <a href="dashboard.php"><i class="fas fa-user"></i> Dashboard</a>
                    <?php elseif (Auth::getUserType() === 'business'): ?>
                        <a href="business/dashboard.php"><i class="fas fa-store"></i> Business Panel</a>
                    <?php elseif (Auth::getUserType() === 'admin'): ?>
                        <a href="admin/dashboard.php"><i class="fas fa-cog"></i> Admin Panel</a>
                    <?php endif; ?>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <!-- CHANGED: Login now goes to choice page -->
                    <a href="login-choice.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="register.php" class="btn-register">Register</a>
                <?php endif; ?>
            </div>
            
            <button class="menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Rest of the index.php remains the same -->
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Find Amazing Deals in Abuja</h1>
            <p>Discover discount offers, promo deals, and coupon codes from your favorite businesses</p>
            
            <div class="hero-buttons">
                <?php if (!Auth::isLoggedIn()): ?>
                    <a href="register.php" class="btn-primary">Start Finding Deals</a>
                    <a href="business/register.php" class="btn-secondary">List Your Business</a>
                <?php else: ?>
                    <a href="deals.php" class="btn-primary">Browse All Deals</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Personalized Deals (for logged in users) -->
    <?php if (!empty($personalized_deals) && Auth::isLoggedIn() && Auth::getUserType() === 'user'): ?>
    <section class="personalized-deals">
        <div class="container">
            <h2><i class="fas fa-heart"></i> Deals From Businesses You Follow</h2>
            <div class="deals-grid">
                <?php foreach ($personalized_deals as $deal): ?>
                <div class="deal-card">
                    <div class="deal-header">
                        <img src="<?php echo $deal['image_url'] ?: 'assets/images/default-deal.jpg'; ?>" alt="<?php echo htmlspecialchars($deal['title']); ?>">
                        <span class="discount-badge">
                            <?php echo $deal['discount_type'] === 'percentage' ? $deal['discount_value'] . '% OFF' : '₦' . $deal['discount_value']; ?>
                        </span>
                    </div>
                    <div class="deal-body">
                        <h3><?php echo htmlspecialchars($deal['title']); ?></h3>
                        <p class="business-name">
                            <img src="<?php echo $deal['logo'] ? 'uploads/' . $deal['logo'] : 'assets/images/default-logo.png'; ?>" alt="<?php echo htmlspecialchars($deal['business_name']); ?>" class="business-logo">
                            <?php echo htmlspecialchars($deal['business_name']); ?>
                        </p>
                        <p class="deal-description"><?php echo substr($deal['description'], 0, 100) . '...'; ?></p>
                        <div class="deal-meta">
                            <span><i class="fas fa-tag"></i> <?php echo $deal['category_name'] ?: 'Uncategorized'; ?></span>
                            <span><i class="far fa-clock"></i> Expires: <?php echo date('M d, Y', strtotime($deal['expiry_date'])); ?></span>
                        </div>
                    </div>
                    <div class="deal-footer">
                        <a href="deal.php?id=<?php echo $deal['id']; ?>" class="btn-deal">View Deal</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Category Filter -->
    <section class="category-filter">
        <div class="container">
            <h2>Browse by Category</h2>
            <div class="categories">
                <?php foreach ($categories as $category): ?>
                <a href="index.php?category=<?php echo $category['id']; ?>" class="category-item">
                    <i class="<?php echo $category['icon_class']; ?>"></i>
                    <span><?php echo $category['name']; ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured Deals -->
    <section class="featured-deals">
        <div class="container">
            <h2>Featured Deals in Abuja</h2>
            <div class="deals-grid">
                <?php foreach ($deals as $deal): ?>
                <div class="deal-card">
                    <div class="deal-header">
                        <img src="<?php echo $deal['image_url'] ?: 'assets/images/default-deal.jpg'; ?>" alt="<?php echo htmlspecialchars($deal['title']); ?>">
                        <span class="discount-badge">
                            <?php echo $deal['discount_type'] === 'percentage' ? $deal['discount_value'] . '% OFF' : '₦' . $deal['discount_value']; ?>
                        </span>
                    </div>
                    <div class="deal-body">
                        <h3><?php echo htmlspecialchars($deal['title']); ?></h3>
                        <p class="business-name">
                            <img src="<?php echo $deal['logo'] ? 'uploads/' . $deal['logo'] : 'assets/images/default-logo.png'; ?>" alt="<?php echo htmlspecialchars($deal['business_name']); ?>" class="business-logo">
                            <?php echo htmlspecialchars($deal['business_name']); ?>
                        </p>
                        <p class="deal-description"><?php echo substr($deal['description'], 0, 100) . '...'; ?></p>
                        <div class="deal-meta">
                            <span><i class="fas fa-tag"></i> <?php echo $deal['category_name'] ?: 'Uncategorized'; ?></span>
                            <span><i class="far fa-clock"></i> Expires: <?php echo date('M d, Y', strtotime($deal['expiry_date'])); ?></span>
                        </div>
                    </div>
                    <div class="deal-footer">
                        <a href="deal.php?id=<?php echo $deal['id']; ?>" class="btn-deal">View Deal</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta">
        <div class="container">
            <h2>Ready to Grow Your Business?</h2>
            <p>Join Linkale and reach thousands of deal seekers in Abuja</p>
            <a href="business/register.php" class="btn-primary">List Your Business</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Linkale</h3>
                    <p>Your gateway to the best deals in Abuja. Connecting businesses with customers through amazing discounts.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <a href="index.php">Home</a>
                    <a href="deals.php">All Deals</a>
                    <a href="categories.php">Categories</a>
                    <a href="about.php">About Us</a>
                </div>
                <div class="footer-section">
                    <h3>For Businesses</h3>
                    <a href="business/register.php">Register Business</a>
                    <a href="business/login.php">Business Login</a>
                    <a href="business/terms.php">Terms & Conditions</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Linkale. All rights reserved. | FCT Abuja</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>