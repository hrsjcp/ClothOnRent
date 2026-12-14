<?php

require_once __DIR__ . '/../../includes/seller-auth.php';


// ==========================================
// SELLER INFORMATION
// ==========================================

$sidebarSellerName = $sellerDisplayName
    ?? $_SESSION['user_name']
    ?? 'Seller';

$sidebarSellerCode = $_SESSION['seller_code'] ?? '';

$sidebarSellerType = $_SESSION['seller_type'] ?? 'individual';

$sidebarVerificationStatus = strtolower(
    $_SESSION['seller_verification_status'] ?? 'pending'
);

$activeMenu = $activeMenu ?? 'dashboard';

$sidebarSellerInitial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($sidebarSellerName, 0, 1))
    : strtoupper(substr($sidebarSellerName, 0, 1));


// ==========================================
// SIDEBAR MENU CONFIGURATION
// ==========================================

$sellerSidebarMenus = [

    // OVERVIEW

    [
        'heading' => 'Overview',

        'items' => [

            [
                'key' => 'dashboard',
                'label' => 'Dashboard',
                'icon' => 'bi-grid-1x2',
                'url' => 'seller/dashboard.php'
            ]

        ]
    ],


    // PRODUCT MANAGEMENT

    [
        'heading' => 'Product Management',

        'items' => [

            [
                'key' => 'products',
                'label' => 'My Products',
                'icon' => 'bi-box-seam',
                'url' => 'seller/products/list.php'
            ],

            [
                'key' => 'add-product',
                'label' => 'Add Product',
                'icon' => 'bi-plus-circle',
                'url' => 'seller/products/add.php'
            ],

            [
                'key' => 'availability',
                'label' => 'Availability',
                'icon' => 'bi-calendar3',
                'url' => 'seller/products/availability.php'
            ]

        ]
    ],


    // ORDER MANAGEMENT

    [
        'heading' => 'Order Management',

        'items' => [

            [
                'key' => 'orders',
                'label' => 'Orders',
                'icon' => 'bi-bag-check',
                'url' => 'seller/orders/list.php'
            ],

            [
                'key' => 'rentals',
                'label' => 'Rentals',
                'icon' => 'bi-calendar-check',
                'url' => 'seller/rentals/list.php'
            ],

            [
                'key' => 'returns',
                'label' => 'Returns',
                'icon' => 'bi-arrow-return-left',
                'url' => 'seller/returns/list.php'
            ]

        ]
    ],


    // FINANCE

    [
        'heading' => 'Finance',

        'items' => [

            [
                'key' => 'earnings',
                'label' => 'Earnings',
                'icon' => 'bi-wallet2',
                'url' => 'seller/earnings/index.php'
            ],

            [
                'key' => 'transactions',
                'label' => 'Transactions',
                'icon' => 'bi-arrow-left-right',
                'url' => 'seller/earnings/transactions.php'
            ],

            [
                'key' => 'withdrawals',
                'label' => 'Withdrawals',
                'icon' => 'bi-cash-stack',
                'url' => 'seller/withdrawals/index.php'
            ]

        ]
    ],


    // CUSTOMER ENGAGEMENT

    [
        'heading' => 'Customer Engagement',

        'items' => [

            [
                'key' => 'reviews',
                'label' => 'Reviews & Ratings',
                'icon' => 'bi-star',
                'url' => 'seller/reviews/list.php'
            ],

            [
                'key' => 'messages',
                'label' => 'Messages',
                'icon' => 'bi-chat-dots',
                'url' => 'seller/messages/index.php'
            ],

            [
                'key' => 'notifications',
                'label' => 'Notifications',
                'icon' => 'bi-bell',
                'url' => 'seller/notifications.php'
            ]

        ]
    ],


    // ACCOUNT MANAGEMENT

    [
        'heading' => 'Account',

        'items' => [

            [
                'key' => 'profile',
                'label' => 'My Profile',
                'icon' => 'bi-person-circle',
                'url' => 'seller/profile/index.php'
            ],

            [
                'key' => 'verification',
                'label' => 'Verification',
                'icon' => 'bi-shield-check',
                'url' => 'seller/profile/verification.php'
            ],

            [
                'key' => 'bank-details',
                'label' => 'Bank Details',
                'icon' => 'bi-bank',
                'url' => 'seller/profile/bank-details.php'
            ],

            [
                'key' => 'settings',
                'label' => 'Settings',
                'icon' => 'bi-gear',
                'url' => 'seller/settings/index.php'
            ],

            [
                'key' => 'help-support',
                'label' => 'Help & Support',
                'icon' => 'bi-headset',
                'url' => 'seller/help-support.php'
            ]

        ]
    ]

];

