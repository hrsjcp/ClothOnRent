<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/common.php';


/* ==================================================
   PAGE CONFIGURATION
================================================== */

customerNoCache();

require_once ROOT_PATH . '/includes/wishlist-common.php';

// Preserve only allowlisted local destinations across failed login attempts.
$rawReturn = customerIsPost() ? ($_POST['return'] ?? '') : ($_GET['return'] ?? '');
$returnUrl = is_string($rawReturn) && $rawReturn !== ''
    ? wishlistSafeReturnUrl($rawReturn)
    : customerUrl('dashboard.php');
$loginPageUrl = customerUrl('login.php') . '?' . http_build_query(['return' => $returnUrl]);
if (customerIsLoggedIn()) {
    header('Location: ' . $returnUrl, true, 303);
    exit;
}

$pageTitle = 'Customer Login';

$pageDescription = 'Sign in to your ClothOnRent account.';

$bodyClass = 'customer-page customer-auth-page';


/* ==================================================
   INITIALIZE VARIABLES
================================================== */

$errors = [];

$identifier = '';

$loginAttempts = (int) (
    $_SESSION['customer_fail'] ?? 0
);

$lockedUntil = (int) (
    $_SESSION['customer_lock'] ?? 0
);


/* ==================================================
   RESET EXPIRED LOGIN LOCK
================================================== */

if (
    $lockedUntil > 0 &&
    time() >= $lockedUntil
) {

    $_SESSION['customer_fail'] = 0;

    $_SESSION['customer_lock'] = 0;

    $loginAttempts = 0;

    $lockedUntil = 0;
}


/* ==================================================
   HANDLE LOGIN
================================================== */

