<?php

/* ==================================================
   LOAD CUSTOMER COMMON FUNCTIONS
================================================== */

require_once __DIR__ . '/common.php';


/* ==================================================
   CUSTOMER AUTHENTICATION INFORMATION

   Protected pages already provide $customer
   through auth.php.

   Guest pages display the guest navigation.
================================================== */

$navbarCustomer = $customer ?? null;

$navbarLoggedIn = is_array($navbarCustomer)
    && !empty($navbarCustomer['id'])
    && !empty($_SESSION['customer_id'])
    && (int) $navbarCustomer['id']
    === (int) $_SESSION['customer_id'];

$navbarCustomerName = '';

$navbarCustomerEmail = '';

$navbarCustomerInitials = 'C';

if ($navbarLoggedIn) {

    $navbarCustomerName =
        (string) ($navbarCustomer['name'] ?? '');

    $navbarCustomerEmail =
        (string) ($navbarCustomer['email'] ?? '');

    $navbarCustomerInitials = customerInitials(
        $navbarCustomerName
    );
}

$navbarWishlistCount = null;
if ($navbarLoggedIn) {
    require_once ROOT_PATH . '/includes/wishlist-common.php';
    try {
        $navbarWishlistCount = wishlistGetCount((int) $navbarCustomer['id']);
    } catch (Throwable $e) {
        error_log('Customer navbar wishlist: ' . $e->getMessage());
    }
}
?>

<!-- ==================================================
     CUSTOMER NAVBAR
================================================== -->

