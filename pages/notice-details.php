<?php
// Get notice ID from URL
$id = isset($_GET['id']) ? $_GET['id'] : 1;

// Include header
include '../includes/header.php';
include '../includes/navbar.php';
?>

<!-- Page Banner -->
<section class="page-banner-area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="page-banner-content">
                    <h1>নোটিশ বিস্তারিত</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="../index.php">মূলপাতা</a></li>
                            <li class="breadcrumb-item"><a href="notice.php">নোটিশ বোর্ড</a></li>
                            <li class="breadcrumb-item active" aria-current="page">নোটিশ বিস্তারিত</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Notice Details Section -->
<section class="notice-details-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-12 mx-auto">
                <div class="notice-details-card">
                    <?php
                    // Sample notice data (you can replace with database)
                    $notices = [
                        1 => [
                            'title' => 'আগামীকাল মহান স্বাধীনতা দিবস উপলক্ষে স্কুল এবং কলেজ বন্ধ থাকবে',
                            'date' => '২৫ মার্চ, ২০২৪',
                            'content' => 'আগামীকাল ২৬ মার্চ মহান স্বাধীনতা দিবস উপলক্ষে স্কুল এবং কলেজ বন্ধ থাকবে। সবাইকে জানানো যাচ্ছে। ২৬ মার্চ মহান স্বাধীনতা দিবস উপলক্ষে সকলকে শুভেচ্ছা জানানো যাচ্ছে।'
                        ],
                        2 => [
                            'title' => '২০২৪ ভর্তি সংক্রান্ত জরুরী বিজ্ঞপ্তী!',
                            'date' => '২০ মার্চ, ২০২৪',
                            'content' => '২০২৪ শিক্ষাবর্ষে ভর্তি সংক্রান্ত সকল তথ্য জানতে আমাদের অফিসে যোগাযোগ করুন। আবেদনের শেষ তারিখ ৩১ মার্চ, ২০২৪।'
                        ],
                        3 => [
                            'title' => 'সকল শ্রেনির ১ম সেমিষ্টার পরীক্ষার রুটিন',
                            'date' => '১৫ মার্চ, ২০২৪',
                            'content' => 'সকল শ্রেণির ১ম সেমিষ্টার পরীক্ষার রুটিন প্রকাশ করা হয়েছে। রুটিন দেখতে নিচের লিংকে ক্লিক করুন।'
                        ]
                    ];
                    
                    $notice = isset($notices[$id]) ? $notices[$id] : $notices[1];
                    ?>
                    
                    <div class="notice-header">
                        <h2><?php echo $notice['title']; ?></h2>
                        <div class="notice-meta">
                            <span><i class="fi fi-ss-calendar"></i> প্রকাশ: <?php echo $notice['date']; ?></span>
                        </div>
                    </div>
                    
                    <div class="notice-body">
                        <p><?php echo $notice['content']; ?></p>
                        <p>আরও বিস্তারিত জানতে আমাদের অফিসে যোগাযোগ করুন।</p>
                    </div>
                    
                    <div class="notice-footer">
                        <a href="notice.php" class="theme-btn secondary">
                            <i class="fi-rr-arrow-left"></i> সকল নোটিশ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>