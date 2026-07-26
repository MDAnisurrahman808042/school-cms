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
    $corner_messages = $pdo->query("SELECT * FROM corner_messages ORDER BY id LIMIT 2")->fetchAll();
}

// Get notices for topbar
$notices = [];
if (function_exists('tableExists') && tableExists('notices')) {
    $notices = $pdo->query("SELECT * FROM notices WHERE status = 'active' ORDER BY id DESC LIMIT 5")->fetchAll();
}

// Get site settings
$site_name = getSetting('site_name') ?: 'XYZ School & College';
$site_logo = getSetting('site_logo') ?: 'logo.svg';
$is_logged_in = isLoggedIn();
?>
<!DOCTYPE html>
<html class="no-js" lang="bn">
<head>
    <!-- Meta Tags -->
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="keywords" content="Site keywords here" />
    <meta name="description" content="XYZ School & College - Corner Messages" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Site Title -->
    <title>স্কুল পরিচালকদের বাণী - <?= htmlspecialchars($site_name) ?></title>

    <!-- Fav Icon -->
    <link rel="icon" href="<?= $base_path ?>assets/images/favicon.svg" />

    <!-- Bootstrap -->
    <link rel="stylesheet" href="<?= $base_path ?>assets/plugins/css/bootstrap.min.css" />
    <!-- Animate CSS -->
    <link rel="stylesheet" href="<?= $base_path ?>assets/plugins/css/animate.min.css" />
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="<?= $base_path ?>assets/plugins/css/owl.carousel.min.css" />
    <!-- Magnific Popup CSS -->
    <link rel="stylesheet" href="<?= $base_path ?>assets/plugins/css/magnific-popup.min.css" />
    <!-- FancyBox CSS -->
    <link rel="stylesheet" href="<?= $base_path ?>assets/plugins/css/fancybox.css" />
    <!-- Nice Select CSS -->
    <link rel="stylesheet" href="<?= $base_path ?>assets/plugins/css/nice-select.min.css" />
    <!-- Icofont -->
    <link rel="stylesheet" href="<?= $base_path ?>assets/plugins/css/icofont.css" />
    <!-- Uicons -->
    <link rel="stylesheet" href="<?= $base_path ?>assets/plugins/css/uicons.css" />
    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= $base_path ?>style.css" />

    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<body>
    <!--[if IE]>
      <p class="browserupgrade">
        You are using an <strong>outdated</strong> browser. Please
        <a href="https://browsehappy.com/">upgrade your browser</a> to improve
        your experience and security.
      </p>
    <![endif]-->

    <!-- Preloader -->
    <div id="preloader">
        <div class="preloader-main">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>
    <!-- End Preloader -->

    <!-- Back to top start -->
    <div class="progress-wrap">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>
    <!-- Back to top end -->

    <!-- Mobile Menu Modal -->
    <div class="modal mobile-menu-modal offcanvas-modal fade" id="offcanvas-modal">
        <div class="modal-dialog offcanvas-dialog">
            <div class="modal-content">
                <div class="modal-header offcanvas-header">
                    <!-- offcanvas-logo-start -->
                    <div class="offcanvas-logo">
                        <a href="<?= $base_path ?>index.php">
                            <img src="<?= $base_path ?>assets/images/<?= $site_logo ?>" alt="#" />
                        </a>
                    </div>
                    <!-- offcanvas-logo-end -->
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fi fi-ss-cross"></i>
                    </button>
                </div>
                <div class="mobile-menu-modal-main-body">
                    <!-- offcanvas-menu start -->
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
                    <!-- offcanvas-menu end -->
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
    <!-- End Mobile Menu Modal -->

    <!-- Topbar Area -->
    <div class="topbar-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12 col-xl-6 col-12">
                    <div class="topbar-left">
                        <div class="topbar-update-notice">
                            <span class="topbar-update-notice-title">আপডেট</span>
                            <!-- Update Notice Slider -->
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
                            <!-- Update Notice Scroll -->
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
    <!-- End Topbar Area -->

    <!-- Header Area -->
    <header id="active-sticky" class="header-area">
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
                                <!-- Mobile Menu Button -->
                                <button type="button" class="mobile-menu-offcanvas-toggler" data-bs-toggle="modal" data-bs-target="#offcanvas-modal">
                                    <span class="line"></span>
                                    <span class="line"></span>
                                    <span class="line"></span>
                                </button>
                                <!-- End Mobile Menu Button -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- End Header Area -->

    <!-- Breadcrumbs Area -->
    <section class="breadcrumbs-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8 col-12">
                    <div class="breadcrumbs-content">
                        <h3 class="breadcrumbs-content-title">স্কুল পরিচালকদের বাণী</h3>
                        <ul class="breadcrumbs-menu">
                            <li>
                                <a href="<?= $base_path ?>index.php"><i class="fi-ss-home"></i> মূলপাতা</a>
                                <i class="fi-rr-angle-small-right"></i>
                            </li>
                            <li class="active">
                                <a href="<?= $base_path ?>pages/corner-message.php">পরিচালকদের বাণী</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Breadcrumbs Area -->

    <!-- Corner Message Area -->
    <?php if (!empty($corner_messages)): ?>
        <?php foreach ($corner_messages as $index => $msg): ?>
        <section class="corner-message-page-widget section-padding <?= $index > 0 ? 'pt-0' : '' ?>">
            <div class="container">
                <div class="corner-message-page-widget-inner">
                    <div class="row">
                        <div class="col-12">
                            <div class="corner-message-page-widget-top">
                                <div class="c-message-page-widget-top-info">
                                    <div class="corner-message-img">
                                        <img src="<?= $base_path ?>assets/images/<?= $msg['image'] ?: 'corner-message/img-1.png' ?>" alt="#" />
                                    </div>
                                    <div class="corner-message-info">
                                        <img src="<?= $base_path ?>assets/images/icons/quote.svg" alt="#" />
                                        <h4 class="corner-message-info-title"><?= htmlspecialchars($msg['designation']) ?> এর বাণী</h4>
                                        <span class="c-message-title-seperetor"></span>
                                        <p class="corner-message-info-name"><?= htmlspecialchars($msg['name']) ?></p>
                                    </div>
                                </div>
                                <p class="c-message-page-widget-text">
                                    <?= nl2br(htmlspecialchars($msg['message'])) ?>
                                </p>
                            </div>
                            <div class="corner-message-page-widget-bottom">
                                <div class="row g-0">
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <div class="c-message-page-widget-bottom-left">
                                            <div class="c-message-page-widget-list">
                                                <h6>স্কুলের লক্ষ্য ও উদ্দেশ্য সম্পর্কে</h6>
                                                <ul>
                                                    <li>আমাদের স্কুলের লক্ষ্য হল শিক্ষার্থীদের একটি সুন্দর ও সুস্থ পরিবেশে মানসম্মত শিক্ষা প্রদান করা। আমরা শিক্ষার্থীদেরকে একজন ভালো মানুষ হিসেবে গড়ে তোলার লক্ষ্যে কাজ করছি।</li>
                                                    <li>আমাদের স্কুলের উদ্দেশ্য হল শিক্ষার্থীদেরকে তাদের সম্পূর্ণ সম্ভাবনায় পৌঁছাতে সাহায্য করা। আমরা শিক্ষার্থীদেরকে তাদের মেধা ও প্রতিভা বিকাশের সুযোগ করে দিচ্ছি।</li>
                                                </ul>
                                            </div>
                                            <div class="c-message-page-widget-list">
                                                <h6>শিক্ষার্থীদের জন্য প্রত্যাশা সম্পর্কে</h6>
                                                <ul>
                                                    <li>আমরা শিক্ষার্থীদের কাছ থেকে আশা করি তারা কঠোর পরিশ্রম করবে, সৎ হবে, এবং অন্যদের প্রতি শ্রদ্ধাশীল হবে। আমরা চাই শিক্ষার্থীরা স্কুল থেকে বেরিয়ে এসে একজন ভালো মানুষ হিসেবে পরিণত হবে।</li>
                                                    <li>আমরা শিক্ষার্থীদেরকে তাদের পড়াশোনার প্রতি মনোযোগী হতে উৎসাহিত করছি। আমরা চাই শিক্ষার্থীরা তাদের সম্ভাবনায় পৌঁছাতে কঠোর পরিশ্রম করবে।</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <div class="c-message-page-widget-bottom-right">
                                            <div class="c-message-page-widget-list">
                                                <h6>স্কুলের সাফল্য ও অর্জন সম্পর্কে</h6>
                                                <ul>
                                                    <li>আমাদের স্কুলের শিক্ষার্থীরা বিভিন্ন প্রতিযোগিতায় অংশগ্রহণ করে সাফল্য অর্জন করেছে। আমরা গর্বিত যে আমাদের শিক্ষার্থীরা তাদের মেধা ও প্রতিভা প্রদর্শন করতে সক্ষম হয়েছে।</li>
                                                    <li>আমাদের স্কুলের শিক্ষার্থীরা বিভিন্ন সামাজিক ও সাংস্কৃতিক কার্যক্রমে অংশগ্রহণ করে। আমরা আনন্দিত যে আমাদের শিক্ষার্থীরা সৃজনশীল ও দক্ষ হিসেবে নিজেদেরকে প্রকাশ করতে সক্ষম হয়েছে।</li>
                                                </ul>
                                            </div>
                                            <div class="c-message-page-widget-list">
                                                <h6>স্কুলের ভবিষ্যৎ পরিকল্পনা সম্পর্কে</h6>
                                                <ul>
                                                    <li>আমরা আমাদের স্কুলের অবকাঠামোগত উন্নয়ন ও শিক্ষার মানোন্নয়নের লক্ষ্যে কাজ করছি। আমরা চাই আমাদের স্কুল একটি আদর্শ শিক্ষাপ্রতিষ্ঠান হিসেবে পরিচিতি লাভ করুক।</li>
                                                    <li>আমরা আমাদের স্কুলকে একটি আধুনিক ও ডিজিটাল শিক্ষাপ্রতিষ্ঠানে রূপান্তরিত করার লক্ষ্যে কাজ করছি। আমরা চাই আমাদের শিক্ষার্থীরা বিশ্বের সাথে তাল মিলিয়ে চলতে সক্ষম হোক।</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php endforeach; ?>
    <?php else: ?>
        <section class="corner-message-page-widget section-padding">
            <div class="container">
                <div class="text-center py-5">
                    <h3 style="color: #2c3e50;">কোন বাণী পাওয়া যায়নি</h3>
                    <p class="text-muted">অ্যাডমিন প্যানেলে গিয়ে বাণী যোগ করুন</p>
                    <a href="<?= $base_path ?>admin/login.php" class="theme-btn" style="margin-top: 15px; display: inline-block;">
                        <i class="fi fi-rs-sign-in-alt"></i> অ্যাডমিন প্যানেলে যান
                    </a>
                </div>
            </div>
        </section>
    <?php endif; ?>
    <!-- End Corner Message Area -->


    <!-- Jquery JS -->
    <script src="<?= $base_path ?>assets/plugins/js/jquery.min.js"></script>
    <script src="<?= $base_path ?>assets/plugins/js/jquery-migrate.js"></script>
    <!-- Modernizer JS -->
    <script src="<?= $base_path ?>assets/plugins/js/modernizer.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="<?= $base_path ?>assets/plugins/js/bootstrap.min.js"></script>
    <!-- Owl Carousel Slider JS -->
    <script src="<?= $base_path ?>assets/plugins/js/owl.carousel.min.js"></script>
    <!-- Magnific Popup JS -->
    <script src="<?= $base_path ?>assets/plugins/js/magnific-popup.min.js"></script>
    <!-- Back To Top JS -->
    <script src="<?= $base_path ?>assets/plugins/js/backToTop.js"></script>
    <!-- Wow JS -->
    <script src="<?= $base_path ?>assets/plugins/js/wow.min.js"></script>
    <!-- FancyBox JS -->
    <script src="<?= $base_path ?>assets/plugins/js/jquery-fancybox.min.js"></script>
    <!-- CounterUp  JS -->
    <script src="<?= $base_path ?>assets/plugins/js/jquery.counterup.min.js"></script>
    <script src="<?= $base_path ?>assets/plugins/js/waypoints.min.js"></script>
    <!-- Nice Select JS -->
    <script src="<?= $base_path ?>assets/plugins/js/nice-select.min.js"></script>
    <!-- Main JS -->
    <script src="<?= $base_path ?>assets/plugins/js/active.js"></script>

    <script>
    $(document).ready(function() {
        // Preloader
        setTimeout(function() {
            $('#preloader').fadeOut('slow');
        }, 1000);
        
        // Owl Carousel - Topbar Notice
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
        
        // Mobile Menu Toggle
        $('.menu-arrow').click(function(e) {
            e.preventDefault();
            $(this).toggleClass('active');
            $(this).next('.sub-menu').slideToggle();
        });
    });
    </script>
</body>
</html>