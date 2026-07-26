<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

// Log activity
if (isset($_SESSION['user_id'])) {
    $pdo->prepare("INSERT INTO activity_logs (user_id, username, action, ip_address) VALUES (?, ?, 'Logged out', ?)")
        ->execute([$_SESSION['user_id'], $_SESSION['username'], $_SERVER['REMOTE_ADDR']]);
}

// Clear all session data
$_SESSION = array();

// Destroy session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Redirect to login
redirect('login.php');
?>