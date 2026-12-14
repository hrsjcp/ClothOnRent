<?php

declare(strict_types=1);


/* ==================================================
   CUSTOMER AUTHENTICATION
================================================== */

require_once __DIR__ . '/includes/auth.php';


/* ==================================================
   PAGE CONFIGURATION
================================================== */

$pageTitle = 'My Profile';

$pageDescription =
    'View and manage your personal information.';

$activeMenu = 'profile';

$bodyClass = 'customer-page customer-profile-page';


/* ==================================================
   FETCH CUSTOMER PROFILE
================================================== */

try {

    $profile = customerQuery(
        "SELECT
            id,
            name,
            email,
            mobile,
            email_verified_at,
            mobile_verified_at,
            status,
            created_at,
            updated_at,
            last_login_at
         FROM users
         WHERE id = ?
           AND status = 'active'
         LIMIT 1",
        [$customerId]
    )->fetch(PDO::FETCH_ASSOC);

    if (!$profile) {

        customerClearSession();

        customerSetFlash(
            'Your account is unavailable.',
            'danger'
        );

        customerRedirect('login.php');
    }
} catch (Throwable $e) {

    error_log(
        'Customer profile error: '
            . $e->getMessage()
    );

    customerSetFlash(
        'Unable to load your profile.',
        'danger'
    );

    customerRedirect('dashboard.php');
}


/* ==================================================
   PROFILE INFORMATION
================================================== */

$profileInitials = customerInitials(
    $profile['name']
);

$isEmailVerified =
    !empty($profile['email_verified_at']);

$isMobileVerified =
    !empty($profile['mobile_verified_at']);

$memberSince = customerFormatDate(
    $profile['created_at'],
    'F Y'
);

$lastLogin = customerFormatDate(
    $profile['last_login_at'],
    'd M Y, h:i A'
);

$lastUpdated = customerFormatDate(
    $profile['updated_at'],
    'd M Y, h:i A'
);


/* ==================================================
   LOAD COMMON LAYOUT
================================================== */

require __DIR__ . '/includes/header.php';

require __DIR__ . '/includes/navbar.php';

?>

