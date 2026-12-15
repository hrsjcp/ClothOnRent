<?php

require_once __DIR__ . '/../config/config.php';
require_once ROOT_PATH . '/includes/session.php';
require_once ROOT_PATH . '/config/database.php';

$pageTitle = 'Seller Login';

$pageDescription = 'Login to your Cloth On Rent seller account
and manage your products, orders, rentals and earnings.';


// ==========================================
// INITIALIZE VARIABLES
// ==========================================

$errors = [];
$loginIdentifier = '';


// Initialize CSRF token if not available

if (empty($_SESSION['csrf_token'])) {

    $_SESSION['csrf_token'] = bin2hex(
        random_bytes(32)
    );
}


// ==========================================
// CHECK ALREADY LOGGED IN SELLER
// ==========================================

if (
    !empty($_SESSION['user_id']) &&
    ($_SESSION['user_role'] ?? '') === 'SELLER' &&
    !empty($_SESSION['seller_id'])
) {

    header(
        'Location: ' .
            BASE_URL .
            'seller/dashboard.php'
    );

    exit;
}


// ==========================================
// HELPER FUNCTIONS
// ==========================================

function sellerLoginEscape(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function sellerLoginPost(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value)
        ? trim($value)
        : '';
}


// ==========================================
// LOGIN ATTEMPT CONFIGURATION
// ==========================================

$maxLoginAttempts = 5;

$lockoutDuration = 300; // 5 minutes

if (!isset($_SESSION['seller_login_attempts'])) {

    $_SESSION['seller_login_attempts'] = 0;
}

if (!isset($_SESSION['seller_login_locked_until'])) {

    $_SESSION['seller_login_locked_until'] = 0;
}


// Reset attempts after lockout expires

if (
    $_SESSION['seller_login_locked_until'] > 0 &&
    time() >= $_SESSION['seller_login_locked_until']
) {

    $_SESSION['seller_login_attempts'] = 0;

    $_SESSION['seller_login_locked_until'] = 0;
}


