<?php

/* ==========================================================
   CLOTHONRENT - PUBLIC NAVBAR
   File: includes/navbar.php
========================================================== */

require_once __DIR__ . '/../config/config.php';
require_once ROOT_PATH . '/includes/session.php';
require_once ROOT_PATH . '/includes/product-common.php';
require_once ROOT_PATH . '/customer/includes/common.php';
require_once ROOT_PATH . '/includes/wishlist-common.php';


/* ==========================================================
   1. CUSTOMER SESSION
========================================================== */

$publicCustomer = customerCurrentUser();

$isLoggedIn = $publicCustomer !== null;

$userName = $publicCustomer['name'] ?? 'Customer';

$firstName = explode(' ', trim($userName))[0];

$activeMenu = $activeMenu ?? '';


/* ==========================================================
   2. CART AND WISHLIST COUNTERS
========================================================== */

$navbarCartCount = $isLoggedIn
    ? max(0, (int) ($_SESSION['cart_count'] ?? 0))
    : 0;

$navbarWishlistCount = 0;
try {
    if ($isLoggedIn) { $navbarWishlistCount = wishlistGetCount((int) $publicCustomer['id']); }
} catch (Throwable $e) { error_log('Wishlist counter: ' . $e->getMessage()); }


/* ==========================================================
   3. CURRENT SEARCH AND FILTERS
========================================================== */

$navbarSearch = isset($_GET['search'])
    && is_string($_GET['search'])
    ? trim($_GET['search'])
    : '';

$navbarListingType = isset($_GET['listing_type'])
    && is_string($_GET['listing_type'])
    ? $_GET['listing_type']
    : '';

$navbarCategoryId = isset($_GET['category_id'])
    && is_scalar($_GET['category_id'])
    ? max(0, (int) $_GET['category_id'])
    : 0;

$navbarSubcategoryId = isset($_GET['subcategory_id'])
    && is_scalar($_GET['subcategory_id'])
    ? max(0, (int) $_GET['subcategory_id'])
    : 0;

$navbarCurrentPage = basename(
    $_SERVER['SCRIPT_NAME'] ?? ''
);

$navbarIsCatalogue = $navbarCurrentPage === 'products.php';

$navbarIsHome = $navbarCurrentPage === 'index.php';


/* ==========================================================
   4. FETCH DYNAMIC CATEGORIES
========================================================== */

$navbarCategories = [];

$navbarSubcategories = [];

$navbarCategoryGroups = [];

try {

    $navbarCategories = productGetCategories();

    $navbarSubcategories = productGetSubcategories();

    foreach ($navbarSubcategories as $subcategory) {

        $parentId = (int) $subcategory['category_id'];

        $navbarCategoryGroups[$parentId][] = $subcategory;
    }
} catch (Throwable $exception) {

    error_log(
        'ClothOnRent Navbar Error: '
            . $exception->getMessage()
    );
}


/* ==========================================================
   5. CATEGORY ICON CONFIGURATION
========================================================== */

$navbarCategoryIcons = [

    'men' => 'bi-person-standing',

    'women' => 'bi-person-standing-dress',

    'kids' => 'bi-emoji-smile',

    'accessories' => 'bi-handbag',

    'unisex' => 'bi-people'

];


/* ==========================================================
   6. FEATURE AVAILABILITY
========================================================== */

/*
 * Enable these features only after their complete
 * functionality has been developed.
 */

$navbarCartEnabled = false;

$navbarWishlistEnabled = true;


/* ==========================================================
   7. LOGO CONFIGURATION
========================================================== */

$navbarLogoPath = 'assets/images/logo.png';

$navbarHasLogo = is_file(
    ROOT_PATH . '/' . $navbarLogoPath
);

