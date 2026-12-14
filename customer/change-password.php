<?php

declare(strict_types=1);


/* ==================================================
   CUSTOMER AUTHENTICATION
================================================== */

require_once __DIR__ . '/includes/auth.php';


/* ==================================================
   PAGE CONFIGURATION
================================================== */

$pageTitle = 'Change Password';

$pageDescription =
    'Securely update your customer account password.';

$activeMenu = 'change-password';

$bodyClass = 'customer-page customer-security-page';


/* ==================================================
   INITIALIZE VARIABLES
================================================== */

$errors = [];


/* ==================================================
   PASSWORD ATTEMPT CONFIGURATION
================================================== */

$passwordMaxAttempts = 5;

$passwordLockDuration = 300;

$passwordFailedAttempts = (int) (
    $_SESSION['customer_password_fail'] ?? 0
);

$passwordLockedUntil = (int) (
    $_SESSION['customer_password_lock'] ?? 0
);


/* ==================================================
   RESET EXPIRED PASSWORD LOCK
================================================== */

if (
    $passwordLockedUntil > 0 &&
    time() >= $passwordLockedUntil
) {

    $_SESSION['customer_password_fail'] = 0;

    $_SESSION['customer_password_lock'] = 0;

    $passwordFailedAttempts = 0;

    $passwordLockedUntil = 0;
}

$isPasswordLocked =
    $passwordLockedUntil > time();


/* ==================================================
   HANDLE CHANGE PASSWORD REQUEST
================================================== */

if (customerIsPost()) {

    customerVerifyCsrf();


    /* ==============================================
       CHECK TEMPORARY PASSWORD LOCK
    ============================================== */

    if ($isPasswordLocked) {

        $remainingSeconds =
            $passwordLockedUntil - time();

        $remainingMinutes = (int) ceil(
            $remainingSeconds / 60
        );

        $errors[] =
            'Too many incorrect password attempts. '
            . 'Please try again after '
            . $remainingMinutes
            . ' minute(s).';
    } else {


        /* ==========================================
           READ PASSWORD VALUES
        ========================================== */

        $currentPassword = customerPassword(
            'current_password'
        );

        $newPassword = customerPassword(
            'new_password'
        );

        $confirmPassword = customerPassword(
            'confirm_password'
        );


        /* ==========================================
           VALIDATE CURRENT PASSWORD
        ========================================== */

        if (
            $currentPassword === '' ||
            strlen($currentPassword) > 1024
        ) {

            $errors[] =
                'Please enter your current password.';
        }


        /* ==========================================
           VALIDATE NEW PASSWORD
        ========================================== */

        if (!customerValidPassword($newPassword)) {

            $errors[] =
                'New password must contain at least '
                . '8 characters and must not exceed '
                . '72 bytes.';
        }


        /* ==========================================
           VALIDATE CONFIRM PASSWORD
        ========================================== */

        if (!customerPasswordsMatch(
            $newPassword,
            $confirmPassword
        )) {

            $errors[] =
                'New password and confirm password do not match.';
        }


        /* ==========================================
           CHECK CURRENT AND NEW PASSWORD
        ========================================== */

        if (
            $currentPassword !== '' &&
            $newPassword !== '' &&
            $currentPassword === $newPassword
        ) {

            $errors[] =
                'New password must be different '
                . 'from your current password.';
        }


        /* ==========================================
           VERIFY AND UPDATE PASSWORD
        ========================================== */

        if (empty($errors)) {

            $pdo = customerDb();

            try {

                $pdo->beginTransaction();


                /* ==================================
                   FETCH AND LOCK CUSTOMER RECORD
                ================================== */

                $account = customerQuery(
                    "SELECT
                        id,
                        password_hash
                     FROM users
                     WHERE id = ?
                       AND status = 'active'
                     FOR UPDATE",
                    [$customerId]
                )->fetch(PDO::FETCH_ASSOC);

                if (!$account) {

                    throw new RuntimeException(
                        'Customer account is unavailable.'
                    );
                }


                /* ==================================
                   VERIFY CURRENT PASSWORD
                ================================== */

                if (!password_verify(
                    $currentPassword,
                    $account['password_hash']
                )) {

                    $pdo->rollBack();


                    /* ==============================
                       INCREASE FAILED ATTEMPTS
                    ============================== */

                    $passwordFailedAttempts++;

                    $_SESSION['customer_password_fail'] =
                        $passwordFailedAttempts;


                    /* ==============================
                       LOCK AFTER MAXIMUM ATTEMPTS
                    ============================== */

                    if (
                        $passwordFailedAttempts >=
                        $passwordMaxAttempts
                    ) {

                        $passwordLockedUntil =
                            time() + $passwordLockDuration;

                        $_SESSION['customer_password_lock'] =
                            $passwordLockedUntil;

                        $isPasswordLocked = true;

                        $errors[] =
                            'Too many incorrect password attempts. '
                            . 'Password changes are temporarily '
                            . 'locked for 5 minutes.';
                    } else {

                        $remainingAttempts =
                            $passwordMaxAttempts -
                            $passwordFailedAttempts;

                        $errors[] =
                            'Your current password is incorrect. '
                            . $remainingAttempts
                            . ' attempt(s) remaining.';
                    }
                } elseif (password_verify(
                    $newPassword,
                    $account['password_hash']
                )) {

                    $pdo->rollBack();

                    $errors[] =
                        'New password must be different '
                        . 'from your current password.';
                } else {


                    /* ==============================
                       GENERATE SECURE PASSWORD HASH
                    ============================== */

                    $newPasswordHash = password_hash(
                        $newPassword,
                        PASSWORD_DEFAULT
                    );


                    /* ==============================
                       UPDATE CUSTOMER PASSWORD
                    ============================== */

                    customerQuery(
                        "UPDATE users
                         SET
                            password_hash = ?,
                            updated_at = CURRENT_TIMESTAMP
                         WHERE id = ?
                           AND status = 'active'",
                        [
                            $newPasswordHash,
                            $customerId
                        ]
                    );


                    /* ==============================
                       COMMIT TRANSACTION
                    ============================== */

                    $pdo->commit();


                    /* ==============================
                       CLEAR CUSTOMER SESSION

                       Require login with new password.
                    ============================== */

                    customerClearSession();


                    /* ==============================
                       SUCCESS MESSAGE
                    ============================== */

                    customerSetFlash(
                        'Your password has been changed successfully. '
                            . 'Please sign in using your new password.',
                        'success'
                    );

                    customerRedirect('login.php');
                }
            } catch (Throwable $e) {

                if ($pdo->inTransaction()) {

                    $pdo->rollBack();
                }

                error_log(
                    'Customer change password error: '
                        . $e->getMessage()
                );

                $errors[] =
                    'Unable to change your password. '
                    . 'Please try again later.';
            }
        }
    }
}


