<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/common.php';


/* ==================================================
   PAGE CONFIGURATION
================================================== */

customerNoCache();

customerRequireGuest();

$pageTitle = 'Create Account';

$pageDescription = 'Create your ClothOnRent customer account.';

$bodyClass = 'customer-page customer-auth-page';


/* ==================================================
   INITIALIZE VARIABLES
================================================== */

$errors = [];

$name = '';
$email = '';
$mobile = '';
$acceptedTerms = false;


/* ==================================================
   HANDLE REGISTRATION
================================================== */

if (customerIsPost()) {

    customerVerifyCsrf();

    $name = customerPost('name');

    $email = strtolower(customerPost('email'));

    $mobile = customerPost('mobile');

    $password = customerPassword('password');

    $confirmPassword = customerPassword(
        'confirm_password'
    );

    $acceptedTerms =
        ($_POST['terms'] ?? '') === '1';


    /* ==============================================
       SERVER-SIDE VALIDATION
    ============================================== */

    if (!customerValidName($name)) {

        $errors[] =
            'Please enter a valid full name.';
    }

    if (!customerValidEmail($email)) {

        $errors[] =
            'Please enter a valid email address.';
    }

    if (!customerValidMobile($mobile)) {

        $errors[] =
            'Please enter a valid 10-digit mobile number.';
    }

    if (!customerValidPassword($password)) {

        $errors[] =
            'Password must contain at least 8 characters '
            . 'and must not exceed 72 bytes.';
    }

    if ($confirmPassword === '') {

        $errors[] =
            'Please confirm your password.';
    } elseif (
        !customerPasswordsMatch(
            $password,
            $confirmPassword
        )
    ) {

        $errors[] =
            'Password and confirm password do not match.';
    }

    if (!$acceptedTerms) {

        $errors[] =
            'Please accept the Terms and Conditions.';
    }


    /* ==============================================
       CHECK DUPLICATE ACCOUNT
    ============================================== */

    if (empty($errors)) {

        try {

            $existingEmail = customerQuery(
                "SELECT id
                 FROM users
                 WHERE email = ?
                 LIMIT 1",
                [$email]
            )->fetch(PDO::FETCH_ASSOC);

            if ($existingEmail) {

                $errors[] =
                    'This email address is already registered.';
            }


            $existingMobile = customerQuery(
                "SELECT id
                 FROM users
                 WHERE mobile = ?
                 LIMIT 1",
                [$mobile]
            )->fetch(PDO::FETCH_ASSOC);

            if ($existingMobile) {

                $errors[] =
                    'This mobile number is already registered.';
            }
        } catch (Throwable $e) {

            error_log(
                'Customer registration validation: '
                    . $e->getMessage()
            );

            $errors[] =
                'Unable to validate your account. '
                . 'Please try again.';
        }
    }


    /* ==============================================
       CREATE CUSTOMER ACCOUNT
    ============================================== */

    if (empty($errors)) {

        $pdo = customerDb();

        try {

            $pdo->beginTransaction();


            /* ======================================
               GET CUSTOMER ROLE
            ====================================== */

            $role = customerQuery(
                "SELECT id
                 FROM roles
                 WHERE role_name = 'CUSTOMER'
                 LIMIT 1"
            )->fetch(PDO::FETCH_ASSOC);

            if (!$role) {

                throw new RuntimeException(
                    'CUSTOMER role does not exist.'
                );
            }

            $roleId = (int) $role['id'];


            /* ======================================
               HASH PASSWORD
            ====================================== */

            $passwordHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );


            /* ======================================
               INSERT USER
            ====================================== */

            customerQuery(
                "INSERT INTO users (
                    name,
                    email,
                    mobile,
                    password_hash,
                    status
                 ) VALUES (
                    ?, ?, ?, ?, 'active'
                 )",
                [
                    $name,
                    $email,
                    $mobile,
                    $passwordHash
                ]
            );

            $userId = (int) $pdo->lastInsertId();

            if ($userId <= 0) {

                throw new RuntimeException(
                    'Unable to generate customer ID.'
                );
            }


            /* ======================================
               ASSIGN CUSTOMER ROLE
            ====================================== */

            customerQuery(
                "INSERT INTO user_roles (
                    user_id,
                    role_id
                 ) VALUES (?, ?)",
                [
                    $userId,
                    $roleId
                ]
            );


            /* ======================================
               CREATE CUSTOMER PROFILE
            ====================================== */

            customerQuery(
                "INSERT INTO customer_profiles (
                    user_id
                 ) VALUES (?)",
                [$userId]
            );


            /* ======================================
               COMMIT TRANSACTION
            ====================================== */

            $pdo->commit();


            /* ======================================
               REGISTRATION SUCCESS
            ====================================== */

            customerSetFlash(
                'Your account has been created successfully. '
                    . 'Please sign in to continue.',
                'success'
            );

            customerRedirect('login.php');
        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {

                $pdo->rollBack();
            }

            error_log(
                'Customer registration error: '
                    . $e->getMessage()
            );

            if (
                $e instanceof PDOException &&
                (int) ($e->errorInfo[1] ?? 0) === 1062
            ) {

                $errors[] =
                    'Email address or mobile number '
                    . 'is already registered.';
            } else {

                $errors[] =
                    'Unable to create your account. '
                    . 'Please try again later.';
            }
        }
    }
}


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

                JOIN CLOTHONRENT

            </span>

            <h2>

                Your perfect outfit.<br>

                Your perfect occasion.

            </h2>

            <p>

                Discover beautiful outfits directly from
                clothing owners. Buy or rent your favourite
                clothes for every special occasion.

            </p>


            <div class="customer-auth-benefits">


                <div class="customer-auth-benefit">

                    <div class="customer-auth-benefit-icon">

                        <i class="bi bi-bag-check"></i>

                    </div>

                    <div>

                        <h6>Shop Exclusive Collections</h6>

                        <p>
                            Discover outfits from different owners.
                        </p>

                    </div>

                </div>


                <div class="customer-auth-benefit">

                    <div class="customer-auth-benefit-icon">

                        <i class="bi bi-calendar-check"></i>

                    </div>

                    <div>

                        <h6>Flexible Clothing Rentals</h6>

                        <p>
                            Rent outfits for your special occasions.
                        </p>

                    </div>

                </div>


                <div class="customer-auth-benefit">

                    <div class="customer-auth-benefit-icon">

                        <i class="bi bi-heart"></i>

                    </div>

                    <div>

                        <h6>Save Your Favourites</h6>

                        <p>
                            Keep track of outfits you love.
                        </p>

                    </div>

                </div>


                <div class="customer-auth-benefit">

                    <div class="customer-auth-benefit-icon">

                        <i class="bi bi-shield-check"></i>

                    </div>

                    <div>

                        <h6>Protected Customer Account</h6>

                        <p>
                            Manage your personal account securely.
                        </p>

                    </div>

                </div>

            </div>

        </div>


        <!-- ==========================================
             REGISTRATION FORM PANEL
        ========================================== -->

        <div class="customer-auth-form-panel">

            <div class="customer-auth-form-header">

                <h1>Create Account</h1>

                <p>

                    Join ClothOnRent and discover your next
                    favourite outfit.

                </p>

            </div>


            <?php customerShowFlash(); ?>

            <?php customerShowErrors($errors); ?>


            <form method="POST"
                id="customerRegisterForm"
                action="<?= customerEscape(
                            customerUrl('register.php')
                        ) ?>">

                <?= customerCsrfField() ?>


                <!-- Full Name -->

                <div class="mb-3">

                    <label for="name"
                        class="form-label">

                        Full Name

                        <span class="customer-required">*</span>

                    </label>

                    <input type="text"
                        class="form-control"
                        id="name"
                        name="name"
                        placeholder="Enter your full name"
                        maxlength="100"
                        minlength="2"
                        autocomplete="name"
                        value="<?= customerEscape($name) ?>"
                        required>

                </div>


                <!-- Email Address -->

                <div class="mb-3">

                    <label for="email"
                        class="form-label">

                        Email Address

                        <span class="customer-required">*</span>

                    </label>

                    <input type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        placeholder="Enter your email address"
                        maxlength="150"
                        autocomplete="email"
                        value="<?= customerEscape($email) ?>"
                        required>

                </div>


                <!-- Mobile Number -->

                <div class="mb-3">

                    <label for="mobile"
                        class="form-label">

                        Mobile Number

                        <span class="customer-required">*</span>

                    </label>

                    <input type="tel"
                        class="form-control"
                        id="mobile"
                        name="mobile"
                        placeholder="Enter 10-digit mobile number"
                        maxlength="10"
                        minlength="10"
                        pattern="[6-9][0-9]{9}"
                        inputmode="numeric"
                        autocomplete="tel-national"
                        value="<?= customerEscape($mobile) ?>"
                        required>

                </div>


                <!-- Password -->

                <div class="mb-3">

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
                            placeholder="Create your password"
                            minlength="8"
                            maxlength="72"
                            autocomplete="new-password"
                            required>

                        <button type="button"
                            class="customer-password-toggle"
                            data-password-target="password"
                            aria-label="Show password"
                            aria-pressed="false">

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                    <div class="form-text">

                        Password must contain at least
                        8 characters.

                    </div>

                </div>


                <!-- Confirm Password -->

                <div class="mb-3">

                    <label for="confirm_password"
                        class="form-label">

                        Confirm Password

                        <span class="customer-required">*</span>

                    </label>

                    <div class="customer-password-wrapper">

                        <input type="password"
                            class="form-control"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="Re-enter your password"
                            minlength="8"
                            maxlength="72"
                            autocomplete="new-password"
                            aria-describedby="passwordMatchMessage"
                            required>

                        <button type="button"
                            class="customer-password-toggle"
                            data-password-target="confirm_password"
                            aria-label="Show confirm password"
                            aria-pressed="false">

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                    <div id="passwordMatchMessage"
                        class="customer-password-message"
                        aria-live="polite">
                    </div>

                </div>


                <!-- Terms and Conditions -->

                <div class="form-check mb-4">

                    <input type="checkbox"
                        class="form-check-input"
                        id="terms"
                        name="terms"
                        value="1"
                        <?= $acceptedTerms ? 'checked' : '' ?>
                        required>

                    <label class="form-check-label"
                        for="terms">

                        I agree to the

                        <?php if (
                            is_file(
                                ROOT_PATH
                                    . '/terms-and-conditions.php'
                            )
                        ): ?>

                            <a href="<?= customerEscape(
                                            BASE_URL
                                                . 'terms-and-conditions.php'
                                        ) ?>"
                                target="_blank"
                                rel="noopener noreferrer">

                                Terms and Conditions

                            </a>

                        <?php else: ?>

                            Terms and Conditions

                        <?php endif; ?>

                        and

                        <?php if (
                            is_file(
                                ROOT_PATH
                                    . '/privacy-policy.php'
                            )
                        ): ?>

                            <a href="<?= customerEscape(
                                            BASE_URL
                                                . 'privacy-policy.php'
                                        ) ?>"
                                target="_blank"
                                rel="noopener noreferrer">

                                Privacy Policy

                            </a>

                        <?php else: ?>

                            Privacy Policy

                            <?php endif; ?>.

                    </label>

                </div>


                <!-- Submit Button -->

                <button type="submit"
                    id="registerSubmitButton"
                    class="customer-btn-primary
                               customer-auth-submit">

                    <i class="bi bi-person-plus"></i>

                    Create Account

                </button>

            </form>


            <!-- Login Link -->

            <div class="customer-auth-form-footer">

                Already have an account?

                <a href="<?= customerEscape(
                                customerUrl('login.php')
                            ) ?>">

                    Sign In

                </a>

            </div>

        </div>

    </div>

