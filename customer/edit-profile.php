<?php

declare(strict_types=1);


/* ==================================================
   CUSTOMER AUTHENTICATION
================================================== */

require_once __DIR__ . '/includes/auth.php';


/* ==================================================
   PAGE CONFIGURATION
================================================== */

$pageTitle = 'Edit Profile';

$pageDescription =
    'Update your personal account information.';

$activeMenu = 'profile';

$bodyClass = 'customer-page customer-profile-page';


/* ==================================================
   INITIALIZE FORM VARIABLES
================================================== */

$errors = [];

$name = $customerName;

$email = $customerEmail;

$mobile = $customerMobile;


/* ==================================================
   HANDLE PROFILE UPDATE REQUEST
================================================== */

if (customerIsPost()) {

    customerVerifyCsrf();


    /* ==============================================
       READ FORM DATA
    ============================================== */

    $name = customerPost('name');

    $email = strtolower(
        customerPost('email')
    );

    $mobile = customerPost('mobile');

    $currentPassword = customerPassword(
        'current_password'
    );


    /* ==============================================
       VALIDATE FULL NAME
    ============================================== */

    if (!customerValidName($name)) {

        $errors[] =
            'Full name must contain between '
            . '2 and 100 characters.';
    }


    /* ==============================================
       VALIDATE EMAIL
    ============================================== */

    if (!customerValidEmail($email)) {

        $errors[] =
            'Please enter a valid email address.';
    }


    /* ==============================================
       VALIDATE MOBILE NUMBER
    ============================================== */

    if (!customerValidMobile($mobile)) {

        $errors[] =
            'Please enter a valid 10-digit mobile number.';
    }


    /* ==============================================
       UPDATE CUSTOMER PROFILE
    ============================================== */

    if (empty($errors)) {

        $pdo = customerDb();

        try {

            $pdo->beginTransaction();


            /* ======================================
               FETCH AND LOCK CURRENT CUSTOMER
            ====================================== */

            $currentProfile = customerQuery(
                "SELECT
                    id,
                    name,
                    email,
                    mobile,
                    password_hash,
                    email_verified_at,
                    mobile_verified_at
                 FROM users
                 WHERE id = ?
                   AND status = 'active'
                 FOR UPDATE",
                [$customerId]
            )->fetch(PDO::FETCH_ASSOC);

            if (!$currentProfile) {

                throw new RuntimeException(
                    'Customer account is unavailable.'
                );
            }


            /* ======================================
               CHECK WHETHER DETAILS HAVE CHANGED
            ====================================== */

            $nameChanged =
                $name !== $currentProfile['name'];

            $emailChanged =
                strcasecmp(
                    $email,
                    $currentProfile['email']
                ) !== 0;

            $mobileChanged =
                $mobile !== (string) (
                    $currentProfile['mobile'] ?? ''
                );


            /* ======================================
               CHECK FOR NO CHANGES
            ====================================== */

            if (
                !$nameChanged &&
                !$emailChanged &&
                !$mobileChanged
            ) {

                $pdo->rollBack();

                customerSetFlash(
                    'No changes were made to your profile.',
                    'info'
                );

                customerRedirect('profile.php');
            }


            /* ======================================
               VERIFY PASSWORD FOR SENSITIVE CHANGES
            ====================================== */

            if ($emailChanged || $mobileChanged) {

                if (
                    $currentPassword === '' ||
                    strlen($currentPassword) > 1024 ||
                    !password_verify(
                        $currentPassword,
                        $currentProfile['password_hash']
                    )
                ) {

                    $errors[] =
                        'Please enter your correct current '
                        . 'password to change your email '
                        . 'address or mobile number.';
                }
            }


            /* ======================================
               CHECK DUPLICATE EMAIL ADDRESS
            ====================================== */

            if ($emailChanged && empty($errors)) {

                $existingEmail = customerQuery(
                    "SELECT id
                     FROM users
                     WHERE email = ?
                       AND id != ?
                     LIMIT 1",
                    [
                        $email,
                        $customerId
                    ]
                )->fetch(PDO::FETCH_ASSOC);

                if ($existingEmail) {

                    $errors[] =
                        'This email address is already '
                        . 'registered with another account.';
                }
            }


            /* ======================================
               CHECK DUPLICATE MOBILE NUMBER
            ====================================== */

            if ($mobileChanged && empty($errors)) {

                $existingMobile = customerQuery(
                    "SELECT id
                     FROM users
                     WHERE mobile = ?
                       AND id != ?
                     LIMIT 1",
                    [
                        $mobile,
                        $customerId
                    ]
                )->fetch(PDO::FETCH_ASSOC);

                if ($existingMobile) {

                    $errors[] =
                        'This mobile number is already '
                        . 'registered with another account.';
                }
            }


            /* ======================================
               STOP IF VALIDATION FAILS
            ====================================== */

            if (!empty($errors)) {

                $pdo->rollBack();
            } else {


                /* ==================================
                   RESET VERIFICATION IF CHANGED
                ================================== */

                $emailVerifiedAt = $emailChanged
                    ? null
                    : $currentProfile['email_verified_at'];

                $mobileVerifiedAt = $mobileChanged
                    ? null
                    : $currentProfile['mobile_verified_at'];


                /* ==================================
                   UPDATE CUSTOMER INFORMATION
                ================================== */

                customerQuery(
                    "UPDATE users
                     SET
                        name = ?,
                        email = ?,
                        mobile = ?,
                        email_verified_at = ?,
                        mobile_verified_at = ?,
                        updated_at = CURRENT_TIMESTAMP
                     WHERE id = ?
                       AND status = 'active'",
                    [
                        $name,
                        $email,
                        $mobile,
                        $emailVerifiedAt,
                        $mobileVerifiedAt,
                        $customerId
                    ]
                );


                /* ==================================
                   COMMIT TRANSACTION
                ================================== */

                $pdo->commit();


                /* ==================================
                   UPDATE CUSTOMER SESSION
                ================================== */

                $_SESSION['customer_name'] = $name;

                $_SESSION['customer_email'] = $email;

                $_SESSION['customer_mobile'] = $mobile;

                $_SESSION['customer_activity'] = time();


                /* ==================================
                   SUCCESS MESSAGE
                ================================== */

                customerSetFlash(
                    'Your profile has been updated successfully.',
                    'success'
                );

                customerRedirect('profile.php');
            }
        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {

                $pdo->rollBack();
            }

            $mysqlErrorCode = (int) (
                $e->errorInfo[1] ?? 0
            );

            if ($mysqlErrorCode === 1062) {

                $errors[] =
                    'The email address or mobile number '
                    . 'is already registered.';
            } else {

                error_log(
                    'Customer profile update error: '
                        . $e->getMessage()
                );

                $errors[] =
                    'Unable to update your profile. '
                    . 'Please try again later.';
            }
        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {

                $pdo->rollBack();
            }

            error_log(
                'Customer profile update error: '
                    . $e->getMessage()
            );

            $errors[] =
                'Unable to update your profile. '
                . 'Please try again later.';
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

                <h1>Edit Profile</h1>

                <p>

                    Update your personal account information.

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


        <div class="row g-4">


            <!-- ======================================
                 EDIT PROFILE FORM
            ====================================== -->

            <div class="col-xl-8">

                <div class="customer-card">

                    <div class="customer-card-header">

                        <div>

                            <h4>

                                <i class="bi bi-person-gear me-2"></i>

                                Personal Information

                            </h4>

                            <p class="text-muted small mt-2 mb-0">

                                Fields marked with * are required.

                            </p>

                        </div>

                    </div>


                    <form method="POST"
                        id="customerEditProfileForm"
                        action="<?= customerEscape(
                                    customerUrl('edit-profile.php')
                                ) ?>">

                        <?= customerCsrfField() ?>


                        <!-- Profile Avatar -->

                        <div class="d-flex
                                    align-items-center
                                    flex-wrap
                                    gap-4 mb-4">

                            <div class="customer-profile-avatar m-0">

                                <?= customerEscape(
                                    customerInitials(
                                        $customerName
                                    )
                                ) ?>

                            </div>

                            <div>

                                <h5 class="mb-1">

                                    <?= customerEscape(
                                        $customerName
                                    ) ?>

                                </h5>

                                <p class="text-muted small mb-0">

                                    ClothOnRent Customer

                                </p>

                            </div>

                        </div>

                        <hr class="my-4">


                        <!-- Full Name -->

                        <div class="mb-4">

                            <label for="name"
                                class="form-label">

                                Full Name

                                <span class="customer-required">*</span>

                            </label>

                            <input type="text"
                                class="form-control"
                                id="name"
                                name="name"
                                minlength="2"
                                maxlength="100"
                                autocomplete="name"
                                placeholder="Enter your full name"
                                value="<?= customerEscape($name) ?>"
                                required>

                        </div>


                        <!-- Email Address -->

                        <div class="mb-4">

                            <label for="email"
                                class="form-label">

                                Email Address

                                <span class="customer-required">*</span>

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="bi bi-envelope"></i>

                                </span>

                                <input type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    maxlength="150"
                                    autocomplete="email"
                                    placeholder="Enter email address"
                                    value="<?= customerEscape(
                                                $email
                                            ) ?>"
                                    required>

                            </div>

                            <div class="form-text">

                                Changing your email address
                                will reset its verification status.

                            </div>

                        </div>


                        <!-- Mobile Number -->

                        <div class="mb-4">

                            <label for="mobile"
                                class="form-label">

                                Mobile Number

                                <span class="customer-required">*</span>

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    +91

                                </span>

                                <input type="tel"
                                    class="form-control"
                                    id="mobile"
                                    name="mobile"
                                    maxlength="10"
                                    minlength="10"
                                    pattern="[6-9][0-9]{9}"
                                    inputmode="numeric"
                                    autocomplete="tel-national"
                                    placeholder="Enter mobile number"
                                    value="<?= customerEscape(
                                                $mobile
                                            ) ?>"
                                    required>

                            </div>

                            <div class="form-text">

                                Enter your 10-digit Indian
                                mobile number.

                            </div>

                        </div>


                        <hr class="my-4">


                        <!-- Security Verification -->

                        <h6 class="mb-3">

                            <i class="bi bi-shield-lock me-2"></i>

                            Security Verification

                        </h6>

                        <div class="mb-4">

                            <label for="current_password"
                                class="form-label">

                                Current Password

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
                                    placeholder="Enter current password">

                                <button type="button"
                                    class="btn btn-outline-secondary
                                               customer-password-toggle"
                                    data-target="current_password"
                                    aria-label="Show password">

                                    <i class="bi bi-eye"></i>

                                </button>

                            </div>

                            <div class="form-text">

                                Required only when changing
                                your email address or mobile number.

                            </div>

                        </div>


                        <!-- Form Buttons -->

                        <div class="d-flex
                                    flex-wrap
                                    gap-3">

                            <button type="submit"
                                class="customer-btn-primary">

                                <i class="bi bi-check-lg"></i>

                                Save Changes

                            </button>

                            <a href="<?= customerEscape(
                                            customerUrl('profile.php')
                                        ) ?>"
                                class="customer-btn-outline">

                                Cancel

                            </a>

                        </div>

                    </form>

                </div>

            </div>


            <!-- ======================================
                 PROFILE INFORMATION SIDEBAR
            ====================================== -->

            <div class="col-xl-4">

                <div class="customer-card mb-4">

                    <div class="customer-card-header">

                        <h4>

                            <i class="bi bi-info-circle me-2"></i>

                            Profile Guidelines

                        </h4>

                    </div>

                    <div class="customer-section-description">

                        <p>

                            <i class="bi bi-check-circle
                                      text-success me-2"></i>

                            Use your correct full name.

                        </p>

                        <p>

                            <i class="bi bi-check-circle
                                      text-success me-2"></i>

                            Provide an active email address.

                        </p>

                        <p>

                            <i class="bi bi-check-circle
                                      text-success me-2"></i>

                            Keep your mobile number updated
                            for delivery communication.

                        </p>

                        <p class="mb-0">

                            <i class="bi bi-check-circle
                                      text-success me-2"></i>

                            Never share your account password
                            with anyone.

                        </p>

                    </div>

                </div>


                <!-- Account Security -->

                <div class="customer-card">

                    <div class="d-flex
                                align-items-center
                                gap-3 mb-3">

                        <div class="customer-quick-action-icon">

                            <i class="bi bi-shield-check"></i>

                        </div>

                        <h6 class="mb-0">

                            Account Security

                        </h6>

                    </div>

                    <p class="customer-section-description">

                        Your password is required when
                        updating sensitive account information.

                    </p>

                    <a href="<?= customerEscape(
                                    customerUrl('change-password.php')
                                ) ?>"
                        class="customer-btn-outline">

                        <i class="bi bi-lock"></i>

                        Change Password

                    </a>

                </div>

            </div>

        </div>

    </main>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>