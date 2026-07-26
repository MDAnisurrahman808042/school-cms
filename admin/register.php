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
$form_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = sanitize($_POST['role'] ?? 'subscriber');
    
    $form_data = ['username' => $username, 'full_name' => $full_name, 'email' => $email];
    
    // Validation
    $errors = [];
    
    // Check username
    if (empty($username)) {
        $errors[] = 'Username is required!';
    } elseif (strlen($username) < 3) {
        $errors[] = 'Username must be at least 3 characters!';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = 'Username can only contain letters, numbers and underscore!';
    }
    
    // Check full name
    if (empty($full_name)) {
        $errors[] = 'Full name is required!';
    }
    
    // Check email
    if (empty($email)) {
        $errors[] = 'Email is required!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format!';
    }
    
    // Check password
    if (empty($password)) {
        $errors[] = 'Password is required!';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters!';
    }
    
    // Check confirm password
    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match!';
    }
    
    // Check if username already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->rowCount() > 0) {
        $errors[] = 'Username already exists!';
    }
    
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        $errors[] = 'Email already exists!';
    }
    
    if (empty($errors)) {
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, full_name, email, password, role) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$username, $full_name, $email, $hashed_password, $role])) {
                $user_id = $pdo->lastInsertId();
                
                // Log activity
                $pdo->prepare("INSERT INTO activity_logs (user_id, username, action, ip_address) VALUES (?, ?, 'Registered', ?)")
                    ->execute([$user_id, $username, $_SERVER['REMOTE_ADDR']]);
                
                $success = 'Registration successful! You can now login.';
                
                // Auto login after registration
                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $username;
                $_SESSION['full_name'] = $full_name;
                $_SESSION['role'] = $role;
                $_SESSION['login_time'] = time();
                
                // Redirect to dashboard
                redirect('index.php');
            } else {
                $error = 'Registration failed! Please try again.';
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    } else {
        $error = implode('<br>', $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - <?= getSetting('site_name') ?: 'School CMS' ?></title>
    <link rel="stylesheet" href="<?= ASSETS_URL ?>plugins/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/admin-style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icofont/1.0.1/css/icofont.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box" style="max-width:500px;">
            <div class="login-logo">
                <img src="<?= ASSETS_URL ?>images/logo.svg" alt="Logo" style="height:60px;" onerror="this.style.display='none'" />
                <h3><?= getSetting('site_name') ?: 'School CMS' ?></h3>
                <p>Create New Account</p>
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
                    <label><i class="icofont-user"></i> Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control" 
                           placeholder="Choose a username" 
                           value="<?= $form_data['username'] ?? '' ?>" required autofocus>
                    <small class="text-muted">Minimum 3 characters (letters, numbers, underscore)</small>
                </div>
                
                <div class="form-group">
                    <label><i class="icofont-user-alt-3"></i> Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="full_name" class="form-control" 
                           placeholder="Enter your full name" 
                           value="<?= $form_data['full_name'] ?? '' ?>" required>
                </div>
                
                <div class="form-group">
                    <label><i class="icofont-envelope"></i> Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" 
                           placeholder="Enter your email" 
                           value="<?= $form_data['email'] ?? '' ?>" required>
                </div>
                
                <div class="form-group">
                    <label><i class="icofont-lock"></i> Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" name="password" class="form-control" 
                               id="password" placeholder="Create a password (min 6 characters)" required>
                        <button type="button" class="btn btn-outline-secondary toggle-password" 
                                data-target="#password">
                            <i class="icofont-eye-blocked"></i>
                        </button>
                    </div>
                    <small class="text-muted">Minimum 6 characters</small>
                </div>
                
                <div class="form-group">
                    <label><i class="icofont-lock"></i> Confirm Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" name="confirm_password" class="form-control" 
                               id="confirm_password" placeholder="Confirm your password" required>
                        <button type="button" class="btn btn-outline-secondary toggle-password" 
                                data-target="#confirm_password">
                            <i class="icofont-eye-blocked"></i>
                        </button>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="icofont-ui-user"></i> Role</label>
                    <select name="role" class="form-control">
                        <option value="subscriber">Subscriber</option>
                        <option value="author">Author</option>
                        <option value="editor">Editor</option>
                    </select>
                    <small class="text-muted">Admin role can only be assigned by existing admin</small>
                </div>
                
                <button type="submit" class="btn btn-primary w-100">
                    <i class="icofont-user-alt-5"></i> Register
                </button>
            </form>
            
            <div class="login-footer">
                <p>Already have an account? <a href="login.php" style="color:#667eea;font-weight:600;">Login Here</a></p>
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
        
        // Password match validation
        $('form').on('submit', function(e) {
            var password = $('#password').val();
            var confirm = $('#confirm_password').val();
            if (password && confirm && password !== confirm) {
                e.preventDefault();
                alert('Passwords do not match!');
                $('#confirm_password').focus();
                return false;
            }
        });
    </script>
</body>
</html>