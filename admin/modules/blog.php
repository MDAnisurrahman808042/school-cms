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

// Delete blog
if ($action === 'delete' && $id > 0) {
    $stmt = $pdo->prepare("SELECT image FROM blogs WHERE id = ?");
    $stmt->execute([$id]);
    $blog = $stmt->fetch();
    
    if ($blog && $blog['image']) {
        deleteFile(UPLOAD_DIR . 'blogs/' . $blog['image']);
    }
    
    $stmt = $pdo->prepare("DELETE FROM blogs WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = 'Blog deleted successfully!';
    } else {
        $error = 'Failed to delete blog!';
    }
    $action = 'list';
}

// Get blog data for edit
$blog_data = null;
if (($action === 'edit') && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
    $stmt->execute([$id]);
    $blog_data = $stmt->fetch();
    if (!$blog_data) {
        $action = 'list';
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $content = $_POST['content']; // Don't sanitize HTML content
    $author = sanitize($_POST['author']);
    $blog_id = isset($_POST['blog_id']) ? (int)$_POST['blog_id'] : 0;
    
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = UPLOAD_DIR . 'blogs/';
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
        if ($blog_id > 0) {
            if ($image_name) {
                if ($blog_data && $blog_data['image']) {
                    deleteFile(UPLOAD_DIR . 'blogs/' . $blog_data['image']);
                }
                $sql = "UPDATE blogs SET title = ?, content = ?, author = ?, image = ? WHERE id = ?";
                $params = [$title, $content, $author, $image_name, $blog_id];
            } else {
                $sql = "UPDATE blogs SET title = ?, content = ?, author = ? WHERE id = ?";
                $params = [$title, $content, $author, $blog_id];
            }
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute($params)) {
                $message = 'Blog updated successfully!';
            } else {
                $error = 'Failed to update blog!';
            }
        } else {
            $sql = "INSERT INTO blogs (title, content, author, image) VALUES (?, ?, ?, ?)";
            $params = [$title, $content, $author, $image_name];
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute($params)) {
                $message = 'Blog added successfully!';
                $action = 'list';
            } else {
                $error = 'Failed to add blog!';
            }
        }
    }
}

$blogs = $pdo->query("SELECT * FROM blogs ORDER BY id DESC")->fetchAll();

$page_title = $action === 'add' ? 'Add Blog' : ($action === 'edit' ? 'Edit Blog' : 'Manage Blogs');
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
    <!-- Summernote -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs5.min.css">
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
                    <li><a href="sliders.php"><i class="icofont-slider"></i> Sliders</a></li>
                    <li><a href="committee.php"><i class="icofont-users-social"></i> Committee</a></li>
                    <li class="active"><a href="blog.php"><i class="icofont-blog"></i> Blog</a></li>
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
                        <i class="icofont-edit"></i> <?= $action === 'add' ? 'Add New Blog' : 'Edit Blog' ?>
                        <a href="blog.php" class="btn btn-sm btn-secondary float-end"><i class="icofont-arrow-left"></i> Back</a>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data" class="validate-form">
                            <?php if ($action === 'edit'): ?>
                            <input type="hidden" name="blog_id" value="<?= $blog_data['id'] ?>">
                            <?php endif; ?>
                            
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>Title <span class="text-danger">*</span></label>
                                        <input type="text" name="title" class="form-control required" 
                                               value="<?= $blog_data['title'] ?? '' ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Author</label>
                                        <input type="text" name="author" class="form-control" 
                                               value="<?= $blog_data['author'] ?? $_SESSION['full_name'] ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Content <span class="text-danger">*</span></label>
                                <textarea name="content" class="form-control summernote" required><?= $blog_data['content'] ?? '' ?></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label>Featured Image</label>
                                <?php if ($action === 'edit' && $blog_data['image']): ?>
                                <div class="mb-2">
                                    <img src="<?= ASSETS_URL ?>uploads/blogs/<?= $blog_data['image'] ?>" 
                                         alt="Current Image" style="max-height:150px; border-radius:5px;">
                                    <br>
                                    <small class="text-muted">Current image. Upload new to replace.</small>
                                </div>
                                <?php endif; ?>
                                <input type="file" name="image" class="form-control image-upload" data-preview="#imagePreview" accept="image/*">
                                <img id="imagePreview" src="#" alt="Preview" style="max-height:150px; display:none; margin-top:10px; border-radius:5px;">
                            </div>
                            
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="icofont-save"></i> <?= $action === 'add' ? 'Publish Blog' : 'Update Blog' ?>
                                </button>
                                <a href="blog.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <?php else: ?>
                <div class="card">
                    <div class="card-header">
                        <i class="icofont-blog"></i> All Blogs
                        <div class="float-end">
                            <a href="blog.php?action=add" class="btn btn-sm btn-primary">
                                <i class="icofont-plus"></i> Add New Blog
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
                                        <th>Author</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($blogs as $blog): ?>
                                    <tr>
                                        <td><?= $blog['id'] ?></td>
                                        <td>
                                            <img src="<?= $blog['image'] ? ASSETS_URL . 'uploads/blogs/' . $blog['image'] : ASSETS_URL . 'images/no-image.png' ?>" 
                                                 alt="<?= $blog['title'] ?>" style="width:50px; height:50px; object-fit:cover; border-radius:5px;">
                                        </td>
                                        <td><strong><?= substr($blog['title'], 0, 50) ?></strong></td>
                                        <td><?= $blog['author'] ?></td>
                                        <td><?= date('d M Y', strtotime($blog['created_at'])) ?></td>
                                        <td>
                                            <a href="blog.php?action=edit&id=<?= $blog['id'] ?>" class="btn btn-sm btn-info">
                                                <i class="icofont-edit"></i>
                                            </a>
                                            <a href="blog.php?action=delete&id=<?= $blog['id'] ?>" 
                                               class="btn btn-sm btn-danger delete-btn"
                                               data-title="Delete Blog"
                                               data-text="Are you sure you want to delete this blog?">
                                                <i class="icofont-trash"></i>
                                            </a>
                                            <a href="<?= SITE_URL ?>blog-details.php?id=<?= $blog['id'] ?>" target="_blank" class="btn btn-sm btn-success">
                                                <i class="icofont-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($blogs)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center">No blogs found</td>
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
    <!-- Summernote -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs5.min.js"></script>
    <script src="../assets/js/admin-script.js"></script>
</body>
</html>
