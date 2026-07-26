<?php
// ============================================
// AUTHENTICATION FUNCTIONS
// ============================================

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] == $role;
}

function getCurrentUserId() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
}

function getCurrentUserName() {
    return isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Guest';
}

// Check if user is admin
function isAdmin() {
    return hasRole('admin');
}

// Check if user is editor or admin
function isEditor() {
    return hasRole('editor') || hasRole('admin');
}

// ============================================
// USER FUNCTIONS
// ============================================

// Get user by ID
function getUserById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch(PDOException $e) {
        return null;
    }
}

// Get user by username
function getUserByUsername($username) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    } catch(PDOException $e) {
        return null;
    }
}

// Get user by email
function getUserByEmail($email) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    } catch(PDOException $e) {
        return null;
    }
}

// Get all users
function getAllUsers($limit = null) {
    global $pdo;
    try {
        $sql = "SELECT * FROM users ORDER BY id DESC";
        if ($limit) {
            $sql .= " LIMIT " . intval($limit);
        }
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        return [];
    }
}

// Get user count
function getUserCount() {
    global $pdo;
    try {
        return $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    } catch(PDOException $e) {
        return 0;
    }
}

// ============================================
// TOKEN FUNCTIONS
// ============================================

// Generate random token
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

// Generate random string
function generateRandomString($length = 10) {
    return substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, $length);
}

// ============================================
// REDIRECT FUNCTIONS
// ============================================

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function redirectWithMessage($url, $message, $type = 'success') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
    redirect($url);
}

// ============================================
// SANITIZATION FUNCTIONS
// ============================================

function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function escape($input) {
    return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
}

// ============================================
// VALIDATION FUNCTIONS
// ============================================

// Validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Validate phone
function validatePhone($phone) {
    return preg_match('/^[0-9+\-() ]+$/', $phone);
}

// Validate username
function validateUsername($username) {
    return preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username);
}

// Validate password (min 6 characters)
function validatePassword($password) {
    return strlen($password) >= 6;
}

// ============================================
// DATABASE FUNCTIONS
// ============================================

// ============================================
// CHECK IF TABLE EXISTS
// ============================================
function tableExists($table) {
    global $pdo;
    try {
        $result = $pdo->query("SHOW TABLES LIKE '$table'");
        return $result->rowCount() > 0;
    } catch(PDOException $e) {
        return false;
    }
}

function getSetting($key) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT value FROM settings WHERE `key` = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        return $result ? $result['value'] : '';
    } catch(PDOException $e) {
        return '';
    }
}

function updateSetting($key, $value) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE settings SET value = ? WHERE `key` = ?");
        return $stmt->execute([$value, $key]);
    } catch(PDOException $e) {
        return false;
    }
}

// ============================================
// TIME FUNCTIONS
// ============================================

function time_ago($datetime) {
    if (empty($datetime)) return 'N/A';
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) {
        return $diff . ' sec ago';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . ' min ago';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . ' hours ago';
    } elseif ($diff < 604800) {
        return floor($diff / 86400) . ' days ago';
    } elseif ($diff < 2592000) {
        return floor($diff / 604800) . ' weeks ago';
    } elseif ($diff < 31536000) {
        return floor($diff / 2592000) . ' months ago';
    } else {
        return date('M d, Y', $time);
    }
}

function formatDate($datetime, $format = 'd M Y h:i A') {
    if (empty($datetime)) return 'N/A';
    return date($format, strtotime($datetime));
}

function formatDateShort($datetime) {
    return formatDate($datetime, 'd M Y');
}

function formatTime($datetime) {
    return formatDate($datetime, 'h:i A');
}

// ============================================
// FILE UPLOAD FUNCTIONS
// ============================================

function uploadFile($file, $target_dir, $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp']) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'File too large (server limit)',
            UPLOAD_ERR_FORM_SIZE => 'File too large (form limit)',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
        ];
        return ['error' => $errors[$file['error']] ?? 'Unknown upload error'];
    }
    
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($file['name']));
    $target_file = $target_dir . $file_name;
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    if (!in_array($file_type, $allowed_types)) {
        return ['error' => 'File type not allowed: ' . $file_type];
    }
    
    if ($file['size'] > 5000000) {
        return ['error' => 'File too large (max 5MB)'];
    }
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return ['success' => true, 'file_name' => $file_name];
    } else {
        return ['error' => 'Failed to upload file'];
    }
}

function deleteFile($file_path) {
    if (file_exists($file_path) && is_file($file_path)) {
        return unlink($file_path);
    }
    return false;
}

// ============================================
// ROLE BADGE FUNCTION
// ============================================

function getRoleBadge($role) {
    $badges = [
        'admin' => 'danger',
        'editor' => 'warning',
        'author' => 'info',
        'subscriber' => 'secondary'
    ];
    return isset($badges[$role]) ? $badges[$role] : 'secondary';
}

function getRoleName($role) {
    $names = [
        'admin' => 'Administrator',
        'editor' => 'Editor',
        'author' => 'Author',
        'subscriber' => 'Subscriber'
    ];
    return isset($names[$role]) ? $names[$role] : ucfirst($role);
}

// ============================================
// FLASH MESSAGES
// ============================================

function setFlash($message, $type = 'success') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
}

function getFlash() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'success';
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

function displayFlash() {
    $flash = getFlash();
    if ($flash) {
        $alert_class = $flash['type'] == 'success' ? 'success' : 
                      ($flash['type'] == 'error' ? 'danger' : 
                      ($flash['type'] == 'warning' ? 'warning' : 'info'));
        echo '<div class="alert alert-' . $alert_class . ' alert-dismissible fade show" role="alert">';
        echo $flash['message'];
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
    }
}

// ============================================
// PAGINATION FUNCTIONS
// ============================================

function getPagination($page, $limit, $total) {
    $page = max(1, (int)$page);
    $total_pages = ceil($total / $limit);
    $offset = ($page - 1) * $limit;
    
    return [
        'page' => $page,
        'limit' => $limit,
        'offset' => $offset,
        'total' => $total,
        'total_pages' => $total_pages,
        'prev_page' => $page > 1 ? $page - 1 : null,
        'next_page' => $page < $total_pages ? $page + 1 : null
    ];
}

// ============================================
// EMAIL FUNCTIONS
// ============================================

function sendEmail($to, $subject, $message, $from = null) {
    // In a real application, use PHPMailer or similar
    // For development, just log or return true
    
    // Headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    
    if ($from) {
        $headers .= "From: " . $from . "\r\n";
    } else {
        $site_name = getSetting('site_name') ?: 'School CMS';
        $site_email = getSetting('site_email') ?: 'noreply@school.com';
        $headers .= "From: " . $site_name . " <" . $site_email . ">\r\n";
    }
    
    return mail($to, $subject, $message, $headers);
}

// ============================================
// SLUG GENERATOR
// ============================================

function createSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

// ============================================
// URL HELPERS
// ============================================

function getCurrentURL() {
    return (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") 
        . "://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

function getBaseURL() {
    return SITE_URL;
}

// ============================================
// IP ADDRESS
// ============================================

function getClientIP() {
    $ipaddress = '';
    if (isset($_SERVER['HTTP_CLIENT_IP']))
        $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
    else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_X_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
    else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_FORWARDED'];
    else if(isset($_SERVER['REMOTE_ADDR']))
        $ipaddress = $_SERVER['REMOTE_ADDR'];
    else
        $ipaddress = 'UNKNOWN';
    return $ipaddress;
}
?>