<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Define base path
$base_path = '../';

// Check if config files exist before requiring them
if (file_exists(__DIR__ . '/../config/database.php')) {
    require_once __DIR__ . '/../config/database.php';
} else {
    // Fallback if database config doesn't exist
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'school_db');
    define('DB_USER', 'root');
    define('DB_PASS', '');
}

if (file_exists(__DIR__ . '/../config/functions.php')) {
    require_once __DIR__ . '/../config/functions.php';
}

// Define fallback functions if they don't exist
if (!function_exists('tableExists')) {
    function tableExists($table) {
        return false; // Simple fallback
    }
}

if (!function_exists('getSetting')) {
    function getSetting($key) {
        return null; // Simple fallback
    }
}

if (!function_exists('isLoggedIn')) {
    function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
}

// Get about us content from database
$about = [
    'title' => 'প্রতিষ্ঠান সম্পর্কে',
    'content' => 'এক্সওয়াইজেধ স্কুল এবং কলেজ এর অতীত গৌরবোজ্জ্বল বর্তমান প্রশংসনীয়। ২০২৩ ইংরেজীর ২০ শে জানুয়ারী এক্সওয়াইজেধ স্কুল এবং কলেজ এর স্থানীয় ম্যাজিষ্ট্রেট অফিসের তৎকালীন প্রধান কারণিক মি: এক্সওয়াইজেধ কর্তৃক প্রতিষ্ঠিত। তখন এটা এক্সওয়াইজেধ গভর্ণমেন্ট স্কুল নামে পরিচিত ছিল। ৯ জন বাংলাদেশী, ১ জন হিন্দু ও ৮ জন মুসলমান বিদ্যোৎসাহী ব্যক্তির একটি কমিটির উপর এর পরিচালনার দায়িত্ব ন্যাস্ত ছিল। এদেশের অধিবাসীদের বাংলায় শিক্ষায় শিক্ষিত করার জন্য এ বিদ্যালয় চালু করা হয়। ২০২৩ ইংরেজির ১ ই মে মি: এক্সওয়াইজেধ বিদ্যালয়ের প্রধান শিক্ষক নিযুক্ত হন।',
    'image' => 'about-us.jpg'
];

// Try to get real data if database exists
try {
    if (function_exists('tableExists') && function_exists('getSetting')) {
        if (tableExists('about_us')) {
            global $pdo;
            if (isset($pdo) && $pdo instanceof PDO) {
                $stmt = $pdo->query("SELECT * FROM about_us ORDER BY id DESC LIMIT 1");
                if ($stmt) {
                    $about_data = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($about_data) {
                        $about = array_merge($about, $about_data);
                    }
                }
            }
        }
    }
} catch (Exception $e) {
    // Fallback to default data if database query fails
}

// Get notices for topbar
$notices = [];
try {
    if (function_exists('tableExists') && function_exists('getSetting')) {
        if (tableExists('notices')) {
            global $pdo;
            if (isset($pdo) && $pdo instanceof PDO) {
                $stmt = $pdo->query("SELECT * FROM notices WHERE status = 'active' ORDER BY id DESC LIMIT 5");
                if ($stmt) {
                    $notices = $stmt->fetchAll(PDO::FETCH_ASSOC);
                }
            }
        }
    }
} catch (Exception $e) {
    $notices = [];
}

// Get site settings with fallbacks
$site_name = function_exists('getSetting') ? (getSetting('site_name') ?: 'XYZ School & College') : 'XYZ School & College';
$site_logo = function_exists('getSetting') ? (getSetting('site_logo') ?: 'logo.svg') : 'logo.svg';
$is_logged_in = function_exists('isLoggedIn') ? isLoggedIn() : false;

// Set image path with fallback
$about_image_path = !empty($about['image']) ? $base_path . 'assets/images/' . $about['image'] : '';
$about_image = $about_image_path;

// Check if the image file exists on server
if (!empty($about_image)) {
    $server_path = $_SERVER['DOCUMENT_ROOT'] . '/school-cms/assets/images/' . $about['image'];
    if (!file_exists($server_path) && !empty($about_image)) {
        $about_image = 'https://picsum.photos/600/400?random=1';
    }
} else {
    $about_image = 'https://picsum.photos/600/400?random=1';
}

