<?php

require_once __DIR__ . '/../../includes/seller-auth.php';


// ==========================================
// SELLER INFORMATION
// ==========================================

$navbarSellerName = $sellerDisplayName
    ?? $_SESSION['user_name']
    ?? 'Seller';

$navbarSellerEmail = $_SESSION['user_email'] ?? '';

$navbarSellerCode = $_SESSION['seller_code'] ?? '';

$navbarVerificationStatus = strtolower(
    $_SESSION['seller_verification_status'] ?? 'pending'
);


// Generate seller initials

$navbarSellerInitial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($navbarSellerName, 0, 1))
    : strtoupper(substr($navbarSellerName, 0, 1));


// ==========================================
// VERIFICATION STATUS
// ==========================================

$verificationConfig = match ($navbarVerificationStatus) {

    'verified' => [
        'label' => 'Verified Seller',
        'icon' => 'bi-patch-check-fill',
        'class' => 'verified'
    ],

    'rejected' => [
        'label' => 'Verification Rejected',
        'icon' => 'bi-exclamation-circle',
        'class' => 'rejected'
    ],

    default => [
        'label' => 'Verification Pending',
        'icon' => 'bi-clock-history',
        'class' => 'pending'
    ]
};


// ==========================================
// NOTIFICATION CONFIGURATION
// ==========================================

// Replace with database information later.

$unreadNotificationCount = 0;

?>