if (customerIsPost()) {

    customerVerifyCsrf();

    $identifier = customerPost('identifier');

    $password = customerPassword('password');


    /* ==============================================
       CHECK TEMPORARY LOGIN LOCK
    ============================================== */

    if ($lockedUntil > time()) {

        $remainingSeconds =
            $lockedUntil - time();

        $remainingMinutes = (int) ceil(
            $remainingSeconds / 60
        );

        $errors[] =
            'Too many failed login attempts. '
            . 'Please try again after '
            . $remainingMinutes
            . ' minute(s).';
    } else {


        /* ==========================================
           VALIDATE LOGIN INPUT
        ========================================== */

        $isEmail = customerValidEmail(
            $identifier
        );

        $isMobile = customerValidMobile(
            $identifier
        );

        if (!$isEmail && !$isMobile) {

            $errors[] =
                'Please enter a valid email address '
                . 'or mobile number.';
        }

        if ($password === '') {

            $errors[] =
                'Please enter your password.';
        } elseif (
            strlen($password) > 72 ||
            str_contains($password, "\0")
        ) {

            $errors[] =
                'Invalid password.';
        }


        /* ==========================================
           AUTHENTICATE CUSTOMER
        ========================================== */

        if (empty($errors)) {

            try {

                if ($isEmail) {

                    $identifier = strtolower(
                        $identifier
                    );

                    $loginCondition = 'u.email = ?';
                } else {

                    $loginCondition = 'u.mobile = ?';
                }


                /* ==================================
                   FIND CUSTOMER ACCOUNT
                ================================== */

                $customerAccount = customerQuery(
                    "SELECT
                        u.id,
                        u.name,
                        u.email,
                        u.mobile,
                        u.password_hash,
                        u.status
                     FROM users u

                     INNER JOIN user_roles ur
                        ON ur.user_id = u.id

                     INNER JOIN roles r
                        ON r.id = ur.role_id

                     WHERE {$loginCondition}
                       AND r.role_name = 'CUSTOMER'

                     LIMIT 1",
                    [$identifier]
                )->fetch(PDO::FETCH_ASSOC);


                /* ==================================
                   VERIFY PASSWORD
                ================================== */

                $dummyHash =
                    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';

                $storedHash = $customerAccount
                    ? $customerAccount['password_hash']
                    : $dummyHash;

                $passwordVerified = password_verify(
                    $password,
                    $storedHash
                );


                /* ==================================
                   CHECK INVALID CREDENTIALS
                ================================== */

                if (
                    !$customerAccount ||
                    !$passwordVerified
                ) {

                    $loginAttempts++;

                    $_SESSION['customer_fail'] =
                        $loginAttempts;

                    if (
                        $loginAttempts
                        >= CUSTOMER_MAX_LOGIN_ATTEMPTS
                    ) {

                        $lockedUntil = time()
                            + CUSTOMER_LOGIN_LOCK_DURATION;

                        $_SESSION['customer_lock'] =
                            $lockedUntil;

                        $errors[] =
                            'Too many failed login attempts. '
                            . 'Please try again after 5 minutes.';
                    } else {

                        $errors[] =
                            'Invalid email, mobile number '
                            . 'or password.';
                    }


                    /* ==================================
                   CHECK ACCOUNT STATUS
                ================================== */
                } elseif (
                    $customerAccount['status'] !== 'active'
                ) {

                    $errors[] =
                        'Your account is currently unavailable. '
                        . 'Please contact support.';


                    /* ==================================
                   SUCCESSFUL LOGIN
                ================================== */
                } else {


                    /* ==============================
                       UPDATE PASSWORD HASH IF NEEDED
                    ============================== */

                    if (
                        password_needs_rehash(
                            $customerAccount['password_hash'],
                            PASSWORD_DEFAULT
                        )
                    ) {

                        $newPasswordHash = password_hash(
                            $password,
                            PASSWORD_DEFAULT
                        );

                        customerQuery(
                            "UPDATE users
                             SET password_hash = ?
                             WHERE id = ?
                               AND password_hash = ?",
                            [
                                $newPasswordHash,
                                $customerAccount['id'],
                                $customerAccount['password_hash']
                            ]
                        );
                    }


                    /* ==============================
                       UPDATE LAST LOGIN
                    ============================== */

                    customerQuery(
                        "UPDATE users
                         SET last_login_at = NOW()
                         WHERE id = ?",
                        [
                            $customerAccount['id']
                        ]
                    );


                    /* ==============================
                       CREATE CUSTOMER SESSION
                    ============================== */

                    customerCreateSession(
                        $customerAccount
                    );


                    /* ==============================
                       LOGIN SUCCESS MESSAGE
                    ============================== */

                    customerSetFlash(
                        'Welcome back, '
                            . $customerAccount['name']
                            . '!',
                        'success'
                    );


                    /* ==============================
                       REDIRECT TO DASHBOARD
                    ============================== */

                    header('Location: ' . $returnUrl, true, 303);
                    exit;
                }
            } catch (Throwable $e) {

                error_log(
                    'Customer login error: '
                        . $e->getMessage()
                );

                $errors[] =
                    'Unable to sign in at the moment. '
                    . 'Please try again later.';
            }
        }
    }
}


/* ==================================================
   LOGIN LOCK STATUS
================================================== */

$isLoginLocked = $lockedUntil > time();

$remainingLockSeconds = $isLoginLocked
    ? $lockedUntil - time()
    : 0;


/* ==================================================
   LOAD PAGE LAYOUT
================================================== */

require __DIR__ . '/includes/header.php';

require __DIR__ . '/includes/navbar.php';

?>