// ==========================================
// PROCESS LOGIN REQUEST
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $loginIdentifier = sellerLoginPost(
        'login_identifier'
    );

    $password = $_POST['password'] ?? '';

    $password = is_string($password)
        ? $password
        : '';

    $csrfToken = sellerLoginPost('csrf_token');


    // ======================================
    // CSRF VALIDATION
    // ======================================

    if (
        empty($_SESSION['csrf_token']) ||
        !hash_equals(
            $_SESSION['csrf_token'],
            $csrfToken
        )
    ) {

        $errors[] = 'Invalid request.
                     Please refresh the page.';
    }


    // ======================================
    // CHECK LOGIN LOCKOUT
    // ======================================

    if (
        time() <
        $_SESSION['seller_login_locked_until']
    ) {

        $remainingSeconds =
            $_SESSION['seller_login_locked_until']
            - time();

        $remainingMinutes = ceil(
            $remainingSeconds / 60
        );

        $errors[] =
            'Too many failed login attempts.
             Please try again after ' .
            $remainingMinutes .
            ' minute(s).';
    }


    // ======================================
    // VALIDATE LOGIN IDENTIFIER
    // ======================================

    if (empty($loginIdentifier)) {

        $errors[] =
            'Please enter your email or mobile number.';
    } elseif (
        !filter_var(
            $loginIdentifier,
            FILTER_VALIDATE_EMAIL
        ) &&
        !preg_match(
            '/^[6-9][0-9]{9}$/',
            $loginIdentifier
        )
    ) {

        $errors[] =
            'Please enter a valid email address
             or 10-digit mobile number.';
    }

    if (strlen($loginIdentifier) > 150) {

        $errors[] = 'Invalid login identifier.';
    }


    // ======================================
    // VALIDATE PASSWORD
    // ======================================

    if ($password === '') {

        $errors[] = 'Please enter your password.';
    } elseif (strlen($password) > 72) {

        $errors[] = 'Invalid password.';
    }


    // ======================================
    // DATABASE AUTHENTICATION
    // ======================================

    if (empty($errors)) {

        try {

            $loginIdentifier = strtolower(
                $loginIdentifier
            );


            // Fetch user and seller information

            $query = $pdo->prepare(
                "SELECT
                    u.id AS user_id,
                    u.name,
                    u.email,
                    u.mobile,
                    u.password_hash,
                    u.status AS user_status,
                    u.email_verified_at,
                    u.mobile_verified_at,

                    r.role_name,

                    sp.id AS seller_id,
                    sp.seller_code,
                    sp.seller_type,
                    sp.business_name,
                    sp.profile_image,
                    sp.verification_status,
                    sp.status AS seller_status

                FROM users u

                INNER JOIN user_roles ur
                    ON ur.user_id = u.id

                INNER JOIN roles r
                    ON r.id = ur.role_id

                INNER JOIN seller_profiles sp
                    ON sp.user_id = u.id

                WHERE (
                    u.email = :email
                    OR u.mobile = :mobile
                )

                AND r.role_name = 'SELLER'

                LIMIT 1"
            );

            $query->execute([
                'email' => $loginIdentifier,
                'mobile' => $loginIdentifier
            ]);

            $seller = $query->fetch(
                PDO::FETCH_ASSOC
            );


            // Verify password even for unknown accounts
            // to reduce account enumeration through timing.

            $hash = $seller
                ? $seller['password_hash']
                : '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

            $passwordValid = password_verify(
                $password,
                $hash
            );


            // ==================================
            // VERIFY LOGIN CREDENTIALS
            // ==================================

            if (!$seller || !$passwordValid) {

                $_SESSION['seller_login_attempts']++;

                $remainingAttempts =
                    $maxLoginAttempts -
                    $_SESSION['seller_login_attempts'];


                if ($remainingAttempts <= 0) {

                    $_SESSION['seller_login_locked_until'] = time() + $lockoutDuration;

                    $errors[] =
                        'Too many failed login attempts.
                         Please try again after 5 minutes.';
                } else {

                    $errors[] =
                        'Invalid email, mobile number
                         or password.';

                    $errors[] =
                        $remainingAttempts .
                        ' login attempt(s) remaining.';
                }
            }


            // ==================================
            // CHECK USER ACCOUNT STATUS
            // ==================================

            elseif (
                $seller['user_status'] !== 'active'
            ) {

                $errors[] =
                    'Your account is inactive or blocked.
                     Please contact customer support.';
            }


            // ==================================
            // CHECK SELLER ACCOUNT STATUS
            // ==================================

            elseif (
                $seller['seller_status'] !== 'active'
            ) {

                $errors[] =
                    'Your seller account is currently
                     unavailable. Please contact support.';
            }


            // ==================================
            // SUCCESSFUL LOGIN
            // ==================================

            else {

                // Update last login timestamp

                $updateLogin = $pdo->prepare(
                    "UPDATE users

                     SET last_login_at = NOW()

                     WHERE id = :user_id"
                );

                $updateLogin->execute([
                    'user_id' => $seller['user_id']
                ]);


                // Remove previous authentication state

                $_SESSION = [];


                // Prevent session fixation

                if (!session_regenerate_id(true)) {

                    throw new RuntimeException(
                        'Unable to regenerate session.'
                    );
                }


                // Common user session information

                $_SESSION['is_logged_in'] = true;

                $_SESSION['user_id'] =
                    $seller['user_id'];

                $_SESSION['user_name'] =
                    $seller['name'];

                $_SESSION['user_email'] =
                    $seller['email'];

                $_SESSION['user_mobile'] =
                    $seller['mobile'];

                $_SESSION['user_role'] = 'SELLER';


                // Seller-specific session information

                $_SESSION['seller_id'] =
                    $seller['seller_id'];

                $_SESSION['seller_code'] =
                    $seller['seller_code'];

                $_SESSION['seller_type'] =
                    $seller['seller_type'];

                $_SESSION['business_name'] =
                    $seller['business_name'];

                $_SESSION['seller_profile_image'] =
                    $seller['profile_image'];

                $_SESSION['seller_verification_status'] =
                    $seller['verification_status'];


                // Session timestamps

                $_SESSION['login_time'] = time();

                $_SESSION['last_activity'] = time();


                // Reset failed login attempts

                $_SESSION['seller_login_attempts'] = 0;

                $_SESSION['seller_login_locked_until'] = 0;


                // Generate new CSRF token

                $_SESSION['csrf_token'] = bin2hex(
                    random_bytes(32)
                );


                // Redirect to seller dashboard

                header(
                    'Location: ' .
                        BASE_URL .
                        'seller/dashboard.php'
                );

                exit;
            }
        } catch (Throwable $e) {

            error_log(
                'Seller login error: ' .
                    $e->getMessage()
            );

            $errors[] =
                'Unable to login at the moment.
                 Please try again later.';
        }
    }
}


