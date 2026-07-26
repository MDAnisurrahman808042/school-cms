 <?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

// Check if logged in
if (!isLoggedIn()) {
    redirect('../login.php');
}

// Only admin can manage users
if (!hasRole('admin')) {
    redirect('../index.php');
}

$message = '';
$error = '';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ============================================
// DELETE USER
// ============================================
if ($action === 'delete' && $id > 0) {
    // Check if user exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ?");
    $stmt->execute([$id]);
    if ($stmt->rowCount() > 0) {
        // Don't allow deleting own account
        if ($id == $_SESSION['user_id']) {
            $error = 'You cannot delete your own account!';
        } else {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            if ($stmt->execute([$id])) {
                $message = 'User deleted successfully!';
                // Log activity
                $pdo->prepare("INSERT INTO activity_logs (user_id, username, action, ip_address) VALUES (?, ?, 'Deleted user ID: $id', ?)")
                    ->execute([$_SESSION['user_id'], $_SESSION['username'], $_SERVER['REMOTE_ADDR']]);
            } else {
                $error = 'Failed to delete user!';
            }
        }
    } else {
        $error = 'User not found!';
    }
    $action = 'list';
}

// ============================================
// GET USER DATA FOR EDIT
// ============================================
$user_data = null;
if (($action === 'edit' && $id > 0)) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user_data = $stmt->fetch();
    if (!$user_data) {
        $error = 'User not found!';
        $action = 'list';
    }
}

// ============================================
// HANDLE FORM SUBMISSION (ADD/EDIT)
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $role = sanitize($_POST['role']);
    $user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
    
    // Validation
    $errors = [];
    
    // Check username
    if (empty($username)) {
        $errors[] = 'Username is required!';
    } elseif (strlen($username) < 3) {
        $errors[] = 'Username must be at least 3 characters!';
    }
    
    // Check email
    if (empty($email)) {
        $errors[] = 'Email is required!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format!';
    }
    
    // Check duplicate username/email
    if ($user_id > 0) {
        // Edit mode - check other users
        $stmt = $pdo->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
        $stmt->execute([$username, $email, $user_id]);
        if ($stmt->rowCount() > 0) {
            $errors[] = 'Username or email already exists!';
        }
    } else {
        // Add mode - check all users
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->rowCount() > 0) {
            $errors[] = 'Username or email already exists!';
        }
    }
    
    // Password validation for new user
    if ($user_id == 0) {
        if (empty($_POST['password'])) {
            $errors[] = 'Password is required!';
        } elseif (strlen($_POST['password']) < 6) {
            $errors[] = 'Password must be at least 6 characters!';
        }
    } else {
        // Edit mode - password is optional
        if (!empty($_POST['password']) && strlen($_POST['password']) < 6) {
            $errors[] = 'Password must be at least 6 characters!';
        }
    }
    
    if (empty($errors)) {
        try {
            if ($user_id > 0) {
                // ===== UPDATE USER =====
                if (!empty($_POST['password'])) {
                    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $sql = "UPDATE users SET username = ?, full_name = ?, email = ?, role = ?, password = ? WHERE id = ?";
                    $params = [$username, $full_name, $email, $role, $password, $user_id];
                } else {
                    $sql = "UPDATE users SET username = ?, full_name = ?, email = ?, role = ? WHERE id = ?";
                    $params = [$username, $full_name, $email, $role, $user_id];
                }
                
                $stmt = $pdo->prepare($sql);
                if ($stmt->execute($params)) {
                    $message = 'User updated successfully!';
                    // Log activity
                    $pdo->prepare("INSERT INTO activity_logs (user_id, username, action, ip_address) VALUES (?, ?, 'Updated user: $username', ?)")
                        ->execute([$_SESSION['user_id'], $_SESSION['username'], $_SERVER['REMOTE_ADDR']]);
                    
                    // If updating own profile, update session
                    if ($user_id == $_SESSION['user_id']) {
                        $_SESSION['full_name'] = $full_name;
                        $_SESSION['username'] = $username;
                    }
                    $action = 'list';
                } else {
                    $error = 'Failed to update user!';
                }
            } else {
                // ===== ADD NEW USER =====
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, full_name, email, role, password) VALUES (?, ?, ?, ?, ?)");
                if ($stmt->execute([$username, $full_name, $email, $role, $password])) {
                    $new_id = $pdo->lastInsertId();
                    $message = 'User added successfully!';
                    // Log activity
                    $pdo->prepare("INSERT INTO activity_logs (user_id, username, action, ip_address) VALUES (?, ?, 'Added new user: $username', ?)")
                        ->execute([$_SESSION['user_id'], $_SESSION['username'], $_SERVER['REMOTE_ADDR']]);
                    $action = 'list';
                } else {
                    $error = 'Failed to add user!';
                }
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    } else {
        $error = implode('<br>', $errors);
    }
}

