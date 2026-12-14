/* ==========================================================
   CLOTHONRENT - CUSTOMER PORTAL
   File: assets/js/customer.js
========================================================== */

(function () {

    'use strict';


    /* ======================================================
       INITIALIZE CUSTOMER PORTAL
    ====================================================== */

    function initializeCustomerPortal() {

        initializeSidebar();

        initializePasswordToggle();

        initializePasswordStrength();

        initializePasswordConfirmation();

        initializeMobileInputs();

        initializePinCodeInputs();

        initializeEmailInputs();

        initializeEditProfileForm();

        initializeFormValidation();

        initializeFormSubmission();

        initializeFlashMessages();

        initializeConfirmationActions();

        initializeBootstrapComponents();

        initializeBrowserNavigation();

    }


    /* ======================================================
       1. MOBILE SIDEBAR
    ====================================================== */

    function initializeSidebar() {

        const sidebar = document.getElementById(
            'customerSidebar'
        );

        const sidebarToggle = document.getElementById(
            'customerSidebarToggle'
        );

        const sidebarClose = document.getElementById(
            'customerSidebarClose'
        );

        const sidebarOverlay = document.getElementById(
            'customerSidebarOverlay'
        );

        if (!sidebar) {
            return;
        }

        let previousOverflow = '';


        /* Open Sidebar */

        function openSidebar() {

            if (window.innerWidth >= 992) {
                return;
            }

            if (sidebar.classList.contains('show')) {
                return;
            }

            previousOverflow = document.body.style.overflow;

            sidebar.classList.add('show');

            sidebar.classList.add('active');

            document.body.classList.add(
                'customer-sidebar-open'
            );

            document.body.style.overflow = 'hidden';

            if (sidebarOverlay) {

                sidebarOverlay.hidden = false;

                sidebarOverlay.classList.add('show');

                sidebarOverlay.classList.add('active');

                sidebarOverlay.setAttribute(
                    'aria-hidden',
                    'false'
                );
            }

            if (sidebarToggle) {

                sidebarToggle.setAttribute(
                    'aria-expanded',
                    'true'
                );
            }

            if (sidebarClose) {
                sidebarClose.focus();
            }
        }


        /* Close Sidebar */

        function closeSidebar(restoreFocus = false) {

            const wasOpen =
                sidebar.classList.contains('show');

            sidebar.classList.remove('show');

            sidebar.classList.remove('active');

            document.body.classList.remove(
                'customer-sidebar-open'
            );

            if (wasOpen) {
                document.body.style.overflow =
                    previousOverflow;
            }

            if (sidebarOverlay) {

                sidebarOverlay.classList.remove('show');

                sidebarOverlay.classList.remove('active');

                sidebarOverlay.hidden = true;

                sidebarOverlay.setAttribute(
                    'aria-hidden',
                    'true'
                );
            }

            if (sidebarToggle) {

                sidebarToggle.setAttribute(
                    'aria-expanded',
                    'false'
                );

                if (restoreFocus && wasOpen) {
                    sidebarToggle.focus();
                }
            }
        }


        /* Toggle Button */

        if (sidebarToggle) {

            sidebarToggle.addEventListener(
                'click',
                function () {

                    if (sidebar.classList.contains('show')) {

                        closeSidebar(true);

                    } else {

                        openSidebar();
                    }
                }
            );
        }


        /* Close Button */

        if (sidebarClose) {

            sidebarClose.addEventListener(
                'click',
                function () {

                    closeSidebar(true);
                }
            );
        }


        /* Overlay Click */

        if (sidebarOverlay) {

            sidebarOverlay.addEventListener(
                'click',
                function () {

                    closeSidebar(true);
                }
            );
        }


        /* Escape Key */

        document.addEventListener(
            'keydown',
            function (event) {

                if (
                    event.key === 'Escape' &&
                    sidebar.classList.contains('show')
                ) {

                    closeSidebar(true);
                }
            }
        );


        /* Close Sidebar When Navigation Link Is Clicked */

        sidebar.querySelectorAll('a[href]').forEach(
            function (link) {

                link.addEventListener(
                    'click',
                    function () {

                        if (window.innerWidth < 992) {

                            closeSidebar();
                        }
                    }
                );
            }
        );


        /* Desktop Resize */

        window.addEventListener(
            'resize',
            function () {

                if (window.innerWidth >= 992) {

                    closeSidebar();
                }
            }
        );

    }


    /* ======================================================
       2. SHOW / HIDE PASSWORD
    ====================================================== */

    function initializePasswordToggle() {

        const toggleButtons = document.querySelectorAll(
            '.customer-password-toggle, [data-password-toggle]'
        );

        toggleButtons.forEach(function (button) {

            button.addEventListener(
                'click',
                function () {

                    const targetId =
                        button.getAttribute('data-target') ||
                        button.getAttribute('data-password-toggle');

                    let passwordInput = null;

                    if (targetId) {

                        passwordInput =
                            document.getElementById(
                                targetId.replace(/^#/, '')
                            );
                    }

                    if (!passwordInput) {

                        const inputGroup =
                            button.closest('.input-group');

                        if (inputGroup) {

                            passwordInput =
                                inputGroup.querySelector('input');
                        }
                    }

                    if (
                        !passwordInput ||
                        !['password', 'text'].includes(
                            passwordInput.type
                        )
                    ) {
                        return;
                    }

                    const showPassword =
                        passwordInput.type === 'password';

                    passwordInput.type = showPassword
                        ? 'text'
                        : 'password';

                    const icon = button.querySelector('i');

                    if (icon) {

                        icon.classList.remove(
                            'bi-eye',
                            'bi-eye-slash'
                        );

                        icon.classList.add(
                            showPassword
                                ? 'bi-eye-slash'
                                : 'bi-eye'
                        );
                    }

                    button.setAttribute(
                        'aria-label',
                        showPassword
                            ? 'Hide password'
                            : 'Show password'
                    );

                    button.setAttribute(
                        'aria-pressed',
                        String(showPassword)
                    );

                    button.setAttribute(
                        'title',
                        showPassword
                            ? 'Hide password'
                            : 'Show password'
                    );

                }
            );

        });

    }


    /* ======================================================
       3. PASSWORD STRENGTH CALCULATION
    ====================================================== */

    function calculatePasswordStrength(password) {

        let score = 0;

        if (password.length >= 8) {
            score++;
        }

        if (password.length >= 12) {
            score++;
        }

        if (/[a-z]/.test(password)) {
            score++;
        }

        if (/[A-Z]/.test(password)) {
            score++;
        }

        if (/[0-9]/.test(password)) {
            score++;
        }

        if (/[^A-Za-z0-9\s]/.test(password)) {
            score++;
        }


        /* Penalize Simple Repeated Characters */

        if (/^(.)\1+$/.test(password)) {
            score = 0;
        }


        /* Common Password Patterns */

        const commonPatterns = [
            'password',
            '12345678',
            'qwerty',
            'admin123',
            'iloveyou',
            'password123',
            '123456789'
        ];

        if (
            commonPatterns.some(function (pattern) {

                return password.toLowerCase().includes(pattern);

            })
        ) {

            score = Math.min(score, 2);
        }


        /* Minimum Length Requirement */

        if (password.length < 8) {

            return {
                score: score,
                percentage: 20,
                label: 'Too short — minimum 8 characters',
                color: 'bg-danger',
                textColor: 'text-danger'
            };
        }


        /* Weak Password */

        if (score <= 2) {

            return {
                score: score,
                percentage: 25,
                label: 'Weak password',
                color: 'bg-danger',
                textColor: 'text-danger'
            };
        }


        /* Fair Password */

        if (score <= 3) {

            return {
                score: score,
                percentage: 50,
                label: 'Fair password',
                color: 'bg-warning',
                textColor: 'text-warning-emphasis'
            };
        }


        /* Good Password */

        if (score <= 4) {

            return {
                score: score,
                percentage: 75,
                label: 'Good password',
                color: 'bg-info',
                textColor: 'text-info-emphasis'
            };
        }


        /* Strong Password */

        return {
            score: score,
            percentage: 100,
            label: 'Strong password',
            color: 'bg-success',
            textColor: 'text-success'
        };

    }


    /* ======================================================
       4. PASSWORD STRENGTH INDICATOR
    ====================================================== */

    function initializePasswordStrength() {

        const passwordInput =
            document.getElementById('new_password') ||
            document.getElementById('password');

        const strengthContainer =
            document.getElementById(
                'customerPasswordStrength'
            );

        const strengthBar =
            document.getElementById(
                'customerPasswordStrengthBar'
            );

        const strengthText =
            document.getElementById(
                'customerPasswordStrengthText'
            );

        if (
            !passwordInput ||
            !strengthContainer ||
            !strengthBar ||
            !strengthText
        ) {
            return;
        }


        function updatePasswordStrength() {

            const password = passwordInput.value;

            if (password.length === 0) {

                strengthContainer.hidden = true;

                strengthBar.style.width = '0%';

                strengthBar.setAttribute(
                    'aria-valuenow',
                    '0'
                );

                strengthText.textContent = '';

                return;
            }

            strengthContainer.hidden = false;

            const strength =
                calculatePasswordStrength(password);

            strengthBar.classList.remove(
                'bg-danger',
                'bg-warning',
                'bg-info',
                'bg-success'
            );

            strengthText.classList.remove(
                'text-muted',
                'text-danger',
                'text-warning',
                'text-warning-emphasis',
                'text-info',
                'text-info-emphasis',
                'text-success'
            );

            strengthBar.classList.add(
                strength.color
            );

            strengthText.classList.add(
                strength.textColor
            );

            strengthBar.style.width =
                strength.percentage + '%';

            strengthBar.setAttribute(
                'aria-valuenow',
                String(strength.percentage)
            );

            strengthText.textContent =
                strength.label;

        }


        passwordInput.addEventListener(
            'input',
            updatePasswordStrength
        );

        updatePasswordStrength();

    }


    /* ======================================================
       5. PASSWORD CONFIRMATION
    ====================================================== */

    function initializePasswordConfirmation() {

        const forms = document.querySelectorAll('form');

        forms.forEach(function (form) {

            const passwordInput = form.querySelector(
                '[name="new_password"], [name="password"]'
            );

            const confirmPasswordInput = form.querySelector(
                '[name="confirm_password"], ' +
                '[name="confirm_new_password"], ' +
                '[name="password_confirmation"]'
            );

            if (
                !passwordInput ||
                !confirmPasswordInput
            ) {
                return;
            }

            const matchMessage =
                form.querySelector(
                    '#customerPasswordMatchMessage'
                ) ||
                form.querySelector(
                    '[data-password-match-message]'
                );


            function validatePasswordMatch() {

                const password = passwordInput.value;

                const confirmPassword =
                    confirmPasswordInput.value;

                confirmPasswordInput.classList.remove(
                    'is-valid',
                    'is-invalid'
                );

                confirmPasswordInput.setCustomValidity('');

                if (matchMessage) {

                    matchMessage.classList.remove(
                        'text-success',
                        'text-danger',
                        'text-muted'
                    );

                    matchMessage.textContent = '';
                }


                /* Empty Confirmation */

                if (confirmPassword.length === 0) {

                    return false;
                }


                /* Passwords Match */

                if (
                    password !== '' &&
                    password === confirmPassword
                ) {

                    confirmPasswordInput.classList.add(
                        'is-valid'
                    );

                    if (matchMessage) {

                        matchMessage.classList.add(
                            'text-success'
                        );

                        matchMessage.textContent =
                            '✓ Passwords match';
                    }

                    return true;
                }


                /* Passwords Do Not Match */

                confirmPasswordInput.classList.add(
                    'is-invalid'
                );

                confirmPasswordInput.setCustomValidity(
                    'Passwords do not match.'
                );

                if (matchMessage) {

                    matchMessage.classList.add(
                        'text-danger'
                    );

                    matchMessage.textContent =
                        'Passwords do not match.';
                }

                return false;

            }


            passwordInput.addEventListener(
                'input',
                validatePasswordMatch
            );

            confirmPasswordInput.addEventListener(
                'input',
                validatePasswordMatch
            );


            /* Validate Again Before Submission */

            form.addEventListener(
                'submit',
                function (event) {

                    if (!validatePasswordMatch()) {

                        event.preventDefault();

                        confirmPasswordInput.reportValidity();

                        confirmPasswordInput.focus();
                    }
                }
            );

            validatePasswordMatch();

        });

    }


    /* ======================================================
       6. MOBILE NUMBER INPUT
    ====================================================== */

    function initializeMobileInputs() {

        const mobileInputs = document.querySelectorAll(
            'input[name="mobile"], ' +
            'input[name="mobile_number"], ' +
            'input[data-mobile-input]'
        );

        mobileInputs.forEach(function (input) {

            input.setAttribute(
                'inputmode',
                'numeric'
            );

            input.setAttribute(
                'maxlength',
                '10'
            );


            /* Allow Only Digits */

            input.addEventListener(
                'input',
                function () {

                    input.value = input.value
                        .replace(/[^0-9]/g, '')
                        .slice(0, 10);

                    input.setCustomValidity('');

                    input.classList.remove(
                        'is-valid',
                        'is-invalid'
                    );

                    if (input.value.length === 10) {

                        validateMobileInput(input);
                    }
                }
            );


            /* Validate On Blur */

            input.addEventListener(
                'blur',
                function () {

                    validateMobileInput(input);
                }
            );

        });

    }


    function validateMobileInput(input) {

        const mobile = input.value.trim();

        input.classList.remove(
            'is-valid',
            'is-invalid'
        );

        input.setCustomValidity('');

        if (mobile === '') {
            return !input.required;
        }

        const isValid =
            /^[6-9][0-9]{9}$/.test(mobile);

        if (isValid) {

            input.classList.add('is-valid');

        } else {

            input.classList.add('is-invalid');

            input.setCustomValidity(
                'Please enter a valid 10-digit Indian mobile number.'
            );
        }

        return isValid;

    }


    /* ======================================================
       7. PIN CODE INPUT
    ====================================================== */

    function initializePinCodeInputs() {

        const pinCodeInputs = document.querySelectorAll(
            'input[name="pin_code"], ' +
            'input[name="pincode"], ' +
            'input[data-pin-code-input]'
        );

        pinCodeInputs.forEach(function (input) {

            input.setAttribute(
                'inputmode',
                'numeric'
            );

            input.setAttribute(
                'maxlength',
                '6'
            );


            input.addEventListener(
                'input',
                function () {

                    input.value = input.value
                        .replace(/[^0-9]/g, '')
                        .slice(0, 6);

                    input.setCustomValidity('');

                    input.classList.remove(
                        'is-valid',
                        'is-invalid'
                    );

                    if (input.value.length === 6) {

                        validatePinCodeInput(input);
                    }
                }
            );


            input.addEventListener(
                'blur',
                function () {

                    validatePinCodeInput(input);
                }
            );

        });

    }


    function validatePinCodeInput(input) {

        const pinCode = input.value.trim();

        input.classList.remove(
            'is-valid',
            'is-invalid'
        );

        input.setCustomValidity('');

        if (pinCode === '') {
            return !input.required;
        }

        const isValid =
            /^[1-9][0-9]{5}$/.test(pinCode);

        if (isValid) {

            input.classList.add('is-valid');

        } else {

            input.classList.add('is-invalid');

            input.setCustomValidity(
                'Please enter a valid 6-digit PIN code.'
            );
        }

        return isValid;

    }


    /* ======================================================
       8. EMAIL INPUT VALIDATION
    ====================================================== */

    function initializeEmailInputs() {

        const emailInputs = document.querySelectorAll(
            'input[type="email"]'
        );

        emailInputs.forEach(function (input) {

            input.addEventListener(
                'input',
                function () {

                    input.classList.remove(
                        'is-valid',
                        'is-invalid'
                    );

                    input.setCustomValidity('');
                }
            );


            input.addEventListener(
                'blur',
                function () {

                    input.value = input.value
                        .trim()
                        .toLowerCase();

                    input.classList.remove(
                        'is-valid',
                        'is-invalid'
                    );

                    if (input.value === '') {
                        return;
                    }

                    if (input.validity.valid) {

                        input.classList.add('is-valid');

                    } else {

                        input.classList.add('is-invalid');
                    }
                }
            );

        });

    }


    /* ======================================================
       9. EDIT PROFILE SECURITY VALIDATION
    ====================================================== */

    function initializeEditProfileForm() {

        const form = document.getElementById(
            'customerEditProfileForm'
        );

        if (!form) {
            return;
        }

        const emailInput = form.querySelector(
            '[name="email"]'
        );

        const mobileInput = form.querySelector(
            '[name="mobile"]'
        );

        const passwordInput = form.querySelector(
            '[name="current_password"]'
        );

        if (
            !emailInput ||
            !mobileInput ||
            !passwordInput
        ) {
            return;
        }

        const originalEmail =
            emailInput.defaultValue.trim().toLowerCase();

        const originalMobile =
            mobileInput.defaultValue.trim();


        /* Create Security Message */

        const securityMessage =
            document.createElement('div');

        securityMessage.className =
            'alert alert-warning small mt-3 mb-0';

        securityMessage.setAttribute(
            'role',
            'status'
        );

        securityMessage.hidden = true;

        securityMessage.innerHTML =
            '<i class="bi bi-shield-lock me-2"></i>' +
            'Your email address or mobile number has changed. ' +
            'Please enter your current password.';

        const passwordGroup =
            passwordInput.closest('.input-group');

        if (passwordGroup) {

            passwordGroup.insertAdjacentElement(
                'afterend',
                securityMessage
            );

        } else {

            passwordInput.insertAdjacentElement(
                'afterend',
                securityMessage
            );
        }


        /* Check Sensitive Information Changes */

        function checkSensitiveChanges() {

            const emailChanged =
                emailInput.value.trim().toLowerCase() !==
                originalEmail;

            const mobileChanged =
                mobileInput.value.trim() !==
                originalMobile;

            const passwordRequired =
                emailChanged || mobileChanged;

            passwordInput.required =
                passwordRequired;

            securityMessage.hidden =
                !passwordRequired;

            if (!passwordRequired) {

                passwordInput.setCustomValidity('');

                passwordInput.classList.remove(
                    'is-invalid'
                );
            }

            return passwordRequired;

        }


        emailInput.addEventListener(
            'input',
            checkSensitiveChanges
        );

        mobileInput.addEventListener(
            'input',
            checkSensitiveChanges
        );

        passwordInput.addEventListener(
            'input',
            function () {

                passwordInput.setCustomValidity('');

                passwordInput.classList.remove(
                    'is-invalid'
                );
            }
        );


        /* Validate Before Submission */

        form.addEventListener(
            'submit',
            function (event) {

                const passwordRequired =
                    checkSensitiveChanges();

                if (
                    passwordRequired &&
                    passwordInput.value === ''
                ) {

                    event.preventDefault();

                    passwordInput.classList.add(
                        'is-invalid'
                    );

                    passwordInput.setCustomValidity(
                        'Current password is required.'
                    );

                    passwordInput.reportValidity();

                    passwordInput.focus();
                }
            }
        );

        checkSensitiveChanges();

    }


    /* ======================================================
       10. COMMON FORM VALIDATION
    ====================================================== */

    function initializeFormValidation() {

        const forms = document.querySelectorAll(
            'form[method="POST"], form[method="post"]'
        );

        forms.forEach(function (form) {

            form.addEventListener(
                'submit',
                function (event) {

                    if (event.defaultPrevented) {
                        return;
                    }


                    /* Validate Mobile Inputs */

                    const mobileInputs =
                        form.querySelectorAll(
                            'input[name="mobile"], ' +
                            'input[name="mobile_number"]'
                        );

                    mobileInputs.forEach(function (input) {

                        if (!input.disabled) {

                            validateMobileInput(input);
                        }
                    });


                    /* Validate PIN Code Inputs */

                    const pinCodeInputs =
                        form.querySelectorAll(
                            'input[name="pin_code"], ' +
                            'input[name="pincode"]'
                        );

                    pinCodeInputs.forEach(function (input) {

                        if (!input.disabled) {

                            validatePinCodeInput(input);
                        }
                    });


                    /* Validate New Password Byte Length */

                    const passwordInput =
                        form.querySelector(
                            '[name="new_password"]'
                        ) ||
                        (
                            form.querySelector(
                                '[name="confirm_password"], ' +
                                '[name="password_confirmation"]'
                            )
                                ? form.querySelector(
                                    '[name="password"]'
                                )
                                : null
                        );

                    if (passwordInput) {

                        passwordInput.setCustomValidity('');

                        const password =
                            passwordInput.value;

                        const byteLength =
                            new TextEncoder().encode(
                                password
                            ).length;

                        if (
                            password !== '' &&
                            (
                                Array.from(password).length < 8 ||
                                byteLength > 72 ||
                                password.includes('\0')
                            )
                        ) {

                            passwordInput.setCustomValidity(
                                'Password must contain at least ' +
                                '8 characters and must not ' +
                                'exceed 72 bytes.'
                            );
                        }
                    }


                    /* Validate Current And New Password */

                    const currentPassword =
                        form.querySelector(
                            '[name="current_password"]'
                        );

                    const newPassword =
                        form.querySelector(
                            '[name="new_password"]'
                        );

                    if (
                        currentPassword &&
                        newPassword &&
                        currentPassword.value !== '' &&
                        currentPassword.value ===
                        newPassword.value
                    ) {

                        newPassword.setCustomValidity(
                            'New password must be different ' +
                            'from your current password.'
                        );
                    }


                    /* Final Form Validation */

                    if (!form.checkValidity()) {

                        event.preventDefault();

                        form.classList.add(
                            'was-validated'
                        );

                        form.reportValidity();

                        const invalidField =
                            form.querySelector(':invalid');

                        if (
                            invalidField &&
                            typeof invalidField.focus === 'function'
                        ) {

                            invalidField.focus();
                        }
                    }

                }
            );


            /* Clear Custom Errors When Input Changes */

            form.querySelectorAll(
                'input[name="new_password"], ' +
                'input[name="password"], ' +
                'input[name="current_password"]'
            ).forEach(function (input) {

                input.addEventListener(
                    'input',
                    function () {

                        const newPassword =
                            form.querySelector(
                                '[name="new_password"]'
                            );

                        input.setCustomValidity('');

                        if (newPassword) {

                            newPassword.setCustomValidity('');
                        }
                    }
                );

            });

        });

    }


    /* ======================================================
       11. PREVENT DUPLICATE FORM SUBMISSION
    ====================================================== */

    function initializeFormSubmission() {

        const forms = document.querySelectorAll(
            'form[method="POST"], form[method="post"]'
        );

        forms.forEach(function (form) {

            form.addEventListener(
                'submit',
                function (event) {

                    if (event.defaultPrevented) {
                        return;
                    }

                    if (form.dataset.submitting === 'true') {

                        event.preventDefault();

                        return;
                    }

                    if (!form.checkValidity()) {
                        return;
                    }

                    form.dataset.submitting = 'true';

                    form.setAttribute(
                        'aria-busy',
                        'true'
                    );

                    const submitButton =
                        event.submitter ||
                        form.querySelector(
                            'button[type="submit"], ' +
                            'input[type="submit"]'
                        );

                    if (!submitButton) {
                        return;
                    }


                    /*
                     * Defer disabling the button so its
                     * name/value can be included in the
                     * submitted form data.
                     */

                    window.setTimeout(function () {

                        if (event.defaultPrevented) {

                            delete form.dataset.submitting;

                            form.removeAttribute('aria-busy');

                            return;
                        }

                        submitButton.dataset.customerLoading =
                            'true';

                        if (submitButton.tagName === 'BUTTON') {

                            submitButton.dataset.originalHtml =
                                submitButton.innerHTML;

                            submitButton.innerHTML =
                                '<span class="spinner-border ' +
                                'spinner-border-sm me-2" ' +
                                'aria-hidden="true"></span>' +
                                'Please wait...';

                        } else {

                            submitButton.dataset.originalValue =
                                submitButton.value;

                            submitButton.value =
                                'Please wait...';
                        }

                        submitButton.disabled = true;

                    }, 0);

                }
            );

        });

    }


    /* ======================================================
       12. AUTOMATIC FLASH MESSAGE DISMISSAL
    ====================================================== */

    function initializeFlashMessages() {

        const successAlerts = document.querySelectorAll(
            '.alert-success.alert-dismissible'
        );

        successAlerts.forEach(function (alertElement) {

            window.setTimeout(function () {

                if (!alertElement.isConnected) {
                    return;
                }

                if (
                    typeof window.bootstrap !== 'undefined' &&
                    window.bootstrap.Alert
                ) {

                    const alertInstance =
                        window.bootstrap.Alert.getOrCreateInstance(
                            alertElement
                        );

                    alertInstance.close();

                } else {

                    alertElement.remove();
                }

            }, 6000);

        });

    }


    /* ======================================================
       13. CONFIRMATION ACTIONS
    ====================================================== */

    function initializeConfirmationActions() {

        const confirmationForms =
            document.querySelectorAll(
                'form[data-confirm]'
            );

        confirmationForms.forEach(function (form) {

            /*
             * Existing address delete forms already use
             * inline confirmation. Avoid duplicate dialogs.
             */

            if (form.hasAttribute('onsubmit')) {
                return;
            }

            /*
             * Capture phase ensures confirmation runs
             * before normal form submission listeners.
             */

            form.addEventListener(
                'submit',
                function (event) {

                    const message =
                        form.getAttribute('data-confirm') ||
                        'Are you sure you want to continue?';

                    if (!window.confirm(message)) {

                        event.preventDefault();
                    }

                },
                true
            );

        });


        /* Confirmation Links And Buttons */

        const confirmationElements =
            document.querySelectorAll(
                'a[data-confirm], button[data-confirm]'
            );

        confirmationElements.forEach(function (element) {

            if (element.hasAttribute('onclick')) {
                return;
            }

            if (element.closest('form[data-confirm]')) {
                return;
            }

            element.addEventListener(
                'click',
                function (event) {

                    const message =
                        element.getAttribute('data-confirm') ||
                        'Are you sure you want to continue?';

                    if (!window.confirm(message)) {

                        event.preventDefault();

                        event.stopPropagation();
                    }
                }
            );

        });

    }


    /* ======================================================
       14. BOOTSTRAP COMPONENTS
    ====================================================== */

    function initializeBootstrapComponents() {

        if (typeof window.bootstrap === 'undefined') {
            return;
        }


        /* Tooltips */

        if (window.bootstrap.Tooltip) {

            document.querySelectorAll(
                '[data-bs-toggle="tooltip"]'
            ).forEach(function (element) {

                window.bootstrap.Tooltip.getOrCreateInstance(
                    element
                );

            });
        }


        /* Popovers */

        if (window.bootstrap.Popover) {

            document.querySelectorAll(
                '[data-bs-toggle="popover"]'
            ).forEach(function (element) {

                window.bootstrap.Popover.getOrCreateInstance(
                    element
                );

            });
        }

    }


    /* ======================================================
       15. RESTORE FORM SUBMISSION STATE
    ====================================================== */

    function restoreFormSubmissionState() {

        document.querySelectorAll(
            'form[data-submitting="true"]'
        ).forEach(function (form) {

            delete form.dataset.submitting;

            form.removeAttribute('aria-busy');

        });


        document.querySelectorAll(
            '[data-customer-loading="true"]'
        ).forEach(function (button) {

            button.disabled = false;

            if (
                button.tagName === 'BUTTON' &&
                button.dataset.originalHtml !== undefined
            ) {

                button.innerHTML =
                    button.dataset.originalHtml;

                delete button.dataset.originalHtml;
            }

            if (
                button.tagName === 'INPUT' &&
                button.dataset.originalValue !== undefined
            ) {

                button.value =
                    button.dataset.originalValue;

                delete button.dataset.originalValue;
            }

            delete button.dataset.customerLoading;

        });

    }


    /* ======================================================
       16. BROWSER BACK / FORWARD NAVIGATION
    ====================================================== */

    function initializeBrowserNavigation() {

        window.addEventListener(
            'pageshow',
            function () {

                restoreFormSubmissionState();
            }
        );

    }


    /* ======================================================
       START APPLICATION AFTER DOM IS READY
    ====================================================== */

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initializeCustomerPortal,
            { once: true }
        );

    } else {

        initializeCustomerPortal();
    }


})();