// Get settings with fallbacks
$address = function_exists('getSetting') ? (getSetting('address') ?: 'Flat #B4, House No: 71, Road: 27, Gulshan-1, Dhaka 1212') : 'Flat #B4, House No: 71, Road: 27, Gulshan-1, Dhaka 1212';
$phone_1 = function_exists('getSetting') ? (getSetting('phone_1') ?: '+880 1234 567890') : '+880 1234 567890';
$phone_2 = function_exists('getSetting') ? (getSetting('phone_2') ?: '+880 1234 567890') : '+880 1234 567890';
$email_1 = function_exists('getSetting') ? (getSetting('email_1') ?: 'info@xyzschool.com') : 'info@xyzschool.com';
$email_2 = function_exists('getSetting') ? (getSetting('email_2') ?: 'hello@xyzschool.com') : 'hello@xyzschool.com';
$eiin = function_exists('getSetting') ? (getSetting('eiin') ?: '121314') : '121314';
?>
<!DOCTYPE html>
<html class="no-js" lang="bn">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="keywords" content="School, College, About, XYZ School, Bangladesh" />
    <meta name="description" content="XYZ School & College - About Us - Learn about our history, mission, and vision" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>প্রতিষ্ঠান পরিচিতি - <?= htmlspecialchars($site_name) ?></title>
    <link rel="icon" href="<?= $base_path ?>assets/images/favicon.svg" />
    
    <!-- CSS - CDN Links -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icofont/1.0.1/icofont.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" />
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    
    <style>
        /* ============================================
           CSS VARIABLES & ROOT STYLES
           ============================================ */
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --title-color: #2c3e50;
            --white-color: #ffffff;
            --white-color-3: #f8f9fa;
            --border-color: #e4eeec;
            --text-color: #555;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Noto Sans Bengali', 'Noto Sans', sans-serif;
            background: #fff;
            color: #333;
            overflow-x: hidden;
        }
        img {
            max-width: 100%;
            height: auto;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        .section-padding {
            padding: 80px 0;
        }
        .bg-light {
            background: #f8f9fa;
        }
        
        /* ============================================
           TOPBAR
           ============================================ */
        .topbar-area {
            background: #1a2332;
            color: #fff;
            padding: 8px 0;
        }
        .topbar-update-notice {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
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
        .topbar-update-notice-single a:hover {
            color: #667eea;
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
        
        /* ============================================
           HEADER / MENU BAR
           ============================================ */
        .header-area {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 10px 0;
            position: sticky;
            top: 0;
            z-index: 999;
        }
        .header-logo img {
            height: 50px;
            width: auto;
        }
        .header-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }
        .header-menu {
            display: flex;
            align-items: center;
        }
        .header-menu-list {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            align-items: center;
            flex-wrap: wrap;
        }
        .header-menu-list > li {
            position: relative;
            list-style: none;
        }
        .header-menu-list > li > a {
            padding: 10px 15px;
            color: #333;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            display: block;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        .header-menu-list > li > a:hover {
            color: var(--primary-color);
        }
        .header-menu-list > li.active > a {
            color: var(--primary-color);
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
            color: var(--primary-color);
        }
        .theme-btn {
            background: var(--primary-color);
            color: #fff;
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            display: inline-block;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .theme-btn:hover {
            background: #5a67d8;
            color: #fff;
            transform: translateY(-2px);
        }
        .theme-btn i {
            margin-right: 5px;
        }
        .mobile-menu-offcanvas-toggler {
            background: none;
            border: none;
            display: none;
            padding: 10px;
            cursor: pointer;
            flex-direction: column;
            gap: 4px;
            margin-left: 100px;
        }
        .mobile-menu-offcanvas-toggler .line {
            display: block;
            width: 25px;
            height: 3px;
            background: #333;
            transition: all 0.3s ease;
            border-radius: 2px;
        }
        
        /* ============================================
           PAGE BANNER
           ============================================ */
        .page-banner-area {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 80px 0;
            text-align: center;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .page-banner-area::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 500px;
            height: 500px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            transform: rotate(25deg);
        }
        .page-banner-area h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }
        .page-banner-area .breadcrumb {
            background: transparent;
            justify-content: center;
            padding: 0;
            margin: 0;
            position: relative;
            z-index: 1;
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
        
        /* ============================================
           ABOUT SECTION
           ============================================ */
        .about-section {
            padding: 80px 0;
        }
        .about-content h2 {
            font-size: 32px;
            font-weight: 700;
            color: var(--title-color);
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 15px;
        }
        .about-content h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }
        .about-content p {
            font-size: 16px;
            line-height: 1.9;
            color: var(--text-color);
            margin-bottom: 15px;
        }
        .about-image {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }
        .about-image:hover {
            transform: scale(1.01);
            box-shadow: 0 15px 50px rgba(0,0,0,0.12);
        }
        .about-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            display: block;
        }
        
        /* ============================================
           STATISTICS SECTION
           ============================================ */
        .stats-section {
            background: #f8f9fa;
            padding: 80px 0;
        }
        .section-head {
            text-align: center;
            margin-bottom: 50px;
        }
        .section-head-title {
            font-size: 32px;
            font-weight: 700;
            color: var(--title-color);
            position: relative;
            display: inline-block;
            padding-bottom: 15px;
        }
        .section-head-title .title-line {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }
        .stat-item {
            text-align: center;
            padding: 35px 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.04);
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }
        .stat-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }
        .stat-number {
            font-size: 48px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 5px;
            line-height: 1.2;
        }
        .stat-label {
            font-size: 16px;
            color: var(--text-color);
            font-weight: 500;
        }
        
        /* ============================================
           MISSION & VISION SECTION
           ============================================ */
        .mission-vision-section {
            padding: 80px 0;
        }
        .mission-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.06);
            padding: 35px 30px;
            height: 100%;
            transition: all 0.3s ease;
            background: #fff;
            margin-bottom: 20px;
        }
        .mission-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 40px rgba(0,0,0,0.1);
        }
        .mission-card h4 {
            font-size: 24px;
            font-weight: 700;
            color: var(--title-color);
            margin-bottom: 15px;
        }
        .mission-card h4 i {
            color: var(--primary-color);
            margin-right: 10px;
        }
        .mission-card p {
            font-size: 15px;
            line-height: 1.8;
            color: var(--text-color);
            margin-bottom: 15px;
        }
        .mission-card ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .mission-card ul li {
            padding: 8px 0;
            padding-left: 28px;
            position: relative;
            font-size: 14px;
            color: var(--text-color);
            line-height: 1.6;
            border-bottom: 1px solid #f0f0f0;
        }
        .mission-card ul li:last-child {
            border-bottom: none;
        }
        .mission-card ul li::before {
            content: "▸";
            position: absolute;
            left: 0;
            color: var(--primary-color);
            font-weight: 700;
        }
        
        /* ============================================
           FOOTER
           ============================================ */
        .footer-area {
            background: #1a2332;
            color: #fff;
            padding: 60px 0 0 0;
        }
        .footer-widget-title {
            color: #fff;
            margin-bottom: 20px;
            font-size: 18px;
            font-weight: 600;
            position: relative;
            padding-bottom: 12px;
        }
        .footer-widget-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--primary-color);
            border-radius: 2px;
        }
        .footer-widget ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .footer-widget ul li {
            padding: 6px 0;
        }
        .footer-widget ul li a {
            color: #8898aa;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 14px;
        }
        .footer-widget ul li a:hover {
            color: var(--primary-color);
            padding-left: 5px;
        }
        .footer-contact-info {
            color: #8898aa;
        }
        .footer-contact-info p {
            margin-bottom: 10px;
            font-size: 14px;
            line-height: 1.6;
        }
        .footer-contact-info i {
            color: var(--primary-color);
            margin-right: 10px;
            width: 20px;
        }
        .footer-contact-info a {
            color: #8898aa;
            text-decoration: none;
            transition: all 0.3s;
        }
        .footer-contact-info a:hover {
            color: var(--primary-color);
        }
        .footer-bottom {
            background: #111a28;
            padding: 15px 0;
            margin-top: 40px;
        }
        .footer-bottom p {
            color: #8898aa;
            margin: 0;
            font-size: 13px;
        }
        .footer-bottom a {
            color: var(--primary-color);
            text-decoration: none;
        }
        .footer-bottom a:hover {
            color: #fff;
        }
        .footer-social {
            text-align: right;
        }
        .footer-social span {
            color: #8898aa;
            margin-right: 15px;
            font-size: 14px;
        }
        .footer-social ul {
            display: inline-flex;
            list-style: none;
            padding: 0;
            margin: 0;
            gap: 10px;
        }
        .footer-social ul li a {
            display: inline-block;
            width: 36px;
            height: 36px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            text-align: center;
            line-height: 36px;
            color: #8898aa;
            transition: all 0.3s ease;
        }
        .footer-social ul li a:hover {
            background: var(--primary-color);
            color: #fff;
            transform: translateY(-3px);
        }
        
        /* ============================================
           MOBILE MENU MODAL
           ============================================ */
        .mobile-menu-modal {
            z-index: 9999999;
        }
        .mobile-menu-modal .offcanvas-logo img {
            width: 174px;
            height: 40px;
            object-fit: contain;
        }
        .mobile-menu-modal .offcanvas-dialog {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            margin: 0;
        }
        .mobile-menu-modal .offcanvas-dialog .modal-content {
            height: 100%;
            border-radius: 0;
            border: 0;
        }
        .mobile-menu-modal.offcanvas-modal.modal.fade .modal-dialog {
            transform: translateX(-100%);
        }
        .mobile-menu-modal.offcanvas-modal.modal.show .modal-dialog {
            transform: translateX(0%);
        }
        .mobile-menu-modal .offcanvas-header {
            border: none;
            padding: 18px 20px !important;
            position: relative;
            border-radius: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--white-color-3);
        }
        .mobile-menu-modal .offcanvas-header .btn-close {
            color: var(--primary-color);
            opacity: 1;
            width: 35px;
            height: 35px;
            line-height: 39px;
            border-radius: 100%;
            padding: 0;
            border: 1px solid var(--primary-color) !important;
            font-size: 13px;
            background: transparent;
            transition: all 0.4s ease;
            margin: 0;
            float: right;
        }
        .mobile-menu-modal .offcanvas-header .btn-close:hover {
            background: var(--primary-color);
            border: 1px solid transparent;
            color: var(--white-color);
        }
        .mobile-menu-modal-main-body {
            padding: 24px 20px;
            overflow-y: scroll;
            flex: 1;
        }
        .offcanvas-men-list {
            padding-bottom: 0;
        }
        .mobile-menu-modal .offcanvas-menu li {
            margin-bottom: 12px;
            border-bottom: 1px solid #e4eeec;
            padding-bottom: 12px;
            list-style: none;
        }
        .mobile-menu-modal .offcanvas-menu li:last-child {
            margin: 0;
            padding: 0;
            border: none;
        }
        .mobile-menu-modal .offcanvas-menu li a {
            font-weight: 500;
            display: block;
            text-transform: capitalize;
            color: var(--title-color);
            font-size: 16px;
            text-decoration: none;
        }
        .mobile-menu-modal .offcanvas-menu li a:hover {
            color: var(--primary-color);
        }
        .mobile-menu-modal .offcanvas-menu li a i {
            margin-left: 10px;
        }
        #offcanvas-menu .sub-menu {
            margin-top: 12px;
            margin-left: 12px;
            display: none;
            position: static;
            box-shadow: none;
            padding: 0;
            opacity: 1;
            visibility: visible;
        }
        #offcanvas-menu .sub-menu li {
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e4eeec;
        }
        #offcanvas-menu .sub-menu li a {
            font-size: 15px;
            padding: 0;
        }
        #offcanvas-menu .menu-arrow {
            position: relative;
            cursor: pointer;
        }
        #offcanvas-menu .menu-arrow::before {
            position: absolute;
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            content: "\f107";
            font-size: 16px;
            right: 0;
            top: 0;
            width: 24px;
            height: 24px;
            background: var(--white-color-3);
            border-radius: 100%;
            color: var(--primary-color);
            text-align: center;
            line-height: 24px;
            transition: all 0.4s ease;
        }
        #offcanvas-menu .menu-arrow.active::before {
            background: var(--primary-color);
            color: var(--white-color);
            content: "\f106";
        }
        #offcanvas-menu .menu-arrow.active a {
            color: var(--primary-color);
        }
        .mobile-menu-modal-main-bottom {
            padding: 20px;
            border-top: 1px solid var(--border-color);
            background: #fff;
        }
        .mobile-menu-modal-bottom .theme-btn {
            text-align: center;
            width: 100%;
            justify-content: center;
            padding: 12px;
            font-size: 15px;
            height: 44px;
            display: block;
        }
        
        /* ============================================
           PRELOADER
           ============================================ */
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #fff;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .preloader-main {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* ============================================
           BACK TO TOP
           ============================================ */
        .progress-wrap {
            position: fixed;
            right: 25px;
            bottom: 25px;
            width: 45px;
            height: 45px;
            cursor: pointer;
            border-radius: 50%;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .progress-wrap.active-progress {
            opacity: 1;
            visibility: visible;
        }
        .progress-wrap svg {
            transform: rotate(-90deg);
            position: absolute;
        }
        .progress-wrap .progress-circle {
            width: 100%;
            height: 100%;
        }
        .progress-wrap .progress-circle path {
            stroke: var(--primary-color);
            stroke-width: 4;
            fill: none;
            stroke-dasharray: 120;
            stroke-dashoffset: 0;
            transition: stroke-dashoffset 0.3s;
        }
        .progress-wrap::after {
            content: "↑";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #333;
            font-size: 18px;
            font-weight: 700;
        }
        .progress-wrap:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
        }
        
        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 992px) {
            .header-menu {
                display: none !important;
            }
            .mobile-menu-offcanvas-toggler {
                display: flex !important;
            }
            .header-menu-btn {
                display: none !important;
            }
            .header-right {
                justify-content: flex-end !important;
            }
            .page-banner-area h1 {
                font-size: 32px;
            }
            .page-banner-area {
                padding: 60px 0;
            }
            .about-section {
                padding: 60px 0;
            }
            .about-image img {
                height: 350px;
            }
            .stats-section {
                padding: 60px 0;
            }
            .mission-vision-section {
                padding: 60px 0;
            }
            .mobile-menu-modal .offcanvas-dialog {
                width: 400px;
            }
        }
        
        @media (max-width: 768px) {
            .topbar-school-info-list {
                justify-content: flex-start !important;
                gap: 10px;
                margin-top: 5px;
            }
            .topbar-school-info-list li {
                font-size: 11px !important;
            }
            .topbar-update-notice-title {
                font-size: 10px !important;
                padding: 2px 8px !important;
            }
            .topbar-update-notice-single {
                font-size: 11px !important;
            }
            
            .page-banner-area {
                padding: 50px 0;
            }
            .page-banner-area h1 {
                font-size: 26px;
            }
            
            .about-section .row {
                flex-direction: column-reverse !important;
            }
            .about-section .row .col-lg-6 {
                width: 100% !important;
                flex: 0 0 100% !important;
                max-width: 100% !important;
            }
            .about-image {
                margin-top: 25px;
            }
            .about-image img {
                height: 250px;
            }
            .about-content h2 {
                font-size: 24px;
            }
            
            .stats-section {
                padding: 50px 0;
            }
            .stat-item {
                padding: 20px 15px;
            }
            .stat-number {
                font-size: 36px;
            }
            
            .mission-vision-section {
                padding: 50px 0;
            }
            .mission-card {
                padding: 25px 20px;
            }
            .mission-card h4 {
                font-size: 20px;
            }
            
            .footer-area {
                padding: 40px 0 0 0;
            }
            .footer-widget {
                margin-bottom: 30px;
            }
            .footer-social {
                text-align: center !important;
                margin-top: 15px;
            }
            .footer-bottom p {
                text-align: center !important;
            }
            .mobile-menu-modal .offcanvas-dialog {
                width: 85%;
            }
        }
        
        @media (max-width: 576px) {
            .page-banner-area {
                padding: 40px 0;
            }
            .page-banner-area h1 {
                font-size: 22px;
            }
            .about-section {
                padding: 40px 0;
            }
            .about-image img {
                height: 200px;
            }
            .about-content h2 {
                font-size: 20px;
            }
            .about-content p {
                font-size: 14px;
            }
            .stat-number {
                font-size: 28px;
            }
            .stat-item {
                padding: 15px 10px;
            }
            .mission-card {
                padding: 20px 15px;
            }
            .mission-card h4 {
                font-size: 18px;
            }
            .mission-card p {
                font-size: 13px;
            }
            .mission-card ul li {
                font-size: 12px;
            }
            .mobile-menu-modal .offcanvas-dialog {
                width: 95%;
            }
        }
    </style>
