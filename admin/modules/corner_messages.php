<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

// Set base path
$base_path = '../';

// Get corner messages from database
$corner_messages = [];
if (function_exists('tableExists') && tableExists('corner_messages')) {
    $stmt = $pdo->query("SELECT * FROM corner_messages ORDER BY id LIMIT 2");
    $corner_messages = $stmt->fetchAll();
}

// Get notices for topbar
$notices = [];
if (function_exists('tableExists') && tableExists('notices')) {
    $stmt = $pdo->query("SELECT * FROM notices WHERE status = 'active' ORDER BY id DESC LIMIT 5");
    $notices = $stmt->fetchAll();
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
    <meta name="description" content="XYZ School & College - Corner Messages" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Site Title -->
    <title>স্কুল পরিচালকদের বাণী - <?= htmlspecialchars($site_name) ?></title>

    <!-- Fav Icon -->
    <link rel="icon" href="<?= $base_path ?>assets/images/favicon.svg" />

    <!-- CSS -->
    <link rel="stylesheet" href="<?= $base_path ?>assets/plugins/css/bootstrap.min.css" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/plugins/css/animate.min.css" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/plugins/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/plugins/css/magnific-popup.min.css" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/plugins/css/fancybox.css" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/plugins/css/nice-select.min.css" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/plugins/css/icofont.css" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/plugins/css/uicons.css" />
    <link rel="stylesheet" href="<?= $base_path ?>style.css" />

    <style>
        /* Page Banner */
        .page-banner-area {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 60px 0;
            text-align: center;
            color: #fff;
        }
        .page-banner-area h1 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .page-banner-area .breadcrumb {
            background: transparent;
            justify-content: center;
            padding: 0;
            margin: 0;
        }
        .page-banner-area .breadcrumb-item a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
        }
        .page-banner-area .breadcrumb-item a:hover {
            color: #fff;
        }
        .page-banner-area .breadcrumb-item.active {
            color: #fff;
        }
        .page-banner-area .breadcrumb-item+.breadcrumb-item::before {
            color: rgba(255,255,255,0.6);
        }

        /* Corner Message */
        .corner-message-section {
            padding: 60px 0;
        }
        .corner-message-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.06);
            padding: 40px;
            margin-bottom: 40px;
        }
        .corner-message-header {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }
        .corner-message-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #667eea;
            flex-shrink: 0;
        }
        .corner-message-title {
            font-size: 22px;
            font-weight: 700;
            color: #2c3e50;
            margin: 0;
        }
        .corner-message-designation {
            font-size: 14px;
            color: #667eea;
            font-weight: 600;
            margin: 5px 0;
        }
        .corner-message-name {
            font-size: 16px;
            color: #555;
            margin: 0;
        }
        .corner-message-body {
            font-size: 16px;
            line-height: 1.8;
            color: #444;
        }
        .corner-message-bottom {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 25px 30px;
            margin-top: 25px;
        }
        .corner-message-bottom h6 {
            font-size: 16px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 12px;
        }
        .corner-message-bottom ul li {
            padding: 8px 0;
            padding-left: 25px;
            position: relative;
            font-size: 14px;
            color: #555;
            line-height: 1.6;
            border-bottom: 1px solid #f0f0f0;
        }
        .corner-message-bottom ul li:last-child {
            border-bottom: none;
        }
        .corner-message-bottom ul li::before {
            content: "▸";
            position: absolute;
            left: 0;
            color: #667eea;
            font-weight: 700;
        }

        /* Topbar */
        .topbar-area {
            background: #1a2332;
            color: #fff;
            padding: 8px 0;
        }
        .topbar-update-notice {
            display: flex;
            align-items: center;
        }
        .topbar-update-notice-title {
            background: #e74c3c;
            padding: 3px 12px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: 600;
            margin-right: 10px;
            white-space: nowrap;
        }
        .topbar-update-notice-single {
            margin: 0;
            font-size: 13px;
        }
        .topbar-update-notice-single a {
            color: #fff;
            text-decoration: none;
        }
        .topbar-school-info-list {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 15px;
        }
        .topbar-school-info-list li {
            font-size: 12px;
            color: #8898aa;
        }
        .topbar-school-info-list li span {
            color: #fff;
            font-weight: 500;
        }

        /* Header */
        .header-area {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 10px 0;
        }
        .header-logo img {
            height: 50px;
        }
        .header-menu-list {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            align-items: center;
        }
        .header-menu-list > li {
            position: relative;
        }
        .header-menu-list > li > a {
            padding: 10px 15px;
            color: #333;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            display: block;
            transition: all 0.3s ease;
        }
        .header-menu-list > li > a:hover {
            color: #667eea;
        }
        .header-menu-list > li.active > a {
            color: #667eea;
        }
        .header-menu-list > li:hover .sub-menu {
            opacity: 1;
            visibility: visible;
            top: 100%;
        }
        .sub-menu {
            position: absolute;
            top: 120%;
            left: 0;
            background: #fff;
            min-width: 220px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border-radius: 5px;
            padding: 10px 0;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 999;
            list-style: none;
            margin: 0;
        }
        .sub-menu li a {
            padding: 8px 20px;
            color: #555;
            text-decoration: none;
            font-size: 13px;
            display: block;
            transition: all 0.3s ease;
        }
        .sub-menu li a:hover {
            background: #f8f9fa;
            color: #667eea;
        }
        .theme-btn {
            background: #667eea;
            color: #fff;
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .theme-btn:hover {
            background: #5a67d8;
            color: #fff;
            transform: translateY(-2px);
        }
        .mobile-menu-offcanvas-toggler {
            background: none;
            border: none;
            display: none;
            padding: 10px;
            cursor: pointer;
        }
        .mobile-menu-offcanvas-toggler .line {
            display: block;
            width: 25px;
            height: 3px;
            background: #333;
            margin: 4px 0;
        }

        /* Footer */
        .footer-area {
            background: #1a2332;
            color: #fff;
            padding: 40px 0 0 0;
            margin-top: 40px;
        }
        .footer-widget-title {
            color: #fff;
            margin-bottom: 20px;
            font-size: 18px;
            font-weight: 600;
        }
        .quick-links-inner {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .quick-links-inner li {
            padding: 6px 0;
        }
        .quick-links-inner li a {
            color: #8898aa;
            text-decoration: none;
            transition: all 0.3s;
        }
        .quick-links-inner li a:hover {
            color: #667eea;
        }
        .footer-contact-widget {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }
        .footer-contact-info a {
            color: #8898aa;
            text-decoration: none;
        }
        .footer-contact-info a:hover {
            color: #667eea;
        }
        .footer-contact-info p {
            color: #8898aa;
            margin: 0;
            line-height: 1.6;
        }
        .footer-contact-info ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .footer-contact-info ul li {
            color: #8898aa;
            font-size: 13px;
            padding: 2px 0;
        }
        .footer-contact-info ul li span {
            color: #fff;
        }
        .footer-bottom {
            background: #111a28;
            padding: 15px 0;
            margin-top: 30px;
        }
        .footer-copyright p {
            color: #8898aa;
            margin: 0;
            font-size: 13px;
        }
        .footer-social {
            text-align: right;
        }
        .footer-social span {
            color: #8898aa;
            font-size: 13px;
            margin-right: 15px;
        }
        .footer-social-list {
            display: inline-flex;
            list-style: none;
            padding: 0;
            margin: 0;
            gap: 10px;
        }
        .footer-social-list li a {
            display: block;
            transition: all 0.3s;
        }
        .footer-social-list li a:hover {
            transform: translateY(-3px);
        }
        .footer-social-list li a img {
            width: 24px;
            height: 24px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .header-menu {
                display: none !important;
            }
            .mobile-menu-offcanvas-toggler {
                display: block !important;
            }
            .header-menu-btn {
                display: none !important;
            }
            .header-right {
                justify-content: flex-end !important;
            }
            .footer-social {
                text-align: left !important;
                margin-top: 15px;
            }
        }
        @media (max-width: 768px) {
            .corner-message-header {
                flex-direction: column;
                text-align: center;
            }
            .corner-message-card {
                padding: 25px;
            }
            .corner-message-bottom {
                padding: 20px;
            }
            .page-banner-area h1 {
                font-size: 28px;
            }
            .topbar-school-info-list {
                justify-content: flex-start !important;
            }
        }
        @media (max-width: 576px) {
            .corner-message-avatar {
                width: 80px;
                height: 80px;
            }
            .corner-message-title {
                font-size: 18px;
            }
        }
    </style>
</head>

<body>
    <!-- Preloader -->
    <div id="preloader">
        <div class="preloader-main">
            <div></div><div></div><div></div><div></div>
        </div>
    </div>

    <!-- Back to top -->
    <div class="progress-wrap">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>

    <!-- ============================================ -->
    <!-- MOBILE MENU MODAL -->
    <!-- ============================================ -->
    <div class="modal mobile-menu-modal offcanvas-modal fade" id="offcanvas-modal">
        <div class="modal-dialog offcanvas-dialog">
            <div class="modal-content">
                <div class="modal-header offcanvas-header">
                    <div class="offcanvas-logo">
                        <a href="<?= $base_path ?>index.php">
                            <img src="<?= $base_path ?>assets/images/<?= $site_logo ?>" alt="#" />
                        </a>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fi fi-ss-cross"></i>
                    </button>
                </div>
                <div class="mobile-menu-modal-main-body">
                    <nav id="offcanvas-menu" class="navigation offcanvas-menu">
                        <ul id="nav mobile-nav" class="list-none offcanvas-men-list">
                            <li><a href="<?= $base_path ?>index.php">মূলপাতা</a></li>
                            <li>
                                <a class="menu-arrow" href="#">পরিচিতি</a>
                                <ul class="sub-menu">
                                    <li><a href="<?= $base_path ?>pages/about.php">প্রতিষ্ঠান পরিচিতি</a></li>
                                    <li><a href="<?= $base_path ?>pages/school-information.php">বিদ্যালয়ের তথ্যাদি</a></li>
                                    <li><a href="<?= $base_path ?>pages/corner-message.php">স্কুল পরিচালকদের বাণী</a></li>
                                </ul>
                            </li>
                            <li>
                                <a class="menu-arrow" href="#">জনবল</a>
                                <ul class="sub-menu">
                                    <li><a href="<?= $base_path ?>pages/teachers.php">শিক্ষক/শিক্ষিকা</a></li>
                                    <li><a href="<?= $base_path ?>pages/committee.php">স্কুল কমিটি সদস্যবৃন্দ</a></li>
                                </ul>
                            </li>
                            <li>
                                <a class="menu-arrow" href="#">শিক্ষার্থী</a>
                                <ul class="sub-menu">
                                    <li><a href="<?= $base_path ?>pages/running-student-data.php">অধ্যয়নরত শিক্ষার্থীর সংখ্যা</a></li>
                                    <li><a href="<?= $base_path ?>pages/student-list.php">অধ্যয়নরত শিক্ষার্থীর তালিকা</a></li>
                                </ul>
                            </li>
                            <li>
                                <a class="menu-arrow" href="#">পরীক্ষার ফলাফল</a>
                                <ul class="sub-menu">
                                    <li><a href="<?= $base_path ?>pages/public-exam.php">পাবলিক পরীক্ষা</a></li>
                                    <li><a href="<?= $base_path ?>pages/school-internal-exam.php">বিদ্যালয়ের অভ্যন্তরীন পরীক্ষা</a></li>
                                </ul>
                            </li>
                            <li><a href="<?= $base_path ?>pages/gallery.php">ছবির গ্যালারী</a></li>
                            <li><a href="<?= $base_path ?>pages/contact.php">যোগাযোগ</a></li>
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
                        <a href="<?= $base_path ?>admin/index.php" class="theme-btn" style="background:#28a745;">
                            <span><i class="fi fi-rs-sign-in-alt"></i> Dashboard</span>
                        </a>
                        <?php else: ?>
                        <a href="<?= $base_path ?>admin/login.php" class="theme-btn">
                            <span><i class="fi fi-rs-sign-in-alt"></i> Login</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- TOPBAR -->
    <!-- ============================================ -->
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
                                            <a href="<?= $base_path ?>pages/notice-details.php?id=<?= $notice['id'] ?>" target="_blank">
                                                <?= htmlspecialchars($notice['title']) ?>
                                            </a>
                                        </p>
                                    </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                <div class="topbar-update-notice-main">
                                    <p class="topbar-update-notice-single">
                                        <a href="#">কোন নোটিশ নেই</a>
                                    </p>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="topbar-update-notice-scroll">
                                <?php if (!empty($notices)): ?>
                                    <?php foreach ($notices as $notice): ?>
                                    <p class="topbar-update-notice-single">
                                        <a href="<?= $base_path ?>pages/notice-details.php?id=<?= $notice['id'] ?>" target="_blank">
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

    <!-- ============================================ -->
    <!-- HEADER -->
    <!-- ============================================ -->
    <header class="header-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="header-inner">
                        <div class="row align-items-center">
                            <div class="col-lg-8 col-xl-3 col-md-8 col-8">
                                <div class="header-logo">
                                    <a href="<?= $base_path ?>index.php">
                                        <img src="<?= $base_path ?>assets/images/<?= $site_logo ?>" alt="#" />
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-4 col-xl-9 col-md-4 col-4">
                                <div class="header-right">
                                    <div class="header-menu">
                                        <nav class="navigation">
                                            <ul class="header-menu-list">
                                                <li><a href="<?= $base_path ?>index.php">মূলপাতা</a></li>
                                                <li class="active">
                                                    <a href="<?= $base_path ?>pages/about.php">পরিচিতি <i class="fi-rr-angle-small-down"></i></a>
                                                    <ul class="sub-menu">
                                                        <li><a href="<?= $base_path ?>pages/about.php">প্রতিষ্ঠান পরিচিতি</a></li>
                                                        <li><a href="<?= $base_path ?>pages/school-information.php">বিদ্যালয়ের তথ্যাদি</a></li>
                                                        <li class="active"><a href="<?= $base_path ?>pages/corner-message.php">স্কুল পরিচালকদের বাণী</a></li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="<?= $base_path ?>pages/teachers.php">জনবল <i class="fi-rr-angle-small-down"></i></a>
                                                    <ul class="sub-menu">
                                                        <li><a href="<?= $base_path ?>pages/teachers.php">শিক্ষক/শিক্ষিকা</a></li>
                                                        <li><a href="<?= $base_path ?>pages/committee.php">স্কুল কমিটি সদস্যবৃন্দ</a></li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="<?= $base_path ?>pages/running-student-data.php">শিক্ষার্থী <i class="fi-rr-angle-small-down"></i></a>
                                                    <ul class="sub-menu">
                                                        <li><a href="<?= $base_path ?>pages/running-student-data.php">অধ্যয়নরত শিক্ষার্থীর সংখ্যা</a></li>
                                                        <li><a href="<?= $base_path ?>pages/student-list.php">অধ্যয়নরত শিক্ষার্থীর তালিকা</a></li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="<?= $base_path ?>pages/public-exam.php">পরীক্ষার ফলাফল <i class="fi-rr-angle-small-down"></i></a>
                                                    <ul class="sub-menu">
                                                        <li><a href="<?= $base_path ?>pages/public-exam.php">পাবলিক পরীক্ষা</a></li>
                                                        <li><a href="<?= $base_path ?>pages/school-internal-exam.php">বিদ্যালয়ের অভ্যন্তরীন পরীক্ষা</a></li>
                                                    </ul>
                                                </li>
                                                <li><a href="<?= $base_path ?>pages/gallery.php">ছবির গ্যালারী</a></li>
                                                <li><a href="<?= $base_path ?>pages/contact.php">যোগাযোগ</a></li>
                                            </ul>
                                        </nav>
                                    </div>
                                    <div class="header-menu-btn">
                                        <?php if ($is_logged_in): ?>
                                        <a href="<?= $base_path ?>admin/index.php" class="theme-btn" style="background:#28a745;">
                                            <i class="fi fi-rs-sign-in-alt"></i> Dashboard
                                        </a>
                                        <?php else: ?>
                                        <a href="<?= $base_path ?>admin/login.php" class="theme-btn">
                                            <i class="fi fi-rs-sign-in-alt"></i> Login
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <button type="button" class="mobile-menu-offcanvas-toggler" data-bs-toggle="modal" data-bs-target="#offcanvas-modal">
                                    <span class="line"></span>
                                    <span class="line"></span>
                                    <span class="line"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- ============================================ -->
    <!-- PAGE BANNER - শুধুমাত্র এখানে একবার -->
    <!-- ============================================ -->
    <section class="page-banner-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1>স্কুল পরিচালকদের বাণী</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?= $base_path ?>index.php">মূলপাতা</a></li>
                            <li class="breadcrumb-item active" aria-current="page">পরিচালকদের বাণী</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- CORNER MESSAGES -->
    <!-- ============================================ -->
    <section class="corner-message-section">
        <div class="container">
            <?php if (!empty($corner_messages)): ?>
                <?php foreach ($corner_messages as $msg): ?>
                <div class="corner-message-card">
                    <div class="corner-message-header">
                        <img src="<?= $base_path ?>assets/images/<?= htmlspecialchars($msg['image'] ?? 'corner-message/img-1.png') ?>" 
                             alt="<?= htmlspecialchars($msg['name']) ?>" 
                             class="corner-message-avatar" />
                        <div>
                            <h2 class="corner-message-title"><?= htmlspecialchars($msg['designation'] ?? '') ?> এর বাণী</h2>
                            <p class="corner-message-designation"><?= htmlspecialchars($msg['designation'] ?? '') ?></p>
                            <p class="corner-message-name"><?= htmlspecialchars($msg['name'] ?? '') ?></p>
                        </div>
                    </div>
                    <div class="corner-message-body">
                        <p><?= nl2br(htmlspecialchars($msg['message'] ?? '')) ?></p>
                    </div>
                    <div class="corner-message-bottom">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-12">
                                <h6>📌 স্কুলের লক্ষ্য ও উদ্দেশ্য সম্পর্কে</h6>
                                <ul>
                                    <li>আমাদের স্কুলের লক্ষ্য হল শিক্ষার্থীদের একটি সুন্দর ও সুস্থ পরিবেশে মানসম্মত শিক্ষা প্রদান করা।</li>
                                    <li>আমাদের স্কুলের উদ্দেশ্য হল শিক্ষার্থীদেরকে তাদের সম্পূর্ণ সম্ভাবনায় পৌঁছাতে সাহায্য করা।</li>
                                </ul>
                            </div>
                            <div class="col-lg-6 col-md-6 col-12">
                                <h6>📌 শিক্ষার্থীদের জন্য প্রত্যাশা সম্পর্কে</h6>
                                <ul>
                                    <li>আমরা শিক্ষার্থীদের কাছ থেকে আশা করি তারা কঠোর পরিশ্রম করবে, সৎ হবে, এবং অন্যদের প্রতি শ্রদ্ধাশীল হবে।</li>
                                    <li>আমরা শিক্ষার্থীদেরকে তাদের পড়াশোনার প্রতি মনোযোগী হতে উৎসাহিত করছি।</li>
                                </ul>
                            </div>
                            <div class="col-lg-6 col-md-6 col-12 mt-3">
                                <h6>📌 স্কুলের সাফল্য ও অর্জন সম্পর্কে</h6>
                                <ul>
                                    <li>আমাদের স্কুলের শিক্ষার্থীরা বিভিন্ন প্রতিযোগিতায় অংশগ্রহণ করে সাফল্য অর্জন করেছে।</li>
                                    <li>আমাদের স্কুলের শিক্ষার্থীরা বিভিন্ন সামাজিক ও সাংস্কৃতিক কার্যক্রমে অংশগ্রহণ করে।</li>
                                </ul>
                            </div>
                            <div class="col-lg-6 col-md-6 col-12 mt-3">
                                <h6>📌 স্কুলের ভবিষ্যৎ পরিকল্পনা সম্পর্কে</h6>
                                <ul>
                                    <li>আমরা আমাদের স্কুলের অবকাঠামোগত উন্নয়ন ও শিক্ষার মানোন্নয়নের লক্ষ্যে কাজ করছি।</li>
                                    <li>আমরা আমাদের স্কুলকে একটি আধুনিক ও ডিজিটাল শিক্ষাপ্রতিষ্ঠানে রূপান্তরিত করার লক্ষ্যে কাজ করছি।</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <h3 style="color: #2c3e50;">কোন বাণী পাওয়া যায়নি</h3>
                    <p class="text-muted">অ্যাডমিন প্যানেলে গিয়ে বাণী যোগ করুন</p>
                    <a href="<?= $base_path ?>admin/login.php" class="theme-btn" style="margin-top: 15px; display: inline-block;">
                        <i class="fi fi-rs-sign-in-alt"></i> অ্যাডমিন প্যানেলে যান
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- FOOTER -->
    <!-- ============================================ -->
    <footer class="footer-area">
        <div class="footer-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="footer-widget quick-links">
                            <h4 class="footer-widget-title">অন্যান্য লিঙ্ক</h4>
                            <ul class="quick-links-inner">
                                <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/link.svg" alt="#" />ওয়েব মেইল লগিন</a></li>
                                <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/link.svg" alt="#" />পিডিএস (সরকারি মাধ্যমিক)</a></li>
                                <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/link.svg" alt="#" />ই-স্কুল</a></li>
                                <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/link.svg" alt="#" />শিক্ষা মন্ত্রনালয়</a></li>
                                <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/link.svg" alt="#" />মাধ্যমিক ও উচ্চমাধ্যমিক শিক্ষা অধিদপ্তর</a></li>
                                <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/link.svg" alt="#" />ব্যানবেইস</a></li>
                                <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/link.svg" alt="#" />নায়েম</a></li>
                                <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/link.svg" alt="#" />এনসিটিবি</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="footer-widget quick-links">
                            <h4 class="footer-widget-title">গুরুত্বপূর্ণ লিঙ্ক</h4>
                            <ul class="quick-links-inner">
                                <li><a href="<?= $base_path ?>pages/contact.php">যোগাযোগ</a></li>
                                <li><a href="<?= $base_path ?>pages/about.php">প্রতিষ্ঠান পরিচিতি</a></li>
                                <li><a href="<?= $base_path ?>pages/school-information.php">প্রতিষ্ঠানের তথ্যাদি</a></li>
                                <li><a href="<?= $base_path ?>pages/teachers.php">সকল শিক্ষক/শিক্ষিকা বৃন্দ</a></li>
                                <li><a href="<?= $base_path ?>pages/committee.php">স্কুল কমিটির সদস্যবৃন্দ</a></li>
                                <li><a href="<?= $base_path ?>pages/gallery.php">ছবি এবং ভিডিও গ্যালারী</a></li>
                                <li><a href="<?= $base_path ?>pages/running-student-data.php">অধ্যায়ণরত শিক্ষার্থীর সংখ্যা</a></li>
                                <li><a href="<?= $base_path ?>pages/blog.php">সংবাদ/ ব্লগ সমূহ</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-12">
                        <div class="footer-widget contact">
                            <h4 class="footer-widget-title">যোগাযোগ</h4>
                            <div class="footer-contact-widget">
                                <div class="footer-contact-icon">
                                    <img src="<?= $base_path ?>assets/images/icons/map.svg" alt="#" />
                                </div>
                                <div class="footer-contact-info">
                                    <p class="footer-contact-text"><?= htmlspecialchars(getSetting('address') ?: 'Flat #B4, House No: 71, Road: 27, Gulshan-1, Dhaka 1212') ?></p>
                                </div>
                            </div>
                            <div class="footer-contact-widget">
                                <div class="footer-contact-icon">
                                    <img src="<?= $base_path ?>assets/images/icons/phone.svg" alt="#" />
                                </div>
                                <div class="footer-contact-info">
                                    <a href="tel:<?= htmlspecialchars(getSetting('phone_1') ?: '+880 1234 567890') ?>"><?= htmlspecialchars(getSetting('phone_1') ?: '+880 1234 567890') ?></a>
                                    <a href="tel:<?= htmlspecialchars(getSetting('phone_2') ?: '+880 1234 567890') ?>"><?= htmlspecialchars(getSetting('phone_2') ?: '+880 1234 567890') ?></a>
                                </div>
                            </div>
                            <div class="footer-contact-widget">
                                <div class="footer-contact-icon">
                                    <img src="<?= $base_path ?>assets/images/icons/envelope.svg" alt="#" />
                                </div>
                                <div class="footer-contact-info">
                                    <a href="mailto:<?= htmlspecialchars(getSetting('email_1') ?: 'info@xyzschool.com') ?>"><?= htmlspecialchars(getSetting('email_1') ?: 'info@xyzschool.com') ?></a>
                                    <a href="mailto:<?= htmlspecialchars(getSetting('email_2') ?: 'hello@xyzschool.com') ?>"><?= htmlspecialchars(getSetting('email_2') ?: 'hello@xyzschool.com') ?></a>
                                </div>
                            </div>
                            <div class="footer-contact-widget">
                                <div class="footer-contact-icon">
                                    <img src="<?= $base_path ?>assets/images/icons/info.svg" alt="#" />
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
                            <p class="footer-copyright-text">© <?= date('Y') ?> <?= htmlspecialchars($site_name) ?>. All right reserved.</p>
                            <span>Design & Developed by: <a href="#" target="_blank">School CMS</a></span>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="footer-social">
                            <span>Connect us</span>
                            <ul class="footer-social-list">
                                <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/facebook.svg" alt="#" /></a></li>
                                <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/linkedin.svg" alt="#" /></a></li>
                                <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/whatsapp.svg" alt="#" /></a></li>
                                <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/telegram.svg" alt="#" /></a></li>
                                <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/youtube.svg" alt="#" /></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="<?= $base_path ?>assets/plugins/js/jquery.min.js"></script>
    <script src="<?= $base_path ?>assets/plugins/js/jquery-migrate.js"></script>
    <script src="<?= $base_path ?>assets/plugins/js/modernizer.min.js"></script>
    <script src="<?= $base_path ?>assets/plugins/js/bootstrap.min.js"></script>
    <script src="<?= $base_path ?>assets/plugins/js/owl.carousel.min.js"></script>
    <script src="<?= $base_path ?>assets/plugins/js/magnific-popup.min.js"></script>
    <script src="<?= $base_path ?>assets/plugins/js/backToTop.js"></script>
    <script src="<?= $base_path ?>assets/plugins/js/wow.min.js"></script>
    <script src="<?= $base_path ?>assets/plugins/js/jquery-fancybox.min.js"></script>
    <script src="<?= $base_path ?>assets/plugins/js/jquery.counterup.min.js"></script>
    <script src="<?= $base_path ?>assets/plugins/js/waypoints.min.js"></script>
    <script src="<?= $base_path ?>assets/plugins/js/nice-select.min.js"></script>
    <script src="<?= $base_path ?>assets/plugins/js/active.js"></script>

    <script>
    $(document).ready(function() {
        setTimeout(function() {
            $('#preloader').fadeOut('slow');
        }, 1000);
        
        if ($('.topbar-update-notice-slider').length) {
            $('.topbar-update-notice-slider').owlCarousel({
                loop: true,
                margin: 0,
                items: 1,
                autoplay: true,
                autoplayTimeout: 4000,
                dots: false,
                nav: false
            });
        }
        
        $('.menu-arrow').click(function(e) {
            e.preventDefault();
            $(this).toggleClass('active');
            $(this).next('.sub-menu').slideToggle();
        });
    });
    </script>
</body>
</html>