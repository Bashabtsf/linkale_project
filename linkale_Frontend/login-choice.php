<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

// Redirect if already logged in
if (Auth::isLoggedIn()) {
    if (Auth::getUserType() === 'user') {
        header('Location: dashboard.php');
    } elseif (Auth::getUserType() === 'business') {
        header('Location: business/dashboard.php');
    } elseif (Auth::getUserType() === 'admin') {
        header('Location: admin/dashboard.php');
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Choice - Linkale</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .login-choice-container {
            max-width: 800px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .login-choice-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .login-choice-header h2 {
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .login-choice-header p {
            color: #666;
            font-size: 1.1rem;
        }

        .login-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        @media (max-width: 768px) {
            .login-options {
                grid-template-columns: 1fr;
            }
        }

        .login-option {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .login-option:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            border-color: #3498db;
        }

        .login-option i {
            font-size: 4rem;
            margin-bottom: 25px;
            color: #3498db;
        }

        .login-option.business i {
            color: #2ecc71;
        }

        .login-option h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 1.8rem;
        }

        .login-option p {
            color: #666;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .login-option .btn-login {
            display: inline-block;
            padding: 12px 30px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            width: 100%;
            max-width: 200px;
        }

        .login-option.business .btn-login {
            background-color: #2ecc71;
        }

        .login-option .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .back-home {
            text-align: center;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid #eee;
        }

        .back-home a {
            color: #666;
            text-decoration: none;
            font-size: 1rem;
            transition: color 0.3s;
        }

        .back-home a:hover {
            color: #3498db;
        }
    </style>
</head>
<body>
    <!-- Navigation (same as index) -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">Linkale</a>
            
            <div class="nav-links">
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <a href="deals.php"><i class="fas fa-tag"></i> All Deals</a>
                <a href="categories.php"><i class="fas fa-list"></i> Categories</a>
                <a href="login-choice.php" class="active"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="register.php" class="btn-register">Register</a>
            </div>
            
            <button class="menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <div class="login-choice-container">
        <div class="login-choice-header">
            <h2>Welcome Back to Linkale</h2>
            <p>Choose how you want to login to continue</p>
        </div>

        <div class="login-options">
            <!-- Deal Seeker Login Option -->
            <div class="login-option">
                <i class="fas fa-user"></i>
                <h3>Continue as Deal Seeker</h3>
                <p>Login to discover amazing deals, save favorites, and follow your favorite businesses in Abuja.</p>
                <a href="login.php?type=user" class="btn-login">Continue as Deal Seeker</a>
            </div>

            <!-- Business Owner Login Option -->
            <div class="login-option business">
                <i class="fas fa-store"></i>
                <h3>Continue as Business Owner</h3>
                <p>Manage your business profile, create deals, track performance, and reach thousands of customers.</p>
                <a href="login.php?type=business" class="btn-login">Continue as Business Owner</a>
            </div>
        </div>

        <div class="back-home">
            <a href="index.php"><i class="fas fa-arrow-left"></i> Back to Homepage</a>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>