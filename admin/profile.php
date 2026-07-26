 <?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

// Check if logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Get user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    redirect('logout.php');
}

// ============================================
// UPDATE PROFILE
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $full_name = sanitize($_POST['full_name']);
        $email = sanitize($_POST['email']);
        
        // Check if email already exists for other users
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $user_id]);
        if ($stmt->rowCount() > 0) {
            $error = 'Email already exists for another user!';
        } else {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
            if ($stmt->execute([$full_name, $email, $user_id])) {
                $_SESSION['full_name'] = $full_name;
                $message = 'Profile updated successfully!';
                // Refresh user data
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                $user = $stmt->fetch();
            } else {
                $error = 'Failed to update profile!';
            }
        }
    }
    
    // ============================================
    // CHANGE PASSWORD
    // ============================================
    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validate current password
        if (!password_verify($current_password, $user['password'])) {
            $error = 'Current password is incorrect!';
        } elseif (strlen($new_password) < 6) {
            $error = 'New password must be at least 6 characters!';
        } elseif ($new_password !== $confirm_password) {
            $error = 'New passwords do not match!';
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            if ($stmt->execute([$hashed_password, $user_id])) {
                $message = 'Password changed successfully!';
                // Log activity
                $pdo->prepare("INSERT INTO activity_logs (user_id, username, action, ip_address) VALUES (?, ?, 'Changed password', ?)")
                    ->execute([$user_id, $_SESSION['username'], $_SERVER['REMOTE_ADDR']]);
            } else {
                $error = 'Failed to change password!';
            }
        }
    }
    
    // ============================================
    // UPDATE PROFILE PICTURE
    // ============================================
    if (isset($_POST['update_avatar']) && isset($_FILES['avatar'])) {
        if ($_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = UPLOAD_DIR . 'avatars/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $result = uploadFile($_FILES['avatar'], $upload_dir, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
            if (isset($result['success'])) {
                // Delete old avatar if exists
                if ($user['avatar'] && file_exists($upload_dir . $user['avatar'])) {
                    unlink($upload_dir . $user['avatar']);
                }
                
                $stmt = $pdo->prepare("UPDATE users SET avatar = ? WHERE id = ?");
                if ($stmt->execute([$result['file_name'], $user_id])) {
                    $message = 'Profile picture updated successfully!';
                    // Refresh user data
                    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                    $stmt->execute([$user_id]);
                    $user = $stmt->fetch();
                } else {
                    $error = 'Failed to update profile picture!';
                }
            } else {
                $error = $result['error'];
            }
        } else {
            $error = 'Please select an image!';
        }
    }
}

// ============================================
// GET USER ACTIVITY LOGS
// ============================================
$activity_logs = $pdo->prepare("SELECT * FROM activity_logs WHERE user_id = ? ORDER BY id DESC LIMIT 20");
$activity_logs->execute([$user_id]);
$logs = $activity_logs->fetchAll();

// Get statistics
$total_logins = $pdo->prepare("SELECT COUNT(*) FROM activity_logs WHERE user_id = ? AND action = 'Logged in'");
$total_logins->execute([$user_id]);
$total_logins = $total_logins->fetchColumn();

