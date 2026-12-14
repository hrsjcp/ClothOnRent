
/* ==========================================================
   CLOTHONRENT - PRODUCT JAVASCRIPT
   File: assets/js/products.js

   Supports:
   1. Product Catalogue
   2. Product Filters
   3. Product Details
   4. Product Image Gallery
   5. Rental Price Calculation
   6. Product Sharing
========================================================== */

(function () {

    'use strict';


    /* ======================================================
       1. APPLICATION CONFIGURATION
    ====================================================== */

    const currentScript = document.currentScript;

    const scriptBaseUrl = currentScript
        ? new URL('../../', currentScript.src).href
        : new URL('./', window.location.href).href;

    const CONFIG = {

        baseUrl:
            document.querySelector(
                'meta[name="app-base-url"]'
            )?.content || scriptBaseUrl,

        mobileBreakpoint: 992,

        toastDuration: 3500,

        currency: 'INR',

        locale: 'en-IN',

        millisecondsPerDay: 86400000

    };


    /* ======================================================
       2. COMMON HELPER FUNCTIONS
    ====================================================== */

    function getElement(selector, parent = document) {

        return parent.querySelector(selector);

    }


    function getElements(selector, parent = document) {

        return Array.from(
            parent.querySelectorAll(selector)
        );

    }


    function formatCurrency(amount) {

        const value = Number(amount);

        if (!Number.isFinite(value)) {

            return '—';

        }

        return new Intl.NumberFormat(CONFIG.locale, {

            style: 'currency',

            currency: CONFIG.currency,

            minimumFractionDigits: 2,

            maximumFractionDigits: 2

        }).format(value);

    }


    function getToday() {

        const date = new Date();

        const year = date.getFullYear();

        const month = String(
            date.getMonth() + 1
        ).padStart(2, '0');

        const day = String(
            date.getDate()
        ).padStart(2, '0');

        return `${year}-${month}-${day}`;

    }


    function parseDate(value) {

        if (
            typeof value !== 'string' ||
            !/^\d{4}-\d{2}-\d{2}$/.test(value)
        ) {

            return null;

        }

        const timestamp = Date.parse(
            `${value}T00:00:00Z`
        );

        if (!Number.isFinite(timestamp)) {

            return null;

        }

        const date = new Date(timestamp);

        if (
            date.toISOString().slice(0, 10) !== value
        ) {

            return null;

        }

        return timestamp;

    }


    function addDays(dateValue, days) {

        const timestamp = parseDate(dateValue);

        if (timestamp === null) {

            return '';

        }

        const date = new Date(
            timestamp +
            days * CONFIG.millisecondsPerDay
        );

        return date.toISOString().slice(0, 10);

    }


    function calculateRentalDays(startDate, endDate) {

        const start = parseDate(startDate);

        const end = parseDate(endDate);

        if (
            start === null ||
            end === null ||
            end < start
        ) {

            return 0;

        }

        return Math.round(

            (end - start) /
            CONFIG.millisecondsPerDay

        ) + 1;

    }


    function submitForm(form) {

        if (!form) {

            return;

        }

        if (typeof form.requestSubmit === 'function') {

            form.requestSubmit();

        } else if (form.reportValidity()) {

            form.submit();

        }

    }


    /* ======================================================
       3. TOAST NOTIFICATION
    ====================================================== */

    let toastTimer = null;


    function showToast(message, type = 'success') {

        const allowedTypes = [

            'success',

            'danger',

            'warning',

            'info'

        ];

        if (!allowedTypes.includes(type)) {

            type = 'info';

        }

        let toast = getElement('#productToast');

        if (!toast) {

            toast = document.createElement('div');

            toast.id = 'productToast';

            toast.className = 'product-toast';

            toast.setAttribute(
                'role',
                'status'
            );

            toast.setAttribute(
                'aria-live',
                'polite'
            );

            const icon = document.createElement('i');

            icon.className = 'bi product-toast-icon';

            const text = document.createElement('span');

            text.className = 'product-toast-message';

            const closeButton =
                document.createElement('button');

            closeButton.type = 'button';

            closeButton.className = 'product-toast-close';

            closeButton.setAttribute(
                'aria-label',
                'Close notification'
            );

            const closeIcon = document.createElement('i');

            closeIcon.className = 'bi bi-x-lg';

            closeButton.appendChild(closeIcon);

            closeButton.addEventListener(
                'click',
                hideToast
            );

            toast.appendChild(icon);

            toast.appendChild(text);

            toast.appendChild(closeButton);

            document.body.appendChild(toast);

        }

        const icons = {

            success: 'bi-check-circle-fill',

            danger: 'bi-exclamation-circle-fill',

            warning: 'bi-exclamation-triangle-fill',

            info: 'bi-info-circle-fill'

        };

        toast.className =
            `product-toast product-toast-${type}`;

        const icon = getElement(
            '.product-toast-icon',
            toast
        );

        const text = getElement(
            '.product-toast-message',
            toast
        );

        icon.className =
            `bi ${icons[type]} product-toast-icon`;

        text.textContent = message;

        clearTimeout(toastTimer);

        requestAnimationFrame(function () {

            toast.classList.add('show');

        });

        toastTimer = setTimeout(

            hideToast,

            CONFIG.toastDuration

        );

    }


    function hideToast() {

        const toast = getElement('#productToast');

        if (toast) {

            toast.classList.remove('show');

        }

        clearTimeout(toastTimer);

    }


    /* ======================================================
       4. MOBILE FILTER SIDEBAR
    ====================================================== */

    function initializeMobileFilters() {

        const sidebar = getElement(

            '#productFilterSidebar, ' +
            '#productFiltersSidebar, ' +
            '#productFilters, ' +
            '.product-filter-sidebar, ' +
            '.product-filters-sidebar'

        );

        if (!sidebar) {

            return;

        }

        const openButtons = getElements(

            '#productFilterToggle, ' +
            '#productFilterToggleBtn, ' +
            '#mobileFilterButton, ' +
            '#mobileFilterBtn, ' +
            '#openProductFilters, ' +
            '.product-mobile-filter-btn, ' +
            '[data-product-filter-open]'

        );

        const closeButtons = getElements(

            '#productFilterClose, ' +
            '#productFilterCloseBtn, ' +
            '#closeProductFilters, ' +
            '.product-filter-close, ' +
            '[data-product-filter-close]'

        );

        let overlay = getElement(

            '#productFilterOverlay, ' +
            '#productFiltersOverlay, ' +
            '.product-filter-overlay'

        );

        if (!overlay) {

            overlay = document.createElement('div');

            overlay.id = 'productFilterOverlay';

            overlay.className = 'product-filter-overlay';

            overlay.hidden = true;

            document.body.appendChild(overlay);

        }

        let previousFocus = null;

        let isOpen = false;


        function openFilters() {

            if (
                window.innerWidth >=
                CONFIG.mobileBreakpoint
            ) {

                return;

            }

            previousFocus = document.activeElement;

            isOpen = true;

            sidebar.hidden = false;

            sidebar.classList.add(

                'show',

                'active',

                'is-open'

            );

            overlay.hidden = false;

            overlay.classList.add(

                'show',

                'active',

                'is-open'

            );

            overlay.setAttribute(
                'aria-hidden',
                'false'
            );

            document.body.classList.add(
                'product-filter-open'
            );

            sidebar.setAttribute(
                'aria-hidden',
                'false'
            );

            openButtons.forEach(function (button) {

                button.setAttribute(
                    'aria-expanded',
                    'true'
                );

            });

            if (closeButtons.length > 0) {

                closeButtons[0].focus();

            }

        }


        function closeFilters(restoreFocus = true) {

            const wasOpen = isOpen;

            isOpen = false;

            sidebar.classList.remove(

                'show',

                'active',

                'is-open'

            );

            overlay.classList.remove(

                'show',

                'active',

                'is-open'

            );

            overlay.hidden = true;

            overlay.setAttribute(
                'aria-hidden',
                'true'
            );

            document.body.classList.remove(
                'product-filter-open'
            );

            if (
                window.innerWidth <
                CONFIG.mobileBreakpoint
            ) {

                sidebar.setAttribute(
                    'aria-hidden',
                    'true'
                );

                sidebar.inert = true;

            } else {

                sidebar.removeAttribute(
                    'aria-hidden'
                );

                sidebar.inert = false;

            }

            openButtons.forEach(function (button) {

                button.setAttribute(
                    'aria-expanded',
                    'false'
                );

            });

            if (
                wasOpen &&
                restoreFocus &&
                previousFocus instanceof HTMLElement
            ) {

                previousFocus.focus();

            }

        }


        openButtons.forEach(function (button) {

            button.addEventListener(
                'click',
                function (event) {

                    event.preventDefault();

                    sidebar.inert = false;

                    openFilters();

                }
            );

        });


        closeButtons.forEach(function (button) {

            button.addEventListener(
                'click',
                function (event) {

                    event.preventDefault();

                    closeFilters();

                }
            );

        });


        overlay.addEventListener(
            'click',
            function () {

                closeFilters();

            }
        );


        document.addEventListener(
            'keydown',
            function (event) {

                if (
                    event.key === 'Escape' &&
                    isOpen
                ) {

                    closeFilters();

                }

                if (
                    event.key === 'Tab' &&
                    isOpen
                ) {

                    const focusable = getElements(

                        'a[href], button:not(:disabled), ' +
                        'input:not(:disabled), ' +
                        'select:not(:disabled), ' +
                        '[tabindex="0"]',

                        sidebar

                    ).filter(function (element) {

                        return element.getClientRects().length > 0;

                    });

                    if (!focusable.length) {

                        return;

                    }

                    const first = focusable[0];

                    const last =
                        focusable[focusable.length - 1];

                    if (
                        event.shiftKey &&
                        document.activeElement === first
                    ) {

                        event.preventDefault();

                        last.focus();

                    } else if (
                        !event.shiftKey &&
                        document.activeElement === last
                    ) {

                        event.preventDefault();

                        first.focus();

                    }

                }

            }
        );


        window.addEventListener(
            'resize',
            function () {

                if (
                    window.innerWidth >=
                    CONFIG.mobileBreakpoint
                ) {

                    closeFilters(false);

                } else if (!isOpen) {

                    sidebar.inert = true;

                    sidebar.setAttribute(
                        'aria-hidden',
                        'true'
                    );

                }

            }
        );

        closeFilters(false);

    }


    /* ======================================================
       5. PRODUCT FILTER FORM
    ====================================================== */

    function getFilterForm() {

        return getElement(

            '#productFilterForm, ' +
            '#productFiltersForm, ' +
            'form.product-filter-form, ' +
            'form.product-filters-form'

        );

    }


    function initializeProductFilters() {

        const form = getFilterForm();

        if (!form) {

            return;

        }

        const minPrice = getElement(

            '[name="min_price"], [name="price_min"]',

            form

        );

        const maxPrice = getElement(

            '[name="max_price"], [name="price_max"]',

            form

        );


        function validatePriceRange() {

            if (!minPrice || !maxPrice) {

                return true;

            }

            minPrice.setCustomValidity('');

            maxPrice.setCustomValidity('');

            const minimum = minPrice.value === ''
                ? null
                : Number(minPrice.value);

            const maximum = maxPrice.value === ''
                ? null
                : Number(maxPrice.value);


            if (
                minimum !== null &&
                (
                    !Number.isFinite(minimum) ||
                    minimum < 0
                )
            ) {

                minPrice.setCustomValidity(

                    'Please enter a valid minimum price.'

                );

                return false;

            }


            if (
                maximum !== null &&
                (
                    !Number.isFinite(maximum) ||
                    maximum < 0
                )
            ) {

                maxPrice.setCustomValidity(

                    'Please enter a valid maximum price.'

                );

                return false;

            }


            if (
                minimum !== null &&
                maximum !== null &&
                minimum > maximum
            ) {

                maxPrice.setCustomValidity(

                    'Maximum price must be greater than ' +
                    'or equal to minimum price.'

                );

                return false;

            }

            return true;

        }


        [minPrice, maxPrice].forEach(function (input) {

            if (input) {

                input.addEventListener(

                    'input',

                    validatePriceRange

                );

            }

        });


        form.addEventListener(
            'submit',
            function (event) {

                if (!validatePriceRange()) {

                    event.preventDefault();

                    form.reportValidity();

                    showToast(

                        'Please enter a valid price range.',

                        'warning'

                    );

                    return;

                }

                /*
                 * Whenever filters change,
                 * reset pagination to page 1.
                 */

                const pageInput = getElement(

                    'input[name="page"]',

                    form

                );

                if (pageInput) {

                    pageInput.value = '1';

                }

            }
        );


        /*
         * Automatic submission is optional.
         *
         * Add data-auto-submit="true" to a filter
         * if you want immediate filtering.
         */

        getElements(
            '[data-auto-submit="true"]',
            form
        ).forEach(function (input) {

            input.addEventListener(
                'change',
                function () {

                    submitForm(form);

                }
            );

        });

    }


    /* ======================================================
       6. AUTOMATIC PRODUCT SORTING
    ====================================================== */

    function initializeProductSorting() {

        const sortSelect = getElement(

            '#productSort, ' +
            '#productSortSelect, ' +
            '#sortProducts, ' +
            'select[name="sort"]'

        );

        if (!sortSelect) {

            return;

        }

        sortSelect.addEventListener(
            'change',
            function () {

                const url = new URL(
                    window.location.href
                );

                if (sortSelect.value) {

                    url.searchParams.set(

                        'sort',

                        sortSelect.value

                    );

                } else {

                    url.searchParams.delete('sort');

                }

                /*
                 * Preserve existing search and filters,
                 * but reset pagination.
                 */

                url.searchParams.delete('page');

                window.location.assign(url.href);

            }
        );

    }


    /* ======================================================
       7. CATEGORY AND SUBCATEGORY DROPDOWNS
    ====================================================== */

    function initializeCategoryDropdowns() {

        const form = getFilterForm();

        if (!form) {

            return;

        }

        const categorySelect = getElement(

            'select[name="category_id"], ' +
            '#productCategory, ' +
            '#filterCategory',

            form

        );

        const subcategorySelect = getElement(

            'select[name="subcategory_id"], ' +
            '#productSubcategory, ' +
            '#filterSubcategory',

            form

        );

        if (!categorySelect || !subcategorySelect) {

            return;

        }

        const originalOptions = Array.from(

            subcategorySelect.options

        ).map(function (option) {

            return option.cloneNode(true);

        });


        const hasCategoryMapping =
            originalOptions.some(function (option) {

                return option.hasAttribute(
                    'data-category-id'
                );

            });


        function updateSubcategories(preserveSelection) {

            const selectedCategory =
                categorySelect.value;

            const selectedSubcategory =
                preserveSelection
                    ? subcategorySelect.value
                    : '';

            /*
             * Without category mapping, keep the
             * server-generated options.
             */

            if (!hasCategoryMapping) {

                if (!preserveSelection) {

                    subcategorySelect.value = '';

                }

                return;

            }

            subcategorySelect.replaceChildren();

            originalOptions.forEach(function (option) {

                const categoryId =
                    option.dataset.categoryId || '';

                const isPlaceholder =
                    option.value === '' ||
                    option.value === '0';

                const isAllCategories =
                    selectedCategory === '' ||
                    selectedCategory === '0';

                if (

                    isPlaceholder ||

                    isAllCategories ||

                    categoryId === selectedCategory

                ) {

                    subcategorySelect.appendChild(

                        option.cloneNode(true)

                    );

                }

            });


            const selectionExists = Array.from(

                subcategorySelect.options

            ).some(function (option) {

                return option.value ===
                    selectedSubcategory;

            });


            if (selectionExists) {

                subcategorySelect.value =
                    selectedSubcategory;

            } else {

                subcategorySelect.selectedIndex = 0;

            }

        }


        categorySelect.addEventListener(
            'change',
            function () {

                updateSubcategories(false);

            }
        );

        updateSubcategories(true);

    }


    /* ======================================================
       8. PRODUCT IMAGE FALLBACK
    ====================================================== */

    function initializeImageFallback() {

        const fallbackUrl = new URL(

            'assets/images/product-placeholder.svg',

            CONFIG.baseUrl

        ).href;

        const inlinePlaceholder =

            'data:image/svg+xml;charset=UTF-8,' +

            encodeURIComponent(

                '<svg xmlns="http://www.w3.org/2000/svg" ' +
                'viewBox="0 0 400 500">' +

                '<rect width="400" height="500" ' +
                'fill="#edf2ed"/>' +

                '<path d="M150 170 L175 150 ' +
                'Q200 180 225 150 L250 170 ' +
                'L290 210 L260 245 L240 225 ' +
                'L240 340 L160 340 L160 225 ' +
                'L140 245 L110 210 Z" ' +
                'fill="#a6b7a9"/>' +

                '<text x="200" y="390" ' +
                'font-family="Arial,sans-serif" ' +
                'font-size="17" fill="#52675a" ' +
                'text-anchor="middle">' +

                'Image Unavailable</text></svg>'

            );


        function handleImageError(image) {

            const attempt = Number(

                image.dataset.fallbackAttempt || 0

            );

            if (attempt === 0) {

                image.dataset.fallbackAttempt = '1';

                image.removeAttribute('srcset');

                image.src = fallbackUrl;

            } else if (attempt === 1) {

                image.dataset.fallbackAttempt = '2';

                image.src = inlinePlaceholder;

            }

        }


        const images = getElements(

            '.product-card-image, ' +
            '#productMainImage, ' +
            '.product-gallery-thumbnail img, ' +
            'img[data-product-image-fallback]'

        );


        images.forEach(function (image) {

            image.addEventListener(
                'error',
                function () {

                    handleImageError(image);

                }
            );

            if (
                image.complete &&
                image.naturalWidth === 0
            ) {

                handleImageError(image);

            }

        });

    }


    /* ======================================================
       9. PRODUCT IMAGE GALLERY
    ====================================================== */

    function initializeProductGallery() {

        const mainImage = getElement(
            '#productMainImage'
        );

        const thumbnails = getElements(
            '.product-gallery-thumbnail[data-product-image]'
        );

        if (!mainImage || thumbnails.length === 0) {

            return;

        }


        function selectImage(selectedThumbnail) {

            const imageUrl =
                selectedThumbnail.dataset.productImage;

            if (!imageUrl) {

                return;

            }

            let url;

            try {

                url = new URL(

                    imageUrl,

                    CONFIG.baseUrl

                );

            } catch (error) {

                return;

            }

            /*
             * Only allow local product images.
             */

            if (

                url.origin !== window.location.origin ||

                !['http:', 'https:'].includes(url.protocol)

            ) {

                return;

            }

            mainImage.dataset.fallbackAttempt = '0';

            mainImage.removeAttribute('srcset');

            mainImage.src = url.href;


            thumbnails.forEach(function (thumbnail) {

                const isSelected =
                    thumbnail === selectedThumbnail;

                thumbnail.classList.toggle(

                    'active',

                    isSelected

                );

                thumbnail.setAttribute(

                    'aria-pressed',

                    String(isSelected)

                );

            });

        }


        thumbnails.forEach(function (thumbnail, index) {

            thumbnail.addEventListener(
                'click',
                function () {

                    selectImage(thumbnail);

                }
            );


            thumbnail.addEventListener(
                'keydown',
                function (event) {

                    let nextIndex = index;

                    if (event.key === 'ArrowRight') {

                        nextIndex =
                            (index + 1) %
                            thumbnails.length;

                    } else if (
                        event.key === 'ArrowLeft'
                    ) {

                        nextIndex =

                            (
                                index - 1 +
                                thumbnails.length
                            ) % thumbnails.length;

                    } else {

                        return;

                    }

                    event.preventDefault();

                    thumbnails[nextIndex].focus();

                    selectImage(thumbnails[nextIndex]);

                }
            );

        });

    }


    /* ======================================================
       10. BUY AND RENT MODE SWITCHING
    ====================================================== */

    function initializeOrderModes() {

        const modeButtons = getElements(

            '[data-order-mode]'

        );

        const buyPanel = getElement(

            '#productBuyPanel'

        );

        const rentalPanel = getElement(

            '#productRentalPanel'

        );

        if (modeButtons.length === 0) {

            return;

        }


        function setMode(mode, updateUrl = true) {

            if (
                mode === 'buy' &&
                !buyPanel
            ) {

                return;

            }

            if (
                mode === 'rent' &&
                !rentalPanel
            ) {

                return;

            }

            if (buyPanel) {

                buyPanel.hidden = mode !== 'buy';

            }

            if (rentalPanel) {

                rentalPanel.hidden = mode !== 'rent';

            }


            modeButtons.forEach(function (button) {

                const active =
                    button.dataset.orderMode === mode;

                button.classList.toggle(
                    'active',
                    active
                );

                if (active) {

                    button.setAttribute(
                        'aria-current',
                        'true'
                    );

                } else {

                    button.removeAttribute(
                        'aria-current'
                    );

                }

            });


            if (updateUrl) {

                const url = new URL(
                    window.location.href
                );

                url.searchParams.set(
                    'mode',
                    mode
                );

                url.hash = 'productOrderSection';

                window.history.replaceState(

                    window.history.state,

                    '',

                    url.href

                );

            }

        }


        modeButtons.forEach(function (button) {

            button.addEventListener(
                'click',
                function (event) {

                    const mode =
                        button.dataset.orderMode;

                    if (
                        mode !== 'buy' &&
                        mode !== 'rent'
                    ) {

                        return;

                    }

                    event.preventDefault();

                    setMode(mode);

                }
            );

        });


        const activeButton = modeButtons.find(

            function (button) {

                return button.classList.contains(
                    'active'
                );

            }

        );

        if (activeButton) {

            setMode(

                activeButton.dataset.orderMode,

                false

            );

        }

    }


    /* ======================================================
       11. RENTAL DATE AND PRICE CALCULATION
    ====================================================== */

    function initializeRentalCalculator() {

        const panel = getElement(

            '#productRentalPanel'

        );

        const form = getElement(

            '#productRentalForm'

        );

        const startInput = getElement(

            '#rentalStartDate'

        );

        const endInput = getElement(

            '#rentalEndDate'

        );

        if (
            !panel ||
            !form ||
            !startInput ||
            !endInput
        ) {

            return;

        }

        const rentPerDay = Math.max(

            0,

            Number(panel.dataset.rentPerDay) || 0

        );

        const securityDeposit = Math.max(

            0,

            Number(panel.dataset.securityDeposit) || 0

        );

        const minDays = Math.max(

            1,

            parseInt(panel.dataset.minDays, 10) || 1

        );

        const maxDays = Math.max(

            minDays,

            parseInt(panel.dataset.maxDays, 10) || 30

        );

        /*
         * Prefer the PHP server's current date
         * to avoid browser timezone differences.
         */

        const today =

            parseDate(panel.dataset.today) !== null

                ? panel.dataset.today

                : getToday();


        const rentalDaysElement = getElement(

            '#rentalDays'

        );

        const rentalAmountElement = getElement(

            '#rentalAmount'

        );

        const rentalTotalElement = getElement(

            '#rentalTotal'

        );

        const rentalCartButton = getElement(

            '#productRentalCartButton'

        );

        const availabilityResult = getElement(

            '#productAvailabilityResult'

        );


        /* Create client-side validation message */

        let validationMessage = getElement(

            '#productRentalValidation'

        );

        if (!validationMessage) {

            validationMessage =
                document.createElement('div');

            validationMessage.id =
                'productRentalValidation';

            validationMessage.className =
                'product-rental-validation';

            validationMessage.setAttribute(

                'aria-live',

                'polite'

            );

            validationMessage.hidden = true;

            form.appendChild(validationMessage);

        }


        /* Create estimated price information */

        const summary = getElement(

            '#productRentalSummary'

        );

        let estimateNote = getElement(

            '#productRentalEstimateNote'

        );

        if (!estimateNote && summary) {

            estimateNote =
                document.createElement('p');

            estimateNote.id =
                'productRentalEstimateNote';

            estimateNote.className =
                'product-rental-estimate-note';

            estimateNote.textContent =

                'Estimated price only. Please check ' +
                'availability before proceeding.';

            estimateNote.hidden = true;

            summary.appendChild(estimateNote);

        }


        function setText(element, value) {

            if (element) {

                element.textContent = value;

            }

        }


        function resetPriceSummary() {

            setText(rentalDaysElement, '—');

            setText(rentalAmountElement, '—');

            setText(rentalTotalElement, '—');

            if (estimateNote) {

                estimateNote.hidden = true;

            }

        }


        function showValidation(message) {

            validationMessage.textContent = message;

            validationMessage.hidden = false;

        }


        function clearValidation() {

            validationMessage.textContent = '';

            validationMessage.hidden = true;

            startInput.setCustomValidity('');

            endInput.setCustomValidity('');

        }


        function invalidateAvailability() {

            /*
             * A previous server-side availability
             * result is no longer valid after
             * the customer changes any rental date.
             */

            if (availabilityResult) {

                availabilityResult.hidden = true;

            }

            if (rentalCartButton) {

                rentalCartButton.disabled = true;

            }

        }


        function updateDateConstraints() {

            startInput.min = today;

            const startDate = startInput.value;

            if (
                parseDate(startDate) !== null &&
                startDate >= today
            ) {

                endInput.min = addDays(

                    startDate,

                    minDays - 1

                );

                endInput.max = addDays(

                    startDate,

                    maxDays - 1

                );

            } else {

                endInput.min = today;

                endInput.removeAttribute('max');

            }

        }


        function validateRentalDates(showErrors = true) {

            clearValidation();

            const startDate = startInput.value;

            const endDate = endInput.value;


            if (!startDate || !endDate) {

                return {

                    valid: false,

                    days: 0

                };

            }


            let error = '';

            let errorInput = endInput;


            if (

                parseDate(startDate) === null ||

                parseDate(endDate) === null

            ) {

                error =
                    'Please select valid rental dates.';

            } else if (startDate < today) {

                error =

                    'Rental start date cannot be ' +
                    'in the past.';

                errorInput = startInput;

            } else if (endDate < startDate) {

                error =

                    'Rental end date cannot be earlier ' +
                    'than the start date.';

            }


            const days = calculateRentalDays(

                startDate,

                endDate

            );


            if (!error && days < minDays) {

                error =

                    `Minimum rental duration is ` +
                    `${minDays} day(s).`;

            }


            if (!error && days > maxDays) {

                error =

                    `Maximum rental duration is ` +
                    `${maxDays} day(s).`;

            }


            if (error) {

                errorInput.setCustomValidity(error);

                if (showErrors) {

                    showValidation(error);

                }

                return {

                    valid: false,

                    days: days

                };

            }


            return {

                valid: true,

                days: days

            };

        }


        function updateRentalSummary() {

            const result = validateRentalDates();

            if (!result.valid) {

                resetPriceSummary();

                return;

            }

            /*
             * Convert prices to paise before
             * performing calculations.
             */

            const dailyRentPaise = Math.round(

                rentPerDay * 100

            );

            const depositPaise = Math.round(

                securityDeposit * 100

            );

            const rentalAmountPaise =

                dailyRentPaise * result.days;

            const totalPaise =

                rentalAmountPaise + depositPaise;


            setText(

                rentalDaysElement,

                `${result.days} day(s)`

            );

            setText(

                rentalAmountElement,

                formatCurrency(
                    rentalAmountPaise / 100
                )

            );

            setText(

                rentalTotalElement,

                formatCurrency(
                    totalPaise / 100
                )

            );

            if (estimateNote) {

                estimateNote.hidden = false;

            }

        }


        function handleStartDateChange() {

            invalidateAvailability();

            updateDateConstraints();

            /*
             * Automatically suggest the minimum
             * valid rental end date.
             */

            if (

                startInput.value &&

                parseDate(startInput.value) !== null &&

                startInput.value >= today

            ) {

                const minimumEndDate = addDays(

                    startInput.value,

                    minDays - 1

                );

                if (

                    !endInput.value ||

                    endInput.value < minimumEndDate

                ) {

                    endInput.value = minimumEndDate;

                }

            }

            updateRentalSummary();

        }


        function handleEndDateChange() {

            invalidateAvailability();

            updateRentalSummary();

        }


        startInput.addEventListener(

            'change',

            handleStartDateChange

        );


        endInput.addEventListener(

            'change',

            handleEndDateChange

        );


        startInput.addEventListener(
            'input',
            function () {

                invalidateAvailability();

                clearValidation();

                resetPriceSummary();

            }
        );


        endInput.addEventListener(
            'input',
            function () {

                invalidateAvailability();

                clearValidation();

                resetPriceSummary();

            }
        );


        form.addEventListener(
            'submit',
            function (event) {

                const result = validateRentalDates();

                if (!result.valid) {

                    event.preventDefault();

                    if (
                        !startInput.value ||
                        !endInput.value
                    ) {

                        showValidation(

                            'Please select both rental dates.'

                        );

                    }

                    form.reportValidity();

                    return;

                }

            }
        );


        /*
         * Initialize date constraints.
         *
         * Preserve the server-rendered price and
         * availability result after form submission.
         */

        updateDateConstraints();

        if (!availabilityResult) {

            updateRentalSummary();

        }

    }


    /* ======================================================
       12. PRODUCT LINK COPYING
    ====================================================== */

    async function copyToClipboard(text) {

        if (

            navigator.clipboard &&

            window.isSecureContext

        ) {

            try {

                await navigator.clipboard.writeText(text);

                return true;

            } catch (error) {

                // Continue to legacy fallback.

            }

        }

        const textarea =
            document.createElement('textarea');

        const previousFocus = document.activeElement;

        textarea.value = text;

        textarea.setAttribute('readonly', '');

        textarea.style.position = 'fixed';

        textarea.style.left = '-9999px';

        textarea.style.top = '0';

        document.body.appendChild(textarea);

        textarea.select();

        textarea.setSelectionRange(

            0,

            textarea.value.length

        );

        let copied = false;

        try {

            copied = document.execCommand('copy');

        } catch (error) {

            copied = false;

        } finally {

            textarea.remove();

            if (
                previousFocus instanceof HTMLElement
            ) {

                previousFocus.focus();

            }

        }

        return copied;

    }


    /* ======================================================
       13. PRODUCT SHARING
    ====================================================== */

    function initializeProductSharing() {

        const shareButton = getElement(

            '#productShareButton'

        );

        if (!shareButton) {

            return;

        }


        shareButton.addEventListener(
            'click',
            async function () {

                const title =

                    shareButton.dataset.shareTitle ||

                    document.title;

                const shareUrl =

                    shareButton.dataset.shareUrl ||

                    window.location.href;


                if (
                    typeof navigator.share === 'function'
                ) {

                    try {

                        await navigator.share({

                            title: title,

                            text:

                                `Check out ${title} ` +
                                `on ClothOnRent.`,

                            url: shareUrl

                        });

                        return;

                    } catch (error) {

                        if (error.name === 'AbortError') {

                            return;

                        }

                    }

                }


                const copied = await copyToClipboard(

                    shareUrl

                );


                if (copied) {

                    showToast(

                        'Product link copied successfully!',

                        'success'

                    );

                } else {

                    window.prompt(

                        'Copy this product link:',

                        shareUrl

                    );

                }

            }
        );

    }


    /* ======================================================
       14. BOOTSTRAP TOOLTIPS
    ====================================================== */

    function initializeTooltips() {

        if (

            typeof window.bootstrap === 'undefined' ||

            !window.bootstrap.Tooltip

        ) {

            return;

        }

        getElements(

            '[data-bs-toggle="tooltip"]'

        ).forEach(function (element) {

            window.bootstrap.Tooltip.getOrCreateInstance(

                element

            );

        });

    }


    /* ======================================================
       15. DUPLICATE FORM SUBMISSION PREVENTION
    ====================================================== */

    function initializeFormProtection() {

        const forms = new Set([

            getFilterForm(),

            getElement('#productRentalForm')

        ].filter(Boolean));


        forms.forEach(function (form) {

            form.addEventListener(
                'submit',
                function (event) {

                    if (event.defaultPrevented) {

                        return;

                    }

                    if (
                        form.dataset.submitting === 'true'
                    ) {

                        event.preventDefault();

                        return;

                    }

                    form.dataset.submitting = 'true';

                    const submitButton =

                        event.submitter ||

                        getElement(

                            'button[type="submit"], ' +
                            'input[type="submit"]',

                            form

                        );


                    /*
                     * Delay disabling the button
                     * until the browser collects
                     * the submitted form values.
                     */

                    setTimeout(function () {

                        if (event.defaultPrevented) {

                            delete form.dataset.submitting;

                            return;

                        }

                        if (
                            submitButton instanceof HTMLElement
                        ) {

                            submitButton.dataset.productDisabled =
                                'true';

                            submitButton.disabled = true;

                            submitButton.classList.add(

                                'product-button-loading'

                            );

                            submitButton.setAttribute(

                                'aria-busy',

                                'true'

                            );

                        }

                    }, 0);

                }
            );

        });


        /*
         * Restore forms when navigating back
         * using browser history.
         */

        window.addEventListener(
            'pageshow',
            function () {

                forms.forEach(function (form) {

                    delete form.dataset.submitting;

                    getElements(

                        '[data-product-disabled="true"]',

                        form

                    ).forEach(function (button) {

                        button.disabled = false;

                        button.classList.remove(

                            'product-button-loading'

                        );

                        button.removeAttribute(

                            'aria-busy'

                        );

                        delete button.dataset.productDisabled;

                    });

                });

            }
        );

    }


    /* ======================================================
       16. INITIALIZE PRODUCT MODULE
    ====================================================== */

    function initializeProducts() {

        initializeMobileFilters();

        initializeCategoryDropdowns();

        initializeProductFilters();

        initializeProductSorting();

        initializeImageFallback();

        initializeProductGallery();

        initializeOrderModes();

        initializeRentalCalculator();

        initializeProductSharing();

        initializeTooltips();

        initializeFormProtection();

    }


    /* ======================================================
       17. DOM READY
    ====================================================== */

    if (document.readyState === 'loading') {

        document.addEventListener(

            'DOMContentLoaded',

            initializeProducts,

            { once: true }

        );

    } else {

        initializeProducts();

    }

})();
