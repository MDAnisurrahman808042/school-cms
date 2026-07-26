<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if (!isLoggedIn() || !hasRole('admin')) {
    redirect('../login.php');
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings = $_POST['settings'];
    foreach ($settings as $key => $value) {
        updateSetting($key, sanitize($value));
    }
    $message = 'Settings updated successfully!';
}

// Get all settings
$settings = $pdo->query("SELECT * FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - <?= getSetting('site_name') ?></title>
    <link rel="stylesheet" href="<?= ASSETS_URL ?>plugins/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/css/admin-style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icofont/1.0.1/css/icofont.min.css" />
</head>
<body>
    <div class="admin-wrapper">
        <aside class="admin-sidebar" id="sidebar">
            <div class="sidebar-brand">
                <h4><?= getSetting('site_name') ?></h4>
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
                    <li><a href="blog.php"><i class="icofont-blog"></i> Blog</a></li>
                    <li><a href="../profile.php"><i class="icofont-user"></i> Profile</a></li>
                    <li class="active"><a href="settings.php"><i class="icofont-settings"></i> Settings</a></li>
                    <li><a href="../logout.php"><i class="icofont-logout"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="admin-main">
            <header class="admin-header">
                <div class="header-left">
                    <button class="sidebar-toggle" id="sidebarToggle"><i class="icofont-navigation-menu"></i></button>
                    <h2>Settings</h2>
                </div>
                <div class="admin-user">
                    <span><i class="icofont-user"></i> <?= $_SESSION['full_name'] ?></span>
                    <span class="badge"><?= $_SESSION['role'] ?></span>
                </div>
            </header>

            <section class="admin-content">
                <?php if ($message): ?>
                <div class="alert alert-success"><?= $message ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header"><i class="icofont-settings"></i> Site Settings</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Site Name</label>
                                        <input type="text" name="settings[site_name]" class="form-control" value="<?= $settings['site_name'] ?? '' ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Site Logo</label>
                                        <input type="text" name="settings[site_logo]" class="form-control" value="<?= $settings['site_logo'] ?? '' ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Site Email</label>
                                        <input type="email" name="settings[site_email]" class="form-control" value="<?= $settings['site_email'] ?? '' ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Site Phone</label>
                                        <input type="text" name="settings[site_phone]" class="form-control" value="<?= $settings['site_phone'] ?? '' ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Address</label>
                                <input type="text" name="settings[address]" class="form-control" value="<?= $settings['address'] ?? '' ?>">
                            </div>
                            <div class="form-group">
                                <label>About Content</label>
                                <textarea name="settings[about_content]" class="form-control" rows="4"><?= $settings['about_content'] ?? '' ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>About Image URL</label>
                                <input type="text" name="settings[about_image]" class="form-control" value="<?= $settings['about_image'] ?? '' ?>">
                            </div>
                            <div class="form-group">
                                <label>Hero Title</label>
                                <input type="text" name="settings[hero_title]" class="form-control" value="<?= $settings['hero_title'] ?? '' ?>">
                            </div>
                            <div class="form-group">
                                <label>Footer Text</label>
                                <input type="text" name="settings[footer_text]" class="form-control" value="<?= $settings['footer_text'] ?? '' ?>">
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Facebook URL</label>
                                        <input type="text" name="settings[facebook_url]" class="form-control" value="<?= $settings['facebook_url'] ?? '' ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>YouTube URL</label>
                                        <input type="text" name="settings[youtube_url]" class="form-control" value="<?= $settings['youtube_url'] ?? '' ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>LinkedIn URL</label>
                                        <input type="text" name="settings[linkedin_url]" class="form-control" value="<?= $settings['linkedin_url'] ?? '' ?>">
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="icofont-save"></i> Save Settings</button>
                        </form>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script src="<?= ASSETS_URL ?>plugins/js/jquery.min.js"></script>
    <script src="<?= ASSETS_URL ?>plugins/js/bootstrap.min.js"></script>
    <script src="../assets/js/admin-script.js"></script>
</body>
</html>