<header class="customer-navbar">

    <nav class="navbar navbar-expand-lg">

        <div class="container-fluid customer-navbar-container">


            <!-- ==========================================
                 LEFT SECTION
            ========================================== -->

            <div class="d-flex align-items-center gap-3">


                <!-- Mobile Sidebar Toggle -->

                <?php if ($navbarLoggedIn): ?>

                    <button type="button"
                        class="customer-sidebar-toggle d-lg-none"
                        id="customerSidebarToggle"
                        aria-label="Toggle sidebar"
                        aria-controls="customerSidebar"
                        aria-expanded="false">

                        <i class="bi bi-list"></i>

                    </button>

                <?php endif; ?>


                <!-- Website Logo -->

                <a href="<?= customerEscape(BASE_URL) ?>"
                    class="customer-brand text-decoration-none">

                    ClothOnRent<span>.</span>

                </a>


                <!-- Account Label -->

                <?php if ($navbarLoggedIn): ?>

                    <div class="customer-navbar-divider
                                d-none d-md-block">
                    </div>

                    <span class="customer-navbar-label
                                 d-none d-md-inline">

                        My Account

                    </span>

                <?php endif; ?>

            </div>


            <!-- ==========================================
                 RIGHT SECTION
            ========================================== -->

            <div class="customer-navbar-actions
                        d-flex align-items-center gap-3">


                <!-- Continue Shopping -->

                <a href="<?= customerEscape(BASE_URL) ?>"
                    class="customer-shopping-link">

                    <i class="bi bi-bag"></i>

                    <span class="d-none d-md-inline">

                        Continue Shopping

                    </span>

                </a>


                <?php if ($navbarLoggedIn): ?>


                    <!-- ==================================
                         LOGGED-IN CUSTOMER
                    ================================== -->

                    <div class="customer-navbar-divider">
                    </div>


                    <a href="<?= customerEscape(wishlistUrl()) ?>" class="customer-navbar-wishlist" aria-label="My Wishlist">
                        <i class="bi bi-heart" aria-hidden="true"></i>
                        <span class="customer-wishlist-count" data-wishlist-count><?= $navbarWishlistCount === null ? '—' : (int) $navbarWishlistCount ?></span>
                    </a>
                    <!-- Customer Profile Dropdown -->

                    <div class="dropdown customer-profile-dropdown">

                        <button type="button"
                            class="customer-profile-button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">


                            <!-- Profile Avatar -->

                            <div class="customer-navbar-avatar">

                                <?= customerEscape(
                                    $navbarCustomerInitials
                                ) ?>

                            </div>


                            <!-- Customer Name -->

                            <div class="customer-navbar-user
                                        d-none d-md-block">

                                <span class="customer-navbar-name">

                                    <?= customerEscape(
                                        $navbarCustomerName
                                    ) ?>

                                </span>

                                <small>

                                    Customer

                                </small>

                            </div>


                            <!-- Dropdown Icon -->

                            <i class="bi bi-chevron-down
                                      customer-dropdown-arrow">
                            </i>

                        </button>


                        <!-- Dropdown Menu -->

                        <ul class="dropdown-menu
                                   dropdown-menu-end
                                   customer-account-dropdown">


                            <!-- Customer Information -->

                            <li>

                                <div class="customer-dropdown-header">

                                    <div class="customer-dropdown-avatar">

                                        <?= customerEscape(
                                            $navbarCustomerInitials
                                        ) ?>

                                    </div>

                                    <div class="customer-dropdown-user">

                                        <strong>

                                            <?= customerEscape(
                                                $navbarCustomerName
                                            ) ?>

                                        </strong>

                                        <small>

                                            <?= customerEscape(
                                                $navbarCustomerEmail
                                            ) ?>

                                        </small>

                                    </div>

                                </div>

                            </li>


                            <li>
                                <hr class="dropdown-divider">
                            </li>


                            <!-- Dashboard -->

                            <li>

                                <a class="dropdown-item"
                                    href="<?= customerEscape(
                                                customerUrl('dashboard.php')
                                            ) ?>">

                                    <i class="bi bi-grid"></i>

                                    <span>My Dashboard</span>

                                </a>

                            </li>


                            <!-- My Profile -->

                            <li>

                                <a class="dropdown-item"
                                    href="<?= customerEscape(
                                                customerUrl('profile.php')
                                            ) ?>">

                                    <i class="bi bi-person-circle"></i>

                                    <span>My Profile</span>

                                </a>

                            </li>


                            <li><a class="dropdown-item" href="<?= customerEscape(wishlistUrl()) ?>"><i class="bi bi-heart"></i><span>My Wishlist</span></a></li>
                            <!-- My Addresses -->

                            <li>

                                <a class="dropdown-item"
                                    href="<?= customerEscape(
                                                customerUrl('addresses/list.php')
                                            ) ?>">

                                    <i class="bi bi-geo-alt"></i>

                                    <span>My Addresses</span>

                                </a>

                            </li>


                            <!-- Change Password -->

                            <li>

                                <a class="dropdown-item"
                                    href="<?= customerEscape(
                                                customerUrl('change-password.php')
                                            ) ?>">

                                    <i class="bi bi-shield-lock"></i>

                                    <span>Change Password</span>

                                </a>

                            </li>


                            <li>
                                <hr class="dropdown-divider">
                            </li>


                            <!-- Secure Logout -->

                            <li>

                                <form method="POST"
                                    action="<?= customerEscape(
                                                customerUrl('logout.php')
                                            ) ?>"
                                    class="customer-logout-form">

                                    <?= customerCsrfField() ?>

                                    <button type="submit"
                                        class="dropdown-item
                                                   customer-logout-button">

                                        <i class="bi bi-box-arrow-right"></i>

                                        <span>Logout</span>

                                    </button>

                                </form>

                            </li>

                        </ul>

                    </div>


                <?php else: ?>


                    <!-- ==================================
                         GUEST CUSTOMER
                    ================================== -->

                    <a href="<?= customerEscape(
                                    customerUrl('login.php')
                                ) ?>"
                        class="customer-navbar-login">

                        <i class="bi bi-box-arrow-in-right"></i>

                        <span>Login</span>

                    </a>


                    <a href="<?= customerEscape(
                                    customerUrl('register.php')
                                ) ?>"
                        class="customer-navbar-register">

                        <i class="bi bi-person-plus"></i>

                        <span>Create Account</span>

                    </a>


                <?php endif; ?>

            </div>

        </div>

    </nav>

</header>