?>
<?php if (is_file(ROOT_PATH . '/assets/css/wishlist.css')): ?>
<link rel="stylesheet" href="<?= productEscape(productUrl('assets/css/wishlist.css') . '?v=' . filemtime(ROOT_PATH . '/assets/css/wishlist.css')) ?>">
<?php endif; ?>
<?php if (is_file(ROOT_PATH . '/assets/js/wishlist.js')): ?>
<script defer src="<?= productEscape(productUrl('assets/js/wishlist.js') . '?v=' . filemtime(ROOT_PATH . '/assets/js/wishlist.js')) ?>"></script>
<?php endif; ?>



<header class="cor-public-header">


    <!-- ==================================================
         8. TOP PROMOTIONAL BANNER
    =================================================== -->

    <div class="cor-top-banner">

        <div class="container-fluid">

            <div class="cor-top-banner-content">

                <i class="bi bi-stars" aria-hidden="true"></i>

                <span>

                    Rent Smart. Dress Better. Spend Less.

                </span>

                <a href="<?= productEscape(
                                productCatalogueUrl([
                                    'listing_type' => 'rent'
                                ])
                            ) ?>">

                    Explore Rentals

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

        </div>

    </div>


    <!-- ==================================================
         9. MAIN HEADER
    =================================================== -->

    <div class="main-header">

        <div class="container-fluid cor-header-container">

            <div class="cor-header-layout">


                <!-- WEBSITE LOGO -->

                <div class="cor-brand-wrapper">

                    <a
                        href="<?= productEscape(BASE_URL) ?>"
                        class="website-logo"
                        aria-label="ClothOnRent homepage">

                        <?php if ($navbarHasLogo): ?>

                            <img
                                src="<?= productEscape(
                                            productUrl($navbarLogoPath)
                                        ) ?>"
                                alt="ClothOnRent"
                                class="cor-logo-image">

                        <?php else: ?>

                            <div class="cor-logo-icon">

                                <i class="bi bi-bag-heart"></i>

                            </div>

                            <div class="cor-logo-text">

                                <span class="cor-logo-name">

                                    Cloth<span>OnRent</span>

                                </span>

                                <small class="website-tagline">

                                    RENT. WEAR. REPEAT.

                                </small>

                            </div>

                        <?php endif; ?>

                    </a>

                </div>


                <!-- DESKTOP PRODUCT SEARCH -->

                <div class="cor-desktop-search">

                    <form
                        action="<?= productEscape(
                                    productCatalogueUrl()
                                ) ?>"
                        method="GET"
                        class="navbar-search-form"
                        role="search"
                        aria-label="Search clothing products">

                        <input
                            type="search"
                            name="search"
                            class="navbar-search-input"
                            placeholder="Search sherwani, lehenga, saree..."
                            value="<?= productEscape($navbarSearch) ?>"
                            maxlength="150"
                            aria-label="Search products">

                        <button
                            type="submit"
                            class="navbar-search-btn"
                            aria-label="Submit product search">

                            <i class="bi bi-search"></i>

                        </button>

                    </form>

                </div>


                <!-- HEADER ACTIONS -->

                <div class="header-actions">


                    <!-- CUSTOMER ACCOUNT -->

                    <div class="dropdown cor-account-wrapper">

                        <button
                            type="button"
                            class="header-action account-button"
                            id="publicAccountDropdown"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                            <span class="action-icon-wrapper">

                                <i class="bi bi-person-circle"></i>

                            </span>

                            <span class="action-label">

                                <?= $isLoggedIn
                                    ? productEscape($firstName)
                                    : 'Account' ?>

                            </span>

                        </button>


                        <div
                            class="dropdown-menu dropdown-menu-end
                                   account-dropdown cor-account-dropdown"
                            aria-labelledby="publicAccountDropdown">

                            <?php if ($isLoggedIn): ?>


                                <!-- LOGGED-IN CUSTOMER -->

                                <div class="cor-account-heading">

                                    <div class="cor-account-avatar">

                                        <?= productEscape(
                                            customerInitials($userName)
                                        ) ?>

                                    </div>

                                    <div>

                                        <strong>

                                            <?= productEscape($userName) ?>

                                        </strong>

                                        <small>Customer Account</small>

                                    </div>

                                </div>

                                <div class="dropdown-divider"></div>


                                <a
                                    class="dropdown-item"
                                    href="<?= productEscape(
                                                customerUrl('dashboard.php')
                                            ) ?>">

                                    <i class="bi bi-speedometer2"></i>

                                    My Dashboard

                                </a>


                                <a
                                    class="dropdown-item"
                                    href="<?= productEscape(
                                                customerUrl('profile.php')
                                            ) ?>">

                                    <i class="bi bi-person"></i>

                                    My Profile

                                </a>


                                <a
                                    class="dropdown-item"
                                    href="<?= productEscape(
                                                customerUrl('addresses/list.php')
                                            ) ?>">

                                    <i class="bi bi-geo-alt"></i>

                                    My Addresses

                                </a>


                                <a
                                    class="dropdown-item"
                                    href="<?= productEscape(
                                                customerUrl('change-password.php')
                                            ) ?>">

                                    <i class="bi bi-shield-lock"></i>

                                    Change Password

                                </a>


                                <div class="dropdown-divider"></div>


                                <span
                                    class="dropdown-item disabled"
                                    aria-disabled="true">

                                    <i class="bi bi-box-seam"></i>

                                    My Orders

                                    <small class="cor-coming-soon">

                                        Soon

                                    </small>

                                </span>


                                <span
                                    class="dropdown-item disabled"
                                    aria-disabled="true">

                                    <i class="bi bi-calendar-check"></i>

                                    My Rentals

                                    <small class="cor-coming-soon">

                                        Soon

                                    </small>

                                </span>


                                <div class="dropdown-divider"></div>


                                <!-- CUSTOMER LOGOUT -->

                                <form
                                    method="POST"
                                    action="<?= productEscape(
                                                customerUrl('logout.php')
                                            ) ?>"
                                    class="cor-logout-form">

                                    <?php customerCsrfField(); ?>

                                    <button
                                        type="submit"
                                        class="dropdown-item cor-logout-btn">

                                        <i class="bi bi-box-arrow-right"></i>

                                        Logout

                                    </button>

                                </form>


                            <?php else: ?>


                                <!-- GUEST CUSTOMER -->

                                <div class="cor-guest-account">

                                    <h6>Welcome to ClothOnRent</h6>

                                    <p>

                                        Login to access your account

                                        and enjoy a personalized

                                        shopping experience.

                                    </p>


                                    <a
                                        href="<?= productEscape(
                                                    customerUrl('login.php')
                                                ) ?>"
                                        class="cor-account-login-btn">

                                        <i class="bi bi-box-arrow-in-right"></i>

                                        Login

                                    </a>


                                    <a
                                        href="<?= productEscape(
                                                    customerUrl('register.php')
                                                ) ?>"
                                        class="cor-account-register-btn">

                                        Create Account

                                    </a>

                                </div>


                                <div class="dropdown-divider"></div>


                                <a
                                    class="dropdown-item"
                                    href="<?= productEscape(
                                                productUrl('seller/login.php')
                                            ) ?>">

                                    <i class="bi bi-shop"></i>

                                    Seller Login

                                </a>


                            <?php endif; ?>

                        </div>

                    </div>


                    <!-- WISHLIST -->

                    <?php if ($navbarWishlistEnabled): ?>

                        <a
                            href="<?= productEscape(
                                        $isLoggedIn
                                            ? wishlistUrl()
                                            : wishlistLoginUrl(wishlistUrl())
                                    ) ?>"
                            class="header-action">

                            <span class="action-icon-wrapper">

                                <i class="bi bi-heart"></i>

                                <span
                                    class="action-count"
                                    id="navbarWishlistCount" data-wishlist-count>

                                    <?= $navbarWishlistCount ?>

                                </span>

                            </span>

                            <span class="action-label">

                                Wishlist

                            </span>

                        </a>

                    <?php else: ?>

                        <button
                            type="button"
                            class="header-action cor-feature-disabled"
                            title="Wishlist coming soon"
                            aria-label="Wishlist coming soon"
                            disabled>

                            <span class="action-icon-wrapper">

                                <i class="bi bi-heart"></i>

                                <span
                                    class="action-count"
                                    id="navbarWishlistCount" data-wishlist-count>0</span>

                            </span>

                            <span class="action-label">

                                Wishlist

                            </span>

                        </button>

                    <?php endif; ?>


                    <!-- SHOPPING CART -->

                    <?php if ($navbarCartEnabled): ?>

                        <a
                            href="<?= productEscape(
                                        $isLoggedIn
                                            ? productUrl('cart.php')
                                            : customerUrl('login.php')
                                    ) ?>"
                            class="header-action">

                            <span class="action-icon-wrapper">

                                <i class="bi bi-bag"></i>

                                <span
                                    class="action-count"
                                    id="navbarCartCount">

                                    <?= $navbarCartCount ?>

                                </span>

                            </span>

                            <span class="action-label">

                                Cart

                            </span>

                        </a>

                    <?php else: ?>

                        <button
                            type="button"
                            class="header-action cor-feature-disabled"
                            title="Shopping cart coming soon"
                            aria-label="Shopping cart coming soon"
                            disabled>

                            <span class="action-icon-wrapper">

                                <i class="bi bi-bag"></i>

                                <span
                                    class="action-count"
                                    id="navbarCartCount">0</span>

                            </span>

                            <span class="action-label">

                                Cart

                            </span>

                        </button>

                    <?php endif; ?>


                    <!-- MOBILE MENU TOGGLE -->

                    <button
                        type="button"
                        class="cor-mobile-menu-btn d-lg-none"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#publicMobileMenu"
                        aria-controls="publicMobileMenu"
                        aria-label="Open navigation menu">

                        <i class="bi bi-list"></i>

                    </button>

                </div>

            </div>


            <!-- MOBILE PRODUCT SEARCH -->

            <div class="cor-mobile-search">

                <form
                    action="<?= productEscape(
                                productCatalogueUrl()
                            ) ?>"
                    method="GET"
                    class="navbar-search-form"
                    role="search"
                    aria-label="Search clothing products">

                    <input
                        type="search"
                        name="search"
                        class="navbar-search-input"
                        placeholder="Search clothes, brands and more..."
                        value="<?= productEscape($navbarSearch) ?>"
                        maxlength="150"
                        aria-label="Search products">

                    <button
                        type="submit"
                        class="navbar-search-btn"
                        aria-label="Submit product search">

                        <i class="bi bi-search"></i>

                    </button>

                </form>

            </div>

        </div>

    </div>


    <!-- ==================================================
         10. DESKTOP NAVIGATION
    =================================================== -->

    <nav
        class="main-navbar d-none d-lg-block"
        aria-label="Main navigation">

        <div class="container-fluid cor-header-container">

            <div class="cor-navbar-layout">


                <ul class="nav cor-navbar-links">


                    <!-- HOME -->

                    <li class="nav-item">

                        <a
                            class="nav-link <?= $navbarIsHome
                                                ? 'active'
                                                : '' ?>"
                            href="<?= productEscape(BASE_URL) ?>">

                            <i class="bi bi-house-door"></i>

                            Home

                        </a>

                    </li>


                    <!-- ALL PRODUCTS -->

                    <li class="nav-item">

                        <a
                            class="nav-link <?= (
                                                $navbarIsCatalogue
                                                && $navbarListingType === ''
                                                && $navbarCategoryId === 0
                                            ) ? 'active' : '' ?>"
                            href="<?= productEscape(
                                        productCatalogueUrl()
                                    ) ?>">

                            All Products

                        </a>

                    </li>


                    <!-- DYNAMIC CATEGORY DROPDOWNS -->

                    <?php foreach ($navbarCategories as $category): ?>

                        <?php

                        $categoryId = (int) $category['id'];

                        $categoryName = $category['name'];

                        $categoryKey = strtolower(
                            trim($categoryName)
                        );

                        $categoryIcon =
                            $navbarCategoryIcons[$categoryKey]
                            ?? 'bi-grid';

                        $categoryChildren =
                            $navbarCategoryGroups[$categoryId]
                            ?? [];

                        $categoryLink = productCatalogueUrl([

                            'category_id' => $categoryId

                        ]);

                        $categoryActive =
                            $navbarIsCatalogue
                            && $navbarCategoryId === $categoryId;

                        ?>

                        <?php if (!empty($categoryChildren)): ?>

                            <li class="nav-item dropdown">

                                <button
                                    type="button"
                                    class="nav-link dropdown-toggle
                                           <?= $categoryActive
                                                ? 'active'
                                                : '' ?>"
                                    id="navbarCategory<?= $categoryId ?>"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">

                                    <?= productEscape($categoryName) ?>

                                </button>


                                <ul
                                    class="dropdown-menu cor-category-dropdown"
                                    aria-labelledby="navbarCategory<?= $categoryId ?>">

                                    <li>

                                        <a
                                            class="dropdown-item
                                                   cor-view-category"
                                            href="<?= productEscape(
                                                        $categoryLink
                                                    ) ?>">

                                            <i class="bi <?= productEscape(
                                                                $categoryIcon
                                                            ) ?>"></i>

                                            View All

                                            <?= productEscape(
                                                $categoryName
                                            ) ?>

                                        </a>

                                    </li>


                                    <li>

                                        <hr class="dropdown-divider">

                                    </li>


                                    <?php foreach (
                                        $categoryChildren as $subcategory
                                    ): ?>

                                        <?php

                                        $subcategoryId =
                                            (int) $subcategory['id'];

                                        $subcategoryLink =
                                            productCatalogueUrl([

                                                'category_id' =>
                                                $categoryId,

                                                'subcategory_id' =>
                                                $subcategoryId

                                            ]);

                                        ?>

                                        <li>

                                            <a
                                                class="dropdown-item <?= (
                                                                            $navbarIsCatalogue
                                                                            && $navbarSubcategoryId
                                                                            === $subcategoryId
                                                                        ) ? 'active' : '' ?>"
                                                href="<?= productEscape(
                                                            $subcategoryLink
                                                        ) ?>">

                                                <?= productEscape(
                                                    $subcategory['name']
                                                ) ?>

                                            </a>

                                        </li>

                                    <?php endforeach; ?>

                                </ul>

                            </li>

                        <?php else: ?>

                            <li class="nav-item">

                                <a
                                    class="nav-link <?= $categoryActive
                                                        ? 'active'
                                                        : '' ?>"
                                    href="<?= productEscape(
                                                $categoryLink
                                            ) ?>">

                                    <?= productEscape($categoryName) ?>

                                </a>

                            </li>

                        <?php endif; ?>

                    <?php endforeach; ?>


                    <!-- RENT CLOTHES -->

                    <li class="nav-item">

                        <a
                            class="nav-link <?= (
                                                $navbarIsCatalogue
                                                && $navbarListingType === 'rent'
                                            ) ? 'active' : '' ?>"
                            href="<?= productEscape(
                                        productCatalogueUrl([
                                            'listing_type' => 'rent'
                                        ])
                                    ) ?>">

                            Rent Clothes

                        </a>

                    </li>


                    <!-- BUY CLOTHES -->

                    <li class="nav-item">

                        <a
                            class="nav-link <?= (
                                                $navbarIsCatalogue
                                                && $navbarListingType === 'sell'
                                            ) ? 'active' : '' ?>"
                            href="<?= productEscape(
                                        productCatalogueUrl([
                                            'listing_type' => 'sell'
                                        ])
                                    ) ?>">

                            Buy Clothes

                        </a>

                    </li>


                    <!-- NEW ARRIVALS -->

                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="<?= productEscape(
                                        productCatalogueUrl([
                                            'sort' => 'newest'
                                        ])
                                    ) ?>">

                            New Arrivals

                        </a>

                    </li>

                </ul>


                <!-- BECOME A SELLER -->

                <a
                    href="<?= productEscape(
                                productUrl('seller/register.php')
                            ) ?>"
                    class="become-seller-btn">

                    <i class="bi bi-shop"></i>

                    Become a Seller

                </a>

            </div>

        </div>

    </nav>

