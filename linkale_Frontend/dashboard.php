<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/deals.php';

if (!Auth::isLoggedIn() || Auth::getUserType() !== 'user') {
    header('Location: login.php');
    exit();
}

$dealManager = new DealManager();
$auth = new Auth();

// Get user's followed businesses and personalized deals
$personalized_deals = $dealManager->getPersonalizedDeals($_SESSION['user_id'], 15);

// Get user info
$conn = getConnection();
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Get followed businesses count
$stmt = $conn->prepare("
    SELECT COUNT(*) as count 
    FROM user_follows uf 
    JOIN businesses b ON uf.business_id = b.id 
    WHERE uf.user_id = ? AND b.is_approved = 1
");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$follow_count = $stmt->get_result()->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - Linkale</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header1.php'; ?>
    
    <div class="dashboard-header">
        <div class="container">
            <h1>Welcome, <?php echo htmlspecialchars($user['full_name']); ?>!</h1>
            <p>Your personalized deal discovery dashboard</p>
        </div>
    </div>
    
    <div class="container" style="padding: 40px 20px;">
        <!-- Stats -->
        <div class="dashboard-stats">
            <div class="stat-card">
                <i class="fas fa-heart"></i>
                <h3><?php echo $follow_count; ?></h3>
                <p>Businesses Followed</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-tag"></i>
                <h3><?php echo count($personalized_deals); ?></h3>
                <p>Personalized Deals</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-fire"></i>
                <h3>0</h3>
                <p>Deals Claimed</p>
            </div>
        </div>
        
        <!-- Personalized Deals -->
        <section style="margin-top: 40px;">
            <h2>Your Personalized Deals</h2>
            <p>Deals from businesses you follow appear first</p>
            
            <?php if (empty($personalized_deals)): ?>
                <div style="text-align: center; padding: 40px; background: white; border-radius: 10px;">
                    <i class="fas fa-tag" style="font-size: 3rem; color: #ddd; margin-bottom: 20px;"></i>
                    <h3>No personalized deals yet</h3>
                    <p>Follow some businesses to see their deals here!</p>
                    <a href="deals.php" class="btn-primary">Browse All Deals</a>
                </div>
            <?php else: ?>
                <div class="deals-grid">
                    <?php foreach ($personalized_deals as $deal): ?>
                    <div class="deal-card">
                        <?php if ($deal['from_followed']): ?>
                            <div style="position: absolute; top: 10px; left: 10px; background: #2ecc71; color: white; padding: 5px 10px; border-radius: 5px; font-size: 0.8rem;">
                                <i class="fas fa-heart"></i> Following
                            </div>
                        <?php endif; ?>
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
            <?php endif; ?>
        </section>
        
        <!-- Profile Management -->
        <section style="margin-top: 60px; background: white; padding: 30px; border-radius: 10px;">
            <h2>Profile Settings</h2>
            <form method="POST" action="update_profile.php">
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required readonly>
                    <small>Email cannot be changed</small>
                </div>
                
                <div class="form-group">
                    <label for="preferences">Deal Preferences (JSON)</label>
                    <textarea id="preferences" name="preferences" rows="4"><?php echo htmlspecialchars($user['preferences'] ?? '{}'); ?></textarea>
                </div>
                
                <button type="submit" class="btn-primary">Update Profile</button>
            </form>
            
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
                <h3>Change Password</h3>
                <form method="POST" action="change_password.php">
                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" required minlength="6">
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_new_password">Confirm New Password</label>
                        <input type="password" id="confirm_new_password" name="confirm_new_password" required>
                    </div>
                    
                    <button type="submit" class="btn-secondary">Change Password</button>
                </form>
            </div>
        </section>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>
</body>
</html>