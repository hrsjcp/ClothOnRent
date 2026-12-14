<?php

/* ==================================================
   LOAD CUSTOMER COMMON FUNCTIONS
================================================== */

require_once __DIR__ . '/common.php';


/* ==================================================
   CUSTOMER INFORMATION
================================================== */

$sidebarCustomer = $customer ?? null;

// Do not render sidebar for unauthenticated customers
if (
    !is_array($sidebarCustomer) ||
    empty($sidebarCustomer['id']) ||
    empty($_SESSION['customer_id']) ||
    (int) $sidebarCustomer['id']
    !== (int) $_SESSION['customer_id']
) {
    return;
}

$sidebarCustomerName =
    (string) $sidebarCustomer['name'];

$sidebarCustomerEmail =
    (string) $sidebarCustomer['email'];

$sidebarCustomerInitials = customerInitials(
    $sidebarCustomerName
);


/* ==================================================
   ACTIVE MENU CONFIGURATION
================================================== */

$activeMenu = $activeMenu ?? 'dashboard';


/* ==================================================
   SIDEBAR MENU CONFIGURATION
================================================== */

$customerMenuGroups = [

    [
        'title' => 'OVERVIEW',

        'items' => [

            [
                'key' => 'dashboard',
                'label' => 'Dashboard',
                'icon' => 'bi-grid-1x2',
                'url' => customerUrl('dashboard.php'),
                'enabled' => true
            ]

        ]
    ],

    [
        'title' => 'SHOPPING',

        'items' => [

            [
                'key' => 'orders',
                'label' => 'My Orders',
                'icon' => 'bi-bag-check',
                'url' => customerUrl('orders/list.php'),
                'enabled' => false
            ],

            [
                'key' => 'rentals',
                'label' => 'My Rentals',
                'icon' => 'bi-calendar-check',
                'url' => customerUrl('rentals/list.php'),
                'enabled' => false
            ],

            [
                'key' => 'wishlist',
                'label' => 'My Wishlist',
                'icon' => 'bi-heart',
                'url' => BASE_URL . 'wishlist.php',
                'enabled' => false
            ],

            [
                'key' => 'cart',
                'label' => 'Shopping Cart',
                'icon' => 'bi-cart3',
                'url' => BASE_URL . 'cart.php',
                'enabled' => false
            ],

            [
                'key' => 'reviews',
                'label' => 'My Reviews',
                'icon' => 'bi-star',
                'url' => customerUrl('reviews/list.php'),
                'enabled' => false
            ]

        ]
    ],

    [
        'title' => 'MY ACCOUNT',

        'items' => [

            [
                'key' => 'profile',
                'label' => 'My Profile',
                'icon' => 'bi-person-circle',
                'url' => customerUrl('profile.php'),
                'enabled' => true
            ],

            [
                'key' => 'addresses',
                'label' => 'My Addresses',
                'icon' => 'bi-geo-alt',
                'url' => customerUrl('addresses/list.php'),
                'enabled' => true
            ],

            [
                'key' => 'change-password',
                'label' => 'Change Password',
                'icon' => 'bi-shield-lock',
                'url' => customerUrl('change-password.php'),
                'enabled' => true
            ],

            [
                'key' => 'notifications',
                'label' => 'Notifications',
                'icon' => 'bi-bell',
                'url' => customerUrl('notifications.php'),
                'enabled' => false
            ]

        ]
    ],

    [
        'title' => 'SUPPORT',

        'items' => [

            [
                'key' => 'help',
                'label' => 'Help & Support',
                'icon' => 'bi-headset',
                'url' => customerUrl('help-support.php'),
                'enabled' => false
            ]

        ]
    ]

];

?>

<!-- ==================================================
     MOBILE SIDEBAR OVERLAY
================================================== -->

<div class="customer-sidebar-overlay"
    id="customerSidebarOverlay"
    aria-hidden="true"
    hidden>
</div>


<!-- ==================================================
     CUSTOMER SIDEBAR
================================================== -->

