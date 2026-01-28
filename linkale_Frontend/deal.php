<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/deals.php';

$dealManager = new DealManager();
$auth = new Auth();

$deal_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$deal = $dealManager->getDealById($deal_id);

if (!$deal) {
    header('Location: index.php');
    exit();
}

// Record click and redirect if requested
if (isset($_GET['redirect']) && $_GET['redirect'] === 'true') {
    $dealManager->recordClick($deal_id);
    header('Location: ' . $deal['affiliate_url']);
    exit();
}

// Handle follow/unfollow
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['follow_action'])) {
    if (Auth::isLoggedIn() && Auth::getUserType() === 'user') {
        $result = $auth->toggleFollow($_SESSION['user_id'], $deal['business_id']);
    }
    header('Location: deal.php?id=' . $deal_id);
    exit();
}

// Check if user is following the business
$is_following = false;
if (Auth::isLoggedIn() && Auth::getUserType() === 'user') {
    $is_following = $auth->isFollowing($_SESSION['user_id'], $deal['business_id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($deal['title']); ?> - Linkale</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header1.php'; ?>
    
    <div class="container" style="padding: 40px 20px;">
        <div class="deal-detail">
            <div class="deal-images">
                <img src="<?php echo $deal['image_url'] ?: 'assets/images/default-deal.jpg'; ?>" 
                     alt="<?php echo htmlspecialchars($deal['title']); ?>" 
                     class="main-image">
            </div>
            
            <div class="deal-info">
                <div class="deal-header">
                    <h1><?php echo htmlspecialchars($deal['title']); ?></h1>
                    <div class="business-info">
                        <img src="<?php echo $deal['logo'] ? 'uploads/' . $deal['logo'] : 'assets/images/default-logo.png'; ?>" 
                             alt="<?php echo htmlspecialchars($deal['business_name']); ?>" 
                             class="business-logo-large">
                        <div>
                            <h3><?php echo htmlspecialchars($deal['business_name']); ?></h3>
                            <?php if (Auth::isLoggedIn() && Auth::getUserType() === 'user'): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="follow_action" value="1">
                                    <button type="submit" class="follow-btn <?php echo $is_following ? 'following' : ''; ?>"
                                            data-business-id="<?php echo $deal['business_id']; ?>"
                                            data-following="<?php echo $is_following ? 'true' : 'false'; ?>">
                                        <i class="<?php echo $is_following ? 'fas' : 'far'; ?> fa-heart"></i>
                                        <?php echo $is_following ? 'Following' : 'Follow'; ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="deal-pricing">
                    <div class="discount-display">
                        <span class="discount-value">
                            <?php if ($deal['discount_type'] === 'percentage'): ?>
                                <?php echo $deal['discount_value']; ?>% OFF
                            <?php else: ?>
                                Save ₦<?php echo number_format($deal['discount_value'], 2); ?>
                            <?php endif; ?>
                        </span>
                        <?php if ($deal['original_price']): ?>
                            <span class="original-price">
                                ₦<?php echo number_format($deal['original_price'], 2); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="deal-description">
                    <h3>Description</h3>
                    <p><?php echo nl2br(htmlspecialchars($deal['description'])); ?></p>
                </div>
                
                <div class="deal-meta-details">
                    <div class="meta-item">
                        <i class="fas fa-tag"></i>
                        <span>Category: <?php echo $deal['category_name'] ?: 'Uncategorized'; ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="far fa-clock"></i>
                        <span>Expires: <?php echo date('F d, Y', strtotime($deal['expiry_date'])); ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-fire"></i>
                        <span>Clicks: <?php echo $deal['clicks']; ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Location: Abuja</span>
                    </div>
                </div>
                
                <div class="deal-actions">
                    <a href="deal.php?id=<?php echo $deal_id; ?>&redirect=true" 
                       class="btn-primary" 
                       target="_blank" 
                       style="padding: 15px 30px; font-size: 1.2rem;">
                        <i class="fas fa-external-link-alt"></i> Get This Deal
                    </a>
                    <p class="disclaimer">
                        <i class="fas fa-info-circle"></i> You will be redirected to the merchant's website
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Related deals from same business -->
        <?php
        $related_deals = $dealManager->getActiveDeals(4, null, $deal['business_id']);
        $related_deals = array_filter($related_deals, function($related) use ($deal_id) {
            return $related['id'] != $deal_id;
        });
        
        if (!empty($related_deals)):
        ?>
        <div class="related-deals" style="margin-top: 60px;">
            <h2>More deals from <?php echo htmlspecialchars($deal['business_name']); ?></h2>
            <div class="deals-grid">
                <?php foreach ($related_deals as $related): ?>
                <div class="deal-card">
                    <div class="deal-header">
                        <img src="<?php echo $related['image_url'] ?: 'assets/images/default-deal.jpg'; ?>" alt="<?php echo htmlspecialchars($related['title']); ?>">
                        <span class="discount-badge">
                            <?php echo $related['discount_type'] === 'percentage' ? $related['discount_value'] . '% OFF' : '₦' . $related['discount_value']; ?>
                        </span>
                    </div>
                    <div class="deal-body">
                        <h3><?php echo htmlspecialchars($related['title']); ?></h3>
                        <p class="business-name">
                            <img src="<?php echo $related['logo'] ? 'uploads/' . $related['logo'] : 'assets/images/default-logo.png'; ?>" alt="<?php echo htmlspecialchars($related['business_name']); ?>" class="business-logo">
                            <?php echo htmlspecialchars($related['business_name']); ?>
                        </p>
                        <p class="deal-description"><?php echo substr($related['description'], 0, 80) . '...'; ?></p>
                        <div class="deal-meta">
                            <span><i class="far fa-clock"></i> <?php echo date('M d', strtotime($related['expiry_date'])); ?></span>
                        </div>
                    </div>
                    <div class="deal-footer">
                        <a href="deal.php?id=<?php echo $related['id']; ?>" class="btn-deal">View Deal</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>
</body>
</html>