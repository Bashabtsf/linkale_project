<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Determine user type for navigation
$user_type = isset($_SESSION['user_type']) ? $_SESSION['user_type'] : '';
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 
             (isset($_SESSION['business_name']) ? $_SESSION['business_name'] : 
             (isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : ''));

// Get current page for active navigation highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Linkale' : 'Linkale - Find the Best Deals in Abuja'; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Additional header-specific styles */
        .user-welcome {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #555;
            font-weight: 500;
        }
        
        .user-welcome i {
            color: #3498db;
        }
        
        .mobile-user-menu {
            display: none;
            background: white;
            padding: 15px;
            border-top: 1px solid #eee;
        }
        
        .mobile-user-menu.active {
            display: block;
        }
        
        .notification-badge {
            position: relative;
        }
        
        .notification-badge::after {
            content: '';
            position: absolute;
            top: -5px;
            right: -5px;
            width: 8px;
            height: 8px;
            background: #e74c3c;
            border-radius: 50%;
            display: none;
        }
        
        .notification-badge.has-notifications::after {
            display: block;
        }
        
        @media (max-width: 768px) {
            .user-welcome {
                display: none;
            }
            
            .mobile-user-menu {
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">
                <i class="fas fa-link" style="margin-right: 8px; color: #3498db;"></i>
                Linkale
            </a>
            
            <div class="nav-links" id="mainNav">
                <a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="deals.php" class="<?php echo $current_page == 'deals.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tag"></i> All Deals
                </a>
                <a href="categories.php" class="<?php echo $current_page == 'categories.php' ? 'active' : ''; ?>">
                    <i class="fas fa-list"></i> Categories
                </a>
                
                <?php if ($user_type): ?>
                    <?php if ($user_type === 'user'): ?>
                        <a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                            <i class="fas fa-user"></i> Dashboard
                        </a>
                        <a href="following.php" class="notification-badge">
                            <i class="fas fa-heart"></i> Following
                        </a>
                    <?php elseif ($user_type === 'business'): ?>
                        <a href="business/dashboard.php" class="<?php echo strpos($current_page, 'business/') !== false ? 'active' : ''; ?>">
                            <i class="fas fa-store"></i> Business Panel
                        </a>
                        <a href="business/deals.php">
                            <i class="fas fa-tags"></i> My Deals
                        </a>
                    <?php elseif ($user_type === 'admin'): ?>
                        <a href="admin/dashboard.php" class="<?php echo strpos($current_page, 'admin/') !== false ? 'active' : ''; ?>">
                            <i class="fas fa-cog"></i> Admin Panel
                        </a>
                        <a href="admin/manage_users.php" class="notification-badge has-notifications">
                            <i class="fas fa-users"></i> Users
                        </a>
                    <?php endif; ?>
                    
                    <div class="user-welcome">
                        <i class="fas fa-user-circle"></i>
                        <span>Hi, <?php echo htmlspecialchars(substr($user_name, 0, 15)); ?></span>
                    </div>
                    
                    <a href="logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                <?php else: ?>
                    <a href="login.php" class="<?php echo $current_page == 'login.php' ? 'active' : ''; ?>">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="register.php" class="btn-register <?php echo $current_page == 'register.php' ? 'active' : ''; ?>">
                        Register
                    </a>
                    <a href="business/register.php" class="btn-secondary" style="padding: 8px 16px; font-size: 0.9rem;">
                        For Businesses
                    </a>
                <?php endif; ?>
            </div>
            
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <!-- Mobile user menu (only shows when logged in on mobile) -->
        <?php if ($user_type): ?>
        <div class="mobile-user-menu" id="mobileUserMenu">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                <i class="fas fa-user-circle" style="font-size: 2rem; color: #3498db;"></i>
                <div>
                    <div style="font-weight: 600;"><?php echo htmlspecialchars($user_name); ?></div>
                    <div style="font-size: 0.9rem; color: #666;">
                        <?php echo ucfirst($user_type); ?> Account
                    </div>
                </div>
            </div>
            
            <?php if ($user_type === 'user'): ?>
                <a href="dashboard.php" style="display: block; padding: 10px 0; text-decoration: none; color: #555;">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="profile.php" style="display: block; padding: 10px 0; text-decoration: none; color: #555;">
                    <i class="fas fa-user-edit"></i> Edit Profile
                </a>
                <a href="following.php" style="display: block; padding: 10px 0; text-decoration: none; color: #555;">
                    <i class="fas fa-heart"></i> Following
                </a>
            <?php elseif ($user_type === 'business'): ?>
                <a href="business/dashboard.php" style="display: block; padding: 10px 0; text-decoration: none; color: #555;">
                    <i class="fas fa-tachometer-alt"></i> Business Dashboard
                </a>
                <a href="business/create_deal.php" style="display: block; padding: 10px 0; text-decoration: none; color: #555;">
                    <i class="fas fa-plus-circle"></i> Create New Deal
                </a>
                <a href="business/profile.php" style="display: block; padding: 10px 0; text-decoration: none; color: #555;">
                    <i class="fas fa-store-alt"></i> Business Profile
                </a>
            <?php elseif ($user_type === 'admin'): ?>
                <a href="admin/dashboard.php" style="display: block; padding: 10px 0; text-decoration: none; color: #555;">
                    <i class="fas fa-tachometer-alt"></i> Admin Dashboard
                </a>
                <a href="admin/manage_users.php" style="display: block; padding: 10px 0; text-decoration: none; color: #555;">
                    <i class="fas fa-users"></i> Manage Users
                </a>
                <a href="admin/manage_businesses.php" style="display: block; padding: 10px 0; text-decoration: none; color: #555;">
                    <i class="fas fa-store"></i> Manage Businesses
                </a>
                <a href="admin/manage_deals.php" style="display: block; padding: 10px 0; text-decoration: none; color: #555;">
                    <i class="fas fa-tags"></i> Manage Deals
                </a>
            <?php endif; ?>
            
            <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #eee;">
                <a href="logout.php" style="display: block; padding: 10px 0; text-decoration: none; color: #e74c3c;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        <?php endif; ?>
    </nav>

    <!-- Page Header (optional - can be overridden by pages) -->
    <?php if (isset($show_page_header) && $show_page_header): ?>
    <div class="page-header">
        <div class="container">
            <h1><?php echo $page_title ?? 'Linkale'; ?></h1>
            <?php if (isset($page_subtitle)): ?>
                <p><?php echo $page_subtitle; ?></p>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Flash Messages (for success/error notifications) -->
    <?php if (isset($_SESSION['flash_message'])): ?>
    <div class="flash-message <?php echo $_SESSION['flash_type'] ?? 'success'; ?>">
        <div class="container">
            <?php echo $_SESSION['flash_message']; ?>
            <button class="close-flash">&times;</button>
        </div>
    </div>
    <?php 
    unset($_SESSION['flash_message']);
    unset($_SESSION['flash_type']);
    endif; ?>