/* ==================================================
   LOAD COMMON LAYOUT
================================================== */

require __DIR__ . '/includes/header.php';

require __DIR__ . '/includes/navbar.php';

?>

<div class="customer-layout">

    <?php require __DIR__ . '/includes/sidebar.php'; ?>

    <main class="customer-main-content">


        <!-- Page Heading -->

        <div class="customer-page-heading">

            <div>

                <h1>Change Password</h1>

                <p>

                    Keep your account secure by
                    updating your password.

                </p>

            </div>

            <a href="<?= customerEscape(
                            customerUrl('profile.php')
                        ) ?>"
                class="customer-btn-outline">

                <i class="bi bi-arrow-left"></i>

                Back to Profile

            </a>

        </div>


        <?php customerShowFlash(); ?>

        <?php customerShowErrors($errors); ?>


        <?php if ($isPasswordLocked): ?>

            <div class="alert alert-warning">

                <i class="bi bi-shield-exclamation me-2"></i>

                Password changes are temporarily locked.

                Please try again after

                <?= max(
                    1,
                    (int) ceil(
                        ($passwordLockedUntil - time()) / 60
                    )
                ) ?>

                minute(s).

            </div>

        <?php endif; ?>


        <div class="row g-4">


            <!-- ======================================
                 CHANGE PASSWORD FORM
            ====================================== -->

            <div class="col-xl-8">

                <div class="customer-card">

                    <div class="customer-card-header">

                        <div>

                            <h4>

                                <i class="bi bi-shield-lock me-2"></i>

                                Update Password

                            </h4>

                            <p class="text-muted small mt-2 mb-0">

                                Enter your current password
                                and choose a new password.

                            </p>

                        </div>

                    </div>


                    <form method="POST"
                        id="customerChangePasswordForm"
                        action="<?= customerEscape(
                                    customerUrl('change-password.php')
                                ) ?>">

                        <?= customerCsrfField() ?>


                        <fieldset <?= $isPasswordLocked
                                        ? 'disabled'
                                        : '' ?>>


                            <!-- Current Password -->

                            <div class="mb-4">

                                <label for="current_password"
                                    class="form-label">

                                    Current Password

                                    <span class="customer-required">*</span>

                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">

                                        <i class="bi bi-lock"></i>

                                    </span>

                                    <input type="password"
                                        class="form-control"
                                        id="current_password"
                                        name="current_password"
                                        maxlength="1024"
                                        autocomplete="current-password"
                                        placeholder="Enter current password"
                                        required>

                                    <button type="button"
                                        class="btn btn-outline-secondary
                                                   customer-password-toggle"
                                        data-target="current_password"
                                        aria-label="Show password">

                                        <i class="bi bi-eye"></i>

                                    </button>

                                </div>

                            </div>


                            <hr class="my-4">


                            <!-- New Password -->

                            <div class="mb-4">

                                <label for="new_password"
                                    class="form-label">

                                    New Password

                                    <span class="customer-required">*</span>

                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">

                                        <i class="bi bi-shield-lock"></i>

                                    </span>

                                    <input type="password"
                                        class="form-control"
                                        id="new_password"
                                        name="new_password"
                                        minlength="8"
                                        maxlength="72"
                                        autocomplete="new-password"
                                        placeholder="Enter new password"
                                        required>

                                    <button type="button"
                                        class="btn btn-outline-secondary
                                                   customer-password-toggle"
                                        data-target="new_password"
                                        aria-label="Show password">

                                        <i class="bi bi-eye"></i>

                                    </button>

                                </div>

                                <div class="form-text">

                                    Password must contain
                                    at least 8 characters.

                                </div>


                                <!-- Password Strength -->

                                <div class="mt-3"
                                    id="customerPasswordStrength"
                                    hidden>

                                    <div class="progress"
                                        style="height: 5px;">

                                        <div class="progress-bar"
                                            id="customerPasswordStrengthBar"
                                            style="width: 0%;"
                                            role="progressbar"
                                            aria-label="Password strength"
                                            aria-valuemin="0"
                                            aria-valuemax="100"
                                            aria-valuenow="0">

                                        </div>

                                    </div>

                                    <small id="customerPasswordStrengthText"
                                        class="text-muted"
                                        aria-live="polite">

                                    </small>

                                </div>

                            </div>


                            <!-- Confirm New Password -->

                            <div class="mb-4">

                                <label for="confirm_password"
                                    class="form-label">

                                    Confirm New Password

                                    <span class="customer-required">*</span>

                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">

                                        <i class="bi bi-shield-check"></i>

                                    </span>

                                    <input type="password"
                                        class="form-control"
                                        id="confirm_password"
                                        name="confirm_password"
                                        minlength="8"
                                        maxlength="72"
                                        autocomplete="new-password"
                                        placeholder="Confirm new password"
                                        required>

                                    <button type="button"
                                        class="btn btn-outline-secondary
                                                   customer-password-toggle"
                                        data-target="confirm_password"
                                        aria-label="Show password">

                                        <i class="bi bi-eye"></i>

                                    </button>

                                </div>

                                <div id="customerPasswordMatchMessage"
                                    class="form-text"
                                    aria-live="polite">

                                </div>

                            </div>


                            <!-- Login Information -->

                            <div class="alert alert-info small">

                                <i class="bi bi-info-circle me-2"></i>

                                After changing your password,
                                you will be logged out and
                                required to sign in again
                                using your new password.

                            </div>


                            <!-- Submit Button -->

                            <div class="d-flex
                                        flex-wrap
                                        gap-3">

                                <button type="submit"
                                    class="customer-btn-primary"
                                    id="customerChangePasswordButton">

                                    <i class="bi bi-shield-check"></i>

                                    Update Password

                                </button>

                            </div>

                        </fieldset>

                        <a href="<?= customerEscape(
                                        customerUrl('profile.php')
                                    ) ?>"
                            class="customer-btn-outline mt-3">

                            Cancel

                        </a>

                    </form>

                </div>

            </div>


            <!-- ======================================
                 PASSWORD GUIDELINES
            ====================================== -->

            <div class="col-xl-4">

                <div class="customer-card mb-4">

                    <div class="customer-card-header">

                        <h4>

                            <i class="bi bi-shield-check me-2"></i>

                            Password Guidelines

                        </h4>

                    </div>

                    <div class="customer-section-description">

                        <p>

                            <i class="bi bi-check-circle
                                      text-success me-2"></i>

                            Use at least 8 characters.

                        </p>

                        <p>

                            <i class="bi bi-check-circle
                                      text-success me-2"></i>

                            Use uppercase and lowercase letters.

                        </p>

                        <p>

                            <i class="bi bi-check-circle
                                      text-success me-2"></i>

                            Include numbers and special characters.

                        </p>

                        <p>

                            <i class="bi bi-check-circle
                                      text-success me-2"></i>

                            Avoid using your name, mobile number
                            or date of birth.

                        </p>

                        <p class="mb-0">

                            <i class="bi bi-check-circle
                                      text-success me-2"></i>

                            Use a unique password that you
                            do not use on other websites.

                        </p>

                    </div>

                </div>


                <!-- Security Information -->

                <div class="customer-card">

                    <div class="d-flex
                                align-items-center
                                gap-3 mb-3">

                        <div class="customer-quick-action-icon">

                            <i class="bi bi-lock"></i>

                        </div>

                        <h6 class="mb-0">

                            Your Account Is Protected

                        </h6>

                    </div>

                    <p class="customer-section-description mb-0">

                        Your password is securely hashed
                        before being stored in our database.

                        We never store your original
                        password as plain text.

                    </p>

                </div>

            </div>

        </div>

    </main>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>