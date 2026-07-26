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
    $stmt = $pdo->prepare("SELECT status FROM sliders WHERE id = ?");
    $stmt->execute([$id]);
    $slider = $stmt->fetch();
    if ($slider) {
        $new_status = $slider['status'] === 'active' ? 'inactive' : 'active';
        $stmt = $pdo->prepare("UPDATE sliders SET status = ? WHERE id = ?");
        if ($stmt->execute([$new_status, $id])) {
            echo json_encode(['success' => true, 'status' => $new_status]);
            exit;
        }
    }
    echo json_encode(['success' => false]);
    exit;
}

// Delete slider
if ($action === 'delete' && $id > 0) {
    $stmt = $pdo->prepare("SELECT image FROM sliders WHERE id = ?");
    $stmt->execute([$id]);
    $slider = $stmt->fetch();
    
    if ($slider && $slider['image']) {
        deleteFile(UPLOAD_DIR . 'sliders/' . $slider['image']);
    }
    
    $stmt = $pdo->prepare("DELETE FROM sliders WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = 'Slider deleted successfully!';
    } else {
        $error = 'Failed to delete slider!';
    }
    $action = 'list';
}

// Get slider data for edit
$slider_data = null;
if (($action === 'edit') && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM sliders WHERE id = ?");
    $stmt->execute([$id]);
    $slider_data = $stmt->fetch();
    if (!$slider_data) {
        $action = 'list';
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $link = sanitize($_POST['link']);
    $status = sanitize($_POST['status']);
    $slider_id = isset($_POST['slider_id']) ? (int)$_POST['slider_id'] : 0;
    
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = UPLOAD_DIR . 'sliders/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $upload_result = uploadFile($_FILES['image'], $upload_dir, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
        if (isset($upload_result['success'])) {
            $image_name = $upload_result['file_name'];
        } else {
            $error = $upload_result['error'];
        }
    }
    
    if (empty($error)) {
        if ($slider_id > 0) {
            if ($image_name) {
                if ($slider_data && $slider_data['image']) {
                    deleteFile(UPLOAD_DIR . 'sliders/' . $slider_data['image']);
                }
                $sql = "UPDATE sliders SET title = ?, link = ?, status = ?, image = ? WHERE id = ?";
                $params = [$title, $link, $status, $image_name, $slider_id];
            } else {
                $sql = "UPDATE sliders SET title = ?, link = ?, status = ? WHERE id = ?";
                $params = [$title, $link, $status, $slider_id];
            }
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute($params)) {
                $message = 'Slider updated successfully!';
            } else {
                $error = 'Failed to update slider!';
            }
        } else {
            $sql = "INSERT INTO sliders (title, link, status, image) VALUES (?, ?, ?, ?)";
            $params = [$title, $link, $status, $image_name];
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute($params)) {
                $message = 'Slider added successfully!';
                $action = 'list';
            } else {
                $error = 'Failed to add slider!';
            }
        }
    }
}

$sliders = $pdo->query("SELECT * FROM sliders ORDER BY id DESC")->fetchAll();

$page_title = $action === 'add' ? 'Add Slider' : ($action === 'edit' ? 'Edit Slider' : 'Manage Sliders');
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
                    <li><a href="notices.php"><i class="icofont-notice"></i> Notices</a></li>
                    <li><a href="gallery.php"><i class="icofont-gallery"></i> Gallery</a></li>
                    <li class="active"><a href="sliders.php"><i class="icofont-slider"></i> Sliders</a></li>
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
                        <i class="icofont-edit"></i> <?= $action === 'add' ? 'Add New Slider' : 'Edit Slider' ?>
                        <a href="sliders.php" class="btn btn-sm btn-secondary float-end"><i class="icofont-arrow-left"></i> Back</a>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data" class="validate-form">
                            <?php if ($action === 'edit'): ?>
                            <input type="hidden" name="slider_id" value="<?= $slider_data['id'] ?>">
                            <?php endif; ?>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Title</label>
                                        <input type="text" name="title" class="form-control" 
                                               value="<?= $slider_data['title'] ?? '' ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Link URL</label>
                                        <input type="url" name="link" class="form-control" 
                                               value="<?= $slider_data['link'] ?? '' ?>" placeholder="https://example.com">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Slider Image <span class="text-danger">*</span></label>
                                        <?php if ($action === 'edit' && $slider_data['image']): ?>
                                        <div class="mb-2">
                                            <img src="<?= ASSETS_URL ?>uploads/sliders/<?= $slider_data['image'] ?>" 
                                                 alt="Current Image" style="max-height:150px; border-radius:5px;">
                                            <br>
                                            <small class="text-muted">Current image. Upload new to replace.</small>
                                        </div>
                                        <?php endif; ?>
                                        <input type="file" name="image" class="form-control image-upload" data-preview="#imagePreview" 
                                               accept="image/*" <?= $action === 'add' ? 'required' : '' ?>>
                                        <img id="imagePreview" src="#" alt="Preview" style="max-height:150px; display:none; margin-top:10px; border-radius:5px;">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select name="status" class="form-control">
                                            <option value="active" <?= isset($slider_data['status']) && $slider_data['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                                            <option value="inactive" <?= isset($slider_data['status']) && $slider_data['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="icofont-save"></i> <?= $action === 'add' ? 'Add Slider' : 'Update Slider' ?>
                                </button>
                                <a href="sliders.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <?php else: ?>
                <div class="card">
                    <div class="card-header">
                        <i class="icofont-slider"></i> All Sliders
                        <div class="float-end">
                            <a href="sliders.php?action=add" class="btn btn-sm btn-primary">
                                <i class="icofont-plus"></i> Add New Slider
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered datatable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Link</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($sliders as $slider): ?>
                                    <tr>
                                        <td><?= $slider['id'] ?></td>
                                        <td>
                                            <img src="<?= ASSETS_URL ?>uploads/sliders/<?= $slider['image'] ?>" 
                                                 alt="<?= $slider['title'] ?>" style="width:100px; height:50px; object-fit:cover; border-radius:5px;">
                                        </td>
                                        <td><strong><?= $slider['title'] ?></strong></td>
                                        <td>
                                            <a href="<?= $slider['link'] ?>" target="_blank"><?= $slider['link'] ?></a>
                                        </td>
                                        <td>
                                            <a href="sliders.php?action=toggle&id=<?= $slider['id'] ?>" class="toggle-status">
                                                <i class="icofont-<?= $slider['status'] === 'active' ? 'check-circled' : 'close-circled' ?>" 
                                                   style="color:<?= $slider['status'] === 'active' ? '#28a745' : '#dc3545' ?>; font-size:24px;"></i>
                                            </a>
                                            <span class="badge bg-<?= $slider['status'] === 'active' ? 'success' : 'danger' ?>">
                                                <?= ucfirst($slider['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="sliders.php?action=edit&id=<?= $slider['id'] ?>" class="btn btn-sm btn-info">
                                                <i class="icofont-edit"></i>
                                            </a>
                                            <a href="sliders.php?action=delete&id=<?= $slider['id'] ?>" 
                                               class="btn btn-sm btn-danger delete-btn"
                                               data-title="Delete Slider"
                                               data-text="Are you sure you want to delete this slider?">
                                                <i class="icofont-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($sliders)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center">No sliders found</td>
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
