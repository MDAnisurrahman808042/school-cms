<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/functions.php';

// ============================================
// GET ALL DATA FROM DATABASE (tableExists is now in functions.php)
// ============================================

// Get active sliders
$sliders = [];
if (tableExists('sliders')) {
    $sliders = $pdo->query("SELECT * FROM sliders WHERE status = 'active' ORDER BY id DESC LIMIT 5")->fetchAll();
}

// Get about us content
$about = [
    'title' => 'প্রতিষ্ঠান সম্পর্কে',
    'content' => 'এক্সওয়াইজেধ স্কুল এবং কলেজ এর অতীত গৌরবোজ্জ্বল বর্তমান প্রশংসনীয়। ২০২৩ ইংরেজীর ২০ শে জানুয়ারী এক্সওয়াইজেধ স্কুল এবং কলেজ এর স্থানীয় ম্যাজিষ্ট্রেট অফিসের তৎকালীন প্রধান কারণিক মি: এক্সওয়াইজেধ কর্তৃক প্রতিষ্ঠিত।',
    'image' => 'https://picsum.photos/424/520?random=4'
];
if (tableExists('about_us')) {
    $about_data = $pdo->query("SELECT * FROM about_us ORDER BY id DESC LIMIT 1")->fetch();
    if ($about_data) {
        $about = $about_data;
    }
}

// Get corner messages
$corner_messages = [];
if (tableExists('corner_messages')) {
    $corner_messages = $pdo->query("SELECT * FROM corner_messages ORDER BY id LIMIT 2")->fetchAll();
}

// Get teachers
$teachers = [];
if (tableExists('teachers')) {
    $teachers = $pdo->query("SELECT * FROM teachers WHERE status = 'active' ORDER BY id DESC LIMIT 4")->fetchAll();
}

// Get notices
$notices = [];
if (tableExists('notices')) {
    $notices = $pdo->query("SELECT * FROM notices WHERE status = 'active' ORDER BY id DESC LIMIT 5")->fetchAll();
}

// Get gallery images
$gallery_images = [];
if (tableExists('gallery')) {
    $gallery_images = $pdo->query("SELECT * FROM gallery WHERE type = 'image' ORDER BY id DESC LIMIT 3")->fetchAll();
}

// Get committee members
$committee_members = [];
if (tableExists('committee_members')) {
    $committee_members = $pdo->query("SELECT * FROM committee_members ORDER BY id DESC LIMIT 4")->fetchAll();
}

// Get student stats
$student_stats = [];
if (tableExists('students')) {
    $student_stats = $pdo->query("SELECT class, COUNT(*) as count FROM students GROUP BY class ORDER BY class DESC LIMIT 5")->fetchAll();
}

// Get top students
$top_students = [];
if (tableExists('students')) {
    $top_students = $pdo->query("SELECT * FROM students ORDER BY id DESC LIMIT 4")->fetchAll();
}

// Get blogs
$blogs = [];
if (tableExists('blogs')) {
    $blogs = $pdo->query("SELECT * FROM blogs WHERE status = 'published' ORDER BY id DESC LIMIT 3")->fetchAll();
}

