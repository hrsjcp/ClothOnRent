<?php

declare(strict_types=1);


/* ==================================================
   CUSTOMER AUTHENTICATION
================================================== */

require_once __DIR__ . '/includes/auth.php';
require_once ROOT_PATH . '/includes/wishlist-common.php';


/* ==================================================
   PAGE CONFIGURATION
================================================== */

$pageTitle = 'My Dashboard';

$pageDescription =
    'Manage your ClothOnRent customer account.';

$activeMenu = 'dashboard';

$bodyClass = 'customer-page customer-dashboard-page';


/* ==================================================
   INITIALIZE DASHBOARD STATISTICS
================================================== */

// These modules will be integrated later.
$totalOrders = null;
$totalRentals = null;
$totalWishlist = null;
$recentWishlist = [];
$wishlistPreviewError = false;
try {
    $totalWishlist = wishlistGetCount($customerId);
    $recentWishlist = wishlistGetAll($customerId, 1, 4)['products'];
} catch (Throwable $e) {
    $wishlistPreviewError = true;
    error_log('Dashboard wishlist: ' . $e->getMessage());
}

// Address count will be fetched from the database.
$totalAddresses = null;


/* ==================================================
   FETCH CUSTOMER STATISTICS
================================================== */

try {

    $totalAddresses = (int) customerQuery(
        "SELECT COUNT(*)
         FROM customer_addresses
         WHERE user_id = ?",
        [$customerId]
    )->fetchColumn();
} catch (Throwable $e) {

    error_log(
        'Customer dashboard statistics error: '
            . $e->getMessage()
    );
}


/* ==================================================
   CUSTOMER INFORMATION
================================================== */

$customerName = (string) $customer['name'];

$customerEmail = (string) $customer['email'];

$customerMobile = (string) (
    $customer['mobile'] ?? ''
);

$customerInitials = customerInitials(
    $customerName
);

$customerMemberSince = customerFormatDate(
    $customer['created_at'] ?? null,
    'F Y'
);

$customerLastLogin = customerFormatDate(
    $customer['last_login_at'] ?? null,
    'd M Y, h:i A'
);


/* ==================================================
   GET CUSTOMER FIRST NAME
================================================== */

$customerNameParts = preg_split(
    '/\s+/u',
    trim($customerName),
    -1,
    PREG_SPLIT_NO_EMPTY
);

$customerFirstName =
    $customerNameParts[0] ?? 'Customer';


/* ==================================================
   DASHBOARD STATISTICS CONFIGURATION
================================================== */

$dashboardStats = [

    [
        'title' => 'My Orders',
        'value' => $totalOrders,
        'icon' => 'bi-bag-check',
        'class' => 'orders',
        'available' => false
    ],

    [
        'title' => 'My Rentals',
        'value' => $totalRentals,
        'icon' => 'bi-calendar-check',
        'class' => 'rentals',
        'available' => false
    ],

    [
        'title' => 'My Wishlist',
        'value' => $totalWishlist,
        'icon' => 'bi-heart',
        'class' => 'wishlist',
        'available' => $totalWishlist !== null
    ],

    [
        'title' => 'Saved Addresses',
        'value' => $totalAddresses,
        'icon' => 'bi-geo-alt',
        'class' => 'addresses',
        'available' => $totalAddresses !== null
    ]

];


/* ==================================================
   QUICK ACTIONS CONFIGURATION
================================================== */

$quickActions = [
    [
        'title' => 'My Wishlist',
        'description' => 'Explore your saved outfits',
        'icon' => 'bi-heart',
        'url' => wishlistUrl()
    ],

    [
        'title' => 'My Profile',
        'description' => 'View your account information',
        'icon' => 'bi-person-circle',
        'url' => customerUrl('profile.php')
    ],

    [
        'title' => 'Edit Profile',
        'description' => 'Update your personal details',
        'icon' => 'bi-pencil-square',
        'url' => customerUrl('edit-profile.php')
    ],

    [
        'title' => 'Manage Addresses',
        'description' => 'Manage your delivery addresses',
        'icon' => 'bi-geo-alt',
        'url' => customerUrl('addresses/list.php')
    ],

    [
        'title' => 'Change Password',
        'description' => 'Update your account password',
        'icon' => 'bi-shield-lock',
        'url' => customerUrl('change-password.php')
    ]

];