<section class="customer-auth-section">

    <div class="customer-auth-container">


        <!-- ==========================================
             LEFT INFORMATION PANEL
        ========================================== -->

        <div class="customer-auth-info">

            <span class="customer-auth-label">

                <i class="bi bi-stars me-1"></i>

                WELCOME TO CLOTHONRENT

            </span>

            <h2>

                Style for every occasion.

            </h2>

            <p>

                Sign in to discover amazing clothing
                collections, manage your rentals and
                enjoy a convenient shopping experience.

            </p>


            <div class="customer-auth-benefits">


                <div class="customer-auth-benefit">

                    <div class="customer-auth-benefit-icon">

                        <i class="bi bi-bag"></i>

                    </div>

                    <div>

                        <h6>Discover Your Style</h6>

                        <p>
                            Explore unique clothing collections.
                        </p>

                    </div>

                </div>


                <div class="customer-auth-benefit">

                    <div class="customer-auth-benefit-icon">

                        <i class="bi bi-calendar-check"></i>

                    </div>

                    <div>

                        <h6>Manage Your Rentals</h6>

                        <p>
                            Keep track of your rental bookings.
                        </p>

                    </div>

                </div>


                <div class="customer-auth-benefit">

                    <div class="customer-auth-benefit-icon">

                        <i class="bi bi-heart"></i>

                    </div>

                    <div>

                        <h6>Your Favourite Outfits</h6>

                        <p>
                            Discover and save outfits you love.
                        </p>

                    </div>

                </div>


                <div class="customer-auth-benefit">

                    <div class="customer-auth-benefit-icon">

                        <i class="bi bi-shield-lock"></i>

                    </div>

                    <div>

                        <h6>Protected Account</h6>

                        <p>
                            Access your personal account.
                        </p>

                    </div>

                </div>

            </div>

        </div>


        <!-- ==========================================
             LOGIN FORM PANEL
        ========================================== -->

        <div class="customer-auth-form-panel">

            <div class="customer-auth-form-header">

                <h1>Welcome Back</h1>

                <p>

                    Sign in to continue to your
                    ClothOnRent account.

                </p>

            </div>


            <?php customerShowFlash(); ?>

            <?php customerShowErrors($errors); ?>


            <!-- ======================================
                 TEMPORARY LOGIN LOCK MESSAGE
            ====================================== -->

            <?php if ($isLoginLocked): ?>

                <div class="alert alert-warning">

                    <i class="bi bi-clock-history me-2"></i>

                    Login is temporarily locked.

                    <div class="mt-2">

                        Try again in:

                        <strong id="loginLockTimer"
                            data-seconds="<?= $remainingLockSeconds ?>">

                            --:--

                        </strong>

                    </div>

                </div>

            <?php endif; ?>


            <!-- ======================================
                 LOGIN FORM
            ====================================== -->

            <form method="POST"
                id="customerLoginForm"
                action="<?= customerEscape(
                            customerUrl('login.php')
                        ) ?>">

                <?= customerCsrfField() ?>
                <input type="hidden" name="return" value="<?= customerEscape($returnUrl) ?>">


                <!-- Email or Mobile -->

                <div class="mb-4">

                    <label for="identifier"
                        class="form-label">

                        Email or Mobile Number

                        <span class="customer-required">*</span>

                    </label>

                    <input type="text"
                        class="form-control"
                        id="identifier"
                        name="identifier"
                        placeholder="Enter email or mobile number"
                        maxlength="150"
                        autocomplete="username"
                        value="<?= customerEscape(
                                    $identifier
                                ) ?>"
                        required>

                </div>


                <!-- Password -->

                <div class="mb-4">

                    <label for="password"
                        class="form-label">

                        Password

                        <span class="customer-required">*</span>

                    </label>

                    <div class="customer-password-wrapper">

                        <input type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            maxlength="72"
                            autocomplete="current-password"
                            required>

                        <button type="button"
                            class="customer-password-toggle"
                            data-password-target="password"
                            aria-label="Show password"
                            aria-pressed="false">

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                </div>


                <!-- Forgot Password -->

                <?php if (
                    is_file(
                        __DIR__ . '/forgot-password.php'
                    )
                ): ?>

                    <div class="text-end mb-3">

                        <a href="<?= customerEscape(
                                        customerUrl('forgot-password.php')
                                    ) ?>"
                            class="small"
                            style="color: #243d30;">

                            Forgot Password?

                        </a>

                    </div>

                <?php endif; ?>


                <!-- Login Button -->

                <button type="submit"
                    id="loginSubmitButton"
                    class="customer-btn-primary
                               customer-auth-submit"
                    <?= $isLoginLocked ? 'disabled' : '' ?>>

                    <i class="bi bi-box-arrow-in-right"></i>

                    Sign In

                </button>

            </form>


            <!-- Registration Link -->

            <div class="customer-auth-form-footer">

                New to ClothOnRent?

                <a href="<?= customerEscape(
                                customerUrl('register.php')
                            ) ?>">

                    Create Account

                </a>

            </div>


            <!-- Continue Shopping -->

            <div class="text-center mt-3">

                <a href="<?= customerEscape(BASE_URL) ?>"
                    class="customer-btn-outline">

                    <i class="bi bi-arrow-left"></i>

                    Continue Shopping

                </a>

            </div>

        </div>

    </div>