$last_login = $pdo->prepare("SELECT created_at FROM activity_logs WHERE user_id = ? AND action = 'Logged in' ORDER BY id DESC LIMIT 1");
$last_login->execute([$user_id]);
$last_login = $last_login->fetchColumn();
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - <?= getSetting('site_name') ?: 'School CMS' ?></title>
    <link rel="stylesheet" href="<?= ASSETS_URL ?>plugins/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/admin-style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icofont/1.0.1/css/icofont.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>
    <div class="admin-wrapper">
        <!-- ============================================ -->
        <!-- SIDEBAR -->
        <!-- ============================================ -->
        <aside class="admin-sidebar" id="sidebar">
            <div class="sidebar-brand">
                <h4><?= getSetting('site_name') ?: 'School CMS' ?></h4>
                <span>Admin Panel</span>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="index.php"><i class="icofont-dashboard"></i> Dashboard</a></li>
                    <li><a href="modules/users.php"><i class="icofont-users"></i> Users</a></li>
                    <li><a href="modules/teachers.php"><i class="icofont-teacher"></i> Teachers</a></li>
                    <li><a href="modules/students.php"><i class="icofont-students"></i> Students</a></li>
                    <li><a href="modules/notices.php"><i class="icofont-notice"></i> Notices</a></li>
                    <li><a href="modules/gallery.php"><i class="icofont-gallery"></i> Gallery</a></li>
                    <li><a href="modules/sliders.php"><i class="icofont-slider"></i> Sliders</a></li>
                    <li><a href="modules/committee.php"><i class="icofont-users-social"></i> Committee</a></li>
                    <li><a href="modules/blog.php"><i class="icofont-blog"></i> Blog</a></li>
                    <li class="active"><a href="profile.php"><i class="icofont-user"></i> Profile</a></li>
                    <li><a href="modules/settings.php"><i class="icofont-settings"></i> Settings</a></li>
                    <li><a href="logout.php"><i class="icofont-logout"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <!-- ============================================ -->
        <!-- MAIN CONTENT -->
        <!-- ============================================ -->
        <main class="admin-main">
            <!-- Header -->
            <header class="admin-header">
                <div class="header-left">
                    <button class="sidebar-toggle" id="sidebarToggle"><i class="icofont-navigation-menu"></i></button>
                    <h2>My Profile</h2>
                </div>
                <div class="admin-user">
                    <span><i class="icofont-user"></i> <?= $_SESSION['full_name'] ?></span>
                    <span class="badge"><?= $_SESSION['role'] ?></span>
                </div>
            </header>

            <section class="admin-content">
                <?php if ($message): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="icofont-check-circled"></i> <?= $message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="icofont-exclamation-tringle"></i> <?= $error ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <div class="row">
                    <!-- ============================================ -->
                    <!-- LEFT COLUMN - PROFILE CARD -->
                    <!-- ============================================ -->
                    <div class="col-lg-4 col-md-5">
                        <div class="card">
                            <div class="card-body text-center">
                                <div class="profile-avatar-wrapper">
                                    <img src="<?= ASSETS_URL ?>uploads/avatars/<?= $user['avatar'] ?? 'default-avatar.png' ?>" 
                                         alt="Profile" 
                                         class="profile-avatar img-fluid rounded-circle mb-3" 
                                         style="width:150px;height:150px;object-fit:cover;border:4px solid #667eea;">
                                    
                                    <!-- Upload Avatar Button -->
                                    <button class="btn btn-sm btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#avatarModal">
                                        <i class="icofont-camera"></i> Change Photo
                                    </button>
                                </div>
                                
                                <h4 class="mt-2"><?= $user['full_name'] ?></h4>
                                <p class="text-muted">
                                    <span class="badge bg-<?= getRoleBadge($user['role']) ?>"><?= ucfirst($user['role']) ?></span>
                                </p>
                                
                                <div class="profile-info mt-3">
                                    <p><i class="icofont-user"></i> <strong>Username:</strong> <?= $user['username'] ?></p>
                                    <p><i class="icofont-envelope"></i> <strong>Email:</strong> <?= $user['email'] ?></p>
                                    <p><i class="icofont-clock-time"></i> <strong>Member Since:</strong> <?= date('d M Y', strtotime($user['created_at'])) ?></p>
                                    <p><i class="icofont-history"></i> <strong>Last Login:</strong> <?= $last_login ? date('d M Y h:i A', strtotime($last_login)) : 'Never' ?></p>
                                    <p><i class="icofont-login"></i> <strong>Total Logins:</strong> <?= $total_logins ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ============================================ -->
                    <!-- RIGHT COLUMN - PROFILE SETTINGS -->
                    <!-- ============================================ -->
                    <div class="col-lg-8 col-md-7">
                        <!-- Update Profile -->
                        <div class="card">
                            <div class="card-header">
                                <i class="icofont-edit"></i> Update Profile
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <div class="form-group mb-3">
                                        <label>Full Name <span class="text-danger">*</span></label>
                                        <input type="text" name="full_name" class="form-control" 
                                               value="<?= $user['full_name'] ?>" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Email <span class="text-danger">*</span></label>
                                        <input type="email" name="email" class="form-control" 
                                               value="<?= $user['email'] ?>" required>
                                    </div>
                                    <button type="submit" name="update_profile" class="btn btn-primary">
                                        <i class="icofont-save"></i> Update Profile
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Change Password -->
                        <div class="card mt-4">
                            <div class="card-header">
                                <i class="icofont-key"></i> Change Password
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <div class="form-group mb-3">
                                        <label>Current Password <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="password" name="current_password" class="form-control" required>
                                            <button type="button" class="btn btn-outline-secondary toggle-password">
                                                <i class="icofont-eye-blocked"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>New Password <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="password" name="new_password" class="form-control" required>
                                            <button type="button" class="btn btn-outline-secondary toggle-password">
                                                <i class="icofont-eye-blocked"></i>
                                            </button>
                                        </div>
                                        <small class="text-muted">Password must be at least 6 characters</small>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Confirm New Password <span class="text-danger">*</span></label>
                                        <input type="password" name="confirm_password" class="form-control" required>
                                    </div>
                                    <button type="submit" name="change_password" class="btn btn-warning">
                                        <i class="icofont-key"></i> Change Password
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Activity Logs -->
                        <div class="card mt-4">
                            <div class="card-header">
                                <i class="icofont-history"></i> Recent Activities
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Action</th>
                                                <th>IP Address</th>
                                                <th>Time</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($logs as $log): ?>
                                            <tr>
                                                <td><?= $log['action'] ?></td>
                                                <td><?= $log['ip_address'] ?></td>
                                                <td><?= time_ago($log['created_at']) ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                            <?php if (empty($logs)): ?>
                                            <tr>
                                                <td colspan="3" class="text-center text-muted">No activities found</td>
                                            </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- ============================================ -->
    <!-- AVATAR UPLOAD MODAL -->
    <!-- ============================================ -->
    <div class="modal fade" id="avatarModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="icofont-camera"></i> Update Profile Picture</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="text-center mb-3">
                            <img id="avatarPreview" src="<?= ASSETS_URL ?>uploads/avatars/<?= $user['avatar'] ?? 'default-avatar.png' ?>" 
                                 style="width:150px;height:150px;object-fit:cover;border-radius:50%;border:3px solid #ddd;">
                        </div>
                        <div class="form-group">
                            <label>Select Image</label>
                            <input type="file" name="avatar" class="form-control image-upload" 
                                   data-preview="#avatarPreview" accept="image/*" required>
                            <small class="text-muted">Allowed: JPG, PNG, GIF, WebP (Max: 2MB)</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_avatar" class="btn btn-primary">
                            <i class="icofont-upload"></i> Upload
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- SCRIPTS -->
    <!-- ============================================ -->
    <script src="<?= ASSETS_URL ?>plugins/js/jquery.min.js"></script>
    <script src="<?= ASSETS_URL ?>plugins/js/bootstrap.min.js"></script>
    <script src="assets/js/admin-script.js"></script>
    <script>
    $(document).ready(function() {
        // Toggle password visibility
        $('.toggle-password').on('click', function() {
            var input = $(this).closest('.input-group').find('input');
            var icon = $(this).find('i');
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('icofont-eye-blocked').addClass('icofont-eye');
            } else {
                input.attr('type', 'password');
                icon.removeClass('icofont-eye').addClass('icofont-eye-blocked');
            }
        });

        // Image preview
        $('.image-upload').on('change', function() {
            var reader = new FileReader();
            var preview = $($(this).data('preview'));
            reader.onload = function(e) {
                preview.attr('src', e.target.result);
            };
            if (this.files[0]) {
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
    </script>
</body>
</html>
