<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/admin.php';

if (!Auth::isLoggedIn() || Auth::getUserType() !== 'admin') {
    header('Location: ../login.php');
    exit();
}

$adminManager = new AdminManager();
$stats = $adminManager->getPlatformStats();
$pending_businesses = $adminManager->getPendingBusinesses();
$pending_deals = $adminManager->getPendingDeals();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Linkale</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="dashboard-header">
        <div class="container">
            <h1>Admin Dashboard</h1>
            <p>Platform Management</p>
        </div>
    </div>
    
    <div class="container" style="padding: 40px 20px;">
        <!-- Stats -->
        <div class="dashboard-stats">
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3><?php echo $stats['total_users']; ?></h3>
                <p>Total Users</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-store"></i>
                <h3><?php echo $stats['total_businesses']; ?></h3>
                <p>Businesses</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-tag"></i>
                <h3><?php echo $stats['total_deals']; ?></h3>
                <p>Active Deals</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-fire"></i>
                <h3><?php echo $stats['total_clicks']; ?></h3>
                <p>Total Clicks</p>
            </div>
        </div>
        
        <!-- Pending Approvals -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 40px;">
            <!-- Pending Businesses -->
            <section style="background: white; padding: 25px; border-radius: 10px;">
                <h2><i class="fas fa-clock"></i> Pending Businesses (<?php echo count($pending_businesses); ?>)</h2>
                
                <?php if (empty($pending_businesses)): ?>
                    <p style="text-align: center; padding: 20px; color: #666;">No pending businesses</p>
                <?php else: ?>
                    <?php foreach ($pending_businesses as $business): ?>
                    <div style="padding: 15px; border-bottom: 1px solid #eee; margin-bottom: 15px;">
                        <h4><?php echo htmlspecialchars($business['business_name']); ?></h4>
                        <p><small><?php echo htmlspecialchars($business['email']); ?></small></p>
                        <p><?php echo substr($business['description'], 0, 100) . '...'; ?></p>
                        <div style="display: flex; gap: 10px; margin-top: 10px;">
                            <a href="approve_business.php?id=<?php echo $business['id']; ?>" 
                               class="btn-primary" style="padding: 5px 15px; font-size: 0.9rem;">
                                Approve
                            </a>
                            <a href="reject_business.php?id=<?php echo $business['id']; ?>" 
                               class="btn-deal" style="padding: 5px 15px; font-size: 0.9rem;"
                               onclick="return confirm('Reject this business?')">
                                Reject
                            </a>
                            <a href="view_business.php?id=<?php echo $business['id']; ?>" 
                               class="btn-deal" style="padding: 5px 15px; font-size: 0.9rem; background: #6c757d;">
                                View
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
            
            <!-- Pending Deals -->
            <section style="background: white; padding: 25px; border-radius: 10px;">
                <h2><i class="fas fa-clock"></i> Pending Deals (<?php echo count($pending_deals); ?>)</h2>
                
                <?php if (empty($pending_deals)): ?>
                    <p style="text-align: center; padding: 20px; color: #666;">No pending deals</p>
                <?php else: ?>
                    <?php foreach ($pending_deals as $deal): ?>
                    <div style="padding: 15px; border-bottom: 1px solid #eee; margin-bottom: 15px;">
                        <h4><?php echo htmlspecialchars($deal['title']); ?></h4>
                        <p><small>By: <?php echo htmlspecialchars($deal['business_name']); ?></small></p>
                        <p><?php echo substr($deal['description'], 0, 100) . '...'; ?></p>
                        <div style="display: flex; gap: 10px; margin-top: 10px;">
                            <a href="approve_deal.php?id=<?php echo $deal['id']; ?>" 
                               class="btn-primary" style="padding: 5px 15px; font-size: 0.9rem;">
                                Approve
                            </a>
                            <a href="reject_deal.php?id=<?php echo $deal['id']; ?>" 
                               class="btn-deal" style="padding: 5px 15px; font-size: 0.9rem;"
                               onclick="return confirm('Reject this deal?')">
                                Reject
                            </a>
                            <a href="../deal.php?id=<?php echo $deal['id']; ?>" 
                               class="btn-deal" style="padding: 5px 15px; font-size: 0.9rem; background: #6c757d;"
                               target="_blank">
                                Preview
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        </div>
        
        <!-- Quick Links -->
        <section style="margin-top: 40px; background: white; padding: 30px; border-radius: 10px;">
            <h2>Quick Management</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
                <a href="manage_users.php" class="stat-card" style="text-decoration: none; text-align: center;">
                    <i class="fas fa-users-cog"></i>
                    <h3>Manage Users</h3>
                    <p>View and manage user accounts</p>
                </a>
                
                <a href="manage_businesses.php" class="stat-card" style="text-decoration: none; text-align: center;">
                    <i class="fas fa-store-alt"></i>
                    <h3>Manage Businesses</h3>
                    <p>View and manage business accounts</p>
                </a>
                
                <a href="manage_deals.php" class="stat-card" style="text-decoration: none; text-align: center;">
                    <i class="fas fa-tags"></i>
                    <h3>Manage Deals</h3>
                    <p>View and manage all deals</p>
                </a>
                
                <a href="reports.php" class="stat-card" style="text-decoration: none; text-align: center;">
                    <i class="fas fa-chart-bar"></i>
                    <h3>Reports</h3>
                    <p>View platform analytics</p>
                </a>
            </div>
        </section>
    </div>
    <script src="../assets/js/script.js"></script>
</body>
</html>