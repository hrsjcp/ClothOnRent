
/* ==========================================================
   CLOTHONRENT - WISHLIST JAVASCRIPT
========================================================== */

(function () {

    'use strict';


    /* ======================================================
       PREVENT DUPLICATE INITIALIZATION
    ====================================================== */

    if (window.ClothOnRentWishlist) {
        return;
    }


    /* ======================================================
       CONFIGURATION
    ====================================================== */

    const CONFIG = {

        formSelector: '.wishlist-action-form',

        countSelector: '[data-wishlist-count]',

        toastDuration: 4000,

        toastAnimationDuration: 250,

        requestTimeout: 15000,

        refreshDelay: 700,

        allowedActions: [
            'add',
            'remove',
            'clear',
            'remove_unavailable',
            'count'
        ]
    };


    /* ======================================================
       APPLICATION STATE
    ====================================================== */

    const STATE = {

        initialized: false,

        toastTimer: null,

        toastHideTimer: null,

        pendingConfirmationForm: null,

        confirmationModal: null,

        activeForms: new WeakSet(),

        activeProducts: new Set(),

        loadingForms: new Map(),

        activeRequests: 0,

        bulkRequestActive: false,

        refreshScheduled: false,

        toastVersion: 0
    };


    /* ======================================================
       DOM HELPERS
    ====================================================== */

    function getElement(selector, parent = document) {

        return parent.querySelector(selector);
    }


    function getElements(selector, parent = document) {

        return Array.from(
            parent.querySelectorAll(selector)
        );
    }


    /* ======================================================
       GET FORM FIELD
    ====================================================== */

    function getFormField(form, name) {

        const field = form.elements.namedItem(name);

        return field instanceof HTMLInputElement
            ? field
            : null;
    }


    /* ======================================================
       GET FORM ACTION
    ====================================================== */

    function getFormAction(form) {

        const field = getFormField(form, 'action');

        return field
            ? field.value.trim().toLowerCase()
            : '';
    }


    /* ======================================================
       GET FORM PRODUCT ID
    ====================================================== */

    function getFormProductId(form) {

        const field = getFormField(
            form,
            'product_id'
        );

        if (!field) {
            return '';
        }

        const productId = field.value.trim();

        return /^[1-9]\d*$/.test(productId)
            ? productId
            : '';
    }


    /* ======================================================
       CHECK SAME ORIGIN URL
    ====================================================== */

    function getSafeUrl(value) {

        if (typeof value !== 'string' || !value) {
            return null;
        }

        try {

            const url = new URL(
                value,
                window.location.href
            );

            if (
                url.origin !== window.location.origin ||
                url.username ||
                url.password ||
                !['http:', 'https:'].includes(url.protocol)
            ) {
                return null;
            }

            return url.href;

        } catch (error) {

            return null;
        }
    }


    /* ======================================================
       CREATE TOAST ELEMENT

       Wishlist page already contains the toast markup.
       Other pages will create it dynamically.
    ====================================================== */

    function ensureToast() {

        let toast = getElement('#wishlistToast');

        if (toast) {
            return toast;
        }

        toast = document.createElement('div');

        toast.id = 'wishlistToast';

        toast.className = 'wishlist-toast';

        toast.setAttribute('role', 'status');

        toast.setAttribute('aria-live', 'polite');

        toast.setAttribute('aria-atomic', 'true');

        toast.hidden = true;

        /*
         * Static trusted markup only.
         * Server messages are inserted using textContent.
         */

        toast.innerHTML = `
            <div class="wishlist-toast-icon">
                <i
                    class="bi bi-check-circle-fill"
                    id="wishlistToastIcon"
                    aria-hidden="true"
                ></i>
            </div>

            <div class="wishlist-toast-content">
                <strong id="wishlistToastTitle">
                    Wishlist Updated
                </strong>

                <span id="wishlistToastMessage"></span>
            </div>

            <button
                type="button"
                class="wishlist-toast-close"
                id="wishlistToastClose"
                aria-label="Close notification"
            >
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
        `;

        document.body.appendChild(toast);

        return toast;
    }


    /* ======================================================
       INITIALIZE TOAST
    ====================================================== */

    function initializeToast() {

        const toast = ensureToast();

        const closeButton = getElement(
            '#wishlistToastClose',
            toast
        );

        if (closeButton) {

            closeButton.addEventListener(
                'click',
                hideToast
            );
        }
    }


    /* ======================================================
       SHOW TOAST NOTIFICATION
    ====================================================== */

    function showToast(
        message,
        type = 'success',
        title = ''
    ) {

        const toast = ensureToast();

        const toastTitle = getElement(
            '#wishlistToastTitle',
            toast
        );

        const toastMessage = getElement(
            '#wishlistToastMessage',
            toast
        );

        const toastIcon = getElement(
            '#wishlistToastIcon',
            toast
        );

        const version = ++STATE.toastVersion;

        clearTimeout(STATE.toastTimer);

        clearTimeout(STATE.toastHideTimer);

        const toastTypes = {

            success: {
                title: 'Wishlist Updated',
                icon: 'bi-check-circle-fill'
            },

            error: {
                title: 'Something Went Wrong',
                icon: 'bi-exclamation-circle-fill'
            },

            warning: {
                title: 'Attention Required',
                icon: 'bi-exclamation-triangle-fill'
            },

            info: {
                title: 'Information',
                icon: 'bi-info-circle-fill'
            }
        };

        if (!Object.prototype.hasOwnProperty.call(
            toastTypes,
            type
        )) {
            type = 'info';
        }

        const settings = toastTypes[type];

        toast.classList.remove(
            'toast-error',
            'toast-warning',
            'toast-info'
        );

        if (type !== 'success') {

            toast.classList.add(
                'toast-' + type
            );
        }

        if (toastTitle) {

            toastTitle.textContent =
                title || settings.title;
        }

        if (toastMessage) {

            toastMessage.textContent =
                String(message || '');
        }

        if (toastIcon) {

            toastIcon.className =
                'bi ' + settings.icon;
        }

        toast.hidden = false;

        requestAnimationFrame(function () {

            if (version === STATE.toastVersion) {
                toast.classList.add('show');
            }
        });

        STATE.toastTimer = setTimeout(

            hideToast,

            CONFIG.toastDuration
        );
    }


    /* ======================================================
       HIDE TOAST
    ====================================================== */

    function hideToast() {

        const toast = getElement('#wishlistToast');

        if (!toast) {
            return;
        }

        const version = ++STATE.toastVersion;

        clearTimeout(STATE.toastTimer);

        clearTimeout(STATE.toastHideTimer);

        toast.classList.remove('show');

        STATE.toastHideTimer = setTimeout(function () {

            if (version === STATE.toastVersion) {
                toast.hidden = true;
            }

        }, CONFIG.toastAnimationDuration);
    }


    /* ======================================================
       UPDATE WISHLIST COUNT

       All elements with data-wishlist-count will be
       updated together.
    ====================================================== */

    function updateWishlistCount(count) {

        if (
            count === null ||
            count === undefined ||
            count === ''
        ) {
            return;
        }

        const wishlistCount = Number(count);

        if (
            !Number.isSafeInteger(wishlistCount) ||
            wishlistCount < 0
        ) {
            return;
        }

        getElements(CONFIG.countSelector)
            .forEach(function (element) {

                element.textContent =
                    String(wishlistCount);

                /*
                 * Optional navbar behavior.
                 */

                if (
                    element.dataset.hideWhenZero === 'true'
                ) {

                    element.hidden =
                        wishlistCount === 0;
                }
            });

        /*
         * Other components can listen to this event.
         */

        document.dispatchEvent(

            new CustomEvent('wishlist:count-updated', {

                detail: {
                    count: wishlistCount
                }
            })
        );
    }


    /* ======================================================
       FIND WISHLIST TOGGLE BUTTON
    ====================================================== */

    function getWishlistToggleButton(form) {

        return getElement(

            '.product-wishlist-btn, ' +
            '.product-details-wishlist-btn, ' +
            '[data-wishlist-toggle]',

            form
        );
    }


    /* ======================================================
       UPDATE SINGLE HEART BUTTON
    ====================================================== */

    function updateWishlistButton(
        form,
        isSaved
    ) {

        const button = getWishlistToggleButton(form);

        if (!button) {
            return;
        }

        const actionField = getFormField(
            form,
            'action'
        );

        const icon = getElement(
            'i.bi-heart, i.bi-heart-fill',
            button
        );

        const label = getElement(
            '[data-wishlist-label]',
            button
        );

        const actionLabel = isSaved
            ? 'Remove from wishlist'
            : 'Add to wishlist';

        if (actionField) {

            actionField.value = isSaved
                ? 'remove'
                : 'add';
        }

        button.classList.toggle(
            'is-saved',
            isSaved
        );

        button.classList.toggle(
            'active',
            isSaved
        );

        button.setAttribute(
            'aria-pressed',
            String(isSaved)
        );

        button.setAttribute(
            'aria-label',
            actionLabel
        );

        button.setAttribute(
            'title',
            actionLabel
        );

        button.dataset.wishlistSaved =
            isSaved ? 'true' : 'false';

        if (icon) {

            icon.classList.toggle(
                'bi-heart',
                !isSaved
            );

            icon.classList.toggle(
                'bi-heart-fill',
                isSaved
            );
        }

        if (label) {

            label.textContent = isSaved
                ? 'Remove from Wishlist'
                : 'Add to Wishlist';
        }

        button.classList.remove(
            'wishlist-heart-animate'
        );

        /*
         * Restart the heart animation.
         */

        void button.offsetWidth;

        button.classList.add(
            'wishlist-heart-animate'
        );

        setTimeout(function () {

            button.classList.remove(
                'wishlist-heart-animate'
            );

        }, 400);
    }


    /* ======================================================
       SYNCHRONIZE SAME PRODUCT ON MULTIPLE CARDS

       Example:
       Same product may appear under New Arrivals
       and Rent Clothes on the homepage.
    ====================================================== */

    function updateProductWishlistState(
        productId,
        isSaved
    ) {

        const targetProductId = String(productId);

        getElements(CONFIG.formSelector)
            .forEach(function (form) {

                if (
                    getFormProductId(form) !== targetProductId
                ) {
                    return;
                }

                updateWishlistButton(
                    form,
                    isSaved
                );
            });

        document.dispatchEvent(

            new CustomEvent('wishlist:product-updated', {

                detail: {

                    productId: targetProductId,

                    saved: isSaved
                }
            })
        );
    }


    /* ======================================================
       RESET ALL VISIBLE HEART BUTTONS
    ====================================================== */

    function resetAllWishlistButtons() {

        getElements(CONFIG.formSelector)
            .forEach(function (form) {

                updateWishlistButton(
                    form,
                    false
                );
            });
    }


    /* ======================================================
       SET FORM LOADING STATE
    ====================================================== */

    function setFormLoading(form, loading) {

        if (loading) {

            if (STATE.loadingForms.has(form)) {
                return;
            }

            const buttons = getElements(

                'button[type="submit"], ' +
                'input[type="submit"]',

                form
            );

            const originalStates = buttons.map(
                function (button) {

                    return {

                        button: button,

                        disabled: button.disabled
                    };
                }
            );

            const firstButton = buttons[0] || null;

            const spinner = document.createElement('span');

            spinner.className = 'wishlist-spinner';

            spinner.setAttribute(
                'aria-hidden',
                'true'
            );

            /*
             * Keep the original button content intact.
             */

            if (
                firstButton instanceof HTMLButtonElement
            ) {

                firstButton.appendChild(spinner);
            }

            STATE.loadingForms.set(form, {

                buttons: originalStates,

                spinner: spinner
            });

            buttons.forEach(function (button) {

                button.disabled = true;
            });

            form.classList.add('is-loading');

            form.setAttribute(
                'aria-busy',
                'true'
            );

            return;
        }

        const originalState =
            STATE.loadingForms.get(form);

        if (originalState) {

            originalState.buttons.forEach(
                function (item) {

                    item.button.disabled =
                        item.disabled;
                }
            );

            originalState.spinner.remove();

            STATE.loadingForms.delete(form);
        }

        form.classList.remove('is-loading');

        form.removeAttribute('aria-busy');
    }


    /* ======================================================
       CHECK IF FORM REQUIRES PAGE REFRESH
    ====================================================== */

    function shouldRefreshPage(form, action) {

        if (
            form.dataset.wishlistRefresh === 'true'
        ) {
            return true;
        }

        const wishlistMain = getElement(
            '#wishlistMain'
        );

        if (!wishlistMain) {
            return false;
        }

        return [

            'add',

            'remove',

            'clear',

            'remove_unavailable'

        ].includes(action);
    }


    /* ======================================================
       SCHEDULE PAGE REFRESH

       Dedicated wishlist page is refreshed to keep
       statistics and pagination consistent.
    ====================================================== */

    function schedulePageRefresh() {

        if (STATE.refreshScheduled) {
            return;
        }

        STATE.refreshScheduled = true;

        setTimeout(function () {

            window.location.reload();

        }, CONFIG.refreshDelay);
    }


    /* ======================================================
       CREATE CONFIRMATION MODAL IF REQUIRED
    ====================================================== */

    function ensureConfirmationModal() {

        let modal = getElement(
            '#wishlistConfirmModal'
        );

        if (modal) {
            return modal;
        }

        modal = document.createElement('div');

        modal.id = 'wishlistConfirmModal';

        modal.className =
            'modal fade wishlist-confirm-modal';

        modal.tabIndex = -1;

        modal.setAttribute(
            'aria-labelledby',
            'wishlistConfirmTitle'
        );

        modal.setAttribute(
            'aria-hidden',
            'true'
        );

        modal.innerHTML = `
            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-header">

                        <h2
                            class="modal-title"
                            id="wishlistConfirmTitle"
                        >
                            Confirm Action
                        </h2>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>

                    </div>

                    <div class="modal-body">

                        <div class="wishlist-confirm-icon">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>

                        <p id="wishlistConfirmMessage">
                            Are you sure you want to continue?
                        </p>

                    </div>

                    <div class="modal-footer">

                        <button
                            type="button"
                            class="wishlist-outline-btn"
                            data-bs-dismiss="modal"
                        >
                            Cancel
                        </button>

                        <button
                            type="button"
                            class="wishlist-danger-btn"
                            id="wishlistConfirmButton"
                        >
                            <i class="bi bi-trash3"></i>
                            Confirm
                        </button>

                    </div>

                </div>

            </div>
        `;

        document.body.appendChild(modal);

        return modal;
    }


    /* ======================================================
       INITIALIZE CONFIRMATION MODAL
    ====================================================== */

    function initializeConfirmationModal() {

        if (STATE.confirmationModal) {
            return true;
        }

        if (
            !window.bootstrap ||
            !window.bootstrap.Modal
        ) {
            return false;
        }

        const modalElement =
            ensureConfirmationModal();

        const confirmButton = getElement(
            '#wishlistConfirmButton',
            modalElement
        );

        if (!confirmButton) {
            return false;
        }

        STATE.confirmationModal =
            window.bootstrap.Modal.getOrCreateInstance(

                modalElement,

                {
                    backdrop: true,
                    keyboard: true,
                    focus: true
                }
            );

        confirmButton.addEventListener(

            'click',

            function () {

                const form =
                    STATE.pendingConfirmationForm;

                STATE.pendingConfirmationForm = null;

                STATE.confirmationModal.hide();

                if (form && form.isConnected) {

                    submitWishlistForm(form);
                }
            }
        );

        modalElement.addEventListener(

            'hidden.bs.modal',

            function () {

                STATE.pendingConfirmationForm = null;
            }
        );

        return true;
    }


    /* ======================================================
       SHOW CONFIRMATION DIALOG
    ====================================================== */

    function showConfirmation(form, message) {

        /*
         * Native confirmation fallback when Bootstrap
         * is not available.
         */

        if (!initializeConfirmationModal()) {

            if (window.confirm(message)) {

                submitWishlistForm(form);
            }

            return;
        }

        const messageElement = getElement(
            '#wishlistConfirmMessage'
        );

        const titleElement = getElement(
            '#wishlistConfirmTitle'
        );

        const confirmButton = getElement(
            '#wishlistConfirmButton'
        );

        const action = getFormAction(form);

        if (titleElement) {

            titleElement.textContent =
                action === 'clear'

                    ? 'Clear Wishlist'

                    : action === 'remove_unavailable'

                        ? 'Remove Unavailable Products'

                        : 'Confirm Action';
        }

        if (messageElement) {

            messageElement.textContent = message;
        }

        if (confirmButton) {

            confirmButton.disabled = false;
        }

        STATE.pendingConfirmationForm = form;

        STATE.confirmationModal.show();
    }


    /* ======================================================
       HANDLE LOGIN REQUIRED RESPONSE
    ====================================================== */

    function handleLoginRequired(result) {

        const loginUrl = getSafeUrl(
            result.login_url
        );

        if (!loginUrl) {

            showToast(

                'Please log in to manage your wishlist.',

                'warning',

                'Login Required'
            );

            return;
        }

        window.location.assign(loginUrl);
    }


    /* ======================================================
       HANDLE SUCCESSFUL WISHLIST RESPONSE
    ====================================================== */

    function handleSuccessResponse(
        form,
        action,
        productId,
        result
    ) {

        if (
            result.wishlist_count !== undefined
        ) {

            updateWishlistCount(
                result.wishlist_count
            );
        }

        if (
            action === 'add' ||
            action === 'remove'
        ) {

            const isSaved = typeof result.saved === 'boolean'

                ? result.saved

                : action === 'add';

            updateProductWishlistState(

                productId,

                isSaved
            );
        }

        if (action === 'clear') {

            resetAllWishlistButtons();
        }

        if (action !== 'count') {

            showToast(

                result.message ||
                'Your wishlist has been updated.',

                'success'
            );
        }

        document.dispatchEvent(

            new CustomEvent('wishlist:updated', {

                detail: {

                    action: action,

                    productId: productId,

                    result: result
                }
            })
        );

        if (shouldRefreshPage(form, action)) {

            schedulePageRefresh();
        }
    }


    /* ======================================================
       SUBMIT WISHLIST FORM USING FETCH
    ====================================================== */

    async function submitWishlistForm(form) {

        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        if (
            STATE.activeForms.has(form) ||
            STATE.refreshScheduled
        ) {
            return;
        }

        const action = getFormAction(form);

        if (!CONFIG.allowedActions.includes(action)) {

            showToast(

                'Invalid wishlist action.',

                'error'
            );

            return;
        }

        const productId = getFormProductId(form);

        const requiresProduct = [

            'add',

            'remove'

        ].includes(action);

        const isBulkAction = [

            'clear',

            'remove_unavailable'

        ].includes(action);

        if (requiresProduct && !productId) {

            showToast(

                'Invalid product selected.',

                'error'
            );

            return;
        }


        /* --------------------------------------------------
           PREVENT CONCURRENT WISHLIST OPERATIONS

           Keeps navbar counts consistent and prevents
           duplicate clicks across different product cards.
        -------------------------------------------------- */

        if (
            STATE.activeRequests > 0 ||
            STATE.bulkRequestActive ||
            (
                requiresProduct &&
                STATE.activeProducts.has(productId)
            )
        ) {

            showToast(

                'Please wait for the current wishlist request.',

                'info'
            );

            return;
        }


        /* --------------------------------------------------
           VALIDATE REQUEST URL
        -------------------------------------------------- */

        const actionUrl = getSafeUrl(

            form.getAttribute('action')
        );

        if (!actionUrl) {

            showToast(

                'Invalid wishlist request URL.',

                'error'
            );

            return;
        }


        /* --------------------------------------------------
           PREPARE FORM DATA BEFORE DISABLING BUTTONS
        -------------------------------------------------- */

        const formData = new FormData(form);

        formData.set(
            'action',
            action
        );

        if (requiresProduct) {

            formData.set(
                'product_id',
                productId
            );
        }

        STATE.activeForms.add(form);

        STATE.activeRequests++;

        if (requiresProduct) {

            STATE.activeProducts.add(
                productId
            );
        }

        if (isBulkAction) {

            STATE.bulkRequestActive = true;
        }

        setFormLoading(form, true);


        /* --------------------------------------------------
           REQUEST TIMEOUT
        -------------------------------------------------- */

        const controller = new AbortController();

        const timeoutId = setTimeout(function () {

            controller.abort();

        }, CONFIG.requestTimeout);


        try {

            /* ----------------------------------------------
               SEND AJAX REQUEST
            ---------------------------------------------- */

            const response = await fetch(actionUrl, {

                method: 'POST',

                body: formData,

                credentials: 'same-origin',

                cache: 'no-store',

                redirect: 'error',

                signal: controller.signal,

                headers: {

                    'X-Requested-With':
                        'XMLHttpRequest',

                    'Accept':
                        'application/json'
                }
            });


            /* ----------------------------------------------
               VALIDATE RESPONSE FORMAT
            ---------------------------------------------- */

            const contentType =
                response.headers.get('content-type') || '';

            if (
                !contentType.toLowerCase()
                    .includes('application/json')
            ) {

                throw new Error(

                    'The server returned an unexpected response. Please refresh the page.'
                );
            }

            const result = await response.json();

            if (
                !result ||
                typeof result !== 'object' ||
                Array.isArray(result)
            ) {

                throw new Error(
                    'Invalid server response.'
                );
            }


            /* ----------------------------------------------
               CUSTOMER LOGIN REQUIRED
            ---------------------------------------------- */

            if (
                response.status === 401 ||
                result.login_required === true
            ) {

                handleLoginRequired(result);

                return;
            }


            /* ----------------------------------------------
               INVALID CSRF TOKEN
            ---------------------------------------------- */

            if (
                response.status === 403 &&
                result.code === 'INVALID_CSRF_TOKEN'
            ) {

                showToast(

                    result.message ||
                    'Your session has expired. Please refresh the page.',

                    'warning',

                    'Session Expired'
                );

                return;
            }


            /* ----------------------------------------------
               HANDLE FAILED REQUEST
            ---------------------------------------------- */

            if (
                !response.ok ||
                result.success !== true
            ) {

                if (
                    result.wishlist_count !== undefined
                ) {

                    updateWishlistCount(
                        result.wishlist_count
                    );
                }

                throw new Error(

                    result.message ||
                    'Unable to update your wishlist.'
                );
            }


            /* ----------------------------------------------
               HANDLE SUCCESS
            ---------------------------------------------- */

            handleSuccessResponse(

                form,

                action,

                productId,

                result
            );

        } catch (error) {

            /* ----------------------------------------------
               NETWORK / TIMEOUT / SERVER ERROR
            ---------------------------------------------- */

            if (error.name === 'AbortError') {

                showToast(

                    'The request timed out. Refresh the page to check your wishlist before trying again.',

                    'warning',

                    'Request Timeout'
                );

            } else if (error instanceof TypeError) {

                showToast(

                    'Unable to confirm the wishlist update. Check your connection and refresh the page.',

                    'error',

                    'Connection Error'
                );

            } else {

                showToast(

                    error.message ||
                    'Something went wrong. Please try again.',

                    'error'
                );
            }

            console.error(
                '[ClothOnRent Wishlist]',
                error
            );

        } finally {

            /* ----------------------------------------------
               RESTORE FORM STATE
            ---------------------------------------------- */

            clearTimeout(timeoutId);

            STATE.activeForms.delete(form);

            STATE.activeRequests = Math.max(

                0,

                STATE.activeRequests - 1
            );

            if (requiresProduct) {

                STATE.activeProducts.delete(
                    productId
                );
            }

            if (isBulkAction) {

                STATE.bulkRequestActive = false;
            }

            setFormLoading(
                form,
                false
            );
        }
    }


    /* ======================================================
       GET CONFIRMATION MESSAGE
    ====================================================== */

    function getConfirmationMessage(form) {

        const customMessage =
            form.dataset.confirm;

        if (customMessage) {
            return customMessage;
        }

        const action = getFormAction(form);

        if (action === 'clear') {

            return 'Are you sure you want to remove all products from your wishlist?';
        }

        if (action === 'remove_unavailable') {

            return 'Remove all unavailable products from your wishlist?';
        }

        return '';
    }


    /* ======================================================
       HANDLE FORM SUBMISSION

       Event delegation also supports dynamically
       generated product cards.
    ====================================================== */

    function handleWishlistSubmit(event) {

        const form = event.target;

        if (
            !(form instanceof HTMLFormElement) ||
            !form.matches(CONFIG.formSelector)
        ) {
            return;
        }

        if (event.defaultPrevented) {
            return;
        }

        event.preventDefault();

        if (
            STATE.activeForms.has(form) ||
            STATE.refreshScheduled
        ) {
            return;
        }

        if (
            STATE.activeRequests > 0 ||
            STATE.bulkRequestActive
        ) {

            showToast(

                'Please wait for the current wishlist request.',

                'info'
            );

            return;
        }

        const confirmationMessage =
            getConfirmationMessage(form);

        if (confirmationMessage) {

            showConfirmation(

                form,

                confirmationMessage
            );

            return;
        }

        submitWishlistForm(form);
    }


    /* ======================================================
       INITIALIZE WISHLIST FORMS
    ====================================================== */

    function initializeWishlistForms() {

        document.addEventListener(

            'submit',

            handleWishlistSubmit
        );
    }


    /* ======================================================
       INITIALIZE AUTOMATIC SORTING
    ====================================================== */

    function initializeWishlistSorting() {

        const sortForm = getElement(
            '#wishlistSortForm'
        );

        const sortSelect = getElement(
            '#wishlistSort'
        );

        if (!sortForm || !sortSelect) {
            return;
        }

        sortForm.classList.add(
            'wishlist-auto-sort'
        );

        sortSelect.addEventListener(

            'change',

            function () {

                if (
                    STATE.activeRequests > 0 ||
                    STATE.refreshScheduled
                ) {

                    showToast(

                        'Please wait for the current wishlist request.',

                        'info'
                    );

                    return;
                }

                /*
                 * GET form only contains sort parameter.
                 * Pagination automatically resets to page 1.
                 */

                if (
                    typeof sortForm.requestSubmit === 'function'
                ) {

                    sortForm.requestSubmit();

                } else {

                    HTMLFormElement.prototype.submit.call(
                        sortForm
                    );
                }
            }
        );
    }


    /* ======================================================
       HANDLE GUEST WISHLIST BUTTONS

       Future product card integration can use:

       data-wishlist-login="CUSTOMER_LOGIN_URL"
    ====================================================== */

    function initializeGuestWishlistButtons() {

        document.addEventListener(

            'click',

            function (event) {

                if (!(event.target instanceof Element)) {
                    return;
                }

                const button = event.target.closest(
                    '[data-wishlist-login]'
                );

                if (!button) {
                    return;
                }

                event.preventDefault();

                const loginUrl = getSafeUrl(
                    button.dataset.wishlistLogin
                );

                if (!loginUrl) {

                    showToast(

                        'Please log in to save your favourite products.',

                        'warning',

                        'Login Required'
                    );

                    return;
                }

                window.location.assign(loginUrl);
            }
        );
    }


    /* ======================================================
       RESTORE PAGE AFTER BACK/FORWARD NAVIGATION

       Reload cached pages to prevent stale wishlist
       counts and saved product states.
    ====================================================== */

    function initializePageRestore() {

        window.addEventListener(

            'pageshow',

            function (event) {

                if (event.persisted) {

                    window.location.reload();
                }
            }
        );
    }


    /* ======================================================
       INITIALIZE COMPLETE WISHLIST MODULE
    ====================================================== */

    function initializeWishlist() {

        if (STATE.initialized) {
            return;
        }

        STATE.initialized = true;

        initializeToast();

        initializeWishlistForms();

        initializeWishlistSorting();

        initializeGuestWishlistButtons();

        initializePageRestore();

        if (
            getElement('#wishlistConfirmModal')
        ) {

            initializeConfirmationModal();
        }
    }


    /* ======================================================
       PUBLIC WISHLIST METHODS

       Can be reused by other website JavaScript files.
    ====================================================== */

    window.ClothOnRentWishlist = {

        initialize: initializeWishlist,

        showToast: showToast,

        hideToast: hideToast,

        updateCount: updateWishlistCount,

        updateProductState: updateProductWishlistState,

        submitForm: submitWishlistForm
    };


    /* ======================================================
       DOCUMENT READY
    ====================================================== */

    if (document.readyState === 'loading') {

        document.addEventListener(

            'DOMContentLoaded',

            initializeWishlist,

            {
                once: true
            }
        );

    } else {

        initializeWishlist();
    }

})();