// ==========================================
// CHECK CURRENT LOCKOUT STATUS
// ==========================================

$isLoginLocked =
    time() <
    ($_SESSION['seller_login_locked_until'] ?? 0);


// ==========================================
// INCLUDE COMMON WEBSITE LAYOUT
// ==========================================

require_once ROOT_PATH . '/includes/header.php';
?>
<link rel="stylesheet" href="<?= htmlspecialchars(
    rtrim(BASE_URL, '/') . '/assets/css/seller-auth.css?v=' .
    filemtime(ROOT_PATH . '/assets/css/seller-auth.css'),
    ENT_QUOTES, 'UTF-8'
) ?>">
<?php
require_once ROOT_PATH . '/includes/navbar.php';

?>


<main class="seller-login-page">

    <div class="container py-5">

        <div class="seller-login-card">

            <div class="row g-0">


                <!-- =========================
                     LEFT INFORMATION PANEL
                ========================== -->

                <div class="col-lg-5">

                    <div class="seller-info-panel">

                        <span class="seller-info-label">

                            SELLER PORTAL

                        </span>

                        <h1>

                            Welcome Back,
                            Seller.

                        </h1>

                        <p class="seller-info-description">

                            Manage your wardrobe,
                            track your orders and grow
                            your fashion business
                            with Cloth On Rent.

                        </p>


                        <div class="seller-benefits">


                            <!-- Manage Products -->

                            <div class="seller-benefit-item">

                                <div class="seller-benefit-icon">

                                    <i class="bi bi-box-seam"></i>

                                </div>

                                <div>

                                    <h5>Manage Your Products</h5>

                                    <p>
                                        Add and update your
                                        clothing collection.
                                    </p>

                                </div>

                            </div>


                            <!-- Orders and Rentals -->

                            <div class="seller-benefit-item">

                                <div class="seller-benefit-icon">

                                    <i class="bi bi-bag-check"></i>

                                </div>

                                <div>

                                    <h5>Track Orders &amp; Rentals</h5>

                                    <p>
                                        Manage all your
                                        customer requests.
                                    </p>

                                </div>

                            </div>


                            <!-- Earnings -->

                            <div class="seller-benefit-item">

                                <div class="seller-benefit-icon">

                                    <i class="bi bi-wallet2"></i>

                                </div>

                                <div>

                                    <h5>Monitor Your Earnings</h5>

                                    <p>
                                        Keep track of your
                                        sales and rental income.
                                    </p>

                                </div>

                            </div>


                            <!-- Business Growth -->

                            <div class="seller-benefit-item">

                                <div class="seller-benefit-icon">

                                    <i class="bi bi-graph-up-arrow"></i>

                                </div>

                                <div>

                                    <h5>Grow Your Business</h5>

                                    <p>
                                        Reach more customers
                                        and fashion lovers.
                                    </p>

                                </div>

                            </div>

                        </div>


                        <div class="seller-info-bottom">

                            <i class="bi bi-stars"></i>

                            Your wardrobe.
                            Your business.
                            Your success.

                        </div>

                    </div>

                </div>


                <!-- =========================
                     RIGHT LOGIN FORM
                ========================== -->

                <div class="col-lg-7">

                    <div class="seller-form-panel seller-login-panel">


                        <!-- Login Heading -->

                        <div class="seller-login-heading">

                            <div class="seller-login-icon">

                                <i class="bi bi-shop"></i>

                            </div>

                            <h2>Seller Login</h2>

                            <p>

                                Enter your credentials to
                                access your seller account.

                            </p>

                        </div>


                        <!-- =====================
                             ERROR MESSAGES
                        ====================== -->

                        <?php if (!empty($errors)): ?>

                            <div class="alert alert-danger"
                                role="alert">

                                <div class="d-flex gap-2">

                                    <i class="bi bi-exclamation-circle"></i>

                                    <ul class="mb-0 ps-3">

                                        <?php foreach ($errors as $error): ?>

                                            <li>

                                                <?= sellerLoginEscape(
                                                    $error
                                                ) ?>

                                            </li>

                                        <?php endforeach; ?>

                                    </ul>

                                </div>

                            </div>

                        <?php endif; ?>


                        <!-- =====================
                             LOGIN FORM
                        ====================== -->

                        <form method="POST"
                            action="<?= BASE_URL ?>seller/login.php"
                            id="sellerLoginForm">


                            <!-- CSRF Token -->

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= sellerLoginEscape(
                                            $_SESSION['csrf_token']
                                        ) ?>">


                            <!-- Email or Mobile Number -->

                            <div class="mb-4">

                                <label
                                    for="login_identifier"
                                    class="seller-form-label">

                                    Email or Mobile Number
                                    <span>*</span>

                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">

                                        <i class="bi bi-person"></i>

                                    </span>

                                    <input
                                        type="text"
                                        name="login_identifier"
                                        id="login_identifier"
                                        class="form-control"
                                        placeholder="Enter email or mobile number"
                                        maxlength="150"
                                        autocomplete="username"
                                        value="<?= sellerLoginEscape(
                                                    $loginIdentifier
                                                ) ?>"
                                        required>

                                </div>

                            </div>


                            <!-- Password -->

                            <div class="mb-3">

                                <label
                                    for="password"
                                    class="seller-form-label">

                                    Password
                                    <span>*</span>

                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">

                                        <i class="bi bi-lock"></i>

                                    </span>

                                    <input
                                        type="password"
                                        name="password"
                                        id="password"
                                        class="form-control"
                                        placeholder="Enter your password"
                                        autocomplete="current-password"
                                        required>

                                    <button
                                        type="button"
                                        class="btn password-toggle"
                                        id="togglePassword"
                                        aria-label="Show password"
                                        aria-pressed="false">

                                        <i class="bi bi-eye"
                                            id="passwordToggleIcon">
                                        </i>

                                    </button>

                                </div>

                            </div>


                            <!-- Forgot Password -->

                            <div class="seller-login-options">

                                <a href="<?= BASE_URL ?>seller/forgot-password.php"
                                    class="seller-forgot-password">

                                    Forgot Password?

                                </a>

                            </div>


                            <!-- Login Button -->

                            <button
                                type="submit"
                                id="sellerLoginButton"
                                class="btn seller-register-btn w-100"
                                <?= $isLoginLocked
                                    ? 'disabled'
                                    : '' ?>>

                                <i class="bi bi-box-arrow-in-right me-2"></i>

                                Login to Seller Account

                                <i class="bi bi-arrow-right ms-2"></i>

                            </button>


                            <?php if ($isLoginLocked): ?>

                                <p class="text-danger small mt-3"
                                    id="loginLockoutMessage">

                                    Login temporarily disabled.
                                    Please wait.

                                </p>

                            <?php endif; ?>

                        </form>


                        <!-- =====================
                             REGISTRATION LINK
                        ====================== -->

                        <div class="seller-login-divider">

                            <span>New to Cloth On Rent?</span>

                        </div>


                        <a href="<?= BASE_URL ?>seller/register.php"
                            class="btn seller-create-account-btn w-100">

                            <i class="bi bi-person-plus me-2"></i>

                            Create Seller Account

                        </a>


                        <!-- =====================
                             BACK TO HOMEPAGE
                        ====================== -->

                        <div class="seller-login-home">

                            <a href="<?= BASE_URL ?>">

                                <i class="bi bi-arrow-left me-1"></i>

                                Back to Homepage

                            </a>

                        </div>


                        <!-- Secure Login Information -->

                        <div class="seller-secure-login">

                            <i class="bi bi-shield-lock"></i>

                            <span>

                                Your account is protected
                                with secure authentication.

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</main>


