 <?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

// Check if logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

// ============================================
// GET STATISTICS
// ============================================
$total_teachers = $pdo->query("SELECT COUNT(*) FROM teachers")->fetchColumn() ?: 0;
$total_students = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn() ?: 0;
$total_notices = $pdo->query("SELECT COUNT(*) FROM notices")->fetchColumn() ?: 0;
$total_blogs = $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn() ?: 0;
$total_gallery = $pdo->query("SELECT COUNT(*) FROM gallery")->fetchColumn() ?: 0;
$total_messages = $pdo->query("SELECT COUNT(*) FROM messages WHERE status = 'unread'")->fetchColumn() ?: 0;
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() ?: 0;
$total_committee = $pdo->query("SELECT COUNT(*) FROM committee_members")->fetchColumn() ?: 0;
$total_sliders = $pdo->query("SELECT COUNT(*) FROM sliders")->fetchColumn() ?: 0;

// ============================================
// GET RECENT ACTIVITIES
// ============================================
$recent_notices = $pdo->query("SELECT * FROM notices ORDER BY id DESC LIMIT 5")->fetchAll();
$recent_messages = $pdo->query("SELECT * FROM messages ORDER BY id DESC LIMIT 5")->fetchAll();
$recent_blogs = $pdo->query("SELECT * FROM blogs ORDER BY id DESC LIMIT 5")->fetchAll();
$recent_activities = $pdo->query("SELECT * FROM activity_logs ORDER BY id DESC LIMIT 10")->fetchAll();

// ============================================
// GET CLASS WISE STUDENT COUNT FOR CHART
// ============================================
$class_data = $pdo->query("SELECT class, COUNT(*) as count FROM students GROUP BY class")->fetchAll();
$class_labels = [];
$class_counts = [];
foreach ($class_data as $row) {
    $class_labels[] = $row['class'];
    $class_counts[] = $row['count'];
}

// ============================================
// GET MONTHLY BLOG POSTS FOR CHART
// ============================================
$monthly_blogs = $pdo->query("SELECT DATE_FORMAT(created_at, '%M') as month, COUNT(*) as count 
                              FROM blogs WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) 
                              GROUP BY MONTH(created_at) ORDER BY created_at")->fetchAll();
