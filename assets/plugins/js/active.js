(function($) {
    "use strict";

    $(document).on("ready", function() {

        // ===== Header Sticky =====
        var activeSticky = $("#active-sticky");
        $(window).on("scroll", function() {
            var scroll = $(window).scrollTop();
            if (scroll < 150) {
                activeSticky.removeClass("is-sticky");
            } else {
                activeSticky.addClass("is-sticky");
            }
        });

        // ===== Mobile Menu =====
        var $offcanvasNav = $("#offcanvas-menu a");
        $offcanvasNav.on("click", function() {
            var link = $(this);
            var closestUl = link.closest("ul");
            var activeLinks = closestUl.find(".active");
            var closestLi = link.closest("li");
            var linkStatus = closestLi.hasClass("active");
            var count = 0;

            closestUl.find("ul").slideUp(function() {
                if (++count == closestUl.find("ul").length)
                    activeLinks.removeClass("active");
            });
            if (!linkStatus) {
                closestLi.children("ul").slideDown();
                closestLi.addClass("active");
            }
        });

        // ===== CounterUp =====
        $(".counter").counterUp({
            time: 1500,
        });

        // ===== Nice Select =====
        $("select").niceSelect();

        // ===== Wow JS =====
        var window_width = $(window).width();
        if (window_width > 767) {
            new WOW().init();
        }

        // ===== Video Popup =====
        $(".popup-video").magnificPopup({
            type: "iframe",
        });

        // ===== Topbar Notice Slider =====
        $(".topbar-update-notice-slider").owlCarousel({
            items: 1,
            autoplay: true,
            loop: true,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,
            animateOut: "slideOutDown",
            animateIn: "flipInX",
            smartSpeed: 500,
            nav: false,
            dots: false,
        });

        // ===== Hero Slider =====
        $(".hero-slider").owlCarousel({
            items: 1,
            autoplay: true,
            loop: true,
            autoplayTimeout: 5000,
            smartSpeed: 500,
            nav: true,
            dots: true,
            margin: 24,
            navText: [
                "<i class='fi-rr-angle-small-left'></i>",
                "<i class='fi-rr-angle-small-right'></i>"
            ],
        });

        // ===== Students Slider =====
        $(".students-slider").owlCarousel({
            items: 4,
            autoplay: true,
            loop: true,
            autoplayTimeout: 5000,
            smartSpeed: 500,
            nav: true,
            dots: false,
            margin: 12,
            navText: [
                "<i class='fi-rr-angle-small-left'></i>",
                "<i class='fi-rr-angle-small-right'></i>"
            ],
            responsive: {
                0: { items: 1 },
                480: { items: 1 },
                768: { items: 2 },
                1024: { items: 3 },
                1200: { items: 4 }
            }
        });

        // ===== Gallery Slider =====
        $(".gallery-slider").owlCarousel({
            items: 3,
            autoplay: true,
            loop: true,
            autoplayTimeout: 5000,
            smartSpeed: 500,
            nav: true,
            dots: false,
            margin: 24,
            navText: [
                "<i class='fi-rr-angle-small-left'></i>",
                "<i class='fi-rr-angle-small-right'></i>"
            ],
            responsive: {
                0: { items: 1 },
                480: { items: 1 },
                768: { items: 2 },
                1200: { items: 3 }
            }
        });

        // ===== Corner Message Slider =====
        $(".corner-message-slider").owlCarousel({
            items: 2,
            autoplay: true,
            loop: true,
            autoplayTimeout: 5000,
            smartSpeed: 500,
            nav: true,
            dots: false,
            margin: 24,
            navText: [
                "<i class='fi-rr-angle-small-left'></i>",
                "<i class='fi-rr-angle-small-right'></i>"
            ],
            responsive: {
                0: { items: 1 },
                480: { items: 1 },
                1200: { items: 2 }
            }
        });

    });

    // ===== Preloader =====
    $(window).on("load", function() {
        $("#preloader").delay(800).fadeOut(500);
    });

})(jQuery);