<!-- =====================================
     SELLER LOGIN JAVASCRIPT
====================================== -->

<script>
    document.addEventListener('DOMContentLoaded', function() {


        // ======================================
        // SHOW / HIDE PASSWORD
        // ======================================

        const togglePassword =
            document.getElementById('togglePassword');

        const password =
            document.getElementById('password');

        const passwordToggleIcon =
            document.getElementById('passwordToggleIcon');


        if (togglePassword && password) {

            togglePassword.addEventListener(
                'click',
                function() {

                    const showPassword =
                        password.type === 'password';

                    password.type = showPassword ?
                        'text' :
                        'password';

                    passwordToggleIcon.classList.toggle(
                        'bi-eye',
                        !showPassword
                    );

                    passwordToggleIcon.classList.toggle(
                        'bi-eye-slash',
                        showPassword
                    );

                    togglePassword.setAttribute(
                        'aria-label',
                        showPassword ?
                        'Hide password' :
                        'Show password'
                    );

                    togglePassword.setAttribute(
                        'aria-pressed',
                        String(showPassword)
                    );

                }
            );

        }


        // ======================================
        // PREVENT MULTIPLE FORM SUBMISSIONS
        // ======================================

        const loginForm =
            document.getElementById('sellerLoginForm');

        const loginButton =
            document.getElementById('sellerLoginButton');


        if (loginForm && loginButton) {

            loginForm.addEventListener(
                'submit',
                function() {

                    loginButton.disabled = true;

                    loginButton.innerHTML = `
                    <span
                        class="spinner-border spinner-border-sm me-2"
                        aria-hidden="true">
                    </span>

                    Logging in...
                `;

                }
            );

        }


        // ======================================
        // LOGIN LOCKOUT COUNTDOWN
        // ======================================

        <?php if ($isLoginLocked): ?>

            let remainingSeconds = <?= max(
                                        0,
                                        $_SESSION['seller_login_locked_until'] - time()
                                    ) ?>;

            const lockoutMessage =
                document.getElementById(
                    'loginLockoutMessage'
                );

            function updateLockoutCountdown() {

                if (remainingSeconds <= 0) {

                    window.location.replace(
                        <?= json_encode(
                            BASE_URL . 'seller/login.php'
                        ) ?>
                    );

                    return;

                }

                const minutes = Math.floor(
                    remainingSeconds / 60
                );

                const seconds =
                    remainingSeconds % 60;

                lockoutMessage.textContent =
                    'Try again in ' +
                    String(minutes).padStart(2, '0') +
                    ':' +
                    String(seconds).padStart(2, '0');

                remainingSeconds--;

            }

            updateLockoutCountdown();

            setInterval(
                updateLockoutCountdown,
                1000
            );

        <?php endif; ?>

    });
</script>


<?php

require_once ROOT_PATH . '/includes/footer.php';

?>