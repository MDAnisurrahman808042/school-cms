<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

$message = '';
$error = '';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Toggle status
if ($action === 'toggle' && $id > 0) {
    $stmt = $pdo->prepare("SELECT status FROM notices WHERE id = ?");
    $stmt->execute([$id]);
    $notice = $stmt->fetch();
    if ($notice) {
        $new_status = $notice['status'] === 'active' ? 'inactive' : 'active';
        $stmt = $pdo->prepare("UPDATE notices SET status = ? WHERE id = ?");
        if ($stmt->execute([$new_status, $id])) {
            echo json_encode(['success' => true, 'status' => $new_status]);
            exit;
        }
    }
    echo json_encode(['success' => false]);
    exit;
}

// Delete notice
if ($action === 'delete' && $id > 0) {
    $stmt = $pdo->prepare("SELECT file FROM notices WHERE id = ?");
    $stmt->execute([$id]);
    $notice = $stmt->fetch();
    
    if ($notice && $notice['file']) {
        deleteFile(UPLOAD_DIR . 'notices/' . $notice['file']);
    }
    
    $stmt = $pdo->prepare("DELETE FROM notices WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = 'Notice deleted successfully!';
    } else {
        $error = 'Failed to delete notice!';
    }
    $action = 'list';
}

// Get notice data for edit
$notice_data = null;
if (($action === 'edit') && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM notices WHERE id = ?");
    $stmt->execute([$id]);
    $notice_data = $stmt->fetch();
    if (!$notice_data) {
        $action = 'list';
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $status = sanitize($_POST['status']);
    $notice_id = isset($_POST['notice_id']) ? (int)$_POST['notice_id'] : 0;
    
    $file_name = '';
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = UPLOAD_DIR . 'notices/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $upload_result = uploadFile($_FILES['file'], $upload_dir, ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png']);
        if (isset($upload_result['success'])) {
            $file_name = $upload_result['file_name'];
        } else {
            $error = $upload_result['error'];
        }
    }
    
    if (empty($error)) {
        if ($notice_id > 0) {
            if ($file_name) {
                if ($notice_data && $notice_data['file']) {
                    deleteFile(UPLOAD_DIR . 'notices/' . $notice_data['file']);
                }
                $sql = "UPDATE notices SET title = ?, description = ?, file = ?, status = ? WHERE id = ?";
                $params = [$title, $description, $file_name, $status, $notice_id];
            } else {
                $sql = "UPDATE notices SET title = ?, description = ?, status = ? WHERE id = ?";
                $params = [$title, $description, $status, $notice_id];
            }
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute($params)) {
                $message = 'Notice updated successfully!';
            } else {
                $error = 'Failed to update notice!';
            }
        } else {
            $sql = "INSERT INTO notices (title, description, file, status) VALUES (?, ?, ?, ?)";
            $params = [$title, $description, $file_name, $status];
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute($params)) {
                $message = 'Notice added successfully!';
                $action = 'list';
            } else {
                $error = 'Failed to add notice!';
            }
        }
    }
}

$notices = $pdo->query("SELECT * FROM notices ORDER BY id DESC")->fetchAll();