/* ==================================================
   LOAD COMMON LAYOUT
================================================== */

require __DIR__ . '/includes/header.php';

require __DIR__ . '/includes/navbar.php';

?>


<!-- ==================================================
     CUSTOMER LAYOUT
================================================== -->

<div class="customer-layout">


    <!-- Customer Sidebar -->

    <?php require __DIR__ . '/includes/sidebar.php'; ?>


    <!-- ==============================================
         MAIN DASHBOARD CONTENT
    ============================================== -->

    <main class="customer-main-content">


        <!-- Flash Messages -->

        <?php customerShowFlash(); ?>


        <!-- ==========================================
             PAGE HEADING
        ========================================== -->

        <div class="customer-page-heading">

            <div>

                <h1>My Dashboard</h1>

                <p>

                    Manage your account, orders,
                    rentals and personal information.

                </p>

            </div>

            <div>

                <a href="<?= customerEscape(BASE_URL) ?>"
                    class="customer-btn-outline">

                    <i class="bi bi-bag"></i>

                    Continue Shopping

                </a>

            </div>

        </div>


        <!-- ==========================================
             WELCOME BANNER
        ========================================== -->

        <div class="customer-welcome-card">

            <div class="row align-items-center">

                <div class="col-md-9">

                    <span class="d-inline-block mb-3"
                        style="color: #d8b58d;
                                 font-size: 12px;">

                        <i class="bi bi-stars me-1"></i>

                        YOUR PERSONAL FASHION SPACE

                    </span>

                    <h2>

                        Welcome back,
                        <?= customerEscape(
                            $customerFirstName
                        ) ?>!

                    </h2>

                    <p>

                        Discover beautiful outfits for
                        every occasion. Explore clothing
                        collections directly from owners,
                        find your favourite styles and
                        enjoy a new way to shop and rent.

                    </p>

                    <a href="<?= customerEscape(BASE_URL) ?>"
                        class="customer-btn-secondary">

                        <i class="bi bi-bag-heart"></i>

                        Explore Collection

                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

                <div class="col-md-3
                            d-none d-md-flex
                            justify-content-center">

                    <i class="bi bi-bag-heart"
                        aria-hidden="true"
                        style="font-size: 95px;
                              color: rgba(216,181,141,0.25);">
                    </i>

                </div>

            </div>

        </div>


        <!-- ==========================================
             DASHBOARD STATISTICS
        ========================================== -->

        <div class="row g-3 mb-4">

            <?php foreach ($dashboardStats as $stat): ?>

                <div class="col-6 col-xl-3">

                    <div class="customer-stat-card">

                        <div class="customer-stat-icon
                                    <?= customerEscape(
                                        $stat['class']
                                    ) ?>">

                            <i class="bi <?= customerEscape(
                                                $stat['icon']
                                            ) ?>"></i>

                        </div>

                        <div class="customer-stat-content">

                            <h3>

                                <?= $stat['available']
                                    ? number_format(
                                        (int) $stat['value']
                                    )
                                    : '&mdash;' ?>

                            </h3>

                            <p>

                                <?= customerEscape(
                                    $stat['title']
                                ) ?>

                            </p>

                            <?php if (!$stat['available']): ?>

                                <small class="text-muted"
                                    style="font-size: 10px;">

                                    <?= in_array($stat['class'], ['addresses', 'wishlist'], true)
                                        ? 'Unavailable'
                                        : 'Coming soon' ?>

                                </small>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>


        <!-- ==========================================
             QUICK ACTIONS
        ========================================== -->

        <div class="customer-card mb-4">

            <div class="customer-card-header">

                <div>

                    <h4>

                        <i class="bi bi-lightning-charge me-2"></i>

                        Quick Actions

                    </h4>

                    <p class="text-muted small mb-0 mt-2">

                        Easily manage your customer account.

                    </p>

                </div>

            </div>

            <div class="row g-3">

                <?php foreach ($quickActions as $action): ?>

                    <div class="col-md-6">

                        <a href="<?= customerEscape(
                                        $action['url']
                                    ) ?>"
                            class="customer-quick-action">

                            <div class="customer-quick-action-icon">

                                <i class="bi <?= customerEscape(
                                                    $action['icon']
                                                ) ?>"></i>

                            </div>

                            <div class="customer-quick-action-content">

                                <h6>

                                    <?= customerEscape(
                                        $action['title']
                                    ) ?>

                                </h6>

                                <p>

                                    <?= customerEscape(
                                        $action['description']
                                    ) ?>

                                </p>

                            </div>

                            <i class="bi bi-chevron-right
                                      customer-quick-action-arrow">
                            </i>

                        </a>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>


        <section class="customer-card mb-4">
            <div class="customer-card-header flex-wrap gap-2">
                <div><h4><i class="bi bi-heart me-2"></i>Recently Saved</h4><p class="text-muted small mb-0 mt-2">Your latest wishlist additions.</p></div>
                <a class="customer-btn-outline" href="<?= customerEscape(wishlistUrl()) ?>">View Wishlist <i class="bi bi-arrow-right"></i></a>
            </div>
            <?php if ($wishlistPreviewError): ?>
                <p class="text-muted">Unable to load saved products. Please try again later.</p>
            <?php elseif (!$recentWishlist): ?>
                <div class="customer-empty-state"><div class="customer-empty-icon"><i class="bi bi-heart"></i></div><h4>Your wishlist is empty</h4><p>Save outfits you love while browsing.</p><a class="customer-btn-outline" href="<?= customerEscape(productCatalogueUrl()) ?>">Explore Collection</a></div>
            <?php else: ?>
                <div class="customer-wishlist-preview">
                <?php foreach ($recentWishlist as $savedProduct): ?>
                    <?php $available = !empty($savedProduct['wishlist_is_available']); ?>
                    <article class="customer-wishlist-preview-card">
                        <a href="<?= customerEscape($available ? productDetailsUrl((int) $savedProduct['id']) : wishlistUrl()) ?>">
                            <img loading="lazy" width="600" height="750" src="<?= customerEscape(productImageUrl($savedProduct['primary_image'] ?? null)) ?>" alt="<?= customerEscape($savedProduct['name']) ?>">
                            <div class="customer-wishlist-preview-body">
                                <h5><?= customerEscape($savedProduct['name']) ?></h5>
                                <?php if ($available): ?>
                                    <?php if (productCanBuy($savedProduct)): ?><p><?= customerEscape(productMoney($savedProduct['selling_price'])) ?> · Buy</p><?php endif; ?>
                                    <?php if (productCanRent($savedProduct)): ?><p><?= customerEscape(productMoney($savedProduct['rent_per_day'])) ?> / day</p><?php endif; ?>
                                <?php else: ?><p>Currently unavailable</p><?php endif; ?>
                                <small>Saved <?= customerEscape(wishlistFormatAddedDate($savedProduct['wishlist_added_at'] ?? null)) ?></small>
                            </div>
                        </a>
                    </article>
                <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- ==========================================
             ORDERS AND RENTALS SECTION
        ========================================== -->

        <div class="row g-4 mb-4">


            <!-- Recent Orders -->

            <div class="col-xl-6">

                <div class="customer-card h-100">

                    <div class="customer-card-header">

                        <h4>

                            <i class="bi bi-bag-check me-2"></i>

                            Recent Orders

                        </h4>

                        <span class="badge bg-light text-secondary">

                            Coming Soon

                        </span>

                    </div>

                    <div class="customer-empty-state">

                        <div class="customer-empty-icon">

                            <i class="bi bi-bag"></i>

                        </div>

                        <h4>Your Orders</h4>

                        <p>

                            Once the shopping module is
                            available, you will be able
                            to track your purchases here.

                        </p>

                        <a href="<?= customerEscape(BASE_URL) ?>"
                            class="customer-btn-outline">

                            Explore Collection

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </div>

            </div>


            <!-- Recent Rentals -->

            <div class="col-xl-6">

                <div class="customer-card h-100">

                    <div class="customer-card-header">

                        <h4>

                            <i class="bi bi-calendar-check me-2"></i>

                            Recent Rentals

                        </h4>

                        <span class="badge bg-light text-secondary">

                            Coming Soon

                        </span>

                    </div>

                    <div class="customer-empty-state">

                        <div class="customer-empty-icon">

                            <i class="bi bi-calendar-heart"></i>

                        </div>

                        <h4>Your Rental Bookings</h4>

                        <p>

                            Once rental booking is available,
                            you will be able to manage your
                            upcoming and previous rentals here.

                        </p>

                        <a href="<?= customerEscape(BASE_URL) ?>"
                            class="customer-btn-outline">

                            Explore Collection

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </div>

            </div>

        </div>


        <!-- ==========================================
             ACCOUNT OVERVIEW
        ========================================== -->

        <div class="customer-card mb-4">

            <div class="customer-card-header">

                <div>

                    <h4>

                        <i class="bi bi-person-circle me-2"></i>

                        Account Overview

                    </h4>

                    <p class="text-muted small mb-0 mt-2">

                        Your personal account information.

                    </p>

                </div>

                <a href="<?= customerEscape(
                                customerUrl('profile.php')
                            ) ?>"
                    class="customer-btn-outline">

                    View Profile

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

            <div class="row g-4 align-items-center">


                <!-- Customer Profile Summary -->

                <div class="col-lg-4">

                    <div class="text-center">

                        <div class="customer-profile-avatar">

                            <?= customerEscape(
                                $customerInitials
                            ) ?>

                        </div>

                        <h5>

                            <?= customerEscape(
                                $customerName
                            ) ?>

                        </h5>

                        <p class="text-muted small">

                            ClothOnRent Customer

                        </p>

                        <span class="customer-status-badge
                                     customer-status-active">

                            <i class="bi bi-check-circle"></i>

                            Active Account

                        </span>

                    </div>

                </div>


                <!-- Customer Information -->

                <div class="col-lg-8">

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
                                        $customerName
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
                                        $customerEmail
                                    ) ?>

                                </span>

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

                                    <?= customerEscape(
                                        $customerMobile !== ''
                                            ? $customerMobile
                                            : 'Not provided'
                                    ) ?>

                                </span>

                            </div>

                        </div>


                        <!-- Member Since -->

                        <div class="col-md-6">

                            <div class="customer-profile-detail">

                                <span class="customer-profile-detail-label">

                                    <i class="bi bi-calendar3 me-1"></i>

                                    Member Since

                                </span>

                                <span class="customer-profile-detail-value">

                                    <?= customerEscape(
                                        $customerMemberSince
                                    ) ?>

                                </span>

                            </div>

                        </div>


                        <!-- Account Type -->

                        <div class="col-md-6">

                            <div class="customer-profile-detail">

                                <span class="customer-profile-detail-label">

                                    <i class="bi bi-person-badge me-1"></i>

                                    Account Type

                                </span>

                                <span class="customer-profile-detail-value">

                                    Customer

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

                                    <?= customerEscape(
                                        $customerLastLogin
                                    ) ?>

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- ==========================================
             ACCOUNT SECURITY INFORMATION
        ========================================== -->

        <div class="customer-card">

            <div class="d-flex
                        align-items-center
                        flex-wrap
                        gap-3">

                <div class="customer-quick-action-icon">

                    <i class="bi bi-shield-check"></i>

                </div>

                <div class="flex-grow-1">

                    <h6 class="mb-1">

                        Keep your account secure

                    </h6>

                    <p class="text-muted small mb-0">

                        Use a strong, unique password
                        and never share your login
                        credentials with anyone.

                    </p>

                </div>

                <a href="<?= customerEscape(
                                customerUrl('change-password.php')
                            ) ?>"
                    class="customer-btn-outline">

                    <i class="bi bi-shield-lock"></i>

                    Change Password

                </a>

            </div>

        </div>


    </main>

</div>


<!-- ==================================================
     CUSTOMER FOOTER
================================================== -->

<?php require __DIR__ . '/includes/footer.php'; ?>