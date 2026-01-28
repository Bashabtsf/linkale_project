<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$auth = new Auth();
$error = '';

// Get user type from query parameter or form submission
$user_type = 'user'; // Default

if (isset($_GET['type'])) {
    $user_type = $_GET['type'];
    // Validate user type
    if (!in_array($user_type, ['user', 'business', 'admin'])) {
        $user_type = 'user';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $user_type = $_POST['user_type'] ?? $user_type;
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter email and password';
    } else {
        switch ($user_type) {
            case 'user':
                $result = $auth->loginUser($email, $password);
                if ($result['success']) {
                    header('Location: dashboard.php');
                    exit();
                }
                break;
                
            case 'business':
                $result = $auth->loginBusiness($email, $password);
                if ($result['success']) {
                    header('Location: business/dashboard.php');
                    exit();
                }
                break;
                
            case 'admin':
                $result = $auth->loginAdmin($email, $password);
                if ($result['success']) {
                    header('Location: admin/dashboard.php');
                    exit();
                }
                break;
        }
        
        if (isset($result) && !$result['success']) {
            $error = $result['message'];
        } else {
            $error = 'Invalid credentials';
        }
    }
}

// Set page title based on user type
$page_titles = [
    'user' => 'Deal Seeker Login',
    'business' => 'Business Owner Login',
    'admin' => 'Admin Login'
];
$page_title = $page_titles[$user_type] ?? 'Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Linkale</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    
    <div class="form-container">
        <h2><?php echo $page_title; ?></h2>
        <p>
            <?php 
                if ($user_type === 'user') {
                    echo 'Login to discover amazing deals in Abuja';
                } elseif ($user_type === 'business') {
                    echo 'Login to manage your business deals and promotions';
                } else {
                    echo 'Login to administer the platform';
                }
            ?>
        </p>
        
        <?php if ($error): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <!-- Hidden field to maintain user type -->
            <input type="hidden" name="user_type" value="<?php echo htmlspecialchars($user_type); ?>">
            
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn-primary" style="width: 100%;">
                <?php echo $page_title; ?>
            </button>
        </form>
        
        <?php if ($user_type === 'user'): ?>
            <p style="text-align: center; margin-top: 20px;">
                Don't have an account? <a href="register.php">Register as Deal Seeker</a>
            </p>
        <?php elseif ($user_type === 'business'): ?>
            <p style="text-align: center; margin-top: 20px;">
                Don't have a business account? <a href="business/register.php">Register Your Business</a>
            </p>
        <?php endif; ?>
        
        <p style="text-align: center; margin-top: 20px;">
            <a href="login-choice.php">← Back to Login Options</a>
        </p>
        
        <p style="text-align: center; margin-top: 10px;">
            <a href="index.php">Back To Home</a>
        </p>
    </div>
    
    <script src="assets/js/script.js"></script>
</body>
</html>