<nav class="seller-navbar" id="sellerNavbar">

    <!-- =====================================
         LEFT NAVBAR SECTION
    ====================================== -->

    <div class="seller-navbar-left">


        <!-- Sidebar Toggle Button -->

        <button
            type="button"
            class="seller-sidebar-toggle"
            id="sellerSidebarToggle"
            aria-label="Toggle sidebar"
            aria-controls="sellerSidebar"
            aria-expanded="false">

            <i class="bi bi-list"></i>

        </button>


        <!-- Website Logo -->

        <a href="<?= BASE_URL ?>seller/dashboard.php"
            class="seller-navbar-brand">

            <span class="seller-brand-name">

                ClothOnRent<span>.</span>

            </span>

            <span class="seller-brand-subtitle">

                SELLER CENTRAL

            </span>

        </a>

    </div>


    <!-- =====================================
         RIGHT NAVBAR SECTION
    ====================================== -->

    <div class="seller-navbar-right">


        <!-- Visit Website -->

        <a href="<?= BASE_URL ?>"
            target="_blank"
            rel="noopener noreferrer"
            class="seller-visit-website">

            <i class="bi bi-globe"></i>

            <span>Visit Website</span>

            <i class="bi bi-box-arrow-up-right"></i>

        </a>


        <!-- Verification Status -->

        <a href="<?= BASE_URL ?>seller/profile/verification.php"
            class="seller-navbar-verification <?= sellerEscape(
                                                    $verificationConfig['class']
                                                ) ?>">

            <i class="bi <?= sellerEscape(
                                $verificationConfig['icon']
                            ) ?>"></i>

            <span>

                <?= sellerEscape(
                    $verificationConfig['label']
                ) ?>

            </span>

        </a>


        <!-- =================================
             NOTIFICATION DROPDOWN
        ================================== -->

        <div class="dropdown seller-notification-dropdown">

            <button
                type="button"
                class="seller-navbar-icon-btn"
                data-bs-toggle="dropdown"
                aria-expanded="false"
                aria-label="Notifications">

                <i class="bi bi-bell"></i>


                <?php if ($unreadNotificationCount > 0): ?>

                    <span class="seller-notification-count">

                        <?= min($unreadNotificationCount, 99) ?>

                        <?= $unreadNotificationCount > 99
                            ? '+'
                            : '' ?>

                    </span>

                <?php endif; ?>

            </button>


            <div class="dropdown-menu dropdown-menu-end
                        seller-notification-menu">

                <div class="seller-dropdown-heading">

                    <h6>Notifications</h6>

                    <span>

                        <?= $unreadNotificationCount ?> Unread

                    </span>

                </div>


                <!-- Empty Notification State -->

                <div class="seller-notification-empty">

                    <div class="seller-notification-empty-icon">

                        <i class="bi bi-bell-slash"></i>

                    </div>

                    <h6>No notifications yet</h6>

                    <p>

                        Your latest updates will appear here.

                    </p>

                </div>


                <div class="seller-notification-footer">

                    <a href="<?= BASE_URL ?>seller/notifications.php">

                        View All Notifications

                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </div>

        </div>


        <!-- Navbar Separator -->

        <div class="seller-navbar-separator"></div>


        <!-- =================================
             SELLER ACCOUNT DROPDOWN
        ================================== -->

        <div class="dropdown seller-account-dropdown">

            <button
                type="button"
                class="seller-account-btn"
                data-bs-toggle="dropdown"
                aria-expanded="false">


                <!-- Seller Avatar -->

                <div class="seller-navbar-avatar">

                    <?= sellerEscape($navbarSellerInitial) ?>

                </div>


                <!-- Seller Details -->

                <div class="seller-navbar-user-info">

                    <span class="seller-navbar-user-name">

                        <?= sellerEscape($navbarSellerName) ?>

                    </span>

                    <span class="seller-navbar-user-role">

                        Seller Account

                    </span>

                </div>


                <i class="bi bi-chevron-down
                          seller-account-arrow"></i>

            </button>


            <!-- Account Dropdown Menu -->

            <div class="dropdown-menu dropdown-menu-end
                        seller-account-menu">


                <!-- Account Information -->

                <div class="seller-account-menu-header">

                    <div class="seller-account-menu-avatar">

                        <?= sellerEscape($navbarSellerInitial) ?>

                    </div>

                    <div class="seller-account-menu-info">

                        <h6>

                            <?= sellerEscape($navbarSellerName) ?>

                        </h6>

                        <p>

                            <?= sellerEscape($navbarSellerEmail) ?>

                        </p>

                        <span>

                            <?= sellerEscape($navbarSellerCode) ?>

                        </span>

                    </div>

                </div>


                <hr class="dropdown-divider">


                <!-- Dashboard -->

                <a class="dropdown-item"
                    href="<?= BASE_URL ?>seller/dashboard.php">

                    <i class="bi bi-grid"></i>

                    Dashboard

                </a>


                <!-- My Profile -->

                <a class="dropdown-item"
                    href="<?= BASE_URL ?>seller/profile/index.php">

                    <i class="bi bi-person"></i>

                    My Profile

                </a>


                <!-- Verification -->

                <a class="dropdown-item"
                    href="<?= BASE_URL ?>seller/profile/verification.php">

                    <i class="bi bi-shield-check"></i>

                    Seller Verification

                </a>


                <!-- Bank Details -->

                <a class="dropdown-item"
                    href="<?= BASE_URL ?>seller/profile/bank-details.php">

                    <i class="bi bi-bank"></i>

                    Bank Details

                </a>


                <!-- Change Password -->

                <a class="dropdown-item"
                    href="<?= BASE_URL ?>seller/profile/change-password.php">

                    <i class="bi bi-key"></i>

                    Change Password

                </a>


                <!-- Settings -->

                <a class="dropdown-item"
                    href="<?= BASE_URL ?>seller/settings/index.php">

                    <i class="bi bi-gear"></i>

                    Account Settings

                </a>


                <hr class="dropdown-divider">


                <!-- Secure Logout -->

                <form method="POST"
                    action="<?= BASE_URL ?>seller/logout.php"
                    class="m-0">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= sellerEscape(
                                    $_SESSION['csrf_token'] ?? ''
                                ) ?>">

                    <button
                        type="submit"
                        class="dropdown-item seller-logout-btn">

                        <i class="bi bi-box-arrow-right"></i>

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </div>

</nav>