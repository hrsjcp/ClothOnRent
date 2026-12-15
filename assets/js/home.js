
/* ==========================================================
   CLOTHONRENT - HOMEPAGE JAVASCRIPT
   File: assets/js/home.js
========================================================== */

(function () {

    'use strict';


    /* ======================================================
       1. HOMEPAGE INITIALIZATION
    ====================================================== */

    function initializeHomepage() {

        const homeMain = document.getElementById('homeMain');

        if (!homeMain) {
            return;
        }

        // Prevent duplicate initialization.

        if (homeMain.dataset.initialized === 'true') {
            return;
        }

        homeMain.dataset.initialized = 'true';

        initializeHeroCarousel();

        initializeBackToTop();

        initializeHomepageImages();

        initializeSmoothScrolling();

    }


    /* ======================================================
       2. REDUCED MOTION PREFERENCE
    ====================================================== */

    function prefersReducedMotion() {

        return window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

    }


    /* ======================================================
       3. HERO CAROUSEL
    ====================================================== */

    function initializeHeroCarousel() {

        const carouselElement = document.getElementById(
            'homeHeroCarousel'
        );

        if (!carouselElement) {
            return;
        }


        // Bootstrap JavaScript must be loaded.

        if (
            typeof window.bootstrap === 'undefined' ||
            typeof window.bootstrap.Carousel === 'undefined'
        ) {

            console.warn(
                'ClothOnRent: Bootstrap Carousel is unavailable.'
            );

            return;

        }


        const carouselItems = carouselElement.querySelectorAll(
            '.carousel-item'
        );

        if (carouselItems.length <= 1) {
            return;
        }


        const motionPreference = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        );


        let manuallyPaused = motionPreference.matches;

        let pointerInside = false;

        let focusInside = false;

        let carouselVisible = true;


        /* Initialize Bootstrap carousel. */

        const carousel = window.bootstrap.Carousel
            .getOrCreateInstance(carouselElement, {

                interval: 6000,

                keyboard: true,

                pause: false,

                ride: false,

                touch: true,

                wrap: true

            });


        carousel.pause();


        /* Enable animations only when appropriate. */

        if (!motionPreference.matches) {

            carouselElement.classList.add(
                'home-animations-enabled'
            );

        }


        /* Accessible carousel description. */

        carouselElement.setAttribute('role', 'region');

        carouselElement.setAttribute(
            'aria-roledescription',
            'carousel'
        );

        carouselElement.setAttribute(
            'aria-label',
            'Featured clothing collections'
        );


        /* Label each carousel slide. */

        carouselItems.forEach(function (item, index) {

            item.setAttribute('role', 'group');

            item.setAttribute(
                'aria-roledescription',
                'slide'
            );

            item.setAttribute(
                'aria-label',
                (index + 1) + ' of ' + carouselItems.length
            );

        });


        /* Create play / pause control. */

        const pauseButton = document.createElement('button');

        pauseButton.type = 'button';

        pauseButton.className = 'home-carousel-pause-btn';

        pauseButton.setAttribute(
            'aria-controls',
            'homeHeroCarousel'
        );

        carouselElement.appendChild(pauseButton);


        /* Update play / pause button. */

        function updatePauseButton() {

            if (manuallyPaused) {

                pauseButton.innerHTML =
                    '<i class="bi bi-play-fill" ' +
                    'aria-hidden="true"></i>';

                pauseButton.setAttribute(
                    'aria-label',
                    'Start automatic slideshow'
                );

                pauseButton.title = 'Play slideshow';

            } else {

                pauseButton.innerHTML =
                    '<i class="bi bi-pause-fill" ' +
                    'aria-hidden="true"></i>';

                pauseButton.setAttribute(
                    'aria-label',
                    'Pause automatic slideshow'
                );

                pauseButton.title = 'Pause slideshow';

            }

        }


        /* Determine whether the carousel should rotate. */

        function updateCarouselState() {

            const shouldPause =
                manuallyPaused ||
                pointerInside ||
                focusInside ||
                document.hidden ||
                !carouselVisible;


            if (shouldPause) {

                carousel.pause();

                carouselElement.setAttribute(
                    'aria-live',
                    'polite'
                );

            } else {

                carouselElement.setAttribute(
                    'aria-live',
                    'off'
                );

                carousel.cycle();

            }

            updatePauseButton();

        }


        /* Manual play / pause. */

        pauseButton.addEventListener(
            'click',
            function () {

                manuallyPaused = !manuallyPaused;

                updateCarouselState();

            }
        );


        /* Pause while the mouse is over the carousel. */

        carouselElement.addEventListener(
            'mouseenter',
            function () {

                pointerInside = true;

                updateCarouselState();

            }
        );


        carouselElement.addEventListener(
            'mouseleave',
            function () {

                pointerInside = false;

                updateCarouselState();

            }
        );


        /* Pause when keyboard focus enters the carousel. */

        carouselElement.addEventListener(
            'focusin',
            function () {

                focusInside = true;

                updateCarouselState();

            }
        );


        carouselElement.addEventListener(
            'focusout',
            function (event) {

                if (
                    !carouselElement.contains(
                        event.relatedTarget
                    )
                ) {

                    focusInside = false;

                    updateCarouselState();

                }

            }
        );


        /* Pause when the browser tab becomes inactive. */

        document.addEventListener(
            'visibilitychange',
            updateCarouselState
        );


        /* Pause when carousel scrolls outside the viewport. */

        if ('IntersectionObserver' in window) {

            const carouselObserver =
                new IntersectionObserver(

                    function (entries) {

                        entries.forEach(function (entry) {

                            carouselVisible =
                                entry.isIntersecting;

                            updateCarouselState();

                        });

                    },

                    {
                        threshold: 0.15
                    }

                );

            carouselObserver.observe(carouselElement);

        }


        /* Handle changes to system motion preferences. */

        function handleMotionPreference(event) {

            if (event.matches) {

                manuallyPaused = true;

                carouselElement.classList.remove(
                    'home-animations-enabled'
                );

            } else {

                carouselElement.classList.add(
                    'home-animations-enabled'
                );

            }

            updateCarouselState();

        }


        if (
            typeof motionPreference.addEventListener ===
            'function'
        ) {

            motionPreference.addEventListener(
                'change',
                handleMotionPreference
            );

        } else if (
            typeof motionPreference.addListener ===
            'function'
        ) {

            motionPreference.addListener(
                handleMotionPreference
            );

        }


        /* Keep slide accessibility attributes synchronized. */

        function synchronizeSlides() {

            carouselItems.forEach(function (item) {

                const isActive = item.classList.contains(
                    'active'
                );

                item.setAttribute(
                    'aria-hidden',
                    isActive ? 'false' : 'true'
                );

                if ('inert' in item) {

                    item.inert = !isActive;

                }

            });

        }


        carouselElement.addEventListener(
            'slid.bs.carousel',
            synchronizeSlides
        );


        synchronizeSlides();

        updateCarouselState();

    }


    /* ======================================================
       4. BACK TO TOP BUTTON
    ====================================================== */

    function initializeBackToTop() {

        const backToTopButton = document.getElementById(
            'homeBackToTop'
        );

        if (!backToTopButton) {
            return;
        }


        let ticking = false;


        /* Show button after scrolling 400 pixels. */

        function updateButtonVisibility() {

            const scrollPosition =
                window.scrollY ||
                document.documentElement.scrollTop ||
                0;

            backToTopButton.hidden = scrollPosition < 400;

            ticking = false;

        }


        /* Optimize scroll event using animation frames. */

        function handleScroll() {

            if (!ticking) {

                window.requestAnimationFrame(
                    updateButtonVisibility
                );

                ticking = true;

            }

        }


        window.addEventListener(
            'scroll',
            handleScroll,
            {
                passive: true
            }
        );


        /* Scroll back to the top of the page. */

        backToTopButton.addEventListener(
            'click',
            function () {

                window.scrollTo({

                    top: 0,

                    left: 0,

                    behavior: prefersReducedMotion()
                        ? 'instant'
                        : 'smooth'

                });


                // Move focus to the main content so that
                // keyboard users are not left on a hidden button.

                const main = document.getElementById(
                    'homeMain'
                );

                if (main) {

                    main.setAttribute('tabindex', '-1');

                    main.focus({
                        preventScroll: true
                    });

                }

            }
        );


        updateButtonVisibility();

    }


    /* ======================================================
       5. HOMEPAGE IMAGE ERROR HANDLING
    ====================================================== */

    function initializeHomepageImages() {

        const images = document.querySelectorAll(

            '.home-main .home-hero-image, ' +

            '.home-main .home-category-image, ' +

            '.home-main .home-occasion-image, ' +

            '.home-main .home-seller-image'

        );


        images.forEach(function (image) {

            image.addEventListener(
                'error',
                function () {

                    replaceBrokenHomepageImage(image);

                },
                {
                    once: true
                }
            );


            // Handle images that failed before JS initialized.

            if (
                image.complete &&
                image.naturalWidth === 0
            ) {

                replaceBrokenHomepageImage(image);

            }

        });

    }


    /* ======================================================
       6. REPLACE BROKEN IMAGE WITH PLACEHOLDER
    ====================================================== */

    function replaceBrokenHomepageImage(image) {

        if (!image || !image.parentNode) {
            return;
        }


        if (image.dataset.fallbackApplied === 'true') {
            return;
        }

        image.dataset.fallbackApplied = 'true';


        const placeholder = document.createElement('div');

        const icon = document.createElement('i');

        icon.setAttribute('aria-hidden', 'true');


        const alternativeText =
            image.getAttribute('alt') ||
            'Clothing collection';


        placeholder.setAttribute('role', 'img');

        placeholder.setAttribute(
            'aria-label',
            alternativeText
        );


        /* Hero image placeholder. */

        if (image.classList.contains('home-hero-image')) {

            placeholder.className =
                'home-hero-placeholder';

            icon.className = 'bi bi-bag-heart';

            const title = document.createElement('span');

            title.textContent = 'ClothOnRent';

            const subtitle = document.createElement('small');

            subtitle.textContent = 'RENT. WEAR. REPEAT.';

            placeholder.appendChild(icon);

            placeholder.appendChild(title);

            placeholder.appendChild(subtitle);

        }


        /* Category image placeholder. */

        else if (
            image.classList.contains('home-category-image')
        ) {

            placeholder.className =
                'home-category-placeholder';

            icon.className = 'bi bi-bag';

            placeholder.appendChild(icon);

        }


        /* Occasion image placeholder. */

        else if (
            image.classList.contains('home-occasion-image')
        ) {

            placeholder.className =
                'home-occasion-placeholder';

            icon.className = 'bi bi-stars';

            placeholder.appendChild(icon);

        }


        /* Seller banner placeholder. */

        else if (
            image.classList.contains('home-seller-image')
        ) {

            placeholder.className =
                'home-seller-placeholder';

            icon.className = 'bi bi-shop-window';

            const title = document.createElement('span');

            title.textContent = 'Your Own Clothing Store';

            placeholder.appendChild(icon);

            placeholder.appendChild(title);

        }


        else {
            return;
        }


        image.replaceWith(placeholder);

    }


    /* ======================================================
       7. SMOOTH SCROLLING FOR HOMEPAGE ANCHORS
    ====================================================== */

    function initializeSmoothScrolling() {

        const anchorLinks = document.querySelectorAll(
            '.home-main a[href^="#"]'
        );


        anchorLinks.forEach(function (link) {

            link.addEventListener(
                'click',
                function (event) {

                    const targetId = link.getAttribute(
                        'href'
                    );

                    if (
                        !targetId ||
                        targetId === '#'
                    ) {
                        return;
                    }


                    // Do not interfere with Bootstrap controls.

                    if (
                        link.hasAttribute('data-bs-toggle') ||
                        link.hasAttribute('data-bs-slide')
                    ) {
                        return;
                    }


                    let decodedId;

                    try {

                        decodedId = decodeURIComponent(
                            targetId.substring(1)
                        );

                    } catch (error) {

                        return;

                    }


                    const targetElement =
                        document.getElementById(decodedId);


                    if (!targetElement) {
                        return;
                    }


                    event.preventDefault();


                    targetElement.scrollIntoView({

                        behavior: prefersReducedMotion()
                            ? 'instant'
                            : 'smooth',

                        block: 'start'

                    });


                    // Update the URL without triggering
                    // an additional browser scroll.

                    if (
                        window.location.hash !== targetId
                    ) {

                        window.history.pushState(
                            null,
                            '',
                            targetId
                        );

                    }

                }
            );

        });

    }


    /* ======================================================
       8. START HOMEPAGE
    ====================================================== */

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initializeHomepage,
            {
                once: true
            }
        );

    } else {

        initializeHomepage();

    }


})();


/* ==========================================================
   END OF HOMEPAGE JAVASCRIPT
========================================================== */