$blog_labels = [];
$blog_counts = [];
foreach ($monthly_blogs as $row) {
    $blog_labels[] = $row['month'];
    $blog_counts[] = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= getSetting('site_name') ?: 'School CMS' ?></title>
    <link rel="stylesheet" href="<?= ASSETS_URL ?>plugins/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/admin-style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icofont/1.0.1/css/icofont.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                    <li class="active"><a href="index.php"><i class="icofont-dashboard"></i> Dashboard</a></li>
                    <li><a href="modules/users.php"><i class="icofont-users"></i> Users</a></li>
                    <li><a href="modules/teachers.php"><i class="icofont-teacher"></i> Teachers</a></li>
                    <li><a href="modules/students.php"><i class="icofont-students"></i> Students</a></li>
                    <li><a href="modules/notices.php"><i class="icofont-notice"></i> Notices</a></li>
                    <li><a href="modules/gallery.php"><i class="icofont-gallery"></i> Gallery</a></li>
                    <li><a href="modules/sliders.php"><i class="icofont-slider"></i> Sliders</a></li>
                    <li><a href="modules/committee.php"><i class="icofont-users-social"></i> Committee</a></li>
                    <li><a href="modules/blog.php"><i class="icofont-blog"></i> Blog</a></li>
                    <li><a href="profile.php"><i class="icofont-user"></i> Profile</a></li>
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
                    <h2>Dashboard</h2>
                </div>
                <div class="admin-user">
                    <span><i class="icofont-user"></i> <?= $_SESSION['full_name'] ?></span>
                    <span class="badge"><?= $_SESSION['role'] ?></span>
                </div>
            </header>

            <section class="admin-content">
                <!-- ============================================ -->
                <!-- STATISTICS CARDS -->
                <!-- ============================================ -->
                <div class="row stats-row">
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                        <div class="stat-card primary">
                            <div class="stat-icon"><i class="icofont-teacher"></i></div>
                            <div class="stat-info">
                                <h3 class="counter"><?= $total_teachers ?></h3>
                                <p>Total Teachers</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                        <div class="stat-card success">
                            <div class="stat-icon"><i class="icofont-students"></i></div>
                            <div class="stat-info">
                                <h3 class="counter"><?= $total_students ?></h3>
                                <p>Total Students</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                        <div class="stat-card warning">
                            <div class="stat-icon"><i class="icofont-notice"></i></div>
                            <div class="stat-info">
                                <h3 class="counter"><?= $total_notices ?></h3>
                                <p>Total Notices</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                        <div class="stat-card info">
                            <div class="stat-icon"><i class="icofont-blog"></i></div>
                            <div class="stat-info">
                                <h3 class="counter"><?= $total_blogs ?></h3>
                                <p>Total Blogs</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row stats-row">
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                        <div class="stat-card danger">
                            <div class="stat-icon"><i class="icofont-gallery"></i></div>
                            <div class="stat-info">
                                <h3 class="counter"><?= $total_gallery ?></h3>
                                <p>Gallery Items</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                        <div class="stat-card dark">
                            <div class="stat-icon"><i class="icofont-users-social"></i></div>
                            <div class="stat-info">
                                <h3 class="counter"><?= $total_committee ?></h3>
                                <p>Committee Members</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                        <div class="stat-card purple">
                            <div class="stat-icon"><i class="icofont-envelope"></i></div>
                            <div class="stat-info">
                                <h3 class="counter"><?= $total_messages ?></h3>
                                <p>Unread Messages</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                        <div class="stat-card primary">
                            <div class="stat-icon"><i class="icofont-users"></i></div>
                            <div class="stat-info">
                                <h3 class="counter"><?= $total_users ?></h3>
                                <p>Total Users</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- CHARTS ROW -->
                <!-- ============================================ -->
                <div class="row mt-4">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header"><i class="icofont-chart-bar"></i> Class Wise Students</div>
                            <div class="card-body">
                                <canvas id="classChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header"><i class="icofont-chart-pie"></i> Content Overview</div>
                            <div class="card-body">
                                <canvas id="contentChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- RECENT ACTIVITIES ROW -->
                <!-- ============================================ -->
                <div class="row mt-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="card">
                            <div class="card-header"><i class="icofont-notice"></i> Recent Notices</div>
                            <div class="card-body">
                                <ul class="activity-list">
                                    <?php foreach ($recent_notices as $notice): ?>
                                    <li>
                                        <span class="activity-icon"><i class="icofont-notice"></i></span> 
                                        <?= substr($notice['title'], 0, 35) ?>... 
                                        <span class="time"><?= time_ago($notice['created_at']) ?></span>
                                    </li>
                                    <?php endforeach; ?>
                                    <?php if (empty($recent_notices)): ?>
                                    <li class="text-muted text-center py-3">No notices found</li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="card">
                            <div class="card-header"><i class="icofont-blog"></i> Recent Blogs</div>
                            <div class="card-body">
                                <ul class="activity-list">
                                    <?php foreach ($recent_blogs as $blog): ?>
                                    <li>
                                        <span class="activity-icon"><i class="icofont-blog"></i></span> 
                                        <?= substr($blog['title'], 0, 35) ?>... 
                                        <span class="time"><?= time_ago($blog['created_at']) ?></span>
                                    </li>
                                    <?php endforeach; ?>
                                    <?php if (empty($recent_blogs)): ?>
                                    <li class="text-muted text-center py-3">No blogs found</li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="card">
                            <div class="card-header"><i class="icofont-envelope"></i> Recent Messages</div>
                            <div class="card-body">
                                <ul class="activity-list">
                                    <?php foreach ($recent_messages as $msg): ?>
                                    <li>
                                        <span class="activity-icon"><i class="icofont-envelope"></i></span> 
                                        <?= substr($msg['name'], 0, 20) ?> - <?= substr($msg['message'], 0, 25) ?>... 
                                        <span class="time"><?= time_ago($msg['created_at']) ?></span>
                                    </li>
                                    <?php endforeach; ?>
                                    <?php if (empty($recent_messages)): ?>
                                    <li class="text-muted text-center py-3">No messages found</li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- RECENT ACTIVITY LOGS -->
                <!-- ============================================ -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header"><i class="icofont-history"></i> Recent Activity Logs</div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr>
                                                <th>User</th>
                                                <th>Action</th>
                                                <th>IP Address</th>
                                                <th>Time</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_activities as $activity): ?>
                                            <tr>
                                                <td><strong><?= $activity['username'] ?></strong></td>
                                                <td><?= $activity['action'] ?></td>
                                                <td><?= $activity['ip_address'] ?></td>
                                                <td><?= time_ago($activity['created_at']) ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                            <?php if (empty($recent_activities)): ?>
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">No activities found</td>
                                            </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- QUICK ACTIONS -->
                <!-- ============================================ -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header"><i class="icofont-flash"></i> Quick Actions</div>
                            <div class="card-body">
                                <div class="quick-actions">
                                    <a href="modules/teachers.php?action=add" class="btn btn-primary">
                                        <i class="icofont-plus"></i> Add Teacher
                                    </a>
                                    <a href="modules/notices.php?action=add" class="btn btn-success">
                                        <i class="icofont-plus"></i> Add Notice
                                    </a>
                                    <a href="modules/blog.php?action=add" class="btn btn-info">
                                        <i class="icofont-plus"></i> Add Blog
                                    </a>
                                    <a href="modules/gallery.php?action=add" class="btn btn-warning">
                                        <i class="icofont-plus"></i> Add Gallery
                                    </a>
                                    <a href="modules/students.php?action=add" class="btn btn-danger">
                                        <i class="icofont-plus"></i> Add Student
                                    </a>
                                    <a href="modules/sliders.php?action=add" class="btn btn-dark">
                                        <i class="icofont-plus"></i> Add Slider
                                    </a>
                                    <a href="modules/users.php?action=add" class="btn btn-secondary">
                                        <i class="icofont-plus"></i> Add User
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- ============================================ -->
    <!-- SCRIPTS -->
    <!-- ============================================ -->
    <script src="<?= ASSETS_URL ?>plugins/js/jquery.min.js"></script>
    <script src="<?= ASSETS_URL ?>plugins/js/bootstrap.min.js"></script>
    <script src="assets/js/admin-script.js"></script>
    <script>
    $(document).ready(function() {
        // ============================================
        // COUNTER ANIMATION
        // ============================================
        $('.counter').each(function() {
            var $this = $(this);
            var countTo = parseInt($this.text());
            $({ countNum: 0 }).animate({
                countNum: countTo
            }, {
                duration: 2000,
                easing: 'swing',
                step: function() {
                    $this.text(Math.floor(this.countNum));
                },
                complete: function() {
                    $this.text(this.countNum);
                }
            });
        });

        // ============================================
        // SIDEBAR TOGGLE
        // ============================================
        $('#sidebarToggle').on('click', function() {
            $('#sidebar').toggleClass('open');
        });

        // ============================================
        // CLASS CHART
        // ============================================
        const ctx = document.getElementById('classChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($class_labels) ?: '[]' ?>,
                datasets: [{
                    label: 'Number of Students',
                    data: <?= json_encode($class_counts) ?: '[]' ?>,
                    backgroundColor: ['#3498db', '#2ecc71', '#f39c12', '#e74c3c', '#9b59b6', '#1abc9c', '#e67e22', '#2c3e50'],
                    borderColor: '#fff',
                    borderWidth: 2,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // ============================================
        // CONTENT CHART
        // ============================================
        const ctx2 = document.getElementById('contentChart').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Teachers', 'Students', 'Notices', 'Blogs', 'Gallery'],
                datasets: [{
                    data: [
                        <?= $total_teachers ?>, 
                        <?= $total_students ?>, 
                        <?= $total_notices ?>, 
                        <?= $total_blogs ?>, 
                        <?= $total_gallery ?>
                    ],
                    backgroundColor: ['#3498db', '#2ecc71', '#f39c12', '#e74c3c', '#9b59b6'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            usePointStyle: true
                        }
                    }
                },
                cutout: '70%'
            }
        });
    });
    </script>
</body>
</html>