</section>


<!-- ==================================================
     LOGIN PAGE JAVASCRIPT
================================================== -->

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const form = document.getElementById(
            'customerLoginForm'
        );

        const identifier = document.getElementById(
            'identifier'
        );

        const password = document.getElementById(
            'password'
        );

        const submitButton = document.getElementById(
            'loginSubmitButton'
        );

        const timerElement = document.getElementById(
            'loginLockTimer'
        );

        let isLocked = timerElement !== null;


        /* ==============================================
           LOGIN BUTTON VALIDATION
        ============================================== */

        function validateLoginForm() {

            const valid =
                identifier.value.trim() !== '' &&
                password.value !== '' &&
                new TextEncoder()
                .encode(password.value).length <= 72;

            submitButton.disabled =
                isLocked || !valid;
        }

        identifier.addEventListener(
            'input',
            validateLoginForm
        );

        password.addEventListener(
            'input',
            validateLoginForm
        );


        /* ==============================================
           PREVENT MULTIPLE FORM SUBMISSIONS
        ============================================== */

        form.addEventListener('submit', function(event) {

            if (isLocked || !form.checkValidity()) {

                event.preventDefault();

                return;
            }

            submitButton.disabled = true;

            submitButton.innerHTML =
                '<span class="spinner-border spinner-border-sm"></span>' +
                ' Signing In...';

        });


        /* ==============================================
           SHOW / HIDE PASSWORD
        ============================================== */

        document.querySelectorAll(
            '[data-password-target]'
        ).forEach(function(button) {

            button.addEventListener('click', function() {

                const input = document.getElementById(
                    button.dataset.passwordTarget
                );

                if (!input) {
                    return;
                }

                const showPassword =
                    input.type === 'password';

                input.type = showPassword ?
                    'text' :
                    'password';

                button.innerHTML = showPassword ?
                    '<i class="bi bi-eye-slash"></i>' :
                    '<i class="bi bi-eye"></i>';

                button.setAttribute(
                    'aria-pressed',
                    String(showPassword)
                );

                button.setAttribute(
                    'aria-label',
                    showPassword ?
                    'Hide password' :
                    'Show password'
                );

            });

        });


        /* ==============================================
           LOGIN LOCK COUNTDOWN
        ============================================== */

        if (timerElement) {

            const seconds = Number(
                timerElement.dataset.seconds
            );

            const unlockAt =
                Date.now() + seconds * 1000;

            function updateTimer() {

                const remaining = Math.max(
                    0,
                    Math.ceil(
                        (unlockAt - Date.now()) / 1000
                    )
                );

                const minutes = Math.floor(
                    remaining / 60
                );

                const secs = remaining % 60;

                timerElement.textContent =
                    String(minutes).padStart(2, '0') +
                    ':' +
                    String(secs).padStart(2, '0');

                if (remaining <= 0) {

                    isLocked = false;

                    window.location.replace(
                        <?= json_encode(
                            $loginPageUrl,
                            JSON_HEX_TAG |
                                JSON_HEX_AMP |
                                JSON_HEX_APOS |
                                JSON_HEX_QUOT
                        ) ?>
                    );
                }
            }

            updateTimer();

            setInterval(updateTimer, 1000);
        }

        validateLoginForm();

    });
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>