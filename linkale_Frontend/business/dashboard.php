<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/deals.php';

if (!Auth::isLoggedIn() || Auth::getUserType() !== 'business') {
    header('Location: ../login.php');
    exit();
}

$dealManager = new DealManager();

// Get business info
$conn = getConnection();
$stmt = $conn->prepare("SELECT * FROM businesses WHERE id = ?");
$stmt->bind_param("i", $_SESSION['business_id']);
$stmt->execute();
$business = $stmt->get_result()->fetch_assoc();

// Get business deals
$deals = $dealManager->getBusinessDeals($_SESSION['business_id']);

// Get stats
$stmt = $conn->prepare("
    SELECT 
        COUNT(*) as total_deals,
        SUM(clicks) as total_clicks,
        SUM(CASE WHEN status = 'active' AND expiry_date >= CURDATE() THEN 1 ELSE 0 END) as active_deals
    FROM deals 
    WHERE business_id = ?
");
$stmt->bind_param("i", $_SESSION['business_id']);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Dashboard - Linkale</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="dashboard-header">
        <div class="container">
            <h1><?php echo htmlspecialchars($business['business_name']); ?></h1>
            <p>Business Management Dashboard</p>
        </div>
    </div>
    
    <div class="container" style="padding: 40px 20px;">
        <!-- Stats -->
        <div class="dashboard-stats">
            <div class="stat-card">
                <i class="fas fa-tag"></i>
                <h3><?php echo $stats['total_deals'] ?? 0; ?></h3>
                <p>Total Deals</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-fire"></i>
                <h3><?php echo $stats['total_clicks'] ?? 0; ?></h3>
                <p>Total Clicks</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-bolt"></i>
                <h3><?php echo $stats['active_deals'] ?? 0; ?></h3>
                <p>Active Deals</p>
            </div>
        </div>
        
        <!-- Create New Deal -->
        <section style="margin-top: 40px; background: white; padding: 30px; border-radius: 10px;">
            <h2>Create New Deal</h2>
            <form method="POST" action="create_deal.php">
                <div class="form-group">
                    <label for="title">Deal Title *</label>
                    <input type="text" id="title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" rows="4" required></textarea>
                </div>
                
                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="category_id">Category</label>
                        <select id="category_id" name="category_id">
                            <option value="">Select Category</option>
                            <?php
                            $categories = $dealManager->getCategories();
                            foreach ($categories as $category):
                            ?>
                            <option value="<?php echo $category['id']; ?>"><?php echo $category['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="discount_type">Discount Type *</label>
                        <select id="discount_type" name="discount_type" required>
                            <option value="percentage">Percentage Off</option>
                            <option value="fixed">Fixed Amount Off</option>
                            <option value="special">Special Offer</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="original_price">Original Price (₦)</label>
                        <input type="number" id="original_price" name="original_price" step="0.01" min="0">
                    </div>
                    
                    <div class="form-group">
                        <label for="discount_value">Discount Value *</label>
                        <input type="text" id="discount_value" name="discount_value" required>
                        <small>e.g., "20" for 20% or "1000" for ₦1000 off</small>
                    </div>
                </div>
                
                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="expiry_date">Expiry Date *</label>
                        <input type="date" id="expiry_date" name="expiry_date" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="image_url">Image URL</label>
                        <input type="text" id="image_url" name="image_url" placeholder="https://example.com/image.jpg">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="affiliate_url">Affiliate/Redirect URL *</label>
                    <input type="url" id="affiliate_url" name="affiliate_url" required placeholder="https://yourwebsite.com/deal">
                </div>
                
                <button type="submit" class="btn-primary">Create Deal</button>
            </form>
        </section>
        
        <!-- Existing Deals -->
        <section style="margin-top: 60px;">
            <h2>Your Deals</h2>
            
            <?php if (empty($deals)): ?>
                <div style="text-align: center; padding: 40px; background: white; border-radius: 10px;">
                    <i class="fas fa-tag" style="font-size: 3rem; color: #ddd; margin-bottom: 20px;"></i>
                    <h3>No deals created yet</h3>
                    <p>Create your first deal above!</p>
                </div>
            <?php else: ?>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; background: white;">
                        <thead>
                            <tr style="background: #f8f9fa;">
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #eee;">Deal</th>
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #eee;">Discount</th>
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #eee;">Status</th>
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #eee;">Clicks</th>
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #eee;">Expires</th>
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #eee;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($deals as $deal): ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 15px;">
                                    <strong><?php echo htmlspecialchars($deal['title']); ?></strong><br>
                                    <small><?php echo $deal['category_name'] ?: 'Uncategorized'; ?></small>
                                </td>
                                <td style="padding: 15px;">
                                    <?php if ($deal['discount_type'] === 'percentage'): ?>
                                        <?php echo $deal['discount_value']; ?>% OFF
                                    <?php else: ?>
                                        ₦<?php echo $deal['discount_value']; ?> OFF
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 15px;">
                                    <span style="
                                        padding: 5px 10px;
                                        border-radius: 20px;
                                        font-size: 0.85rem;
                                        background: <?php 
                                            echo $deal['status'] === 'active' ? '#d4edda' : 
                                                  ($deal['status'] === 'expired' ? '#f8d7da' : '#fff3cd');
                                        ?>;
                                        color: <?php 
                                            echo $deal['status'] === 'active' ? '#155724' : 
                                                  ($deal['status'] === 'expired' ? '#721c24' : '#856404');
                                        ?>;
                                    ">
                                        <?php echo ucfirst($deal['status']); ?>
                                    </span>
                                </td>
                                <td style="padding: 15px;"><?php echo $deal['clicks']; ?></td>
                                <td style="padding: 15px;"><?php echo date('M d, Y', strtotime($deal['expiry_date'])); ?></td>
                                <td style="padding: 15px;">
                                    <a href="edit_deal.php?id=<?php echo $deal['id']; ?>" 
                                       class="btn-deal" style="padding: 5px 10px; font-size: 0.85rem;">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <?php if ($deal['status'] === 'active'): ?>
                                        <a href="deactivate_deal.php?id=<?php echo $deal['id']; ?>" 
                                           class="btn-deal" 
                                           style="padding: 5px 10px; font-size: 0.85rem; background: #6c757d;"
                                           onclick="return confirm('Deactivate this deal?')">
                                            <i class="fas fa-times"></i> Deactivate
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </div>
    
    <?php include '../includes/footer.php'; ?>
    <script src="../assets/js/script.js"></script>
</body>
</html>