</head>

<body>
    <!-- Preloader -->
    <div id="preloader">
        <div class="preloader-main"></div>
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
    <div class="modal mobile-menu-modal offcanvas-modal fade" id="offcanvas-modal" tabindex="-1">
        <div class="modal-dialog offcanvas-dialog">
            <div class="modal-content">
                <div class="modal-header offcanvas-header">
                    <div class="offcanvas-logo">
                        <a href="<?= $base_path ?>index.php">
                            <img src="<?= $base_path ?>assets/images/<?= htmlspecialchars($site_logo) ?>" alt="Logo" style="height: 40px;" />
                        </a>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="mobile-menu-modal-main-body">
                    <nav id="offcanvas-menu" class="navigation offcanvas-menu">
                        <ul class="list-none offcanvas-men-list">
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
                        <ul class="topbar-school-info-list" style="justify-content:center;">
                            <li>EIIN No:<span><?= htmlspecialchars($eiin) ?></span></li>
                            <li>School code:<span>123456</span></li>
                            <li>Reg. No:<span>121314151617</span></li>
                        </ul>
                    </div>
                    <div class="mobile-menu-modal-bottom header-menu-btn" style="margin-top:15px;">
                        <?php if ($is_logged_in): ?>
                        <a href="<?= $base_path ?>admin/index.php" class="theme-btn" style="background:#28a745;">
                            <span><i class="fas fa-user-cog"></i> Dashboard</span>
                        </a>
                        <?php else: ?>
                        <a href="<?= $base_path ?>admin/login.php" class="theme-btn">
                            <span><i class="fas fa-sign-in-alt"></i> Login</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- TOPBAR AREA -->
    <!-- ============================================ -->
    <div class="topbar-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12 col-xl-7 col-12">
                    <div class="topbar-left">
                        <div class="topbar-update-notice">
                            <span class="topbar-update-notice-title">আপডেট</span>
                            <div class="topbar-update-notice-slider owl-carousel">
                                <?php if (!empty($notices)): ?>
                                    <?php foreach ($notices as $notice): ?>
                                    <div class="topbar-update-notice-main">
                                        <p class="topbar-update-notice-single">
                                            <a href="<?= $base_path ?>pages/notice-details.php?id=<?= htmlspecialchars($notice['id']) ?>" target="_blank">
                                                <?= htmlspecialchars($notice['title']) ?>
                                            </a>
                                        </p>
                                    </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                <div class="topbar-update-notice-main">
                                    <p class="topbar-update-notice-single">
                                        <a href="#">স্বাগতম - <?= htmlspecialchars($site_name) ?></a>
                                    </p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-xl-5 col-12">
                    <div class="topbar-right">
                        <div class="topbar-school-info">
                            <ul class="topbar-school-info-list">
                                <li>EIIN No:<span><?= htmlspecialchars($eiin) ?></span></li>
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
    <!-- HEADER AREA -->
    <!-- ============================================ -->
    <header class="header-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="header-inner">
                        <div class="row align-items-center">
                            <div class="col-lg-3 col-xl-3 col-md-4 col-6">
                                <div class="header-logo">
                                    <a href="<?= $base_path ?>index.php">
                                        <img src="<?= $base_path ?>assets/images/<?= htmlspecialchars($site_logo) ?>" alt="Logo" />
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-9 col-xl-9 col-md-8 col-6">
                                <div class="header-right">
                                    <div class="header-menu">
                                        <nav class="navigation">
                                            <ul class="header-menu-list">
                                                <li><a href="<?= $base_path ?>index.php">মূলপাতা</a></li>
                                                <li class="active">
                                                    <a href="<?= $base_path ?>pages/about.php">পরিচিতি <i class="fas fa-angle-down"></i></a>
                                                    <ul class="sub-menu">
                                                        <li class="active"><a href="<?= $base_path ?>pages/about.php">প্রতিষ্ঠান পরিচিতি</a></li>
                                                        <li><a href="<?= $base_path ?>pages/school-information.php">বিদ্যালয়ের তথ্যাদি</a></li>
                                                        <li><a href="<?= $base_path ?>pages/corner-message.php">স্কুল পরিচালকদের বাণী</a></li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="<?= $base_path ?>pages/teachers.php">জনবল <i class="fas fa-angle-down"></i></a>
                                                    <ul class="sub-menu">
                                                        <li><a href="<?= $base_path ?>pages/teachers.php">শিক্ষক/শিক্ষিকা</a></li>
                                                        <li><a href="<?= $base_path ?>pages/committee.php">স্কুল কমিটি সদস্যবৃন্দ</a></li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="<?= $base_path ?>pages/running-student-data.php">শিক্ষার্থী <i class="fas fa-angle-down"></i></a>
                                                    <ul class="sub-menu">
                                                        <li><a href="<?= $base_path ?>pages/running-student-data.php">অধ্যয়নরত শিক্ষার্থীর সংখ্যা</a></li>
                                                        <li><a href="<?= $base_path ?>pages/student-list.php">অধ্যয়নরত শিক্ষার্থীর তালিকা</a></li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="<?= $base_path ?>pages/public-exam.php">পরীক্ষার ফলাফল <i class="fas fa-angle-down"></i></a>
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
                                            <i class="fas fa-user-cog"></i> Dashboard
                                        </a>
                                        <?php else: ?>
                                        <a href="<?= $base_path ?>admin/login.php" class="theme-btn">
                                            <i class="fas fa-sign-in-alt"></i> Login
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
    <!-- PAGE BANNER -->
    <!-- ============================================ -->
    <section class="page-banner-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1><?= htmlspecialchars($about['title'] ?? 'প্রতিষ্ঠান পরিচিতি') ?></h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?= $base_path ?>index.php"><i class="fas fa-home"></i> মূলপাতা</a></li>
                            <li class="breadcrumb-item active" aria-current="page">প্রতিষ্ঠান পরিচিতি</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- ABOUT CONTENT SECTION -->
    <!-- ============================================ -->
    <section class="about-section">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6 col-md-6 col-12 order-lg-1 order-md-1 order-2">
                    <div class="about-content">
                        <h2><?= htmlspecialchars($about['title'] ?? 'প্রতিষ্ঠান সম্পর্কে') ?></h2>
                        <p><?= nl2br(htmlspecialchars($about['content'] ?? '')) ?></p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-12 order-lg-2 order-md-2 order-1">
                    <div class="about-image">
                        <img src="<?= htmlspecialchars($about_image) ?>" alt="About Us" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- STATISTICS SECTION -->
    <!-- ============================================ -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-head">
                        <h3 class="section-head-title">
                            প্রতিষ্ঠানের পরিসংখ্যান<span class="title-line"></span>
                        </h3>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="stat-item">
                        <div class="stat-number">৫২০</div>
                        <div class="stat-label">সর্বোমোট শিক্ষার্থী</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="stat-item">
                        <div class="stat-number">২০</div>
                        <div class="stat-label">শিক্ষক/শিক্ষিকা</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="stat-item">
                        <div class="stat-number">৪</div>
                        <div class="stat-label">অফিস কর্মচারী</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="stat-item">
                        <div class="stat-number">১৫</div>
                        <div class="stat-label">সর্বোমোট কক্ষ</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- MISSION & VISION SECTION -->
    <!-- ============================================ -->
    <section class="mission-vision-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6 col-md-6 col-12">
                    <div class="mission-card">
                        <h4><i class="fas fa-bullseye"></i> প্রতিষ্ঠানের মিশন</h4>
                        <p>এক্সওয়াইজেধ স্কুল এবং কলেজের মিশন হল শিক্ষার্থীদেরকে একটি উচ্চমানের শিক্ষা প্রদান করা যা তাদেরকে তাদের সম্পূর্ণ সম্ভাবনায় পৌঁছাতে সাহায্য করে। স্কুলটি বিশ্বাস করে যে প্রতিটি শিক্ষার্থীরই সম্ভাবনা রয়েছে এবং তাদেরকে সেই সম্ভাবনাকে অর্জনের জন্য প্রস্তুত করতে চায়।</p>
                        <ul>
                            <li>উচ্চমানের শিক্ষা: স্কুলটি একটি শক্তিশালী পাঠ্যক্রম প্রদান করে যা শিক্ষার্থীদেরকে তাদের সম্পূর্ণ সম্ভাবনায় পৌঁছাতে সাহায্য করে।</li>
                            <li>ব্যক্তিত্ব বিকাশ: স্কুলটি শিক্ষার্থীদেরকে তাদের ব্যক্তিত্ব বিকাশে সহায়তা করে।</li>
                            <li>সামাজিক দায়বদ্ধতা: স্কুলটি শিক্ষার্থীদেরকে সামাজিক দায়বদ্ধতা সম্পর্কে সচেতন করে।</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-12">
                    <div class="mission-card">
                        <h4><i class="fas fa-eye"></i> প্রতিষ্ঠানের ভিশন</h4>
                        <p>এক্সওয়াইজেধ স্কুল এবং কলেজের ভিশন হল একটি বিশ্বমানের শিক্ষা প্রতিষ্ঠান হিসাবে গড়ে তোলা যা শিক্ষার্থীদেরকে তাদের সম্পূর্ণ সম্ভাবনায় পৌঁছাতে সাহায্য করে।</p>
                        <ul>
                            <li>উচ্চমানের শিক্ষা প্রদান: স্কুলটি একটি শক্তিশালী পাঠ্যক্রম এবং দক্ষ শিক্ষক মন্ডলীর মাধ্যমে শিক্ষার্থীদেরকে উচ্চমানের শিক্ষা প্রদান করতে চায়।</li>
                            <li>ব্যক্তিত্ব বিকাশ: স্কুলটি শিক্ষার্থীদেরকে তাদের ব্যক্তিত্ব বিকাশে সহায়তা করতে চায়।</li>
                            <li>সামাজিক দায়বদ্ধতা: স্কুলটি শিক্ষার্থীদেরকে সামাজিক দায়বদ্ধতা সম্পর্কে সচেতন করতে চায়।</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- FOOTER -->
    <!-- ============================================ -->
    <footer class="footer-area">
        <div class="footer-top">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="footer-widget quick-links">
                            <h4 class="footer-widget-title">অন্যান্য লিঙ্ক</h4>
                            <ul>
                                <li><a href="#">ওয়েব মেইল লগিন</a></li>
                                <li><a href="#">পিডিএস (সরকারি মাধ্যমিক)</a></li>
                                <li><a href="#">ই-স্কুল</a></li>
                                <li><a href="#">শিক্ষা মন্ত্রনালয়</a></li>
                                <li><a href="#">মাধ্যমিক ও উচ্চমাধ্যমিক শিক্ষা অধিদপ্তর</a></li>
                                <li><a href="#">ব্যানবেইস</a></li>
                                <li><a href="#">নায়েম</a></li>
                                <li><a href="#">এনসিটিবি</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="footer-widget quick-links">
                            <h4 class="footer-widget-title">গুরুত্বপূর্ণ লিঙ্ক</h4>
                            <ul>
                                <li><a href="<?= $base_path ?>pages/contact.php">যোগাযোগ</a></li>
                                <li><a href="<?= $base_path ?>pages/about.php">প্রতিষ্ঠান পরিচিতি</a></li>
                                <li><a href="<?= $base_path ?>pages/school-information.php">প্রতিষ্ঠানের তথ্যাদি</a></li>
                                <li><a href="<?= $base_path ?>pages/teachers.php">সকল শিক্ষক/শিক্ষিকা</a></li>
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
                            <div class="footer-contact-info">
                                <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($address) ?></p>
                                <p><i class="fas fa-phone"></i> <a href="tel:<?= htmlspecialchars($phone_1) ?>"><?= htmlspecialchars($phone_1) ?></a></p>
                                <p><i class="fas fa-phone"></i> <a href="tel:<?= htmlspecialchars($phone_2) ?>"><?= htmlspecialchars($phone_2) ?></a></p>
                                <p><i class="fas fa-envelope"></i> <a href="mailto:<?= htmlspecialchars($email_1) ?>"><?= htmlspecialchars($email_1) ?></a></p>
                                <p><i class="fas fa-envelope"></i> <a href="mailto:<?= htmlspecialchars($email_2) ?>"><?= htmlspecialchars($email_2) ?></a></p>
                                <p><i class="fas fa-info-circle"></i> EIIN no: <span><?= htmlspecialchars($eiin) ?></span></p>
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
                        <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($site_name) ?>. All right reserved.</p>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="footer-social">
                            <span>Connect us</span>
                            <ul>
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                <li><a href="#"><i class="fab fa-whatsapp"></i></a></li>
                                <li><a href="#"><i class="fab fa-telegram-plane"></i></a></li>
                                <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- ============================================ -->
    <!-- SCRIPTS -->
    <!-- ============================================ -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>

    <script>
    $(document).ready(function() {
        // Preloader
        setTimeout(function() {
            $('#preloader').fadeOut('slow');
        }, 800);
        
        // Back to Top
        $(window).scroll(function() {
            if ($(this).scrollTop() > 300) {
                $('.progress-wrap').addClass('active-progress');
            } else {
                $('.progress-wrap').removeClass('active-progress');
            }
        });
        
        $('.progress-wrap').click(function() {
            $('html, body').animate({ scrollTop: 0 }, 800);
            return false;
        });
        
        // Owl Carousel - Topbar Notice
        if ($('.topbar-update-notice-slider').length && typeof $.fn.owlCarousel !== 'undefined') {
            $('.topbar-update-notice-slider').owlCarousel({
                loop: true,
                margin: 0,
                items: 1,
                autoplay: true,
                autoplayTimeout: 4000,
                dots: false,
                nav: false,
                animateOut: 'fadeOut',
                animateIn: 'fadeIn'
            });
        }
        
        // Counter Up
        if (typeof $.fn.counterUp !== 'undefined' && typeof $.fn.waypoint !== 'undefined') {
            $('.stat-number').counterUp({
                delay: 10,
                time: 1500
            });
        } else {
            // Fallback animation
            $('.stat-number').each(function() {
                var $this = $(this);
                var countTo = parseInt($this.text().replace(/,/g, ''));
                var current = 0;
                var duration = 1500;
                var step = Math.max(1, Math.ceil(countTo / 30));
                var interval = setInterval(function() {
                    current += step;
                    if (current >= countTo) {
                        current = countTo;
                        clearInterval(interval);
                    }
                    $this.text(current);
                }, 40);
            });
        }
        
        // Mobile Menu Toggle
        $('.menu-arrow').click(function(e) {
            e.preventDefault();
            $(this).toggleClass('active');
            $(this).next('.sub-menu').slideToggle(300);
        });
        
        // Close mobile menu on link click
        $('#offcanvas-menu .sub-menu li a').click(function() {
            $('#offcanvas-modal').modal('hide');
        });
        
        // WOW.js
        if (typeof WOW !== 'undefined') {
            new WOW().init();
        }
    });
    </script>
</body>
</html>