// ============================================
// GET ALL USERS
// ============================================
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();

// ============================================
// AJAX HANDLING
// ============================================
if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
    header('Content-Type: application/json');
    $action_ajax = isset($_GET['action_ajax']) ? $_GET['action_ajax'] : '';
    
    if ($action_ajax === 'toggle_status') {
        // Not applicable for users (no status field)
        echo json_encode(['success' => false, 'message' => 'Status toggle not available for users']);
        exit;
    }
    
    if ($action_ajax === 'get_user') {
        $user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($user_id > 0) {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
            echo json_encode(['success' => true, 'data' => $user]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
        }
        exit;
    }
}

// Page title
$page_title = $action === 'add' ? 'Add New User' : ($action === 'edit' ? 'Edit User' : 'Manage Users');
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?> - <?= getSetting('site_name') ?: 'School CMS' ?></title>
    <link rel="stylesheet" href="<?= ASSETS_URL ?>plugins/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/css/admin-style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icofont/1.0.1/css/icofont.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" />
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
                    <li><a href="../index.php"><i class="icofont-dashboard"></i> Dashboard</a></li>
                    <li class="active"><a href="users.php"><i class="icofont-users"></i> Users</a></li>
                    <li><a href="teachers.php"><i class="icofont-teacher"></i> Teachers</a></li>
                    <li><a href="students.php"><i class="icofont-students"></i> Students</a></li>
                    <li><a href="notices.php"><i class="icofont-notice"></i> Notices</a></li>
                    <li><a href="gallery.php"><i class="icofont-gallery"></i> Gallery</a></li>
                    <li><a href="sliders.php"><i class="icofont-slider"></i> Sliders</a></li>
                    <li><a href="committee.php"><i class="icofont-users-social"></i> Committee</a></li>
                    <li><a href="blog.php"><i class="icofont-blog"></i> Blog</a></li>
                    <li><a href="../profile.php"><i class="icofont-user"></i> Profile</a></li>
                    <li><a href="settings.php"><i class="icofont-settings"></i> Settings</a></li>
                    <li><a href="../logout.php"><i class="icofont-logout"></i> Logout</a></li>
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
                    <h2><?= $page_title ?></h2>
                </div>
                <div class="admin-user">
                    <span><i class="icofont-user"></i> <?= $_SESSION['full_name'] ?></span>
                    <span class="badge"><?= $_SESSION['role'] ?></span>
                </div>
            </header>

            <section class="admin-content">
                <!-- ============================================ -->
                <!-- ALERTS -->
                <!-- ============================================ -->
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

                <!-- ============================================ -->
                <!-- ADD/EDIT FORM -->
                <!-- ============================================ -->
                <?php if ($action === 'add' || $action === 'edit'): ?>
                <div class="card">
                    <div class="card-header">
                        <i class="icofont-edit"></i> <?= $action === 'add' ? 'Add New User' : 'Edit User' ?>
                        <a href="users.php" class="btn btn-sm btn-secondary float-end">
                            <i class="icofont-arrow-left"></i> Back to List
                        </a>
                    </div>
                    <div class="card-body">
                        <form method="POST" class="validate-form" enctype="multipart/form-data">
                            <?php if ($action === 'edit'): ?>
                            <input type="hidden" name="user_id" value="<?= $user_data['id'] ?>">
                            <?php endif; ?>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Username <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="icofont-user"></i></span>
                                            <input type="text" name="username" class="form-control required" 
                                                   value="<?= $user_data['username'] ?? '' ?>" 
                                                   placeholder="Enter username" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Full Name <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="icofont-user-alt-3"></i></span>
                                            <input type="text" name="full_name" class="form-control required" 
                                                   value="<?= $user_data['full_name'] ?? '' ?>" 
                                                   placeholder="Enter full name" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="icofont-envelope"></i></span>
                                            <input type="email" name="email" class="form-control required" 
                                                   value="<?= $user_data['email'] ?? '' ?>" 
                                                   placeholder="Enter email" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Role <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="icofont-ui-user"></i></span>
                                            <select name="role" class="form-control required" required>
                                                <option value="">Select Role</option>
                                                <option value="admin" <?= isset($user_data['role']) && $user_data['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                                <option value="editor" <?= isset($user_data['role']) && $user_data['role'] == 'editor' ? 'selected' : '' ?>>Editor</option>
                                                <option value="author" <?= isset($user_data['role']) && $user_data['role'] == 'author' ? 'selected' : '' ?>>Author</option>
                                                <option value="subscriber" <?= isset($user_data['role']) && $user_data['role'] == 'subscriber' ? 'selected' : '' ?>>Subscriber</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>
                                            <?= $action === 'edit' ? 'New Password (leave blank to keep current)' : 'Password <span class="text-danger">*</span>' ?>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="icofont-lock"></i></span>
                                            <input type="password" name="password" class="form-control" 
                                                   id="password" <?= $action === 'add' ? 'required' : '' ?>>
                                            <button type="button" class="btn btn-outline-secondary toggle-password" 
                                                    data-target="#password">
                                                <i class="icofont-eye-blocked"></i>
                                            </button>
                                        </div>
                                        <?php if ($action === 'edit'): ?>
                                        <small class="text-muted">Leave blank to keep current password</small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php if ($action === 'add'): ?>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Confirm Password <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="icofont-lock"></i></span>
                                            <input type="password" name="confirm_password" class="form-control" 
                                                   id="confirm_password" required>
                                            <button type="button" class="btn btn-outline-secondary toggle-password" 
                                                    data-target="#confirm_password">
                                                <i class="icofont-eye-blocked"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="icofont-save"></i> <?= $action === 'add' ? 'Add User' : 'Update User' ?>
                                </button>
                                <a href="users.php" class="btn btn-secondary">
                                    <i class="icofont-close"></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <?php else: ?>
                <!-- ============================================ -->
                <!-- LIST VIEW -->
                <!-- ============================================ -->
                <div class="card">
                    <div class="card-header">
                        <i class="icofont-users"></i> All Users
                        <div class="float-end">
                            <a href="users.php?action=add" class="btn btn-sm btn-primary">
                                <i class="icofont-plus"></i> Add New User
                            </a>
                            <button class="btn btn-sm btn-success export-csv" data-table="#userTable" data-filename="users_export.csv">
                                <i class="icofont-file-excel"></i> Export CSV
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Search Box -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="icofont-search"></i></span>
                                    <input type="text" class="form-control live-search" 
                                           data-target="#userTable" placeholder="Search users...">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <select class="form-control filter-role">
                                    <option value="">All Roles</option>
                                    <option value="admin">Admin</option>
                                    <option value="editor">Editor</option>
                                    <option value="author">Author</option>
                                    <option value="subscriber">Subscriber</option>
                                </select>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover datatable" id="userTable">
                                <thead>
                                    <tr>
                                        <th width="50">ID</th>
                                        <th>Username</th>
                                        <th>Full Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Last Login</th>
                                        <th>Created</th>
                                        <th width="150">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><?= $user['id'] ?></td>
                                        <td>
                                            <strong><?= $user['username'] ?></strong>
                                            <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                            <span class="badge bg-primary">You</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $user['full_name'] ?></td>
                                        <td><?= $user['email'] ?></td>
                                        <td>
                                            <span class="badge bg-<?= getRoleBadge($user['role']) ?>">
                                                <?= ucfirst($user['role']) ?>
                                            </span>
                                        </td>
                                        <td><?= $user['last_login'] ? date('d M Y h:i A', strtotime($user['last_login'])) : 'Never' ?></td>
                                        <td><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="users.php?action=edit&id=<?= $user['id'] ?>" 
                                                   class="btn btn-info" data-toggle="tooltip" title="Edit">
                                                    <i class="icofont-edit"></i>
                                                </a>
                                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                <a href="users.php?action=delete&id=<?= $user['id'] ?>" 
                                                   class="btn btn-danger delete-btn"
                                                   data-toggle="tooltip" 
                                                   title="Delete"
                                                   data-title="Delete User"
                                                   data-text="Are you sure you want to delete user '<?= $user['username'] ?>'? This action cannot be undone!">
                                                    <i class="icofont-trash"></i>
                                                </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($users)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="icofont-users" style="font-size: 48px; color: #ddd;"></i>
                                            <p class="mt-2 text-muted">No users found. <a href="users.php?action=add">Add your first user</a></p>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Stats -->
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <small class="text-muted">
                                    Total Users: <?= count($users) ?> | 
                                    Admins: <?= count(array_filter($users, fn($u) => $u['role'] == 'admin')) ?> | 
                                    Editors: <?= count(array_filter($users, fn($u) => $u['role'] == 'editor')) ?>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <!-- ============================================ -->
    <!-- SCRIPTS -->
    <!-- ============================================ -->
    <script src="<?= ASSETS_URL ?>plugins/js/jquery.min.js"></script>
    <script src="<?= ASSETS_URL ?>plugins/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="../assets/js/admin-script.js"></script>
    
    <script>
    $(document).ready(function() {
        // ============================================
        // FILTER BY ROLE
        // ============================================
        $('.filter-role').on('change', function() {
            var role = $(this).val();
            if (role) {
                $('#userTable tbody tr').each(function() {
                    var roleText = $(this).find('td:eq(4) .badge').text().toLowerCase();
                    if (roleText === role) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            } else {
                $('#userTable tbody tr').show();
            }
        });
        
        // ============================================
        // PASSWORD MATCH VALIDATION (for add form)
        // ============================================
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
        
        // ============================================
        // TOOLTIP
        // ============================================
        $('[data-toggle="tooltip"]').tooltip();
    });
    </script>
</body>
</html>