// Get site settings
$site_name = getSetting('site_name') ?: 'XYZ School & College';
$site_logo = getSetting('site_logo') ?: 'logo.svg';
$is_logged_in = isLoggedIn();
?>
<!DOCTYPE html>
<html class="no-js" lang="bn">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="keywords" content="Site keywords here" />
    <meta name="description" content="<?= getSetting('meta_description') ?: 'XYZ School & College offers a high-quality education for students of all ages.' ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title><?= $site_name ?> - Bangla E-School Template</title>
    <link rel="icon" href="./assets/images/favicon.svg" />
    
    <!-- CDN CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icofont/1.0.1/icofont.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <!-- Preloader -->
    <div id="preloader">
        <div class="preloader-main">
            <div></div><div></div><div></div><div></div>
        </div>
    </div>

    <!-- Mobile Menu Modal -->
    <div class="modal mobile-menu-modal offcanvas-modal fade" id="offcanvas-modal">
        <div class="modal-dialog offcanvas-dialog">
            <div class="modal-content">
                <div class="modal-header offcanvas-header">
                    <div class="offcanvas-logo">
                        <a href="index.php"><img src="./assets/images/<?= $site_logo ?>" alt="Logo" /></a>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="mobile-menu-modal-main-body">
                    <nav id="offcanvas-menu" class="navigation offcanvas-menu">
                        <ul id="nav mobile-nav" class="list-none offcanvas-men-list">
                            <li><a href="index.php">মূলপাতা</a></li>
                            <li><a class="menu-arrow" href="#">পরিচিতি</a>
                                <ul class="sub-menu">
                                    <li><a href="pages/about.php">প্রতিষ্ঠান পরিচিতি</a></li>
                                    <li><a href="pages/school-information.php">বিদ্যালয়ের তথ্যাদি</a></li>
                                    <li><a href="pages/corner-message.php">স্কুল পরিচালকদের বাণী</a></li>
                                </ul>
                            </li>
                            <li><a class="menu-arrow" href="#">জনবল</a>
                                <ul class="sub-menu">
                                    <li><a href="pages/teachers.php">শিক্ষক/শিক্ষিকা</a></li>
                                    <li><a href="pages/committee.php">স্কুল কমিটি সদস্যবৃন্দ</a></li>
                                </ul>
                            </li>
                            <li><a class="menu-arrow" href="#">শিক্ষার্থী</a>
                                <ul class="sub-menu">
                                    <li><a href="pages/running-student-data.php">অধ্যয়নরত শিক্ষার্থীর সংখ্যা</a></li>
                                    <li><a href="pages/student-list.php">অধ্যয়নরত শিক্ষার্থীর তালিকা</a></li>
                                </ul>
                            </li>
                            <li><a class="menu-arrow" href="#">পরীক্ষার ফলাফল</a>
                                <ul class="sub-menu">
                                    <li><a href="pages/public-exam.php">পাবলিক পরীক্ষা</a></li>
                                    <li><a href="pages/school-internal-exam.php">বিদ্যালয়ের অভ্যন্তরীন পরীক্ষা</a></li>
                                </ul>
                            </li>
                            <li><a href="pages/gallery.php">ছবির গ্যালারী</a></li>
                            <li><a href="pages/contact.php">যোগাযোগ</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="mobile-menu-modal-main-bottom">
                    <div class="topbar-school-info">
                        <ul class="topbar-school-info-list">
                            <li>EIIN No:<span>121314</span></li>
                            <li>School code:<span>123456</span></li>
                            <li>Reg. No:<span>121314151617</span></li>
                        </ul>
                    </div>
                    <div class="mobile-menu-modal-bottom header-menu-btn">
                        <?php if ($is_logged_in): ?>
                        <a href="admin/index.php" class="theme-btn" style="background:#28a745;">
                            <span><i class="fas fa-user-cog"></i> Dashboard</span>
                        </a>
                        <?php else: ?>
                        <a href="admin/login.php" class="theme-btn">
                            <span><i class="fas fa-sign-in-alt"></i> Login</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Topbar Area -->
    <div class="topbar-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12 col-xl-6 col-12">
                    <div class="topbar-left">
                        <div class="topbar-update-notice">
                            <span class="topbar-update-notice-title">আপডেট</span>
                            <div class="topbar-update-notice-slider owl-carousel">
                                <?php if (!empty($notices)): ?>
                                <?php foreach ($notices as $notice): ?>
                                <div class="topbar-update-notice-main">
                                    <p class="topbar-update-notice-single">
                                        <a href="pages/notice-details.php?id=<?= $notice['id'] ?>" target="_blank">
                                            <?= htmlspecialchars($notice['title']) ?>
                                        </a>
                                    </p>
                                </div>
                                <?php endforeach; ?>
                                <?php else: ?>
                                <div class="topbar-update-notice-main">
                                    <p class="topbar-update-notice-single"><a href="#">কোন নোটিশ নেই</a></p>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="topbar-update-notice-scroll">
                                <?php if (!empty($notices)): ?>
                                <?php foreach ($notices as $notice): ?>
                                <p class="topbar-update-notice-single">
                                    <a href="pages/notice-details.php?id=<?= $notice['id'] ?>" target="_blank">
                                        <?= htmlspecialchars($notice['title']) ?>
                                    </a>
                                </p>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="topbar-right">
                        <div class="topbar-school-info">
                            <ul class="topbar-school-info-list">
                                <li>EIIN No:<span>121314</span></li>
                                <li>School code:<span>123456</span></li>
                                <li>Reg. No:<span>121314151617</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Area -->
    <header id="active-sticky" class="header-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="header-inner">
                        <div class="row align-items-center">
                            <div class="col-lg-8 col-xl-3 col-md-8 col-8">
                                <div class="header-logo">
                                    <a href="index.php"><img src="./assets/images/<?= $site_logo ?>" alt="Logo" /></a>
                                </div>
                            </div>
                            <div class="col-lg-4 col-xl-9 col-md-4 col-4">
                                <div class="header-right">
                                    <div class="header-menu">
                                        <nav class="navigation">
                                            <ul class="header-menu-list">
                                                <li class="active"><a href="index.php">মূলপাতা</a></li>
                                                <li>
                                                    <a href="pages/about.php">পরিচিতি<i class="fas fa-angle-down"></i></a>
                                                    <ul class="sub-menu">
                                                        <li><a href="pages/about.php">প্রতিষ্ঠান পরিচিতি</a></li>
                                                        <li><a href="pages/school-information.php">বিদ্যালয়ের তথ্যাদি</a></li>
                                                        <li><a href="pages/corner-message.php">স্কুল পরিচালকদের বাণী</a></li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="pages/teachers.php">জনবল<i class="fas fa-angle-down"></i></a>
                                                    <ul class="sub-menu">
                                                        <li><a href="pages/teachers.php">শিক্ষক/শিক্ষিকা</a></li>
                                                        <li><a href="pages/committee.php">স্কুল কমিটি সদস্যবৃন্দ</a></li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="pages/running-student-data.php">শিক্ষার্থী<i class="fas fa-angle-down"></i></a>
                                                    <ul class="sub-menu">
                                                        <li><a href="pages/running-student-data.php">অধ্যয়নরত শিক্ষার্থীর সংখ্যা</a></li>
                                                        <li><a href="pages/student-list.php">অধ্যয়নরত শিক্ষার্থীর তালিকা</a></li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="pages/public-exam.php">পরীক্ষার ফলাফল<i class="fas fa-angle-down"></i></a>
                                                    <ul class="sub-menu">
                                                        <li><a href="pages/public-exam.php">পাবলিক পরীক্ষা</a></li>
                                                        <li><a href="pages/school-internal-exam.php">বিদ্যালয়ের অভ্যন্তরীন পরীক্ষা</a></li>
                                                    </ul>
                                                </li>
                                                <li><a href="pages/gallery.php">ছবির গ্যালারী</a></li>
                                                <li><a href="pages/contact.php">যোগাযোগ</a></li>
                                            </ul>
                                        </nav>
                                    </div>
                                    <div class="header-menu-btn">
                                        <?php if ($is_logged_in): ?>
                                        <a href="admin/index.php" class="theme-btn" style="background:#28a745;">
                                            <i class="fas fa-user-cog"></i> 
                                        </a>
                                        <?php else: ?>
                                        <a href="admin/login.php" class="theme-btn">
                                            <i class="fas fa-sign-in-alt"></i> Login
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <button type="button" class="mobile-menu-offcanvas-toggler" data-bs-toggle="modal" data-bs-target="#offcanvas-modal">
                                    <span class="line"></span><span class="line"></span><span class="line"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Area -->
    <section class="hero-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="hero-slider owl-carousel">
                        <?php if (!empty($sliders)): ?>
                            <?php foreach ($sliders as $slider): ?>
                            <div class="hero-single-slider background-image" style="background-image: url('assets/uploads/sliders/<?= $slider['image'] ?>');">
                                <div class="row justify-content-center">
                                    <div class="col-lg-6 col-md-8 col-12 align-self-end">
                                        <div class="hero-content">
                                            <h3 class="hero-content-title"><?= htmlspecialchars($slider['title']) ?></h3>
                                            <?php if ($slider['link']): ?>
                                            <a href="<?= $slider['link'] ?>" class="theme-btn">বিস্তারিত</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                        <div class="hero-single-slider background-image" style="background-image: url('https://picsum.photos/1200/500?random=1');">
                            <div class="row justify-content-center">
                                <div class="col-lg-6 col-md-8 col-12 align-self-end">
                                    <div class="hero-content">
                                        <h3 class="hero-content-title">স্বাগতম <?= $site_name ?> এর পক্ষ থেকে!</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Page Main Area -->
    <section class="home-page-main-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-12">
                    <div class="home-page-main-left">
                        <!-- About Us Area -->
                        <div class="about-us-area section-padding">
                            <div class="about-us-img">
                                <img src="<?= $about['image'] ?: 'https://picsum.photos/424/520?random=4' ?>" alt="About Us" />
                            </div>
                            <div class="about-content">
                                <h3 class="about-cont-title"><?= htmlspecialchars($about['title'] ?? 'প্রতিষ্ঠান সম্পর্কে') ?></h3>
                                <span class="title-seperetor"></span>
                                <p class="about-cont-text"><?= nl2br(htmlspecialchars(substr($about['content'] ?? '', 0, 350))) ?>...</p>
                                <div class="about-cont-btn">
                                    <a href="pages/about.php" class="theme-btn secondary">বিস্তারিত পড়ুন</a>
                                </div>
                            </div>
                        </div>

                        <!-- Corner Message Area -->
                        <div class="corner-message-area">
                            <div class="row">
                                <div class="col-12">
                                    <div class="section-head">
                                        <h3 class="section-head-title">স্কুল পরিচালকদের বাণী<span class="title-line style-4"></span></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="corner-message-slider owl-carousel">
                                        <?php if (!empty($corner_messages)): ?>
                                        <?php foreach ($corner_messages as $msg): ?>
                                        <div class="single-corner-message">
                                            <div class="corner-message-top">
                                                <div class="corner-message-img">
                                                    <img src="<?= $msg['image'] ?: 'https://picsum.photos/160/180?random=' . rand(1, 100) ?>" alt="<?= htmlspecialchars($msg['name']) ?>" />
                                                </div>
                                                <div class="corner-message-info">
                                                    <img src="./assets/images/icons/quote.svg" alt="Quote" />
                                                    <h4 class="corner-message-info-title"><?= htmlspecialchars($msg['designation']) ?> এর বাণী</h4>
                                                    <span class="c-message-title-seperetor"></span>
                                                    <p class="corner-message-info-name"><?= htmlspecialchars($msg['name']) ?></p>
                                                </div>
                                            </div>
                                            <div class="corner-message-bottom">
                                                <p class="corner-message-text"><?= nl2br(htmlspecialchars(substr($msg['message'] ?? '', 0, 300))) ?>...</p>
                                                <div class="corner-message-btn">
                                                    <a href="pages/corner-message.php" class="theme-btn secondary">আরো পড়ুন<i class="fas fa-arrow-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                        <?php else: ?>
                                        <div class="single-corner-message">
                                            <div class="corner-message-top">
                                                <div class="corner-message-img">
                                                    <img src="https://picsum.photos/160/180?random=5" alt="Principal" />
                                                </div>
                                                <div class="corner-message-info">
                                                    <img src="./assets/images/icons/quote.svg" alt="Quote" />
                                                    <h4 class="corner-message-info-title">অধ্যক্ষের বাণী</h4>
                                                    <span class="c-message-title-seperetor"></span>
                                                    <p class="corner-message-info-name">মোঃ মোস্তফা কামাল ভূঁইয়া</p>
                                                </div>
                                            </div>
                                            <div class="corner-message-bottom">
                                                <p class="corner-message-text">প্রিয় শিক্ষার্থীবৃন্দ, আজ আমি আপনাদের সামনে দাঁড়িয়েছি একজন শিক্ষক হিসেবে...</p>
                                                <div class="corner-message-btn">
                                                    <a href="pages/corner-message.php" class="theme-btn secondary">আরো পড়ুন<i class="fas fa-arrow-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Teachers Area -->
                        <div class="teachers-area">
                            <div class="row">
                                <div class="col-12">
                                    <div class="section-head">
                                        <h3 class="section-head-title">স্কুল শিক্ষক মন্ডলী<span class="title-line"></span></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="teachers-card-group">
                                        <?php if (!empty($teachers)): ?>
                                        <?php foreach ($teachers as $teacher): ?>
                                        <div class="single-teachers">
                                            <div class="teachers-img">
                                                <img src="assets/uploads/teachers/<?= $teacher['image'] ?: 'https://picsum.photos/160/180?random=' . rand(1, 100) ?>" alt="<?= htmlspecialchars($teacher['name']) ?>" />
                                            </div>
                                            <div class="teachers-content">
                                                <h4 class="teachers-name"><?= htmlspecialchars($teacher['name']) ?></h4>
                                                <p class="teachers-designation">(<?= htmlspecialchars($teacher['designation']) ?>)</p>
                                                <ul class="teachers-social">
                                                    <?php if ($teacher['phone']): ?>
                                                    <li><a href="tel:<?= $teacher['phone'] ?>"><i class="icofont-ui-call"></i></a></li>
                                                    <?php endif; ?>
                                                    <?php if ($teacher['email']): ?>
                                                    <li><a href="mailto:<?= $teacher['email'] ?>"><i class="icofont-envelope"></i></a></li>
                                                    <?php endif; ?>
                                                    <?php if ($teacher['facebook']): ?>
                                                    <li><a href="<?= $teacher['facebook'] ?>" target="_blank"><i class="icofont-facebook"></i></a></li>
                                                    <?php endif; ?>
                                                    <?php if ($teacher['linkedin']): ?>
                                                    <li><a href="<?= $teacher['linkedin'] ?>" target="_blank"><i class="icofont-linkedin"></i></a></li>
                                                    <?php endif; ?>
                                                </ul>
                                                <div class="teachers-btn">
                                                    <a href="teacher-details.php?id=<?= $teacher['id'] ?>" class="theme-btn secondary">বিস্তারিত<i class="fas fa-arrow-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                        <?php else: ?>
                                        <?php for ($i = 7; $i <= 10; $i++): ?>
                                        <div class="single-teachers">
                                            <div class="teachers-img">
                                                <img src="https://picsum.photos/160/180?random=<?= $i ?>" alt="Teacher" />
                                            </div>
                                            <div class="teachers-content">
                                                <h4 class="teachers-name">শিক্ষক <?= $i-6 ?></h4>
                                                <p class="teachers-designation">(শিক্ষক)</p>
                                                <ul class="teachers-social">
                                                    <li><a href="#"><i class="icofont-ui-call"></i></a></li>
                                                    <li><a href="#"><i class="icofont-envelope"></i></a></li>
                                                    <li><a href="#"><i class="icofont-facebook"></i></a></li>
                                                    <li><a href="#"><i class="icofont-linkedin"></i></a></li>
                                                </ul>
                                                <div class="teachers-btn">
                                                    <a href="#" class="theme-btn secondary">বিস্তারিত<i class="fas fa-arrow-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endfor; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="section-bottom-btn">
                                        <a href="pages/teachers.php" class="theme-btn secondary">সকল শিক্ষকবৃন্দ<i class="fas fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4 col-12">
                    <div class="home-page-main-right">
                        <!-- Notice Board -->
                        <div class="home-sidebar-widget notice-board">
                            <h4 class="home-sidebar-widget-title">
                                <img src="./assets/images/icons/mike.svg" alt="Notice" />নোটিশ বোর্ড
                            </h4>
                            <?php if (!empty($notices)): ?>
                            <?php foreach ($notices as $notice): ?>
                            <div class="sidebar-widget-list">
                                <div class="sidebar-widget-list-content">
                                    <img src="./assets/images/icons/info-2.svg" alt="Info" />
                                    <p><?= htmlspecialchars(substr($notice['title'], 0, 40)) ?>...</p>
                                </div>
                                <div class="sidebar-widget-list-btn">
                                    <a href="pages/notice-details.php?id=<?= $notice['id'] ?>" target="_blank" class="theme-btn secondary">বিস্তারিত</a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <div class="sidebar-widget-list">
                                <div class="sidebar-widget-list-content">
                                    <p class="text-muted">কোন নোটিশ নেই</p>
                                </div>
                            </div>
                            <?php endif; ?>
                            <div class="home-sidebar-widget-btn">
                                <a href="pages/notice.php" class="theme-btn">সকল নোটিশ<i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>

                        <!-- Important Links -->
                        <div class="home-sidebar-widget important-links">
                            <h4 class="home-sidebar-widget-title">
                                <img src="./assets/images/icons/book.svg" alt="Book" />গুরুত্বপূর্ণ লিঙ্ক সমূহ
                            </h4>
                            <?php 
                            $important_links = [
                                ['name' => 'শিক্ষা মন্ত্রনালয়', 'url' => '#'],
                                ['name' => 'মাধ্যমিক ও উচ্চ মাধ্যমিক শিক্ষা', 'url' => '#'],
                                ['name' => 'পরীক্ষার রেজাল্ট', 'url' => '#'],
                                ['name' => 'ব্যানবেইস', 'url' => '#'],
                                ['name' => 'এনসিটিবি', 'url' => '#']
                            ];
                            foreach ($important_links as $link): ?>
                            <div class="sidebar-widget-list">
                                <div class="sidebar-widget-list-content">
                                    <img src="./assets/images/icons/link.svg" alt="Link" />
                                    <p><?= $link['name'] ?></p>
                                </div>
                                <div class="sidebar-widget-list-btn">
                                    <a href="<?= $link['url'] ?>" target="_blank" class="theme-btn secondary">ভিজিট করুন</a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Other Links -->
                        <div class="home-sidebar-widget important-links">
                            <h4 class="home-sidebar-widget-title">
                                <img src="./assets/images/icons/book.svg" alt="Book" />অন্যান্য লিঙ্ক সমূহ
                            </h4>
                            <?php 
                            $other_links = [
                                ['name' => 'ওয়েব মেইল লগিন', 'url' => '#'],
                                ['name' => 'ভর্তি পরীক্ষার আবেদন', 'url' => '#'],
                                ['name' => 'পিডিএস (সরকারি মাধ্যমিক)', 'url' => '#'],
                                ['name' => 'ই-স্কুল', 'url' => '#'],
                                ['name' => 'আমাদের সাথে যোগাযোগ', 'url' => 'pages/contact.php'],
                                ['name' => 'ছবি এবং ভিডির গ্যালারী', 'url' => 'pages/gallery.php']
                            ];
                            foreach ($other_links as $link): ?>
                            <div class="sidebar-widget-list">
                                <div class="sidebar-widget-list-content">
                                    <img src="./assets/images/icons/link.svg" alt="Link" />
                                    <p><?= $link['name'] ?></p>
                                </div>
                                <div class="sidebar-widget-list-btn">
                                    <a href="<?= $link['url'] ?>" target="_blank" class="theme-btn secondary">ভিজিট করুন</a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Area -->
    <section class="gallery-area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-head">
                        <h3 class="section-head-title">ছবি এবং ভিডিও গ্যালারী<span class="title-line style-3"></span></h3>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="gallery-slider owl-carousel">
                        <?php if (!empty($gallery_images)): ?>
                        <?php foreach ($gallery_images as $gallery): ?>
                        <div class="single-gallery">
                            <div class="gallery-img">
                                <img src="assets/uploads/gallery/<?= $gallery['image'] ?>" alt="<?= htmlspecialchars($gallery['title']) ?>" />
                                <a href="assets/uploads/gallery/<?= $gallery['image'] ?>" data-fancybox="photo" class="image-view-btn">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                            <div class="gallery-content">
                                <h4 class="gallery-content-title"><?= htmlspecialchars($gallery['title']) ?></h4>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <?php for ($i = 11; $i <= 13; $i++): ?>
                        <div class="single-gallery">
                            <div class="gallery-img">
                                <img src="https://picsum.photos/400/300?random=<?= $i ?>" alt="Gallery" />
                                <a href="#" data-fancybox="photo" class="image-view-btn"><i class="fas fa-eye"></i></a>
                            </div>
                            <div class="gallery-content">
                                <h4 class="gallery-content-title">বিদ্যালয়ের ছবি</h4>
                            </div>
                        </div>
                        <?php endfor; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="section-bottom-btn">
                        <a href="pages/gallery.php" class="theme-btn secondary">আরো দেখুন<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- School Committee Area -->
    <section class="school-committe-area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-head">
                        <h3 class="section-head-title">স্কুল কমিটির সদস্যবৃন্দ<span class="title-line"></span></h3>
                    </div>
                </div>
            </div>
            <div class="row school-committe-group">
                <?php if (!empty($committee_members)): ?>
                <?php foreach ($committee_members as $member): ?>
                <div class="col-lg-4 col-xl-3 col-md-6 col-12">
                    <div class="school-commite-card">
                        <div class="school-commite-card-img">
                            <img src="assets/uploads/committee/<?= $member['image'] ?: 'https://picsum.photos/160/160?random=' . rand(1, 100) ?>" alt="<?= htmlspecialchars($member['name']) ?>" />
                        </div>
                        <div class="school-commite-card-info">
                            <h4 class="s-commite-member-name"><?= htmlspecialchars($member['name']) ?></h4>
                            <p class="s-commite-member-designation">(<?= htmlspecialchars($member['designation']) ?>)</p>
                            <ul class="s-commite-card-info-list">
                                <li>সদস্য যোগদান:<span><?= date('d M Y', strtotime($member['join_date'])) ?></span></li>
                                <li>সদস্য মেয়াদকাল:<span><?= date('d M Y', strtotime($member['tenure_end'])) ?></span></li>
                            </ul>
                            <ul class="s-commite-card-social">
                                <?php if ($member['phone']): ?>
                                <li><a href="tel:<?= $member['phone'] ?>"><i class="icofont-ui-call"></i></a></li>
                                <?php endif; ?>
                                <?php if ($member['email']): ?>
                                <li><a href="mailto:<?= $member['email'] ?>"><i class="icofont-envelope"></i></a></li>
                                <?php endif; ?>
                                <?php if ($member['facebook']): ?>
                                <li><a href="<?= $member['facebook'] ?>" target="_blank"><i class="icofont-facebook"></i></a></li>
                                <?php endif; ?>
                                <?php if ($member['linkedin']): ?>
                                <li><a href="<?= $member['linkedin'] ?>" target="_blank"><i class="icofont-linkedin"></i></a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <?php 
                $default_committee = [
                    ['name' => 'আব্দুল লতিফ খান', 'designation' => 'স্কুল সভাপতি', 'image' => 'https://picsum.photos/160/160?random=14'],
                    ['name' => 'হাসমত উল্লাহ', 'designation' => 'স্কুল সহ-সভাপতি', 'image' => 'https://picsum.photos/160/160?random=15'],
                    ['name' => 'রেজাউল ইসলাম', 'designation' => 'স্কুল ক্যাশিয়ার', 'image' => 'https://picsum.photos/160/160?random=16'],
                    ['name' => 'মাহবুব আলম', 'designation' => 'স্কুল সেক্রেটারী', 'image' => 'https://picsum.photos/160/160?random=17']
                ];
                foreach ($default_committee as $m): ?>
                <div class="col-lg-4 col-xl-3 col-md-6 col-12">
                    <div class="school-commite-card">
                        <div class="school-commite-card-img">
                            <img src="<?= $m['image'] ?>" alt="<?= $m['name'] ?>" />
                        </div>
                        <div class="school-commite-card-info">
                            <h4 class="s-commite-member-name"><?= $m['name'] ?></h4>
                            <p class="s-commite-member-designation">(<?= $m['designation'] ?>)</p>
                            <ul class="s-commite-card-info-list">
                                <li>সদস্য যোগদান:<span>১ জানুয়ারী, ২০২২</span></li>
                                <li>সদস্য মেয়াদকাল:<span>১ জানুয়ারী, ২০২৭</span></li>
                            </ul>
                            <ul class="s-commite-card-social">
                                <li><a href="#"><i class="icofont-ui-call"></i></a></li>
                                <li><a href="#"><i class="icofont-envelope"></i></a></li>
                                <li><a href="#"><i class="icofont-facebook"></i></a></li>
                                <li><a href="#"><i class="icofont-linkedin"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="section-bottom-btn">
                        <a href="pages/committee.php" class="theme-btn secondary">আরো দেখুন<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Total Students Area -->
    <section class="total-students-area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-head">
                        <h3 class="section-head-title">ছাত্র/ছাত্রীদের পরিসংখান<span class="title-line"></span></h3>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="total-students-group">
                        <?php if (!empty($student_stats)): ?>
                        <?php foreach ($student_stats as $stat): ?>
                        <div class="total-students-card">
                            <h3 class="total-students-number counter"><?= $stat['count'] ?></h3>
                            <p class="total-students-text">Total Students</p>
                            <span class="total-students-class">Class <?= htmlspecialchars($stat['class']) ?></span>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <?php 
                        $default_stats = [
                            ['class' => 'Ten', 'count' => 120],
                            ['class' => 'Nine', 'count' => 95],
                            ['class' => 'Eight', 'count' => 80],
                            ['class' => 'Seven', 'count' => 160],
                            ['class' => 'Six', 'count' => 110]
                        ];
                        foreach ($default_stats as $stat): ?>
                        <div class="total-students-card">
                            <h3 class="total-students-number counter"><?= $stat['count'] ?></h3>
                            <p class="total-students-text">Total Students</p>
                            <span class="total-students-class">Class <?= $stat['class'] ?></span>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Students Area -->
    <section class="students-area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-head">
                        <h3 class="section-head-title">সেরা ছাত্র/ছাত্রী <span class="title-line style-2"></span></h3>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="students-slider owl-carousel">
                        <?php if (!empty($top_students)): ?>
                        <?php foreach ($top_students as $student): ?>
                        <div class="students-card">
                            <div class="students-card-img">
                                <img src="assets/uploads/students/<?= $student['image'] ?: 'https://picsum.photos/160/160?random=' . rand(1, 100) ?>" alt="<?= htmlspecialchars($student['name']) ?>" />
                            </div>
                            <div class="students-card-info">
                                <h4><?= htmlspecialchars($student['name']) ?></h4>
                                <span>(ক্লাস <?= htmlspecialchars($student['class']) ?>)</span>
                                <ul>
                                    <li>রোল নং:<span><?= htmlspecialchars($student['roll']) ?></span></li>
                                    <li>সময়:<span><?= htmlspecialchars($student['year']) ?></span></li>
                                </ul>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <?php 
                        $default_students = [
                            ['name' => 'নাহিদুল ইসলাম', 'class' => 'টেন', 'roll' => '১', 'year' => '২০২৩', 'image' => 'https://picsum.photos/160/160?random=18'],
                            ['name' => 'তানিয়া আক্তার', 'class' => 'টেন', 'roll' => '২', 'year' => '২০২৩', 'image' => 'https://picsum.photos/160/160?random=19'],
                            ['name' => 'মাজেদুল ইসলাম', 'class' => 'নাইন', 'roll' => '১', 'year' => '২০২৩', 'image' => 'https://picsum.photos/160/160?random=20'],
                            ['name' => 'রহমান হোসেন', 'class' => 'নাইন', 'roll' => '২', 'year' => '২০২৩', 'image' => 'https://picsum.photos/160/160?random=21']
                        ];
                        foreach ($default_students as $s): ?>
                        <div class="students-card">
                            <div class="students-card-img">
                                <img src="<?= $s['image'] ?>" alt="<?= $s['name'] ?>" />
                            </div>
                            <div class="students-card-info">
                                <h4><?= $s['name'] ?></h4>
                                <span>(ক্লাস <?= $s['class'] ?>)</span>
                                <ul>
                                    <li>রোল নং:<span><?= $s['roll'] ?></span></li>
                                    <li>সময়:<span><?= $s['year'] ?></span></li>
                                </ul>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="section-bottom-btn">
                        <a href="pages/student-list.php" class="theme-btn secondary">আরো দেখুন<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Area -->
    <section class="blog-area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-head">
                        <h3 class="section-head-title">সংবাদ/ব্লগ <span class="title-line"></span></h3>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php if (!empty($blogs)): ?>
                <?php foreach ($blogs as $blog): ?>
                <div class="col-lg-6 col-xl-4 col-md-6 col-12">
                    <div class="single-blog">
                        <div class="blog-img">
                            <img src="assets/uploads/blogs/<?= $blog['image'] ?: 'https://picsum.photos/400/260?random=' . rand(1, 100) ?>" alt="<?= htmlspecialchars($blog['title']) ?>" />
                        </div>
                        <div class="blog-content">
                            <ul class="blog-meta">
                                <li>Post by:<span><?= htmlspecialchars($blog['author'] ?: 'Admin') ?></span></li>
                                <li>Date:<span><?= date('d M, Y', strtotime($blog['created_at'])) ?></span></li>
                            </ul>
                            <a href="pages/blog-details.php?id=<?= $blog['id'] ?>">
                                <h4 class="blog-content-title"><?= htmlspecialchars($blog['title']) ?></h4>
                            </a>
                            <div class="blog-content-btn">
                                <a href="pages/blog-details.php?id=<?= $blog['id'] ?>" class="theme-btn secondary">আরো দেখুন<i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <?php 
                $default_blogs = [
                    ['title' => 'যেভাবে ভালো রেজাল্ট করার জন্য প্রস্তুতি নিবেন!', 'author' => 'Admin', 'image' => 'https://picsum.photos/400/260?random=22'],
                    ['title' => 'বিজ্ঞানের সকল রহস্য এবং বৈচিত্র্য', 'author' => 'Admin', 'image' => 'https://picsum.photos/400/260?random=23'],
                    ['title' => 'কলেজে ভর্তি হওয়ার পূর্বে যেসকল বৈশিষ্ট তোমার মাঝে থাকা উচিত!', 'author' => 'Admin', 'image' => 'https://picsum.photos/400/260?random=24']
                ];
                foreach ($default_blogs as $blog): ?>
                <div class="col-lg-6 col-xl-4 col-md-6 col-12">
                    <div class="single-blog">
                        <div class="blog-img">
                            <img src="<?= $blog['image'] ?>" alt="<?= $blog['title'] ?>" />
                        </div>
                        <div class="blog-content">
                            <ul class="blog-meta">
                                <li>Post by:<span><?= $blog['author'] ?></span></li>
                                <li>Date:<span>15 Sep, 2023</span></li>
                            </ul>
                            <a href="pages/blog-details.php?id=1">
                                <h4 class="blog-content-title"><?= $blog['title'] ?></h4>
                            </a>
                            <div class="blog-content-btn">
                                <a href="pages/blog-details.php?id=1" class="theme-btn secondary">আরো দেখুন<i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="section-bottom-btn">
                        <a href="pages/blog.php" class="theme-btn secondary">সকল ব্লগ<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Area -->
    <footer class="footer-area">
        <div class="footer-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="footer-widget quick-links">
                            <h4 class="footer-widget-title">অন্যান্য লিঙ্ক</h4>
                            <ul class="quick-links-inner">
                                <li><a href="#" target="_blank"><img src="./assets/images/icons/link.svg" alt="Link" />ওয়েব মেইল লগিন</a></li>
                                <li><a href="#" target="_blank"><img src="./assets/images/icons/link.svg" alt="Link" />পিডিএস (সরকারি মাধ্যমিক)</a></li>
                                <li><a href="#" target="_blank"><img src="./assets/images/icons/link.svg" alt="Link" />ই-স্কুল</a></li>
                                <li><a href="#" target="_blank"><img src="./assets/images/icons/link.svg" alt="Link" />শিক্ষা মন্ত্রনালয়</a></li>
                                <li><a href="#" target="_blank"><img src="./assets/images/icons/link.svg" alt="Link" />মাধ্যমিক ও উচ্চমাধ্যমিক শিক্ষা অধিদপ্তর</a></li>
                                <li><a href="#" target="_blank"><img src="./assets/images/icons/link.svg" alt="Link" />ব্যানবেইস</a></li>
                                <li><a href="#" target="_blank"><img src="./assets/images/icons/link.svg" alt="Link" />নায়েম</a></li>
                                <li><a href="#" target="_blank"><img src="./assets/images/icons/link.svg" alt="Link" />এনসিটিবি</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="footer-widget quick-links">
                            <h4 class="footer-widget-title">গুরুত্বপূর্ণ লিঙ্ক</h4>
                            <ul class="quick-links-inner">
                                <li><a href="pages/contact.php">যোগাযোগ</a></li>
                                <li><a href="pages/about.php">প্রতিষ্ঠান পরিচিতি</a></li>
                                <li><a href="pages/school-information.php">প্রতিষ্ঠানের তথ্যাদি</a></li>
                                <li><a href="pages/teachers.php">সকল শিক্ষক/শিক্ষিকা বৃন্দ</a></li>
                                <li><a href="pages/committee.php">স্কুল কমিটির সদস্যবৃন্দ</a></li>
                                <li><a href="pages/gallery.php">ছবি এবং ভিডিও গ্যালারী</a></li>
                                <li><a href="pages/running-student-data.php">অধ্যায়ণরত শিক্ষার্থীর সংখ্যা</a></li>
                                <li><a href="pages/blog.php">সংবাদ/ ব্লগ সমূহ</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-12">
                        <div class="footer-widget contact">
                            <h4 class="footer-widget-title">যোগাযোগ</h4>
                            <div class="footer-contact-widget">
                                <div class="footer-contact-icon">
                                    <img src="./assets/images/icons/map.svg" alt="Map" />
                                </div>
                                <div class="footer-contact-info">
                                    <p class="footer-contact-text">Flat #B4, House No: 71, Road: 27,<br />Gulshan-1, Dhaka 1212</p>
                                </div>
                            </div>
                            <div class="footer-contact-widget">
                                <div class="footer-contact-icon">
                                    <img src="./assets/images/icons/phone.svg" alt="Phone" />
                                </div>
                                <div class="footer-contact-info">
                                    <a href="tel:+8801618787650">+880 1618787650</a>
                                    <a href="tel:+8801575808042">+880 1575808042</a>
                                </div>
                            </div>
                            <div class="footer-contact-widget">
                                <div class="footer-contact-icon">
                                    <img src="./assets/images/icons/envelope.svg" alt="Email" />
                                </div>
                                <div class="footer-contact-info">
                                    <a href="mailto:info@xyzschool.com">info@xyzschool.com</a>
                                    <a href="mailto:hello@xyzschool.com">hello@xyzschool.com</a>
                                </div>
                            </div>
                            <div class="footer-contact-widget">
                                <div class="footer-contact-icon">
                                    <img src="./assets/images/icons/info.svg" alt="Info" />
                                </div>
                                <div class="footer-contact-info">
                                    <ul>
                                        <li>EIIN no:<span>121314</span></li>
                                        <li>School code:<span>12345678</span></li>
                                        <li>Reg. no:<span>123456789012</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-12">
                        <div class="footer-copyright">
                            <p class="footer-copyright-text">© <?= date('Y') ?> <?= $site_name ?>. All right reserved.</p>
                            <span>Design & Developed by: <a href="#" target="_blank">School CMS</a></span>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="footer-social">
                            <span>Connect us</span>
                            <ul class="footer-social-list">
                                <li><a href="#" target="_blank"><img src="./assets/images/icons/facebook.svg" alt="Facebook" /></a></li>
                                <li><a href="#" target="_blank"><img src="./assets/images/icons/linkedin.svg" alt="LinkedIn" /></a></li>
                                <li><a href="#" target="_blank"><img src="./assets/images/icons/whatsapp.svg" alt="WhatsApp" /></a></li>
                                <li><a href="#" target="_blank"><img src="./assets/images/icons/telegram.svg" alt="Telegram" /></a></li>
                                <li><a href="#" target="_blank"><img src="./assets/images/icons/youtube.svg" alt="YouTube" /></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.3/modernizr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
    <script src="assets/plugins/js/active.js"></script>

    <script>
        $(document).ready(function() {
            // Preloader
            setTimeout(function() {
                $('#preloader').fadeOut('slow');
            }, 1000);
            
            // Owl Carousel - Hero
            $('.hero-slider').owlCarousel({
                loop: true,
                margin: 0,
                items: 1,
                autoplay: true,
                autoplayTimeout: 4000,
                animateOut: 'fadeOut',
                dots: true,
                nav: true,
                navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>']
            });
            
            // Owl Carousel - Corner Message
            $('.corner-message-slider').owlCarousel({
                loop: true,
                margin: 30,
                items: 1,
                autoplay: true,
                autoplayTimeout: 5000,
                dots: true,
                nav: true,
                navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>']
            });
            
            // Owl Carousel - Gallery
            $('.gallery-slider').owlCarousel({
                loop: true,
                margin: 30,
                items: 3,
                autoplay: true,
                autoplayTimeout: 4000,
                dots: true,
                nav: true,
                navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
                responsive: {
                    0: { items: 1 },
                    576: { items: 2 },
                    992: { items: 3 }
                }
            });
            
            // Owl Carousel - Students
            $('.students-slider').owlCarousel({
                loop: true,
                margin: 30,
                items: 4,
                autoplay: true,
                autoplayTimeout: 4000,
                dots: true,
                nav: true,
                navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
                responsive: {
                    0: { items: 1 },
                    576: { items: 2 },
                    768: { items: 3 },
                    992: { items: 4 }
                }
            });
            
            // Counter Up
            $('.counter').counterUp({
                delay: 10,
                time: 1000
            });
            
            // Mobile Menu Toggle
            $('.menu-arrow').click(function(e) {
                e.preventDefault();
                $(this).toggleClass('active');
                $(this).next('.sub-menu').slideToggle();
            });
            
            // FancyBox
            $('[data-fancybox="photo"]').fancybox({
                loop: true,
                buttons: ['slideShow', 'thumbs', 'close']
            });
            
            // Magnific Popup for Video
            $('.popup-video').magnificPopup({
                type: 'iframe',
                mainClass: 'mfp-fade',
                removalDelay: 160,
                preloader: false,
                fixedContentPos: false
            });

            // WOW.js
            new WOW().init();
        });
    </script>
</body>
</html>