</header>


<!-- ======================================================
     11. MOBILE NAVIGATION OFFCANVAS
======================================================= -->

<div
    class="offcanvas offcanvas-start cor-mobile-offcanvas"
    tabindex="-1"
    id="publicMobileMenu"
    aria-labelledby="publicMobileMenuLabel">

    <div class="offcanvas-header">

        <div>

            <h5
                class="offcanvas-title"
                id="publicMobileMenuLabel">

                ClothOnRent

            </h5>

            <small>RENT. WEAR. REPEAT.</small>

        </div>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="offcanvas"
            aria-label="Close navigation menu"></button>

    </div>


    <div class="offcanvas-body">


        <!-- MOBILE CUSTOMER INFORMATION -->

        <div class="cor-mobile-account">

            <?php if ($isLoggedIn): ?>

                <div class="cor-account-avatar">

                    <?= productEscape(
                        customerInitials($userName)
                    ) ?>

                </div>

                <div>

                    <strong>

                        <?= productEscape($userName) ?>

                    </strong>

                    <a href="<?= productEscape(
                                    customerUrl('dashboard.php')
                                ) ?>">

                        My Account

                    </a>

                </div>

            <?php else: ?>

                <div class="cor-mobile-guest">

                    <h6>Welcome to ClothOnRent</h6>

                    <div class="cor-mobile-account-actions">

                        <a
                            href="<?= productEscape(
                                        customerUrl('login.php')
                                    ) ?>"
                            class="cor-account-login-btn">

                            Login

                        </a>

                        <a
                            href="<?= productEscape(
                                        customerUrl('register.php')
                                    ) ?>"
                            class="cor-account-register-btn">

                            Register

                        </a>

                    </div>

                </div>

            <?php endif; ?>

        </div>


        <!-- MOBILE MAIN LINKS -->

        <nav
            class="cor-mobile-nav"
            aria-label="Mobile navigation">

            <a
                class="cor-mobile-nav-link"
                href="<?= productEscape(BASE_URL) ?>">

                <i class="bi bi-house-door"></i>

                Home

            </a>


            <a
                class="cor-mobile-nav-link"
                href="<?= productEscape(
                            productCatalogueUrl()
                        ) ?>">

                <i class="bi bi-grid"></i>

                All Products

            </a>


            <div class="cor-mobile-section-label">

                SHOP BY CATEGORY

            </div>


            <!-- MOBILE DYNAMIC CATEGORIES -->

            <div
                class="accordion cor-mobile-category-accordion"
                id="mobileCategoryAccordion">

                <?php foreach ($navbarCategories as $category): ?>

                    <?php

                    $mobileCategoryId = (int) $category['id'];

                    $mobileCategoryName = $category['name'];

                    $mobileCategoryKey = strtolower(
                        trim($mobileCategoryName)
                    );

                    $mobileCategoryIcon =
                        $navbarCategoryIcons[$mobileCategoryKey]
                        ?? 'bi-grid';

                    $mobileChildren =
                        $navbarCategoryGroups[$mobileCategoryId]
                        ?? [];

                    $mobileCategoryUrl =
                        productCatalogueUrl([

                            'category_id' => $mobileCategoryId

                        ]);

                    ?>

                    <?php if (!empty($mobileChildren)): ?>

                        <div class="accordion-item">

                            <h2 class="accordion-header">

                                <button
                                    class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#mobileCategory<?= $mobileCategoryId ?>"
                                    aria-expanded="false"
                                    aria-controls="mobileCategory<?= $mobileCategoryId ?>">

                                    <i class="bi <?= productEscape(
                                                        $mobileCategoryIcon
                                                    ) ?>"></i>

                                    <?= productEscape(
                                        $mobileCategoryName
                                    ) ?>

                                </button>

                            </h2>


                            <div
                                id="mobileCategory<?= $mobileCategoryId ?>"
                                class="accordion-collapse collapse"
                                data-bs-parent="#mobileCategoryAccordion">

                                <div class="accordion-body">

                                    <a
                                        class="cor-mobile-subcategory-link"
                                        href="<?= productEscape(
                                                    $mobileCategoryUrl
                                                ) ?>">

                                        View All

                                        <?= productEscape(
                                            $mobileCategoryName
                                        ) ?>

                                    </a>


                                    <?php foreach (
                                        $mobileChildren as $subcategory
                                    ): ?>

                                        <a
                                            class="cor-mobile-subcategory-link"
                                            href="<?= productEscape(
                                                        productCatalogueUrl([

                                                            'category_id' =>
                                                            $mobileCategoryId,

                                                            'subcategory_id' =>
                                                            (int) $subcategory['id']

                                                        ])
                                                    ) ?>">

                                            <?= productEscape(
                                                $subcategory['name']
                                            ) ?>

                                        </a>

                                    <?php endforeach; ?>

                                </div>

                            </div>

                        </div>

                    <?php else: ?>

                        <a
                            class="cor-mobile-nav-link"
                            href="<?= productEscape(
                                        $mobileCategoryUrl
                                    ) ?>">

                            <i class="bi <?= productEscape(
                                                $mobileCategoryIcon
                                            ) ?>"></i>

                            <?= productEscape(
                                $mobileCategoryName
                            ) ?>

                        </a>

                    <?php endif; ?>

                <?php endforeach; ?>

            </div>


            <div class="cor-mobile-section-label">

                EXPLORE COLLECTIONS

            </div>


            <a
                class="cor-mobile-nav-link"
                href="<?= productEscape(
                            productCatalogueUrl([
                                'listing_type' => 'rent'
                            ])
                        ) ?>">

                <i class="bi bi-calendar-heart"></i>

                Rent Clothes

            </a>


            <a
                class="cor-mobile-nav-link"
                href="<?= productEscape(
                            productCatalogueUrl([
                                'listing_type' => 'sell'
                            ])
                        ) ?>">

                <i class="bi bi-bag-check"></i>

                Buy Clothes

            </a>


            <a
                class="cor-mobile-nav-link"
                href="<?= productEscape(
                            productCatalogueUrl([
                                'sort' => 'newest'
                            ])
                        ) ?>">

                <i class="bi bi-stars"></i>

                New Arrivals

            </a>


            <div class="cor-mobile-section-label">

                SELLER CORNER

            </div>


            <a
                class="cor-mobile-nav-link"
                href="<?= productEscape(
                            productUrl('seller/register.php')
                        ) ?>">

                <i class="bi bi-shop-window"></i>

                Become a Seller

            </a>


            <a
                class="cor-mobile-nav-link"
                href="<?= productEscape(
                            productUrl('seller/login.php')
                        ) ?>">

                <i class="bi bi-box-arrow-in-right"></i>

                Seller Login

            </a>

        </nav>


        <!-- MOBILE LOGOUT -->

        <?php if ($isLoggedIn): ?>

            <form
                method="POST"
                action="<?= productEscape(
                            customerUrl('logout.php')
                        ) ?>"
                class="cor-mobile-logout-form">

                <?php customerCsrfField(); ?>

                <button
                    type="submit"
                    class="cor-mobile-logout-btn">

                    <i class="bi bi-box-arrow-right"></i>

                    Logout

                </button>

            </form>

        <?php endif; ?>

    </div>

</div>


<!-- Skip navigation destination -->

<div id="publicMainContent" tabindex="-1"></div>