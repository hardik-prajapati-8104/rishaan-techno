/*-----------------------------------------------------------------------------------
    
    Template Name: Fexo - IT Solution & Technology HTML Template
    URI: https://nayonacademy.com/
    Description: Fexo is a clean, modern, and fully responsive HTML5 template specially designed for IT Solutions, Technology, Software, SaaS, Startup, and Business websites. Built with the latest Bootstrap framework, Fexo offers a powerful and flexible design system that adapts perfectly to all devices and screen sizes.
    Author: Themeservices
    Author URI: https://themeforest.net/user/themeservices
    Version: 1.0 

    Note: This is Main Js file

-----------------------------------------------------------------------------------
    ===================
    Js INDEX
    ===================
    ## Main Menu
    ## Offcanvas Overlay
    ## Preloader
    ## Sticky
    ## Magnific-popup js
    ## Slick Slider
    ## Gsap
    ## Project JS
    ## Item Active JS
    ## Dynamic Background
    ## AOS Js
    ## Document Ready
    
-----------------------------------------------------------------------------------*/

(function($) {
    'use strict';

    //===== Main Menu

    function mainMenu() {
        
        var var_window = $(window),
        navContainer = $('.header-navigation'),
        navbarToggler = $('.navbar-toggler'),
        navMenu = $('.theme-nav-menu'),
        navMenuLi = $('.theme-nav-menu ul li ul li'),
        closeIcon = $('.navbar-close');

        navbarToggler.on('click', function() {
            navbarToggler.toggleClass('active');
            navMenu.toggleClass('menu-on');
        });

        closeIcon.on('click', function() {
            navMenu.removeClass('menu-on');
            navbarToggler.removeClass('active');
        });

        navMenu.find("li a").each(function() {
            if ($(this).children('.dd-trigger').length < 1) {
                if ($(this).next().length > 0) {
                    $(this).append('<span class="dd-trigger"><i class="far fa-angle-down"></i></span>')
                }
            }
        });

        navMenu.on('click', '.dd-trigger', function(e) {
            e.preventDefault();
            $(this).parent().parent().siblings().children('ul.sub-menu').slideUp();
            $(this).parent().next('ul.sub-menu').stop(true, true).slideToggle(350);
            $(this).toggleClass('sub-menu-open');
        });

    };

    //===== Offcanvas Overlay

    function offCanvas() {
        const $overlay = $(".offcanvas__overlay");
        const $toggler = $(".navbar-toggler");
        const $menu = $(".theme-nav-menu");
        $toggler.add($overlay).add(".navbar-close").on("click", function () {
            $overlay.toggleClass("overlay-open");
            if ($(this).is($overlay)) {
                $toggler.removeClass("active");
                $menu.removeClass("menu-on");
            }
        });
        $(window).on("resize", function () {
            if ($(window).width() > 991) $overlay.removeClass("overlay-open");
        });
    }

    //===== Windows load

    $(window).on('load', function(event) {
        //===== Preloader
        $('.preloader').delay(500).fadeOut(500);
    })

    
    //====== Sticky Header (white bar pins to the top as soon as the top bar scrolls away) + active menu + top-bar feed

    $(document).ready(function () {
        var $header = $('.header-finaxio');
        if ($header.length) {
            var $topbar = $header.find('.rt-topbar');
            var ticking = false;

            // The main bar becomes fixed exactly when it reaches the top of the screen
            // (i.e. once the top info bar has scrolled out of view), so there is no jump.
            var getThreshold = function () {
                return Math.round($topbar.is(':visible') ? $topbar.outerHeight() : 0);
            };

            var applySticky = function () {
                ticking = false;
                var y = window.pageYOffset || document.documentElement.scrollTop || 0;
                if (y > getThreshold()) {
                    $header.addClass('rt-sticky');
                } else {
                    $header.removeClass('rt-sticky');
                }
            };

            var onScroll = function () {
                if (!ticking) {
                    ticking = true;
                    window.requestAnimationFrame(applySticky);
                }
            };

            $(window).on('scroll resize', onScroll);
            applySticky();

            // Highlight the current page in the menu
            var page = (window.location.pathname.split('/').pop() || 'index.php').toLowerCase();
            var parentOf = {
                'project-details.php': 'projects.php',
                'service-details.php': 'services.php',
                'blog-details.php': 'blog-grid.php',
                'project-details.html': 'projects.html',
                'service-details.html': 'services.html',
                'blog-details.html': 'blog-grid.html'
            };
            var target = parentOf[page] || page;
            $header.find('.main-menu a').each(function () {
                var href = ($(this).attr('href') || '').toLowerCase();
                if (href === page || href === target) {
                    $(this).parent('li').addClass('active');
                    $(this).parents('li').addClass('active');
                }
            });

            // Rotating "Feed" text in the top bar
            var $feed = $header.find('.rt-feed-text span');
            if ($feed.length > 1) {
                var fi = 0;
                setInterval(function () {
                    var $cur = $feed.eq(fi);
                    fi = (fi + 1) % $feed.length;
                    var $next = $feed.eq(fi);
                    $cur.removeClass('on').addClass('out');
                    $next.removeClass('out').addClass('on');
                    setTimeout(function () {
                        $cur.removeClass('out');
                    }, 600);
                }, 3500);
            }
        }
    });

    //===== Magnific-popup js
    
    if ($('.video-popup').length){
        $('.video-popup').magnificPopup({
            type: 'iframe',
            removalDelay: 300,
            mainClass: 'mfp-fade'
        });
    }

    //===== Hero particle visual (left side, canvas)
    (function () {
        var canvas = document.querySelector('.rt-hero-canvas');
        if (!canvas || !canvas.getContext) return;
        var ctx = canvas.getContext('2d'), W = 0, H = 0, dpr = Math.min(window.devicePixelRatio || 1, 2);
        var N = 420, pts = [], i;
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        for (i = 0; i < N; i++) {
            var y = 1 - (i / (N - 1)) * 2, r = Math.sqrt(1 - y * y), th = i * 2.399963;
            var k = 0.72 + Math.random() * 0.28;
            pts.push({ x: Math.cos(th) * r * k, y: y * k, z: Math.sin(th) * r * k, s: 1.2 + Math.random() * 3.6 });
        }
        function resize() {
            var b = canvas.getBoundingClientRect();
            W = b.width; H = b.height;
            canvas.width = W * dpr; canvas.height = H * dpr;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        }
        var ang = 0, mx = 0, my = 0;
        window.addEventListener('mousemove', function (e) {
            mx = (e.clientX / window.innerWidth - 0.5); my = (e.clientY / window.innerHeight - 0.5);
        });
        function frame() {
            ctx.clearRect(0, 0, W, H);
            var R = Math.min(W, H) * 0.42, cx = W / 2, cy = H / 2;
            var ca = Math.cos(ang), sa = Math.sin(ang), tx = my * 0.5, ct = Math.cos(tx), st = Math.sin(tx);
            var out = [];
            for (var n = 0; n < pts.length; n++) {
                var p = pts[n];
                var x = p.x * ca - p.z * sa, z = p.x * sa + p.z * ca;
                var y2 = p.y * ct - z * st, z2 = p.y * st + z * ct;
                out.push({ x: cx + x * R, y: cy + y2 * R, z: z2, s: p.s });
            }
            out.sort(function (a, b) { return a.z - b.z; });
            for (n = 0; n < out.length; n++) {
                var q = out[n], d = (q.z + 1) / 2, rad = q.s * (0.55 + d * 0.9);
                var g = ctx.createRadialGradient(q.x - rad * 0.3, q.y - rad * 0.3, 0, q.x, q.y, rad);
                g.addColorStop(0, 'rgba(215,225,255,' + (0.55 + d * 0.45) + ')');
                g.addColorStop(0.5, 'rgba(224,49,49,' + (0.45 + d * 0.5) + ')');
                g.addColorStop(1, 'rgba(25,35,95,' + (0.35 + d * 0.4) + ')');
                ctx.fillStyle = g;
                ctx.beginPath(); ctx.arc(q.x, q.y, rad, 0, 6.2832); ctx.fill();
            }
            if (!reduce) { ang += 0.0035 + mx * 0.002; requestAnimationFrame(frame); }
        }
        resize(); frame();
        window.addEventListener('resize', function () { resize(); if (reduce) frame(); });
    })();

    //===== Slick Slider
    //===== Home Hero Slider (fade + numbered progress tabs, like the reference)
    if ($('.rt-hero-slider').length) {
        var $heroSlider = $('.rt-hero-slider'),
            $heroTabs = $('.rt-tab'),
            heroTime = 6000;

        $('.rt-hero').css('--rt-slide-time', heroTime + 'ms');

        var setHeroTab = function (i) {
            $heroTabs.removeClass('active');
            var tab = $heroTabs.get(i);
            if (tab) {
                void tab.offsetWidth; // restart the progress-line animation
                $(tab).addClass('active');
            }
        };

        $heroSlider.on('beforeChange', function (e, slick, current, next) {
            setHeroTab(next);
        });

        $heroSlider.slick({
            dots: false,
            arrows: false,
            infinite: true,
            fade: true,
            speed: 1100,
            cssEase: 'ease',
            autoplay: false,
            pauseOnHover: false,
            slidesToShow: 1,
            slidesToScroll: 1
        });

        // progress line finished -> go to next slide
        $heroTabs.find('.rt-tab-line i').on('animationend', function () {
            if ($(this).closest('.rt-tab').hasClass('active')) {
                $heroSlider.slick('slickNext');
            }
        });

        // click a tab -> jump to that slide
        $heroTabs.on('click', function () {
            var idx = $heroTabs.index(this);
            if (!$(this).hasClass('active')) {
                $heroSlider.slick('slickGoTo', idx);
            }
        });
    }
    if ($('.service-slider').length) {
        $('.service-slider').slick({
            dots: false,
            arrows: false,
            infinite: true,
            speed: 800,
            autoplay: true,
            slidesToShow: 4,
            slidesToScroll: 1,
            prevArrow: '<div class="prev"><i class="far fa-arrow-left"></i></div>',
            nextArrow: '<div class="next"><i class="far fa-arrow-right"></i></div>',
            responsive: [
                {
                    breakpoint: 1450,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 2
                    }
                },
				{
                    breakpoint: 767,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });
    }
    if ($('.project-slider').length) {
        $('.project-slider').slick({
            dots: false,
            arrows: false,
            infinite: true,
            speed: 800,
            autoplay: true,
            slidesToShow: 4,
            slidesToScroll: 1,
            prevArrow: '<div class="prev"><i class="far fa-arrow-left"></i></div>',
            nextArrow: '<div class="next"><i class="far fa-arrow-right"></i></div>',
            responsive: [
                {
                    breakpoint: 1500,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 2
                    }
                },
				{
                    breakpoint: 767,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });
    }
    if ($('.project-slider-two').length) {
        $('.project-slider-two').slick({
            dots: false,
            arrows: false,
            infinite: true,
            speed: 800,
            autoplay: true,
            variableWidth: true,
            slidesToShow: 4,
            slidesToScroll: 1,
            variableWidth: true,
            prevArrow: '<div class="prev"><i class="far fa-arrow-left"></i></div>',
            nextArrow: '<div class="next"><i class="far fa-arrow-right"></i></div>',
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 3
                    }
                },
				{
                    breakpoint: 767,
                    settings: {
                        variableWidth: false,
                        slidesToShow: 1
                    }
                }
            ]
        });
    }
    if ($('.project-slider-three').length) {
        $('.project-slider-three').slick({
            dots: false,
            arrows: false,
            infinite: true,
            speed: 800,
            autoplay: true,
            variableWidth: true,
            slidesToShow: 2,
            slidesToScroll: 1,
            prevArrow: '<div class="prev"><i class="far fa-arrow-left"></i></div>',
            nextArrow: '<div class="next"><i class="far fa-arrow-right"></i></div>',
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 3
                    }
                },
				{
                    breakpoint: 767,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });
    }
    if ($('.testimonial-slider').length) {
        $('.testimonial-slider').slick({
            dots: false,
            arrows: false,
            infinite: true,
            speed: 800,
            autoplay: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            prevArrow: '<div class="prev"><i class="far fa-arrow-left"></i></div>',
            nextArrow: '<div class="next"><i class="far fa-arrow-right"></i></div>'
        });
    }
    if ($('.testimonial-slider-two').length) {
        $('.testimonial-slider-two').slick({
            dots: false,
            arrows: false,
            infinite: true,
            speed: 800,
            autoplay: true,
            slidesToShow: 4,
            slidesToScroll: 1,
            prevArrow: '<div class="prev"><i class="far fa-arrow-left"></i></div>',
            nextArrow: '<div class="next"><i class="far fa-arrow-right"></i></div>',
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 2
                    }
                },
				{
                    breakpoint: 767,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });
    }
    if ($('.gallery-slider').length) {
        $('.gallery-slider').slick({
            dots: false,
            arrows: false,
            infinite: true,
            speed: 800,
            autoplay: true,
            slidesToShow: 3,
            slidesToScroll: 1,
            prevArrow: '<div class="prev"><i class="far fa-arrow-left"></i></div>',
            nextArrow: '<div class="next"><i class="far fa-arrow-right"></i></div>',
            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 600,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });
    }
    if ($('.clients-slider').length) {
        $('.clients-slider').slick({
            dots: false,
            arrows: false,
            infinite: true,
            speed: 800,
            autoplay: true,
            slidesToShow: 6,
            slidesToScroll: 1,
            prevArrow: '<div class="prev"><i class="far fa-angle-left"></i></div>',
            nextArrow: '<div class="next"><i class="far fa-angle-right"></i></div>',
            responsive: [
                {
                    breakpoint: 1450,
                    settings: {
                        slidesToShow: 4
                    }
                },
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 600,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });
    }

    // ===== Counter

	if ($('.counter').length) {
		const observer = new IntersectionObserver((entries, observer) => {
			entries.forEach(entry => {
				if (entry.isIntersecting) {
					$(entry.target).counterUp({
						delay: 100,
						time: 4000
					});
					observer.unobserve(entry.target);
				}
			});
		}, {
			threshold: 1.0
		});
		$('.counter').each(function() {
			observer.observe(this);
		});
	}
    
    //===== Gasp

    // The heading animation (SplitText + ScrollTrigger) measures the page, so it must
    // run only after web fonts and images are loaded. Starting it earlier caused wrong
    // trigger positions and headings staying hidden until a hard refresh.

    var gsapStarted = false;

    function initGsap() {
        if (gsapStarted) return;
        gsapStarted = true;

        try {
            gsap.registerPlugin(ScrollTrigger, SplitText);

            // NOTE: ScrollSmoother was removed on purpose. The page has no #smooth-wrapper /
            // #smooth-content markup, so ScrollSmoother created an invisible fixed full-screen
            // layer (.ScrollSmoother-wrapper) over the page that blocked clicks on links
            // (footer Privacy / Terms / Cookie links, etc.). Native scrolling is used instead.

            // Gsap SplitText
            var staggerAmount = 0.01,
                translateXValue = 40,
                delayValue = 0.3,
                easeType = "power2.out";

            // Headings are revealed with IntersectionObserver (uses the real on-screen
            // position), so they can never get stuck hidden by stale scroll measurements.
            var revealObserver = ('IntersectionObserver' in window)
                ? new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;
                        revealObserver.unobserve(entry.target);
                        var chars = entry.target._animChars;
                        if (!chars) return;
                        gsap.to(chars, {
                            duration: 1,
                            delay: delayValue,
                            x: 0,
                            autoAlpha: 1,
                            stagger: staggerAmount,
                            ease: easeType,
                            overwrite: true
                        });
                    });
                }, { threshold: 0, rootMargin: '0px 0px -8% 0px' })
                : null;

            document.querySelectorAll('.text-anm').forEach(function (element) {
                if (!revealObserver) return; // no observer support: leave heading visible
                var animationSplitText = new SplitText(element, {
                    type: "chars, words"
                });
                element._animChars = animationSplitText.chars;
                gsap.set(animationSplitText.chars, { x: translateXValue, autoAlpha: 0 });
                revealObserver.observe(element);
            });

            // Re-measure everything now that the layout is final
            ScrollTrigger.refresh();

            // Re-measure again if late content (images, lazy blocks) changes page height
            var lastHeight = document.body.scrollHeight, refreshTimer;
            if ('ResizeObserver' in window) {
                new ResizeObserver(function () {
                    clearTimeout(refreshTimer);
                    refreshTimer = setTimeout(function () {
                        var h = document.body.scrollHeight;
                        if (h !== lastHeight) {
                            lastHeight = h;
                            ScrollTrigger.refresh();
                        }
                    }, 200);
                }).observe(document.body);
            }

            // Safety net: never leave a heading invisible
            setTimeout(function () {
                document.querySelectorAll('.text-anm').forEach(function (el) {
                    var r = el.getBoundingClientRect();
                    if (r.top < window.innerHeight && r.bottom > 0) {
                        gsap.set(el.querySelectorAll('div, span'), { autoAlpha: 1, x: 0, clearProps: 'x' });
                    }
                });
            }, 4000);
        } catch (e) {
            // If GSAP fails for any reason, show headings normally
            console.error('GSAP init failed:', e);
            document.querySelectorAll('.text-anm').forEach(function (el) {
                el.style.opacity = 1;
                el.style.visibility = 'visible';
            });
        }
    }

    (function waitForAssets() {
        var fontsReady = (document.fonts && document.fonts.ready) ? document.fonts.ready : Promise.resolve();
        var windowLoaded = new Promise(function (resolve) {
            if (document.readyState === 'complete') resolve();
            else window.addEventListener('load', resolve, { once: true });
        });
        Promise.all([fontsReady, windowLoaded]).then(function () {
            // one frame so the browser applies final layout before measuring
            requestAnimationFrame(initGsap);
        });
        // Fallback if something never resolves (blocked font, etc.)
        setTimeout(initGsap, 5000);
    })();


    //====== Item Active
    
    $(".orbia-service-card").hover(function() {
        $(".orbia-service-card").removeClass("item-active");
        $(this).addClass("item-active");
    });


    //===== Dynamic Background

    function dynamicBackground() {
        $('[data-src]').each(function () {
          var src = $(this).attr('data-src');
          $(this).css({
            'background-image': 'url(' + src + ')',
          });
        });
    }

    //===== Aos Animation

    AOS.init({
        offset: 0
    });
    $(window).on('load', function () {
        AOS.refresh();
    });

    //===== Services page pagination (6 cards per page, 3 per row)

    function initServicesPagination() {
        var grid = document.getElementById('servicesGrid');
        var nav = document.getElementById('servicesPagination');
        if (!grid || !nav) return;

        var items = Array.prototype.slice.call(grid.querySelectorAll('.service-item'));
        var perPage = parseInt(grid.getAttribute('data-per-page'), 10) || 6;
        var pages = Math.ceil(items.length / perPage);
        var current = 1;

        if (pages <= 1) { nav.style.display = 'none'; return; }

        function pad(n) { return n < 10 ? '0' + n : '' + n; }

        function render() {
            var html = '<ul>';
            html += '<li><a href="#" data-page="' + (current - 1) + '" aria-label="Previous page" class="' + (current === 1 ? 'disabled' : '') + '"><i class="far fa-arrow-left"></i></a></li>';
            for (var i = 1; i <= pages; i++) {
                html += '<li><a href="#" data-page="' + i + '" class="' + (i === current ? 'active' : '') + '"' + (i === current ? ' aria-current="page"' : '') + '>' + pad(i) + '</a></li>';
            }
            html += '<li><a href="#" data-page="' + (current + 1) + '" aria-label="Next page" class="' + (current === pages ? 'disabled' : '') + '"><i class="far fa-arrow-right"></i></a></li>';
            html += '</ul>';
            nav.innerHTML = html;
        }

        function show(page, scroll) {
            if (page < 1 || page > pages) return;
            current = page;
            var start = (page - 1) * perPage, end = start + perPage;
            items.forEach(function (el, i) {
                var visible = i >= start && i < end;
                el.classList.remove('service-fade');
                el.style.display = visible ? '' : 'none';
                if (visible) {
                    void el.offsetWidth; // restart the fade animation
                    el.classList.add('service-fade');
                }
            });
            render();
            if (scroll) {
                var top = grid.getBoundingClientRect().top + window.pageYOffset - 140;
                window.scrollTo({ top: top < 0 ? 0 : top, behavior: 'smooth' });
            }
            if (window.AOS && AOS.refresh) { setTimeout(AOS.refresh, 50); }
        }

        nav.addEventListener('click', function (e) {
            var a = e.target.closest('a[data-page]');
            if (!a) return;
            e.preventDefault();
            if (a.classList.contains('disabled') || a.classList.contains('active')) return;
            show(parseInt(a.getAttribute('data-page'), 10), true);
        });

        show(1, false);
    }

    //===== Services Swiper (home page)

    function initServiceSwiper() {
        var el = document.querySelector('.service-swiper');
        if (!el || typeof Swiper === 'undefined') return;
        new Swiper(el, {
            loop: true,
            speed: 700,
            slidesPerView: 1,
            slidesPerGroup: 1,
            spaceBetween: 24,
            grabCursor: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true
            },
            navigation: {
                prevEl: '.service-swiper-prev',
                nextEl: '.service-swiper-next'
            },
            pagination: {
                el: '.service-swiper-pagination',
                clickable: true
            },
            breakpoints: {
                768:  { slidesPerView: 2 },
                992:  { slidesPerView: 3 },
                1200: { slidesPerView: 4 }
            }
        });
    }

    // Document Ready

    $(function() {
        mainMenu();
        offCanvas();
        dynamicBackground();
        initServiceSwiper();
        initServicesPagination();
    });

})(window.jQuery);