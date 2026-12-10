
/* =========================================================
   MENTUM WEBSITE - MAIN JAVASCRIPT
========================================================= */

document.addEventListener("DOMContentLoaded", function () {

    /* =====================================================
       MOBILE NAVIGATION
    ===================================================== */

    const navLinks = document.querySelector(".nav-links");
    const menuOpenBtn = document.querySelector(".navbar .bx-menu");
    const menuCloseBtn = document.querySelector(".nav-links .bx-x");

    if (navLinks && menuOpenBtn) {
        menuOpenBtn.addEventListener("click", function () {
            navLinks.style.left = "0";
        });
    }

    if (navLinks && menuCloseBtn) {
        menuCloseBtn.addEventListener("click", function () {
            navLinks.style.left = "-100%";
        });
    }


    /* =====================================================
       MOBILE SUBMENU
    ===================================================== */

    const submenuItems = [
        { selector: ".htmlcss-arrow", className: "show1" },
        { selector: ".more-arrow", className: "show2" },
        { selector: ".js-arrow", className: "show3" },
        { selector: ".more-arrow2", className: "show4" },
        { selector: ".more-arrow3", className: "show5" }
    ];

    submenuItems.forEach(function (item) {

        const arrow = document.querySelector(item.selector);

        if (arrow && navLinks) {

            arrow.addEventListener("click", function () {
                navLinks.classList.toggle(item.className);
            });

        }

    });


    /* =====================================================
       ANIMATED COUNTER
    ===================================================== */

    function counter(id, start, end, duration) {

        const obj = document.getElementById(id);

        if (!obj) {
            return;
        }

        if (start === end) {
            obj.textContent = end;
            return;
        }

        let current = start;

        const range = end - start;
        const increment = end > start ? 1 : -1;

        const step = Math.max(
            1,
            Math.floor(duration / Math.abs(range))
        );

        obj.textContent = start;

        const timer = setInterval(function () {

            current += increment;

            obj.textContent = current;

            if (current === end) {
                clearInterval(timer);
            }

        }, step);

    }

    counter("count1", 50, 10, 1000);
    counter("count2", 9911, 10000, 1000);
    counter("count3", 100, 625, 1000);
    counter("count4", 100, 585, 1000);

});


/* =========================================================
   JQUERY AND OWL CAROUSEL
========================================================= */

if (typeof jQuery !== "undefined") {

    jQuery(function ($) {

        /* =================================================
           COMMON CAROUSEL FUNCTION
        ================================================= */

        function initCarousel(selector, options) {

            if (typeof $.fn.owlCarousel !== "function") {
                console.error("Owl Carousel library is missing.");
                return;
            }

            $(selector).each(function () {

                const $slider = $(this);

                if (
                    !$slider.children().length ||
                    $slider.hasClass("owl-loaded")
                ) {
                    return;
                }

                try {

                    $slider.owlCarousel(options);

                } catch (error) {

                    console.error(
                        "Carousel initialization failed:",
                        selector,
                        error
                    );

                }

            });

        }


        /* =================================================
           HOME PAGE BANNER SLIDER
        ================================================= */

        initCarousel(".hero-slider", {

            items: 1,
            margin: 10,
            loop: true,
            nav: false,
            autoplay: true,
            autoplayTimeout: 5000,
            autoplayHoverPause: true,
            smartSpeed: 800,
            dots: true,
            touchDrag: false,
            mouseDrag: false,

            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 1
                },
                1000: {
                    items: 1
                }
            }

        });


        /* =================================================
           WHY MENTUM SLIDER
        ================================================= */

        initCarousel(".whymotion-slider, .whyMentum-slider", {

            items: 3,
            margin: 10,
            loop: true,
            nav: false,
            autoplay: true,
            dots: true,
            touchDrag: false,
            mouseDrag: false,

            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 3
                }
            }

        });


        /* =================================================
           STUDENT REVIEW SLIDER
        ================================================= */

        initCarousel(".review-slider", {

            loop: true,
            autoplay: true,
            autoplayTimeout: 5000,
            items: 1,
            nav: false,
            dots: true,
            smartSpeed: 800,
            autoplayHoverPause: true,
            animateOut: "slideOutUp",
            animateIn: "slideInUp",
            touchDrag: false,
            mouseDrag: false

        });


        /* =================================================
           RESULT SLIDER
        ================================================= */

        initCarousel(".result-slider", {

            items: 2,
            margin: 10,
            loop: true,
            nav: false,
            autoplay: true,
            dots: true,

            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 2
                }
            }

        });


        /* =================================================
           SECTION NAVIGATION TABS
        ================================================= */

        $(".section-tab li").on("click", function () {

            $(this)
                .addClass("active")
                .siblings()
                .removeClass("active");

        });

        $(".section-tab a[href^='#']").on("click", function (e) {

            const targetId = $(this).attr("href");

            if (!targetId || targetId === "#") {
                return;
            }

            const target = document.getElementById(
                targetId.substring(1)
            );

            if (!target) {
                return;
            }

            e.preventDefault();

            const position = $(target).offset().top - 170;

            $("body, html").animate({
                scrollTop: position
            }, 500);

        });


        /* =================================================
           COMMON NAVIGATION ICONS
        ================================================= */

        const navIcons = [

            "<span class='icon icon-arrow-left7'>" +
                "<i class='fas fa-arrow-left'></i>" +
            "</span>",

            "<span class='icon icon-arrow-right7'>" +
                "<i class='fas fa-arrow-right'></i>" +
            "</span>"

        ];


        /* =================================================
           JEE RESULT TESTIMONIAL
        ================================================= */

        initCarousel(".jee_result_testimonial", {

            loop: true,
            autoplay: true,
            items: 1,
            nav: true,
            dots: false,
            autoplayHoverPause: true,
            touchDrag: false,
            mouseDrag: false,
            navText: navIcons

        });


        /* =================================================
           ACCESS TESTIMONIAL
        ================================================= */

        initCarousel(".access_testimonial", {

            loop: true,
            autoplay: true,
            items: 1,
            nav: true,
            dots: false,
            autoplayHoverPause: true,
            touchDrag: false,
            mouseDrag: false,
            navText: navIcons

        });


        /* =================================================
           TESTIMONIAL RESULT SLIDER
        ================================================= */

        initCarousel(".testimonial_result", {

            items: 2,
            margin: 10,
            loop: true,
            nav: true,
            autoplay: true,
            dots: true,
            navText: navIcons,

            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 1
                },
                1000: {
                    items: 2
                }
            }

        });


        /* =================================================
           PERFORMANCE SLIDER
        ================================================= */

        initCarousel(".performance_slider", {

            items: 3,
            margin: 30,
            loop: true,
            nav: true,
            autoplay: true,
            dots: false,
            navText: navIcons,

            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 3
                }
            }

        });

    });

} else {

    console.error("jQuery library is missing.");

}