<div class="customer-layout">

    <?php require __DIR__ . '/includes/sidebar.php'; ?>

    <main class="customer-main-content">


        <!-- Flash Messages -->

        <?php customerShowFlash(); ?>


        <!-- Page Heading -->

        <div class="customer-page-heading">

            <div>

                <h1>My Profile</h1>

                <p>

                    View and manage your personal
                    account information.

                </p>

            </div>

            <a href="<?= customerEscape(
                            customerUrl('edit-profile.php')
                        ) ?>"
                class="customer-btn-primary">

                <i class="bi bi-pencil-square"></i>

                Edit Profile

            </a>

        </div>


        <div class="row g-4 mb-4">


            <!-- ======================================
                 PROFILE SUMMARY
            ====================================== -->

            <div class="col-xl-4">

                <div class="customer-card h-100">

                    <div class="text-center py-4">

                        <div class="customer-profile-avatar">

                            <?= customerEscape(
                                $profileInitials
                            ) ?>

                        </div>

                        <h4 class="mt-3 mb-2">

                            <?= customerEscape(
                                $profile['name']
                            ) ?>

                        </h4>

                        <p class="text-muted small">

                            <?= customerEscape(
                                $profile['email']
                            ) ?>

                        </p>

                        <span class="customer-status-badge
                                     customer-status-active">

                            <i class="bi bi-check-circle"></i>

                            Active Account

                        </span>

                        <hr class="my-4">

                        <p class="text-muted small mb-1">

                            Member Since

                        </p>

                        <h6>

                            <?= customerEscape(
                                $memberSince
                            ) ?>

                        </h6>

                        <p class="text-muted small mt-4 mb-1">

                            Account Type

                        </p>

                        <h6>

                            <i class="bi bi-person-badge me-1"></i>

                            Customer

                        </h6>

                        <div class="d-grid mt-4">

                            <a href="<?= customerEscape(
                                            customerUrl('edit-profile.php')
                                        ) ?>"
                                class="customer-btn-outline">

                                <i class="bi bi-pencil"></i>

                                Edit Profile

                            </a>

                        </div>

                    </div>

                </div>

            </div>


            <!-- ======================================
                 PERSONAL INFORMATION
            ====================================== -->

            <div class="col-xl-8">

                <div class="customer-card h-100">

                    <div class="customer-card-header">

                        <div>

                            <h4>

                                <i class="bi bi-person-circle me-2"></i>

                                Personal Information

                            </h4>

                            <p class="text-muted small mt-2 mb-0">

                                Your registered account details.

                            </p>

                        </div>

                    </div>


                    <div class="row">


                        <!-- Full Name -->

                        <div class="col-md-6">

                            <div class="customer-profile-detail">

                                <span class="customer-profile-detail-label">

                                    <i class="bi bi-person me-1"></i>

                                    Full Name

                                </span>

                                <span class="customer-profile-detail-value">

                                    <?= customerEscape(
                                        $profile['name']
                                    ) ?>

                                </span>

                            </div>

                        </div>


                        <!-- Customer ID -->

                        <div class="col-md-6">

                            <div class="customer-profile-detail">

                                <span class="customer-profile-detail-label">

                                    <i class="bi bi-person-vcard me-1"></i>

                                    Customer ID

                                </span>

                                <span class="customer-profile-detail-value">

                                    CUS<?= str_pad(
                                            (string) $profile['id'],
                                            8,
                                            '0',
                                            STR_PAD_LEFT
                                        ) ?>

                                </span>

                            </div>

                        </div>


                        <!-- Email Address -->

                        <div class="col-md-6">

                            <div class="customer-profile-detail">

                                <span class="customer-profile-detail-label">

                                    <i class="bi bi-envelope me-1"></i>

                                    Email Address

                                </span>

                                <span class="customer-profile-detail-value">

                                    <?= customerEscape(
                                        $profile['email']
                                    ) ?>

                                </span>

                                <div class="mt-2">

                                    <?php if ($isEmailVerified): ?>

                                        <span class="badge bg-success-subtle
                                                     text-success">

                                            <i class="bi bi-patch-check-fill"></i>

                                            Verified

                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-warning-subtle
                                                     text-warning-emphasis">

                                            <i class="bi bi-exclamation-circle"></i>

                                            Not Verified

                                        </span>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>


                        <!-- Mobile Number -->

                        <div class="col-md-6">

                            <div class="customer-profile-detail">

                                <span class="customer-profile-detail-label">

                                    <i class="bi bi-telephone me-1"></i>

                                    Mobile Number

                                </span>

                                <span class="customer-profile-detail-value">

                                    <?= !empty($profile['mobile'])
                                        ? '+91 ' . customerEscape(
                                            $profile['mobile']
                                        )
                                        : 'Not provided' ?>

                                </span>

                                <div class="mt-2">

                                    <?php if ($isMobileVerified): ?>

                                        <span class="badge bg-success-subtle
                                                     text-success">

                                            <i class="bi bi-patch-check-fill"></i>

                                            Verified

                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-warning-subtle
                                                     text-warning-emphasis">

                                            <i class="bi bi-exclamation-circle"></i>

                                            Not Verified

                                        </span>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>


                        <!-- Account Status -->

                        <div class="col-md-6">

                            <div class="customer-profile-detail">

                                <span class="customer-profile-detail-label">

                                    <i class="bi bi-shield-check me-1"></i>

                                    Account Status

                                </span>

                                <span class="customer-profile-detail-value
                                             text-success">

                                    <?= customerEscape(
                                        ucfirst($profile['status'])
                                    ) ?>

                                </span>

                            </div>

                        </div>


                        <!-- Registration Date -->

                        <div class="col-md-6">

                            <div class="customer-profile-detail">

                                <span class="customer-profile-detail-label">

                                    <i class="bi bi-calendar3 me-1"></i>

                                    Registration Date

                                </span>

                                <span class="customer-profile-detail-value">

                                    <?= customerEscape(
                                        customerFormatDate(
                                            $profile['created_at']
                                        )
                                    ) ?>

                                </span>

                            </div>

                        </div>


                        <!-- Last Login -->

                        <div class="col-md-6">

                            <div class="customer-profile-detail">

                                <span class="customer-profile-detail-label">

                                    <i class="bi bi-clock-history me-1"></i>

                                    Last Login

                                </span>

                                <span class="customer-profile-detail-value">

                                    <?= customerEscape($lastLogin) ?>

                                </span>

                            </div>

                        </div>


                        <!-- Last Updated -->

                        <div class="col-md-6">

                            <div class="customer-profile-detail">

                                <span class="customer-profile-detail-label">

                                    <i class="bi bi-arrow-repeat me-1"></i>

                                    Account Last Updated

                                </span>

                                <span class="customer-profile-detail-value">

                                    <?= customerEscape($lastUpdated) ?>

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- ==========================================
             ACCOUNT MANAGEMENT
        ========================================== -->

        <div class="customer-card mb-4">

            <div class="customer-card-header">

                <h4>

                    <i class="bi bi-gear me-2"></i>

                    Account Management

                </h4>

            </div>

            <div class="row g-3">


                <!-- Edit Profile -->

                <div class="col-md-6">

                    <a href="<?= customerEscape(
                                    customerUrl('edit-profile.php')
                                ) ?>"
                        class="customer-quick-action">

                        <div class="customer-quick-action-icon">

                            <i class="bi bi-pencil-square"></i>

                        </div>

                        <div class="customer-quick-action-content">

                            <h6>Edit Profile</h6>

                            <p>Update your personal information</p>

                        </div>

                        <i class="bi bi-chevron-right
                                  customer-quick-action-arrow">
                        </i>

                    </a>

                </div>


                <!-- Change Password -->

                <div class="col-md-6">

                    <a href="<?= customerEscape(
                                    customerUrl('change-password.php')
                                ) ?>"
                        class="customer-quick-action">

                        <div class="customer-quick-action-icon">

                            <i class="bi bi-shield-lock"></i>

                        </div>

                        <div class="customer-quick-action-content">

                            <h6>Change Password</h6>

                            <p>Update your account password</p>

                        </div>

                        <i class="bi bi-chevron-right
                                  customer-quick-action-arrow">
                        </i>

                    </a>

                </div>


                <!-- Manage Addresses -->

                <div class="col-md-6">

                    <a href="<?= customerEscape(
                                    customerUrl('addresses/list.php')
                                ) ?>"
                        class="customer-quick-action">

                        <div class="customer-quick-action-icon">

                            <i class="bi bi-geo-alt"></i>

                        </div>

                        <div class="customer-quick-action-content">

                            <h6>Manage Addresses</h6>

                            <p>Manage your delivery addresses</p>

                        </div>

                        <i class="bi bi-chevron-right
                                  customer-quick-action-arrow">
                        </i>

                    </a>

                </div>


                <!-- Dashboard -->

                <div class="col-md-6">

                    <a href="<?= customerEscape(
                                    customerUrl('dashboard.php')
                                ) ?>"
                        class="customer-quick-action">

                        <div class="customer-quick-action-icon">

                            <i class="bi bi-grid"></i>

                        </div>

                        <div class="customer-quick-action-content">

                            <h6>My Dashboard</h6>

                            <p>View your account overview</p>

                        </div>

                        <i class="bi bi-chevron-right
                                  customer-quick-action-arrow">
                        </i>

                    </a>

                </div>

            </div>

        </div>

    </main>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>