$page_title = $action === 'add' ? 'Add Notice' : ($action === 'edit' ? 'Edit Notice' : 'Manage Notices');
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
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="sidebar">
            <div class="sidebar-brand">
                <h4><?= getSetting('site_name') ?: 'School CMS' ?></h4>
                <span>Admin Panel</span>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="../index.php"><i class="icofont-dashboard"></i> Dashboard</a></li>
                    <li><a href="users.php"><i class="icofont-users"></i> Users</a></li>
                    <li><a href="teachers.php"><i class="icofont-teacher"></i> Teachers</a></li>
                    <li><a href="students.php"><i class="icofont-students"></i> Students</a></li>
                    <li class="active"><a href="notices.php"><i class="icofont-notice"></i> Notices</a></li>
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

        <main class="admin-main">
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
                <?php if ($message): ?>
                <div class="alert alert-success alert-auto-hide"><?= $message ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <?php if ($action === 'add' || $action === 'edit'): ?>
                <div class="card">
                    <div class="card-header">
                        <i class="icofont-edit"></i> <?= $action === 'add' ? 'Add New Notice' : 'Edit Notice' ?>
                        <a href="notices.php" class="btn btn-sm btn-secondary float-end"><i class="icofont-arrow-left"></i> Back</a>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data" class="validate-form">
                            <?php if ($action === 'edit'): ?>
                            <input type="hidden" name="notice_id" value="<?= $notice_data['id'] ?>">
                            <?php endif; ?>
                            
                            <div class="form-group">
                                <label>Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control required" 
                                       value="<?= $notice_data['title'] ?? '' ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="6"><?= $notice_data['description'] ?? '' ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Attach File</label>
                                        <?php if ($action === 'edit' && $notice_data['file']): ?>
                                        <div class="mb-2">
                                            <a href="<?= ASSETS_URL ?>uploads/notices/<?= $notice_data['file'] ?>" target="_blank" class="btn btn-sm btn-info">
                                                <i class="icofont-download"></i> Download Current File
                                            </a>
                                        </div>
                                        <?php endif; ?>
                                        <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                        <small class="text-muted">Allowed: PDF, DOC, DOCX, JPG, PNG (Max: 5MB)</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select name="status" class="form-control">
                                            <option value="active" <?= isset($notice_data['status']) && $notice_data['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                                            <option value="inactive" <?= isset($notice_data['status']) && $notice_data['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="icofont-save"></i> <?= $action === 'add' ? 'Add Notice' : 'Update Notice' ?>
                                </button>
                                <a href="notices.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <?php else: ?>
                <div class="card">
                    <div class="card-header">
                        <i class="icofont-notice"></i> All Notices
                        <div class="float-end">
                            <a href="notices.php?action=add" class="btn btn-sm btn-primary">
                                <i class="icofont-plus"></i> Add New Notice
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered datatable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Status</th>
                                        <th>File</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($notices as $notice): ?>
                                    <tr>
                                        <td><?= $notice['id'] ?></td>
                                        <td><strong><?= $notice['title'] ?></strong></td>
                                        <td>
                                            <a href="notices.php?action=toggle&id=<?= $notice['id'] ?>" class="toggle-status">
                                                <i class="icofont-<?= $notice['status'] === 'active' ? 'check-circled' : 'close-circled' ?>" 
                                                   style="color:<?= $notice['status'] === 'active' ? '#28a745' : '#dc3545' ?>; font-size:24px;"></i>
                                            </a>
                                            <span class="badge bg-<?= $notice['status'] === 'active' ? 'success' : 'danger' ?>">
                                                <?= ucfirst($notice['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($notice['file']): ?>
                                            <a href="<?= ASSETS_URL ?>uploads/notices/<?= $notice['file'] ?>" target="_blank" class="btn btn-sm btn-info">
                                                <i class="icofont-download"></i>
                                            </a>
                                            <?php else: ?>
                                            <span class="text-muted">No file</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= date('d M Y', strtotime($notice['created_at'])) ?></td>
                                        <td>
                                            <a href="notices.php?action=edit&id=<?= $notice['id'] ?>" class="btn btn-sm btn-info">
                                                <i class="icofont-edit"></i>
                                            </a>
                                            <a href="notices.php?action=delete&id=<?= $notice['id'] ?>" 
                                               class="btn btn-sm btn-danger delete-btn"
                                               data-title="Delete Notice"
                                               data-text="Are you sure you want to delete this notice?">
                                                <i class="icofont-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($notices)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center">No notices found</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <script src="<?= ASSETS_URL ?>plugins/js/jquery.min.js"></script>
    <script src="<?= ASSETS_URL ?>plugins/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="../assets/js/admin-script.js"></script>
</body>
</html> 
