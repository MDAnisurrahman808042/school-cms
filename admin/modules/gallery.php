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

// Delete gallery item
if ($action === 'delete' && $id > 0) {
    $stmt = $pdo->prepare("SELECT image FROM gallery WHERE id = ?");
    $stmt->execute([$id]);
    $gallery = $stmt->fetch();
    
    if ($gallery && $gallery['image']) {
        deleteFile(UPLOAD_DIR . 'gallery/' . $gallery['image']);
    }
    
    $stmt = $pdo->prepare("DELETE FROM gallery WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = 'Gallery item deleted successfully!';
    } else {
        $error = 'Failed to delete gallery item!';
    }
    $action = 'list';
}

// Get gallery data for edit
$gallery_data = null;
if (($action === 'edit') && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM gallery WHERE id = ?");
    $stmt->execute([$id]);
    $gallery_data = $stmt->fetch();
    if (!$gallery_data) {
        $action = 'list';
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $type = sanitize($_POST['type']);
    $gallery_id = isset($_POST['gallery_id']) ? (int)$_POST['gallery_id'] : 0;
    
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = UPLOAD_DIR . 'gallery/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $upload_result = uploadFile($_FILES['image'], $upload_dir, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'mp4', 'webm']);
        if (isset($upload_result['success'])) {
            $image_name = $upload_result['file_name'];
        } else {
            $error = $upload_result['error'];
        }
    }
    
    if (empty($error)) {
        if ($gallery_id > 0) {
            if ($image_name) {
                if ($gallery_data && $gallery_data['image']) {
                    deleteFile(UPLOAD_DIR . 'gallery/' . $gallery_data['image']);
                }
                $sql = "UPDATE gallery SET title = ?, type = ?, image = ? WHERE id = ?";
                $params = [$title, $type, $image_name, $gallery_id];
            } else {
                $sql = "UPDATE gallery SET title = ?, type = ? WHERE id = ?";
                $params = [$title, $type, $gallery_id];
            }
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute($params)) {
                $message = 'Gallery item updated successfully!';
            } else {
                $error = 'Failed to update gallery item!';
            }
        } else {
            $sql = "INSERT INTO gallery (title, type, image) VALUES (?, ?, ?)";
            $params = [$title, $type, $image_name];
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute($params)) {
                $message = 'Gallery item added successfully!';
                $action = 'list';
            } else {
                $error = 'Failed to add gallery item!';
            }
        }
    }
}

$gallery_items = $pdo->query("SELECT * FROM gallery ORDER BY id DESC")->fetchAll();

$page_title = $action === 'add' ? 'Add Gallery Item' : ($action === 'edit' ? 'Edit Gallery Item' : 'Manage Gallery');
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
                    <li class="active"><a href="gallery.php"><i class="icofont-gallery"></i> Gallery</a></li>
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
                        <i class="icofont-edit"></i> <?= $action === 'add' ? 'Add New Gallery Item' : 'Edit Gallery Item' ?>
                        <a href="gallery.php" class="btn btn-sm btn-secondary float-end"><i class="icofont-arrow-left"></i> Back</a>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data" class="validate-form">
                            <?php if ($action === 'edit'): ?>
                            <input type="hidden" name="gallery_id" value="<?= $gallery_data['id'] ?>">
                            <?php endif; ?>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Title</label>
                                        <input type="text" name="title" class="form-control" 
                                               value="<?= $gallery_data['title'] ?? '' ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Type <span class="text-danger">*</span></label>
                                        <select name="type" class="form-control required" required>
                                            <option value="image" <?= isset($gallery_data['type']) && $gallery_data['type'] == 'image' ? 'selected' : '' ?>>Image</option>
                                            <option value="video" <?= isset($gallery_data['type']) && $gallery_data['type'] == 'video' ? 'selected' : '' ?>>Video</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>File (Image/Video) <span class="text-danger">*</span></label>
                                <?php if ($action === 'edit' && $gallery_data['image']): ?>
                                <div class="mb-2">
                                    <?php if ($gallery_data['type'] === 'image'): ?>
                                    <img src="<?= ASSETS_URL ?>uploads/gallery/<?= $gallery_data['image'] ?>" 
                                         alt="Current Image" style="max-height:150px; border-radius:5px;">
                                    <?php else: ?>
                                    <video src="<?= ASSETS_URL ?>uploads/gallery/<?= $gallery_data['image'] ?>" 
                                           style="max-height:150px; border-radius:5px;" controls></video>
                                    <?php endif; ?>
                                    <br>
                                    <small class="text-muted">Current file. Upload new to replace.</small>
                                </div>
                                <?php endif; ?>
                                <input type="file" name="image" class="form-control image-upload" data-preview="#imagePreview" 
                                       accept="image/*,video/*" <?= $action === 'add' ? 'required' : '' ?>>
                                <img id="imagePreview" src="#" alt="Preview" style="max-height:150px; display:none; margin-top:10px; border-radius:5px;">
                            </div>
                            
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="icofont-save"></i> <?= $action === 'add' ? 'Add Item' : 'Update Item' ?>
                                </button>
                                <a href="gallery.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <?php else: ?>
                <div class="card">
                    <div class="card-header">
                        <i class="icofont-gallery"></i> All Gallery Items
                        <div class="float-end">
                            <a href="gallery.php?action=add" class="btn btn-sm btn-primary">
                                <i class="icofont-plus"></i> Add New Item
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($gallery_items as $item): ?>
                            <div class="col-md-3 col-sm-6 mb-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <?php if ($item['type'] === 'image'): ?>
                                        <img src="<?= ASSETS_URL ?>uploads/gallery/<?= $item['image'] ?>" 
                                             alt="<?= $item['title'] ?>" style="width:100%; height:150px; object-fit:cover; border-radius:5px;">
                                        <?php else: ?>
                                        <video src="<?= ASSETS_URL ?>uploads/gallery/<?= $item['image'] ?>" 
                                               style="width:100%; height:150px; object-fit:cover; border-radius:5px;" controls></video>
                                        <?php endif; ?>
                                        <p class="mt-2"><strong><?= $item['title'] ?></strong></p>
                                        <p><span class="badge bg-<?= $item['type'] === 'image' ? 'info' : 'warning' ?>"><?= ucfirst($item['type']) ?></span></p>
                                        <div>
                                            <a href="gallery.php?action=edit&id=<?= $item['id'] ?>" class="btn btn-sm btn-info">
                                                <i class="icofont-edit"></i>
                                            </a>
                                            <a href="gallery.php?action=delete&id=<?= $item['id'] ?>" 
                                               class="btn btn-sm btn-danger delete-btn"
                                               data-title="Delete Gallery Item"
                                               data-text="Are you sure you want to delete this item?">
                                                <i class="icofont-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php if (empty($gallery_items)): ?>
                            <div class="col-12">
                                <div class="alert alert-info">No gallery items found</div>
                            </div>
                            <?php endif; ?>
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
