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

// Delete committee member
if ($action === 'delete' && $id > 0) {
    $stmt = $pdo->prepare("SELECT image FROM committee_members WHERE id = ?");
    $stmt->execute([$id]);
    $member = $stmt->fetch();
    
    if ($member && $member['image']) {
        deleteFile(UPLOAD_DIR . 'committee/' . $member['image']);
    }
    
    $stmt = $pdo->prepare("DELETE FROM committee_members WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = 'Committee member deleted successfully!';
    } else {
        $error = 'Failed to delete committee member!';
    }
    $action = 'list';
}

// Get committee data for edit
$committee_data = null;
if (($action === 'edit') && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM committee_members WHERE id = ?");
    $stmt->execute([$id]);
    $committee_data = $stmt->fetch();
    if (!$committee_data) {
        $action = 'list';
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $designation = sanitize($_POST['designation']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $facebook = sanitize($_POST['facebook']);
    $linkedin = sanitize($_POST['linkedin']);
    $join_date = sanitize($_POST['join_date']);
    $tenure_end = sanitize($_POST['tenure_end']);
    $member_id = isset($_POST['member_id']) ? (int)$_POST['member_id'] : 0;
    
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = UPLOAD_DIR . 'committee/';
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
        if ($member_id > 0) {
            if ($image_name) {
                if ($committee_data && $committee_data['image']) {
                    deleteFile(UPLOAD_DIR . 'committee/' . $committee_data['image']);
                }
                $sql = "UPDATE committee_members SET name = ?, designation = ?, phone = ?, email = ?, facebook = ?, linkedin = ?, join_date = ?, tenure_end = ?, image = ? WHERE id = ?";
                $params = [$name, $designation, $phone, $email, $facebook, $linkedin, $join_date, $tenure_end, $image_name, $member_id];
            } else {
                $sql = "UPDATE committee_members SET name = ?, designation = ?, phone = ?, email = ?, facebook = ?, linkedin = ?, join_date = ?, tenure_end = ? WHERE id = ?";
                $params = [$name, $designation, $phone, $email, $facebook, $linkedin, $join_date, $tenure_end, $member_id];
            }
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute($params)) {
                $message = 'Committee member updated successfully!';
            } else {
                $error = 'Failed to update committee member!';
            }
        } else {
            $sql = "INSERT INTO committee_members (name, designation, phone, email, facebook, linkedin, join_date, tenure_end, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $params = [$name, $designation, $phone, $email, $facebook, $linkedin, $join_date, $tenure_end, $image_name];
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute($params)) {
                $message = 'Committee member added successfully!';
                $action = 'list';
            } else {
                $error = 'Failed to add committee member!';
            }
        }
    }
}

$committee = $pdo->query("SELECT * FROM committee_members ORDER BY id DESC")->fetchAll();

$page_title = $action === 'add' ? 'Add Committee Member' : ($action === 'edit' ? 'Edit Committee Member' : 'Manage Committee');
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
                    <li><a href="sliders.php"><i class="icofont-slider"></i> Sliders</a></li>
                    <li class="active"><a href="committee.php"><i class="icofont-users-social"></i> Committee</a></li>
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
                        <i class="icofont-edit"></i> <?= $action === 'add' ? 'Add New Committee Member' : 'Edit Committee Member' ?>
                        <a href="committee.php" class="btn btn-sm btn-secondary float-end"><i class="icofont-arrow-left"></i> Back</a>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data" class="validate-form">
                            <?php if ($action === 'edit'): ?>
                            <input type="hidden" name="member_id" value="<?= $committee_data['id'] ?>">
                            <?php endif; ?>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control required" 
                                               value="<?= $committee_data['name'] ?? '' ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Designation <span class="text-danger">*</span></label>
                                        <input type="text" name="designation" class="form-control required" 
                                               value="<?= $committee_data['designation'] ?? '' ?>" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input type="text" name="phone" class="form-control" 
                                               value="<?= $committee_data['phone'] ?? '' ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" name="email" class="form-control" 
                                               value="<?= $committee_data['email'] ?? '' ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Facebook URL</label>
                                        <input type="url" name="facebook" class="form-control" 
                                               value="<?= $committee_data['facebook'] ?? '' ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>LinkedIn URL</label>
                                        <input type="url" name="linkedin" class="form-control" 
                                               value="<?= $committee_data['linkedin'] ?? '' ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Join Date</label>
                                        <input type="date" name="join_date" class="form-control datepicker" 
                                               value="<?= $committee_data['join_date'] ?? '' ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tenure End</label>
                                        <input type="date" name="tenure_end" class="form-control datepicker" 
                                               value="<?= $committee_data['tenure_end'] ?? '' ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Profile Image</label>
                                <?php if ($action === 'edit' && $committee_data['image']): ?>
                                <div class="mb-2">
                                    <img src="<?= ASSETS_URL ?>uploads/committee/<?= $committee_data['image'] ?>" 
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
                                    <i class="icofont-save"></i> <?= $action === 'add' ? 'Add Member' : 'Update Member' ?>
                                </button>
                                <a href="committee.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <?php else: ?>
                <div class="card">
                    <div class="card-header">
                        <i class="icofont-users-social"></i> All Committee Members
                        <div class="float-end">
                            <a href="committee.php?action=add" class="btn btn-sm btn-primary">
                                <i class="icofont-plus"></i> Add New Member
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
                                        <th>Name</th>
                                        <th>Designation</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($committee as $member): ?>
                                    <tr>
                                        <td><?= $member['id'] ?></td>
                                        <td>
                                            <img src="<?= $member['image'] ? ASSETS_URL . 'uploads/committee/' . $member['image'] : ASSETS_URL . 'images/no-image.png' ?>" 
                                                 alt="<?= $member['name'] ?>" style="width:50px; height:50px; object-fit:cover; border-radius:50%;">
                                        </td>
                                        <td><strong><?= $member['name'] ?></strong></td>
                                        <td><?= $member['designation'] ?></td>
                                        <td><?= $member['phone'] ?></td>
                                        <td><?= $member['email'] ?></td>
                                        <td>
                                            <a href="committee.php?action=edit&id=<?= $member['id'] ?>" class="btn btn-sm btn-info">
                                                <i class="icofont-edit"></i>
                                            </a>
                                            <a href="committee.php?action=delete&id=<?= $member['id'] ?>" 
                                               class="btn btn-sm btn-danger delete-btn"
                                               data-title="Delete Committee Member"
                                               data-text="Are you sure you want to delete this member?">
                                                <i class="icofont-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($committee)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No committee members found</td>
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