<aside class="customer-sidebar"
    id="customerSidebar"
    aria-label="Customer account sidebar">


    <!-- ==============================================
         MOBILE SIDEBAR HEADER
    ============================================== -->

    <div class="customer-sidebar-mobile-header d-lg-none">

        <span>My Account</span>

        <button type="button"
            class="customer-sidebar-close"
            id="customerSidebarClose"
            aria-label="Close sidebar">

            <i class="bi bi-x-lg"></i>

        </button>

    </div>


    <!-- ==============================================
         CUSTOMER PROFILE INFORMATION
    ============================================== -->

    <div class="customer-sidebar-profile">

        <div class="customer-sidebar-avatar">

            <?= customerEscape(
                $sidebarCustomerInitials
            ) ?>

        </div>

        <div class="customer-sidebar-profile-info">

            <h5>

                <?= customerEscape(
                    $sidebarCustomerName
                ) ?>

            </h5>

            <p>

                <?= customerEscape(
                    $sidebarCustomerEmail
                ) ?>

            </p>

            <span class="customer-account-badge">

                <i class="bi bi-person"></i>

                Customer Account

            </span>

        </div>

    </div>


    <!-- ==============================================
         SIDEBAR NAVIGATION
    ============================================== -->

    <nav class="customer-sidebar-navigation"
        aria-label="Account navigation">

        <?php foreach ($customerMenuGroups as $group): ?>

            <div class="customer-sidebar-group">

                <!-- Menu Group Title -->

                <div class="customer-sidebar-heading">

                    <?= customerEscape(
                        $group['title']
                    ) ?>

                </div>


                <!-- Menu Items -->

                <ul class="customer-sidebar-menu">

                    <?php foreach ($group['items'] as $item): ?>

                        <?php

                        $isActive =
                            $activeMenu === $item['key'];

                        ?>

                        <li class="customer-sidebar-menu-item">

                            <?php if ($item['enabled']): ?>


                                <!-- Enabled Menu Item -->

                                <a href="<?= customerEscape(
                                                $item['url']
                                            ) ?>"
                                    class="customer-sidebar-link
                                   <?= $isActive ? 'active' : '' ?>"
                                    <?= $isActive
                                        ? 'aria-current="page"'
                                        : '' ?>>

                                    <i class="bi <?= customerEscape(
                                                        $item['icon']
                                                    ) ?>"></i>

                                    <span>

                                        <?= customerEscape(
                                            $item['label']
                                        ) ?>

                                    </span>

                                    <?php if ($isActive): ?>

                                        <i class="bi bi-chevron-right
                                                  customer-menu-arrow">
                                        </i>

                                    <?php endif; ?>

                                </a>


                            <?php else: ?>


                                <!-- Upcoming Menu Item -->

                                <span class="customer-sidebar-link
                                             customer-menu-disabled"
                                    aria-disabled="true"
                                    title="Coming soon">

                                    <i class="bi <?= customerEscape(
                                                        $item['icon']
                                                    ) ?>"></i>

                                    <span>

                                        <?= customerEscape(
                                            $item['label']
                                        ) ?>

                                    </span>

                                    <small class="customer-coming-soon">

                                        Soon

                                    </small>

                                </span>


                            <?php endif; ?>

                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endforeach; ?>

    </nav>


    <!-- ==============================================
         SIDEBAR BOTTOM SECTION
    ============================================== -->

    <div class="customer-sidebar-bottom">


        <!-- Continue Shopping -->

        <a href="<?= customerEscape(BASE_URL) ?>"
            class="customer-sidebar-link
                  customer-sidebar-shopping">

            <i class="bi bi-shop"></i>

            <span>Continue Shopping</span>

            <i class="bi bi-arrow-up-right
                      customer-menu-arrow">
            </i>

        </a>


        <!-- Secure Logout -->

        <form method="POST"
            action="<?= customerEscape(
                        customerUrl('logout.php')
                    ) ?>"
            class="customer-sidebar-logout-form">

            <?= customerCsrfField() ?>

            <button type="submit"
                class="customer-sidebar-link
                           customer-sidebar-logout">

                <i class="bi bi-box-arrow-right"></i>

                <span>Logout</span>

            </button>

        </form>


        <!-- Copyright -->

        <div class="customer-sidebar-copyright">

            &copy; <?= date('Y') ?> ClothOnRent

        </div>

    </div>

</aside>