?>


<!-- =========================================
     MOBILE SIDEBAR OVERLAY
========================================== -->

<div class="seller-sidebar-overlay"
    id="sellerSidebarOverlay"
    aria-hidden="true">
</div>


<!-- =========================================
     SELLER SIDEBAR
========================================== -->

<aside class="seller-sidebar"
    id="sellerSidebar">


    <!-- =====================================
         SELLER PROFILE CARD
    ====================================== -->

    <div class="seller-sidebar-profile">

        <div class="seller-sidebar-profile-top">

            <div class="seller-sidebar-avatar">

                <?= sellerEscape($sidebarSellerInitial) ?>

            </div>

            <div class="seller-sidebar-profile-info">

                <h6>

                    <?= sellerEscape($sidebarSellerName) ?>

                </h6>

                <span>

                    <?= sellerEscape($sidebarSellerCode) ?>

                </span>

            </div>

        </div>


        <!-- Verification Status -->

        <div class="seller-sidebar-profile-status">

            <?php if ($sidebarVerificationStatus === 'verified'): ?>

                <span class="sidebar-status-verified">

                    <i class="bi bi-patch-check-fill"></i>

                    Verified Seller

                </span>

            <?php elseif (
                $sidebarVerificationStatus === 'rejected'
            ): ?>

                <a href="<?= BASE_URL ?>seller/profile/verification.php"
                    class="sidebar-status-rejected">

                    <i class="bi bi-exclamation-circle"></i>

                    Verification Rejected

                </a>

            <?php else: ?>

                <a href="<?= BASE_URL ?>seller/profile/verification.php"
                    class="sidebar-status-pending">

                    <i class="bi bi-clock-history"></i>

                    Verification Pending

                </a>

            <?php endif; ?>

        </div>

    </div>


    <!-- =====================================
         SIDEBAR NAVIGATION
    ====================================== -->

    <nav class="seller-sidebar-navigation"
        aria-label="Seller navigation">

        <?php foreach ($sellerSidebarMenus as $menuGroup): ?>

            <div class="seller-menu-group">


                <!-- Group Heading -->

                <div class="seller-menu-heading">

                    <?= sellerEscape($menuGroup['heading']) ?>

                </div>


                <!-- Menu Items -->

                <ul class="seller-menu-list">

                    <?php foreach ($menuGroup['items'] as $menuItem): ?>

                        <?php

                        $isActive = (
                            $activeMenu === $menuItem['key']
                        );

                        ?>

                        <li class="seller-menu-item">

                            <a href="<?= sellerEscape(
                                            BASE_URL . $menuItem['url']
                                        ) ?>"
                                class="seller-menu-link <?= $isActive
                                                            ? 'active'
                                                            : '' ?>"
                                <?= $isActive
                                    ? 'aria-current="page"'
                                    : '' ?>
                                title="<?= sellerEscape(
                                            $menuItem['label']
                                        ) ?>">


                                <!-- Menu Icon -->

                                <i class="bi <?= sellerEscape(
                                                    $menuItem['icon']
                                                ) ?> seller-menu-icon"></i>


                                <!-- Menu Label -->

                                <span class="seller-menu-label">

                                    <?= sellerEscape(
                                        $menuItem['label']
                                    ) ?>

                                </span>


                                <!-- Active Indicator -->

                                <?php if ($isActive): ?>

                                    <span class="seller-menu-indicator">
                                    </span>

                                <?php endif; ?>

                            </a>

                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endforeach; ?>


        <!-- =================================
             LOGOUT SECTION
        ================================== -->

        <div class="seller-menu-group seller-sidebar-logout">

            <form method="POST"
                action="<?= BASE_URL ?>seller/logout.php">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= sellerEscape(
                                $_SESSION['csrf_token'] ?? ''
                            ) ?>">

                <button
                    type="submit"
                    class="seller-menu-link seller-sidebar-logout-btn">

                    <i class="bi bi-box-arrow-right
                              seller-menu-icon"></i>

                    <span class="seller-menu-label">

                        Logout

                    </span>

                </button>

            </form>

        </div>

    </nav>


    <!-- =====================================
         SIDEBAR BOTTOM
    ====================================== -->

    <div class="seller-sidebar-bottom">

        <div class="seller-sidebar-bottom-brand">

            ClothOnRent<span>.</span>

        </div>

        <p>Your wardrobe. Your business.</p>

        <span class="seller-sidebar-version">

            Seller Central v1.0.0

        </span>

    </div>

</aside>