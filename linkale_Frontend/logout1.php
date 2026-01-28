<?php
// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Store user info for goodbye message (optional)
$user_name = '';
$user_type = '';

if (isset($_SESSION['user_name'])) {
    $user_name = $_SESSION['user_name'];
} elseif (isset($_SESSION['business_name'])) {
    $user_name = $_SESSION['business_name'];
} elseif (isset($_SESSION['admin_name'])) {
    $user_name = $_SESSION['admin_name'];
}

if (isset($_SESSION['user_type'])) {
    $user_type = $_SESSION['user_type'];
}

// Clear all session variables
$_SESSION = array();

// If it's desired to kill the session, also delete the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finally, destroy the session
session_destroy();

// Set a flag to show logout message on next page
setcookie('logout_message', '1', time() + 5, '/'); // Expires in 5 seconds
setcookie('logout_user', $user_name, time() + 5, '');
setcookie('logout_type', $user_type, time() + 5, '/');

// Redirect to homepage with logout parameter
header('Location: index.php?logout=true');
exit();
?>