</section>


<!-- ==================================================
     REGISTRATION PAGE JAVASCRIPT
================================================== -->

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const form = document.getElementById(
            'customerRegisterForm'
        );

        const password = document.getElementById(
            'password'
        );

        const confirmPassword = document.getElementById(
            'confirm_password'
        );

        const message = document.getElementById(
            'passwordMatchMessage'
        );

        const submitButton = document.getElementById(
            'registerSubmitButton'
        );


        /* ==============================================
           VALIDATE PASSWORD CONFIRMATION
        ============================================== */

        function validatePasswords() {

            confirmPassword.classList.remove(
                'is-valid',
                'is-invalid'
            );

            message.classList.remove(
                'success',
                'error'
            );

            message.textContent = '';

            confirmPassword.setCustomValidity('');

            password.setCustomValidity('');


            const passwordBytes = new TextEncoder()
                .encode(password.value).length;

            if (passwordBytes > 72) {

                password.setCustomValidity(
                    'Password must not exceed 72 bytes.'
                );

                submitButton.disabled = true;

                return false;
            }


            if (
                password.value === '' ||
                confirmPassword.value === ''
            ) {

                submitButton.disabled = true;

                return false;
            }


            if (
                password.value !== confirmPassword.value
            ) {

                confirmPassword.classList.add(
                    'is-invalid'
                );

                message.classList.add('error');

                message.textContent =
                    'Passwords do not match.';

                confirmPassword.setCustomValidity(
                    'Passwords do not match.'
                );

                submitButton.disabled = true;

                return false;
            }


            if (Array.from(password.value).length < 8) {

                password.setCustomValidity(
                    'Password must contain at least 8 characters.'
                );

                submitButton.disabled = true;

                return false;
            }


            confirmPassword.classList.add(
                'is-valid'
            );

            message.classList.add('success');

            message.textContent = 'Passwords match.';

            submitButton.disabled = false;

            return true;
        }


        password.addEventListener(
            'input',
            validatePasswords
        );

        confirmPassword.addEventListener(
            'input',
            validatePasswords
        );


        /* ==============================================
           PREVENT INVALID FORM SUBMISSION
        ============================================== */

        form.addEventListener('submit', function(event) {

            if (!validatePasswords()) {

                event.preventDefault();

                form.reportValidity();

                return;
            }

            if (!form.checkValidity()) {

                event.preventDefault();

                form.reportValidity();

                return;
            }

            submitButton.disabled = true;

            submitButton.innerHTML =
                '<span class="spinner-border spinner-border-sm"></span>' +
                ' Creating Account...';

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

        validatePasswords();

    });
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>