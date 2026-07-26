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

// Delete student
if ($action === 'delete' && $id > 0) {
    $stmt = $pdo->prepare("SELECT image FROM students WHERE id = ?");
    $stmt->execute([$id]);
    $student = $stmt->fetch();
    
    if ($student && $student['image']) {
        deleteFile(UPLOAD_DIR . 'students/' . $student['image']);
    }
    
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = 'Student deleted successfully!';
    } else {
        $error = 'Failed to delete student!';
    }
    $action = 'list';
}

// Get student data for edit
$student_data = null;
if (($action === 'edit') && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$id]);
    $student_data = $stmt->fetch();
    if (!$student_data) {
        $action = 'list';
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $class = sanitize($_POST['class']);
    $roll = sanitize($_POST['roll']);
    $year = sanitize($_POST['year']);
    $student_id = isset($_POST['student_id']) ? (int)$_POST['student_id'] : 0;
    
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = UPLOAD_DIR . 'students/';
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
        if ($student_id > 0) {
            if ($image_name) {
                if ($student_data && $student_data['image']) {
                    deleteFile(UPLOAD_DIR . 'students/' . $student_data['image']);
                }
                $sql = "UPDATE students SET name = ?, class = ?, roll = ?, year = ?, image = ? WHERE id = ?";
                $params = [$name, $class, $roll, $year, $image_name, $student_id];
            } else {
                $sql = "UPDATE students SET name = ?, class = ?, roll = ?, year = ? WHERE id = ?";
                $params = [$name, $class, $roll, $year, $student_id];
            }
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute($params)) {
                $message = 'Student updated successfully!';
            } else {
                $error = 'Failed to update student!';
            }
        } else {
            $sql = "INSERT INTO students (name, class, roll, year, image) VALUES (?, ?, ?, ?, ?)";
            $params = [$name, $class, $roll, $year, $image_name];
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute($params)) {
                $message = 'Student added successfully!';
                $action = 'list';
            } else {
                $error = 'Failed to add student!';
            }
        }
    }
}

$students = $pdo->query("SELECT * FROM students ORDER BY id DESC")->fetchAll();

// Get unique classes for filter
$classes = $pdo->query("SELECT DISTINCT class FROM students ORDER BY class")->fetchAll();

$page_title = $action === 'add' ? 'Add Student' : ($action === 'edit' ? 'Edit Student' : 'Manage Students');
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
                    <li class="active"><a href="students.php"><i class="icofont-students"></i> Students</a></li>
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
                        <i class="icofont-edit"></i> <?= $action === 'add' ? 'Add New Student' : 'Edit Student' ?>
                        <a href="students.php" class="btn btn-sm btn-secondary float-end"><i class="icofont-arrow-left"></i> Back</a>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data" class="validate-form">
                            <?php if ($action === 'edit'): ?>
                            <input type="hidden" name="student_id" value="<?= $student_data['id'] ?>">
                            <?php endif; ?>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Student Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control required" 
                                               value="<?= $student_data['name'] ?? '' ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Class <span class="text-danger">*</span></label>
                                        <select name="class" class="form-control required" required>
                                            <option value="">Select Class</option>
                                            <option value="Six" <?= isset($student_data['class']) && $student_data['class'] == 'Six' ? 'selected' : '' ?>>Six</option>
                                            <option value="Seven" <?= isset($student_data['class']) && $student_data['class'] == 'Seven' ? 'selected' : '' ?>>Seven</option>
                                            <option value="Eight" <?= isset($student_data['class']) && $student_data['class'] == 'Eight' ? 'selected' : '' ?>>Eight</option>
                                            <option value="Nine" <?= isset($student_data['class']) && $student_data['class'] == 'Nine' ? 'selected' : '' ?>>Nine</option>
                                            <option value="Ten" <?= isset($student_data['class']) && $student_data['class'] == 'Ten' ? 'selected' : '' ?>>Ten</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Roll Number</label>
                                        <input type="text" name="roll" class="form-control" 
                                               value="<?= $student_data['roll'] ?? '' ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Year</label>
                                        <input type="text" name="year" class="form-control" 
                                               value="<?= $student_data['year'] ?? date('Y') ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Student Image</label>
                                <?php if ($action === 'edit' && $student_data['image']): ?>
                                <div class="mb-2">
                                    <img src="<?= ASSETS_URL ?>uploads/students/<?= $student_data['image'] ?>" 
                                         alt="Current Image" style="max-height:100px; border-radius:5px;">
                                    <br>
                                    <small class="text-muted">Current image. Upload new to replace.</small>
                                </div>
                                <?php endif; ?>
                                <input type="file" name="image" class="form-control image-upload" data-preview="#imagePreview" accept="image/*">
                                <img id="imagePreview" src="#" alt="Preview" style="max-height:150px; display:none; margin-top:10px; border-radius:5px;">
                            </div>
                            
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="icofont-save"></i> <?= $action === 'add' ? 'Add Student' : 'Update Student' ?>
                                </button>
                                <a href="students.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <?php else: ?>
                <div class="card">
                    <div class="card-header">
                        <i class="icofont-students"></i> All Students
                        <div class="float-end">
                            <a href="students.php?action=add" class="btn btn-sm btn-primary">
                                <i class="icofont-plus"></i> Add New Student
                            </a>
                            <button class="btn btn-sm btn-success export-csv" data-table="#studentTable" data-filename="students.csv">
                                <i class="icofont-file-excel"></i> Export CSV
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered datatable" id="studentTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Class</th>
                                        <th>Roll</th>
                                        <th>Year</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td><?= $student['id'] ?></td>
                                        <td>
                                            <img src="<?= $student['image'] ? ASSETS_URL . 'uploads/students/' . $student['image'] : ASSETS_URL . 'images/no-image.png' ?>" 
                                                 alt="<?= $student['name'] ?>" style="width:50px; height:50px; object-fit:cover; border-radius:50%;">
                                        </td>
                                        <td><strong><?= $student['name'] ?></strong></td>
                                        <td><?= $student['class'] ?></td>
                                        <td><?= $student['roll'] ?></td>
                                        <td><?= $student['year'] ?></td>
                                        <td>
                                            <a href="students.php?action=edit&id=<?= $student['id'] ?>" class="btn btn-sm btn-info">
                                                <i class="icofont-edit"></i>
                                            </a>
                                            <a href="students.php?action=delete&id=<?= $student['id'] ?>" 
                                               class="btn btn-sm btn-danger delete-btn"
                                               data-title="Delete Student"
                                               data-text="Are you sure you want to delete this student?">
                                                <i class="icofont-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($students)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No students found</td>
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
