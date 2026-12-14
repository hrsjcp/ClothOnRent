document.addEventListener('DOMContentLoaded', function () {

    const body = document.body;

    const sidebar = document.getElementById(
        'sellerSidebar'
    );

    const sidebarToggle = document.getElementById(
        'sellerSidebarToggle'
    );

    const sidebarOverlay = document.getElementById(
        'sellerSidebarOverlay'
    );

    const desktopMediaQuery = window.matchMedia(
        '(min-width: 992px)'
    );

    const sidebarStorageKey =
        'clothOnRentSellerSidebarCollapsed';


    if (!sidebar || !sidebarToggle) {
        return;
    }


    // ======================================
    // CHECK DESKTOP VIEW
    // ======================================

    function isDesktop() {

        return desktopMediaQuery.matches;

    }


    // ======================================
    // SAVE SIDEBAR PREFERENCE
    // ======================================

    function saveSidebarPreference(collapsed) {

        try {

            localStorage.setItem(
                sidebarStorageKey,
                collapsed ? 'true' : 'false'
            );

        } catch (error) {

            // Continue if localStorage is unavailable.

        }

    }


    // ======================================
    // GET SIDEBAR PREFERENCE
    // ======================================

    function getSidebarPreference() {

        try {

            return localStorage.getItem(
                sidebarStorageKey
            ) === 'true';

        } catch (error) {

            return false;

        }

    }


    // ======================================
    // UPDATE ACCESSIBILITY STATE
    // ======================================

    function updateSidebarState() {

        const expanded = isDesktop()
            ? !body.classList.contains(
                'seller-sidebar-collapsed'
            )
            : body.classList.contains(
                'seller-mobile-sidebar-open'
            );

        sidebarToggle.setAttribute(
            'aria-expanded',
            String(expanded)
        );

        sidebarToggle.setAttribute(
            'aria-label',
            expanded
                ? 'Collapse sidebar'
                : 'Expand sidebar'
        );

        if (sidebarOverlay) {

            sidebarOverlay.setAttribute(
                'aria-hidden',
                String(isDesktop() || !expanded)
            );

        }

        // Prevent keyboard focus inside a closed mobile sidebar.

        sidebar.inert = !isDesktop() && !expanded;

    }


    // ======================================
    // CLOSE MOBILE SIDEBAR
    // ======================================

    function closeMobileSidebar() {

        body.classList.remove(
            'seller-mobile-sidebar-open'
        );

        updateSidebarState();

    }


    // ======================================
    // RESTORE SIDEBAR STATE
    // ======================================

    function initializeSidebar() {

        body.classList.remove(
            'seller-mobile-sidebar-open'
        );

        if (isDesktop()) {

            body.classList.toggle(
                'seller-sidebar-collapsed',
                getSidebarPreference()
            );

        } else {

            body.classList.remove(
                'seller-sidebar-collapsed'
            );

        }

        updateSidebarState();

    }


    // ======================================
    // SIDEBAR TOGGLE CLICK
    // ======================================

    sidebarToggle.addEventListener(
        'click',
        function () {

            if (isDesktop()) {

                const collapsed = body.classList.toggle(
                    'seller-sidebar-collapsed'
                );

                saveSidebarPreference(collapsed);

            } else {

                body.classList.toggle(
                    'seller-mobile-sidebar-open'
                );

            }

            updateSidebarState();

        }
    );


    // ======================================
    // OVERLAY CLICK
    // ======================================

    if (sidebarOverlay) {

        sidebarOverlay.addEventListener(
            'click',
            function () {

                closeMobileSidebar();

                sidebarToggle.focus();

            }
        );

    }


    // ======================================
    // ESCAPE KEY
    // ======================================

    document.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key === 'Escape' &&
                body.classList.contains(
                    'seller-mobile-sidebar-open'
                )
            ) {

                closeMobileSidebar();

                sidebarToggle.focus();

            }

        }
    );


    // ======================================
    // CLOSE MOBILE SIDEBAR ON NAVIGATION
    // ======================================

    const sidebarLinks = sidebar.querySelectorAll(
        'a.seller-menu-link'
    );

    sidebarLinks.forEach(function (link) {

        link.addEventListener(
            'click',
            function () {

                if (!isDesktop()) {

                    closeMobileSidebar();

                }

            }
        );

    });


    // ======================================
    // HANDLE SCREEN SIZE CHANGES
    // ======================================

    desktopMediaQuery.addEventListener(
        'change',
        initializeSidebar
    );


    // Initialize sidebar on page load.

    initializeSidebar();

});