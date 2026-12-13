/* =========================================
   COMMON WEBSITE JAVASCRIPT
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const backToTopButton =
        document.getElementById('backToTop');

    if (backToTopButton) {

        function toggleBackToTop() {

            if (window.scrollY > 300) {

                backToTopButton.classList.add('show');

            } else {

                backToTopButton.classList.remove('show');

            }

        }

        window.addEventListener(
            'scroll',
            toggleBackToTop,
            { passive: true }
        );

        toggleBackToTop();

        backToTopButton.addEventListener(
            'click',
            function () {

                const reducedMotion = window.matchMedia(
                    '(prefers-reduced-motion: reduce)'
                ).matches;

                window.scrollTo({
                    top: 0,
                    behavior: reducedMotion ? 'auto' : 'smooth'
                });

            }
        );

    }

});