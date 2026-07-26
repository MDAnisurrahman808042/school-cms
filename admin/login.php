<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';
$success = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];

    // Check if user exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['login_time'] = time();
        
        // Update last login
        $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);
        
        // Log activity
        $pdo->prepare("INSERT INTO activity_logs (user_id, username, action, ip_address) VALUES (?, ?, 'Logged in', ?)")
            ->execute([$user['id'], $user['username'], $_SERVER['REMOTE_ADDR']]);
        
        // Redirect based on role
        if ($user['role'] == 'admin' || $user['role'] == 'editor') {
            redirect('index.php');
        } else {
            // For subscribers/authors, redirect to frontend or dashboard
            redirect('../index.php');
        }
    } else {
        $error = 'Invalid username or password!';
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?= getSetting('site_name') ?: 'School CMS' ?></title>
    <link rel="stylesheet" href="<?= ASSETS_URL ?>plugins/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/admin-style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icofont/1.0.1/css/icofont.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="login-logo">
                <img src="<?= ASSETS_URL ?>images/logo.svg" alt="Logo" style="height:70px;" onerror="this.style.display='none'" />
                <h3><?= getSetting('site_name') ?: 'School CMS' ?></h3>
                <p>Admin Panel Login</p>
            </div>
            
            <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="icofont-exclamation-tringle"></i> <?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="icofont-check-circled"></i> <?= $success ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="" autocomplete="off">
                <div class="form-group">
                    <label><i class="icofont-user"></i> Username or Email</label>
                    <input type="text" name="username" class="form-control" 
                           placeholder="Enter username or email" 
                           value="<?= $username ?>" required autofocus>
                </div>
                <div class="form-group">
                    <label><i class="icofont-lock"></i> Password</label>
                    <div class="input-group">
                        <input type="password" name="password" class="form-control" 
                               id="password" placeholder="Enter password" required>
                        <button type="button" class="btn btn-outline-secondary toggle-password" 
                                data-target="#password">
                            <i class="icofont-eye-blocked"></i>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="icofont-login"></i> Login
                </button>
            </form>
            
            <div class="login-footer">
                <p>Don't have an account? <a href="register.php" style="color:#667eea;font-weight:600;">Register Now</a></p>
                <p>&copy; <?= date('Y') ?> <?= getSetting('site_name') ?: 'School CMS' ?>. All rights reserved.</p>
            </div>
        </div>
    </div>

    <script src="<?= ASSETS_URL ?>plugins/js/jquery.min.js"></script>
    <script src="<?= ASSETS_URL ?>plugins/js/bootstrap.min.js"></script>
    <script>
        // Toggle password visibility
        $(document).on('click', '.toggle-password', function() {
            var input = $($(this).data('target'));
            var icon = $(this).find('i');
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('icofont-eye-blocked').addClass('icofont-eye');
            } else {
                input.attr('type', 'password');
                icon.removeClass('icofont-eye').addClass('icofont-eye-blocked');
            }
        });
    </script>
</body>
</html>