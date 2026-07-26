<?php
// Get site settings
$site_name = getSetting('site_name') ?: 'XYZ School & College';
$footer_text = getSetting('footer_text') ?: '© 2024 XYZ School & College. All rights reserved.';
$address = getSetting('address') ?: 'Flat #B4, House No: 71, Road: 27, Gulshan-1, Dhaka 1212';
$phone_1 = getSetting('phone_1') ?: '+880 1618787650';
$phone_2 = getSetting('phone_2') ?: '+880 1575808042';
$email_1 = getSetting('email_1') ?: 'info@xyzschool.com';
$email_2 = getSetting('email_2') ?: 'hello@xyzschool.com';
$facebook_url = getSetting('facebook_url') ?: '#';
$linkedin_url = getSetting('linkedin_url') ?: '#';
$youtube_url = getSetting('youtube_url') ?: '#';

$base_path = '';
if (strpos($_SERVER['SCRIPT_FILENAME'], '/pages/') !== false) {
    $base_path = '../';
} elseif (strpos($_SERVER['SCRIPT_FILENAME'], '/admin/') !== false) {
    $base_path = '../';
} else {
    $base_path = '';
}
?>

<!-- ============================================ -->
<!-- FOOTER AREA -->
<!-- ============================================ -->
<footer class="footer-area">
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="footer-widget quick-links">
                        <h4 class="footer-widget-title">অন্যান্য লিঙ্ক</h4>
                        <ul class="quick-links-inner">
                            <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/link.svg" alt="Link" />ওয়েব মেইল লগিন</a></li>
                            <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/link.svg" alt="Link" />পিডিএস (সরকারি মাধ্যমিক)</a></li>
                            <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/link.svg" alt="Link" />ই-স্কুল</a></li>
                            <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/link.svg" alt="Link" />শিক্ষা মন্ত্রনালয়</a></li>
                            <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/link.svg" alt="Link" />মাধ্যমিক ও উচ্চমাধ্যমিক শিক্ষা অধিদপ্তর</a></li>
                            <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/link.svg" alt="Link" />ব্যানবেইস</a></li>
                            <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/link.svg" alt="Link" />নায়েম</a></li>
                            <li><a href="#" target="_blank"><img src="<?= $base_path ?>assets/images/icons/link.svg" alt="Link" />এনসিটিবি</a></li>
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
                                <img src="<?= $base_path ?>assets/images/icons/map.svg" alt="Map" />
                            </div>
                            <div class="footer-contact-info">
                                <p class="footer-contact-text"><?= htmlspecialchars($address) ?></p>
                            </div>
                        </div>
                        <div class="footer-contact-widget">
                            <div class="footer-contact-icon">
                                <img src="<?= $base_path ?>assets/images/icons/phone.svg" alt="Phone" />
                            </div>
                            <div class="footer-contact-info">
                                <a href="tel:<?= $phone_1 ?>"><?= htmlspecialchars($phone_1) ?></a>
                                <a href="tel:<?= $phone_2 ?>"><?= htmlspecialchars($phone_2) ?></a>
                            </div>
                        </div>
                        <div class="footer-contact-widget">
                            <div class="footer-contact-icon">
                                <img src="<?= $base_path ?>assets/images/icons/envelope.svg" alt="Email" />
                            </div>
                            <div class="footer-contact-info">
                                <a href="mailto:<?= $email_1 ?>"><?= htmlspecialchars($email_1) ?></a>
                                <a href="mailto:<?= $email_2 ?>"><?= htmlspecialchars($email_2) ?></a>
                            </div>
                        </div>
                        <div class="footer-contact-widget">
                            <div class="footer-contact-icon">
                                <img src="<?= $base_path ?>assets/images/icons/info.svg" alt="Info" />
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
                        <p class="footer-copyright-text"><?= htmlspecialchars($footer_text) ?></p>
                        <span>Design & Developed by: <a href="#" target="_blank">School CMS</a></span>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="footer-social">
                        <span>Connect us</span>
                        <ul class="footer-social-list">
                            <li><a href="<?= $facebook_url ?>" target="_blank"><img src="<?= $base_path ?>assets/images/icons/facebook.svg" alt="Facebook" /></a></li>
                            <li><a href="<?= $linkedin_url ?>" target="_blank"><img src="<?= $base_path ?>assets/images/icons/linkedin.svg" alt="LinkedIn" /></a></li>
                            <li><a href="<?= $youtube_url ?>" target="_blank"><img src="<?= $base_path ?>assets/images/icons/youtube.svg" alt="YouTube" /></a></li>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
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
    
    // Owl Carousel - Hero
    if ($('.hero-slider').length) {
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
    }
    
    // Owl Carousel - Corner Message
    if ($('.corner-message-slider').length) {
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
    }
    
    // Owl Carousel - Gallery
    if ($('.gallery-slider').length) {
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
    }
    
    // Owl Carousel - Students
    if ($('.students-slider').length) {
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
    }
    
    // Counter Up
    if ($('.counter').length) {
        $('.counter').counterUp({
            delay: 10,
            time: 1000
        });
    }
    
    // Mobile Menu Toggle
    $('.menu-arrow').click(function(e) {
        e.preventDefault();
        $(this).toggleClass('active');
        $(this).next('.sub-menu').slideToggle();
    });
    
    // FancyBox
    if ($('[data-fancybox="photo"]').length) {
        $('[data-fancybox="photo"]').fancybox({
            loop: true,
            buttons: ['slideShow', 'thumbs', 'close']
        });
    }
    
    // Magnific Popup for Video
    if ($('.popup-video').length) {
        $('.popup-video').magnificPopup({
            type: 'iframe',
            mainClass: 'mfp-fade',
            removalDelay: 160,
            preloader: false,
            fixedContentPos: false
        });
    }

    // WOW.js
    new WOW().init();
});
</script>