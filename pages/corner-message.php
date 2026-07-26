<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

// ============================================
// GET CORNER MESSAGES (tableExists is now in functions.php)
// ============================================
$corner_messages = [];
if (tableExists('corner_messages')) {
    $corner_messages = $pdo->query("SELECT * FROM corner_messages ORDER BY id LIMIT 2")->fetchAll();
}

// Get site settings
$site_name = getSetting('site_name') ?: 'XYZ School & College';
$site_logo = getSetting('site_logo') ?: 'logo.svg';
?>
<!DOCTYPE html>
<html class="no-js" lang="bn">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="keywords" content="Site keywords here" />
    <meta name="description" content="XYZ School & College - Corner Messages" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>স্কুল পরিচালকদের বাণী - <?= htmlspecialchars($site_name) ?></title>
    <link rel="icon" href="../assets/images/favicon.svg" />
    
    <!-- CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icofont/1.0.1/icofont.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../style.css" />
</head>

<body>
    <?php include '../includes/header.php'; ?>

    <!-- Breadcrumb -->
    <section class="breadcrumbs-area" style="background: #f8f9fa; padding: 40px 0;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8 col-12">
                    <div class="breadcrumbs-content">
                        <h3 class="breadcrumbs-content-title">স্কুল পরিচালকদের বাণী</h3>
                        <ul class="breadcrumbs-menu">
                            <li>
                                <a href="../index.php"><i class="fas fa-home"></i> মূলপাতা</a>
                                <i class="fas fa-angle-right"></i>
                            </li>
                            <li class="active">পরিচালকদের বাণী</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Corner Messages -->
    <section class="corner-message-page-widget section-padding">
        <div class="container">
            <?php if (!empty($corner_messages)): ?>
                <?php foreach ($corner_messages as $index => $msg): ?>
                <div class="corner-message-page-widget-inner <?= $index > 0 ? 'mt-5' : '' ?>">
                    <div class="row">
                        <div class="col-12">
                            <div class="corner-message-page-widget-top">
                                <div class="c-message-page-widget-top-info d-flex align-items-center">
                                    <div class="corner-message-img me-4">
                                        <img src="../assets/images/<?= $msg['image'] ?: 'corner-message/img-1.png' ?>" 
                                             alt="<?= htmlspecialchars($msg['name']) ?>" 
                                             style="width:120px;height:120px;object-fit:cover;border-radius:50%;border:3px solid #667eea;" />
                                    </div>
                                    <div class="corner-message-info">
                                        <img src="../assets/images/icons/quote.svg" alt="Quote" style="width:40px;" />
                                        <h4 class="corner-message-info-title"><?= htmlspecialchars($msg['designation']) ?> এর বাণী</h4>
                                        <span class="c-message-title-seperetor"></span>
                                        <p class="corner-message-info-name" style="font-weight:600;"><?= htmlspecialchars($msg['name']) ?></p>
                                    </div>
                                </div>
                                <p class="c-message-page-widget-text mt-4" style="font-size:16px;line-height:1.8;">
                                    <?= nl2br(htmlspecialchars($msg['message'])) ?>
                                </p>
                            </div>
                            <div class="corner-message-page-widget-bottom mt-4">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <div class="c-message-page-widget-list">
                                            <h6>স্কুলের লক্ষ্য ও উদ্দেশ্য সম্পর্কে</h6>
                                            <ul>
                                                <li>আমাদের স্কুলের লক্ষ্য হল শিক্ষার্থীদের একটি সুন্দর ও সুস্থ পরিবেশে মানসম্মত শিক্ষা প্রদান করা।</li>
                                                <li>আমাদের স্কুলের উদ্দেশ্য হল শিক্ষার্থীদেরকে তাদের সম্পূর্ণ সম্ভাবনায় পৌঁছাতে সাহায্য করা।</li>
                                            </ul>
                                        </div>
                                        <div class="c-message-page-widget-list mt-3">
                                            <h6>শিক্ষার্থীদের জন্য প্রত্যাশা সম্পর্কে</h6>
                                            <ul>
                                                <li>আমরা শিক্ষার্থীদের কাছ থেকে আশা করি তারা কঠোর পরিশ্রম করবে, সৎ হবে, এবং অন্যদের প্রতি শ্রদ্ধাশীল হবে।</li>
                                                <li>আমরা চাই শিক্ষার্থীরা স্কুল থেকে বেরিয়ে এসে একজন ভালো মানুষ হিসেবে পরিণত হবে।</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <div class="c-message-page-widget-list">
                                            <h6>স্কুলের সাফল্য ও অর্জন সম্পর্কে</h6>
                                            <ul>
                                                <li>আমাদের স্কুলের শিক্ষার্থীরা বিভিন্ন প্রতিযোগিতায় অংশগ্রহণ করে সাফল্য অর্জন করেছে।</li>
                                                <li>আমাদের স্কুলের শিক্ষার্থীরা বিভিন্ন সামাজিক ও সাংস্কৃতিক কার্যক্রমে অংশগ্রহণ করে।</li>
                                            </ul>
                                        </div>
                                        <div class="c-message-page-widget-list mt-3">
                                            <h6>স্কুলের ভবিষ্যৎ পরিকল্পনা সম্পর্কে</h6>
                                            <ul>
                                                <li>আমরা আমাদের স্কুলের অবকাঠামোগত উন্নয়ন ও শিক্ষার মানোন্নয়নের লক্ষ্যে কাজ করছি।</li>
                                                <li>আমরা আমাদের স্কুলকে একটি আধুনিক ও ডিজিটাল শিক্ষাপ্রতিষ্ঠানে রূপান্তরিত করার লক্ষ্যে কাজ করছি।</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <h3>কোন বাণী পাওয়া যায়নি</h3>
                    <p class="text-muted">অ্যাডমিন প্যানেলে গিয়ে বাণী যোগ করুন</p>
                    <a href="../admin/login.php" class="btn btn-primary">অ্যাডমিন প্যানেলে যান</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</body>
</html>