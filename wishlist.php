<?php

require_once __DIR__ . '/includes/wishlist-common.php';


/* ==========================================================
   CUSTOMER AUTHENTICATION
========================================================== */

customerNoCache();

$publicCustomer = wishlistCurrentCustomer();

if (!$publicCustomer) {

    customerSetFlash(
        'error',
        'Please log in to view your wishlist.'
    );

    header(
        'Location: ' . wishlistLoginUrl(wishlistUrl())
    );

    exit;
}

$userId = (int) $publicCustomer['id'];

$isCustomerLoggedIn = true;


/* ==========================================================
   PAGE CONFIGURATION
========================================================== */

$pageTitle = 'My Wishlist | ClothOnRent';

$pageDescription =
    'View and manage your favourite clothing products on ClothOnRent.';

$bodyClass = 'wishlist-page';

$activeMenu = 'wishlist';

$pageStyles = [
    'assets/css/products.css',
    'assets/css/wishlist.css'
];

$pageScripts = [
    'assets/js/products.js',
    'assets/js/wishlist.js'
];


/* ==========================================================
   GET REQUEST PARAMETERS
========================================================== */

$page = max(
    1,
    productGetInt('page', 1)
);

$sort = wishlistNormalizeSort(
    productGet('sort', 'newest')
);

$sortOptions = wishlistGetSortOptions();


/* ==========================================================
   INITIALIZE WISHLIST DATA
========================================================== */

$wishlistError = '';

$wishlistData = [
    'products' => [],
    'total_products' => 0,
    'total_pages' => 0,
    'current_page' => 1,
    'per_page' => WISHLIST_PER_PAGE,
    'from' => 0,
    'to' => 0,
    'has_previous' => false,
    'has_next' => false,
    'sort' => $sort
];

$wishlistStatistics = [
    'total_products' => 0,
    'available_products' => 0,
    'unavailable_products' => 0,
    'purchase_products' => 0,
    'rental_products' => 0
];

$wishlistProductMap = [];


/* ==========================================================
   FETCH WISHLIST PRODUCTS AND STATISTICS
========================================================== */

try {

    $wishlistData = wishlistGetAll(
        $userId,
        $page,
        WISHLIST_PER_PAGE,
        $sort
    );

    $wishlistStatistics = wishlistGetStatistics(
        $userId
    );

    $wishlistProductMap = wishlistGetProductMap(
        $userId
    );
} catch (Throwable $exception) {

    error_log(
        '[ClothOnRent Wishlist Page] ' .
            $exception->getMessage()
    );

    http_response_code(503);

    $wishlistError =
        'We are unable to load your wishlist right now. Please try again later.';
}


/* ==========================================================
   PREPARE PAGE VARIABLES
========================================================== */

$wishlistProducts = $wishlistData['products'];

$totalProducts = (int)
$wishlistData['total_products'];

$totalPages = (int)
$wishlistData['total_pages'];

$currentPage = (int)
$wishlistData['current_page'];

$availableProducts = (int)
$wishlistStatistics['available_products'];

$unavailableProducts = (int)
$wishlistStatistics['unavailable_products'];

$purchaseProducts = (int)
$wishlistStatistics['purchase_products'];

$rentalProducts = (int)
$wishlistStatistics['rental_products'];

$wishlistCount = $totalProducts;

$wishlistReturnUrl = wishlistPageUrl(
    $currentPage,
    $sort
);

$wishlistAction = wishlistActionUrl();

$paginationPages = wishlistPaginationPages(
    $currentPage,
    $totalPages
);


/* ==========================================================
   COMMON HEADER AND NAVBAR
========================================================== */

require __DIR__ . '/includes/header.php';

require __DIR__ . '/includes/navbar.php';

?>


<main
    class="wishlist-main"
    id="wishlistMain">

    <!-- ==================================================
         WISHLIST HERO
    =================================================== -->

    <section class="wishlist-hero">

        <div class="container-fluid wishlist-container">

            <!-- Breadcrumb -->

            <nav
                class="wishlist-breadcrumb"
                aria-label="Breadcrumb">

                <a href="<?= wishlistEscape(productUrl()) ?>">
                    <i class="bi bi-house-door"></i>
                    Home
                </a>

                <i class="bi bi-chevron-right"></i>

                <span aria-current="page">
                    My Wishlist
                </span>

            </nav>


            <div class="wishlist-hero-content">

                <div class="wishlist-hero-text">

                    <span class="wishlist-eyebrow">
                        YOUR PERSONAL COLLECTION
                    </span>

                    <h1>My Wishlist</h1>

                    <p>
                        Save the outfits you love and find
                        your perfect look whenever you need it.
                    </p>

                    <?php if ($wishlistError === ''): ?>

                        <div class="wishlist-hero-count">

                            <i class="bi bi-heart-fill"></i>

                            <span>

                                <strong data-wishlist-count>
                                    <?= $totalProducts ?>
                                </strong>

                                saved
                                <?= $totalProducts === 1
                                    ? 'product'
                                    : 'products' ?>

                            </span>

                        </div>

                    <?php endif; ?>

                </div>


                <div class="wishlist-hero-visual"
                    aria-hidden="true">

                    <div class="wishlist-hero-icon">

                        <i class="bi bi-heart"></i>

                    </div>

                    <span class="wishlist-decoration wishlist-decoration-one"></span>

                    <span class="wishlist-decoration wishlist-decoration-two"></span>

                </div>

            </div>

        </div>

    </section>


    <!-- ==================================================
         MAIN WISHLIST SECTION
    =================================================== -->

    <section class="wishlist-content-section">

        <div class="container-fluid wishlist-container">


            <!-- Customer Flash Messages -->

            <div class="wishlist-flash-messages">

                <?php customerShowFlash(); ?>

            </div>


            <?php if ($wishlistError !== ''): ?>


                <!-- ======================================
                     DATABASE ERROR STATE
                ======================================= -->

                <div
                    class="wishlist-error-state"
                    role="alert">

                    <div class="wishlist-state-icon">

                        <i class="bi bi-exclamation-circle"></i>

                    </div>

                    <h2>Something Went Wrong</h2>

                    <p>
                        <?= wishlistEscape($wishlistError) ?>
                    </p>

                    <a
                        href="<?= wishlistEscape($wishlistReturnUrl) ?>"
                        class="wishlist-primary-btn">

                        <i class="bi bi-arrow-clockwise"></i>

                        Try Again

                    </a>

                </div>


            <?php else: ?>


                <!-- ======================================
                     WISHLIST STATISTICS
                ======================================= -->

                <div
                    class="row g-3 wishlist-statistics"
                    id="wishlistStatistics">

                    <!-- Total Saved Products -->

                    <div class="col-6 col-lg-3">

                        <div class="wishlist-stat-card">

                            <div class="wishlist-stat-icon wishlist-stat-heart">

                                <i class="bi bi-heart-fill"></i>

                            </div>

                            <div class="wishlist-stat-content">

                                <span>Total Saved</span>

                                <strong data-wishlist-count>
                                    <?= $totalProducts ?>
                                </strong>

                                <small>Favourite products</small>

                            </div>

                        </div>

                    </div>


                    <!-- Available Products -->

                    <div class="col-6 col-lg-3">

                        <div class="wishlist-stat-card">

                            <div class="wishlist-stat-icon wishlist-stat-available">

                                <i class="bi bi-check-circle"></i>

                            </div>

                            <div class="wishlist-stat-content">

                                <span>Available</span>

                                <strong id="wishlistAvailableCount">
                                    <?= $availableProducts ?>
                                </strong>

                                <small>Active listings</small>

                            </div>

                        </div>

                    </div>


                    <!-- Purchase Products -->

                    <div class="col-6 col-lg-3">

                        <div class="wishlist-stat-card">

                            <div class="wishlist-stat-icon wishlist-stat-purchase">

                                <i class="bi bi-bag-check"></i>

                            </div>

                            <div class="wishlist-stat-content">

                                <span>For Purchase</span>

                                <strong id="wishlistPurchaseCount">
                                    <?= $purchaseProducts ?>
                                </strong>

                                <small>Buy your favourites</small>

                            </div>

                        </div>

                    </div>


                    <!-- Rental Products -->

                    <div class="col-6 col-lg-3">

                        <div class="wishlist-stat-card">

                            <div class="wishlist-stat-icon wishlist-stat-rental">

                                <i class="bi bi-calendar-heart"></i>

                            </div>

                            <div class="wishlist-stat-content">

                                <span>For Rent</span>

                                <strong id="wishlistRentalCount">
                                    <?= $rentalProducts ?>
                                </strong>

                                <small>Rent for occasions</small>

                            </div>

                        </div>

                    </div>

                </div>


                <?php if ($totalProducts > 0): ?>


                    <!-- ==================================
                         UNAVAILABLE PRODUCTS NOTICE
                    =================================== -->

                    <?php if ($unavailableProducts > 0): ?>

                        <div
                            class="wishlist-unavailable-notice"
                            id="wishlistUnavailableNotice">

                            <div class="wishlist-notice-icon">

                                <i class="bi bi-info-circle"></i>

                            </div>

                            <div class="wishlist-notice-content">

                                <strong>

                                    <span id="wishlistUnavailableCount">
                                        <?= $unavailableProducts ?>
                                    </span>

                                    <?= $unavailableProducts === 1
                                        ? 'product is'
                                        : 'products are' ?>

                                    currently unavailable.

                                </strong>

                                <p>
                                    These products may have been
                                    sold or removed from the marketplace.
                                </p>

                            </div>

                            <form
                                method="POST"
                                action="<?= wishlistEscape($wishlistAction) ?>"
                                class="wishlist-action-form wishlist-bulk-form"
                                data-confirm="Remove all unavailable products from your wishlist?"
                                data-wishlist-refresh="true">

                                <?= wishlistCsrfField() ?>

                                <input
                                    type="hidden"
                                    name="action"
                                    value="remove_unavailable">

                                <input
                                    type="hidden"
                                    name="return_url"
                                    value="<?= wishlistEscape($wishlistReturnUrl) ?>">

                                <button
                                    type="submit"
                                    class="wishlist-remove-unavailable-btn">

                                    <i class="bi bi-trash3"></i>

                                    Remove Unavailable

                                </button>

                            </form>

                        </div>

                    <?php endif; ?>


                    <!-- ==================================
                         WISHLIST TOOLBAR
                    =================================== -->

                    <div class="wishlist-toolbar">

                        <div class="wishlist-toolbar-heading">

                            <h2>Your Saved Products</h2>

                            <p id="wishlistResultsSummary">

                                Showing

                                <strong>
                                    <?= (int) $wishlistData['from'] ?>
                                    -
                                    <?= (int) $wishlistData['to'] ?>
                                </strong>

                                of

                                <strong data-wishlist-count>
                                    <?= $totalProducts ?>
                                </strong>

                                products

                            </p>

                        </div>


                        <div class="wishlist-toolbar-actions">


                            <!-- Sort Products -->

                            <form
                                method="GET"
                                action="<?= wishlistEscape(wishlistUrl()) ?>"
                                class="wishlist-sort-form"
                                id="wishlistSortForm">

                                <label for="wishlistSort">

                                    <i class="bi bi-sort-down"></i>

                                    Sort By:

                                </label>

                                <select
                                    name="sort"
                                    id="wishlistSort"
                                    class="form-select wishlist-sort-select">

                                    <?php foreach ($sortOptions as $sortValue => $sortLabel): ?>

                                        <option
                                            value="<?= wishlistEscape($sortValue) ?>"
                                            <?= $sort === $sortValue
                                                ? 'selected'
                                                : '' ?>>

                                            <?= wishlistEscape($sortLabel) ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                                <button
                                    type="submit"
                                    class="wishlist-sort-submit">
                                    Apply
                                </button>

                            </form>


                            <!-- Clear Wishlist -->

                            <form
                                method="POST"
                                action="<?= wishlistEscape($wishlistAction) ?>"
                                class="wishlist-action-form wishlist-bulk-form"
                                data-confirm="Are you sure you want to remove all products from your wishlist?"
                                data-wishlist-refresh="true">

                                <?= wishlistCsrfField() ?>

                                <input
                                    type="hidden"
                                    name="action"
                                    value="clear">

                                <input
                                    type="hidden"
                                    name="return_url"
                                    value="<?= wishlistEscape(wishlistUrl()) ?>">

                                <button
                                    type="submit"
                                    class="wishlist-clear-btn">

                                    <i class="bi bi-trash3"></i>

                                    Clear Wishlist

                                </button>

                            </form>

                        </div>

                    </div>


                    <!-- ==================================
                         WISHLIST PRODUCT GRID
                    =================================== -->

                    <div
                        class="row g-3 g-xl-4 wishlist-product-grid"
                        id="wishlistProductGrid">

                        <?php foreach ($wishlistProducts as $wishlistProduct): ?>

                            <?php

                            $wishlistProductId = (int)
                            $wishlistProduct['id'];

                            $isWishlistAvailable = !empty($wishlistProduct['wishlist_is_available']);

                            $wishlistAddedDate =
                                wishlistFormatAddedDate(
                                    $wishlistProduct['wishlist_added_at']
                                        ?? null
                                );

                            ?>

                            <div
                                class="col-6 col-md-4 col-xl-3 wishlist-grid-item"
                                data-wishlist-item="<?= $wishlistProductId ?>">

                                <div class="wishlist-product-wrapper">


                                    <?php if ($isWishlistAvailable): ?>


                                        <!-- Existing Product Card -->

                                        <?php

                                        $product = $wishlistProduct;

                                        require __DIR__ .
                                            '/includes/product-card.php';

                                        ?>


                                    <?php else: ?>


                                        <!-- Unavailable Product Card -->

                                        <article class="wishlist-unavailable-card">

                                            <div class="wishlist-unavailable-image">

                                                <img
                                                    src="<?= wishlistEscape(
                                                                productImageUrl(null)
                                                            ) ?>"
                                                    alt="Product unavailable"
                                                    loading="lazy"
                                                    width="600"
                                                    height="750">

                                                <span class="wishlist-unavailable-badge">

                                                    <i class="bi bi-exclamation-circle"></i>

                                                    <?= wishlistEscape(
                                                        $wishlistProduct['wishlist_availability_label']
                                                            ?? 'Unavailable'
                                                    ) ?>

                                                </span>

                                            </div>

                                            <div class="wishlist-unavailable-body">

                                                <h3>

                                                    <?= wishlistEscape(
                                                        $wishlistProduct['name']
                                                            ?? 'Unavailable Product'
                                                    ) ?>

                                                </h3>

                                                <p>
                                                    This product is no longer
                                                    available on the marketplace.
                                                </p>

                                                <button
                                                    type="button"
                                                    class="wishlist-unavailable-details-btn"
                                                    disabled>

                                                    <i class="bi bi-lock"></i>

                                                    Currently Unavailable

                                                </button>

                                            </div>

                                        </article>


                                    <?php endif; ?>


                                    <!-- ==================
                                         WISHLIST CARD FOOTER
                                    =================== -->

                                    <div class="wishlist-card-footer">

                                        <?php if ($wishlistAddedDate !== ''): ?>

                                            <div class="wishlist-added-date">

                                                <i class="bi bi-clock-history"></i>

                                                Saved on

                                                <?= wishlistEscape(
                                                    $wishlistAddedDate
                                                ) ?>

                                            </div>

                                        <?php endif; ?>


                                        <!-- Remove Product -->

                                        <form
                                            method="POST"
                                            action="<?= wishlistEscape($wishlistAction) ?>"
                                            class="wishlist-action-form wishlist-remove-form"
                                            data-product-id="<?= $wishlistProductId ?>"
                                            data-wishlist-refresh="true">

                                            <?= wishlistCsrfField() ?>

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="remove">

                                            <input
                                                type="hidden"
                                                name="product_id"
                                                value="<?= $wishlistProductId ?>">

                                            <input
                                                type="hidden"
                                                name="return_url"
                                                value="<?= wishlistEscape($wishlistReturnUrl) ?>">

                                            <button
                                                type="submit"
                                                class="wishlist-remove-btn"
                                                aria-label="Remove <?= wishlistEscape(
                                                                        $wishlistProduct['name']
                                                                            ?? 'product'
                                                                    ) ?> from wishlist">

                                                <i class="bi bi-trash3"></i>

                                                Remove

                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                        <?php unset($product); ?>

                    </div>


                    <!-- ==================================
                         PAGINATION
                    =================================== -->

                    <?php if ($totalPages > 1): ?>

                        <div class="wishlist-pagination-wrapper">

                            <div class="wishlist-pagination-summary">

                                Page

                                <strong>
                                    <?= $currentPage ?>
                                </strong>

                                of

                                <strong>
                                    <?= $totalPages ?>
                                </strong>

                            </div>

                            <nav aria-label="Wishlist pagination">

                                <ul class="pagination wishlist-pagination">


                                    <!-- Previous Page -->

                                    <li class="page-item <?= !$wishlistData['has_previous']
                                                                ? 'disabled'
                                                                : '' ?>">

                                        <?php if ($wishlistData['has_previous']): ?>

                                            <a
                                                class="page-link"
                                                href="<?= wishlistEscape(
                                                            wishlistPageUrl(
                                                                $currentPage - 1,
                                                                $sort
                                                            )
                                                        ) ?>"
                                                aria-label="Previous page">

                                                <i class="bi bi-chevron-left"></i>

                                            </a>

                                        <?php else: ?>

                                            <span
                                                class="page-link"
                                                aria-disabled="true">

                                                <i class="bi bi-chevron-left"></i>

                                            </span>

                                        <?php endif; ?>

                                    </li>


                                    <!-- Page Numbers -->

                                    <?php foreach ($paginationPages as $pageNumber): ?>

                                        <?php if (!is_numeric($pageNumber)): ?>

                                            <li class="page-item disabled">

                                                <span class="page-link">
                                                    &hellip;
                                                </span>

                                            </li>

                                        <?php elseif ((int) $pageNumber === $currentPage): ?>

                                            <li class="page-item active">

                                                <span
                                                    class="page-link"
                                                    aria-current="page">

                                                    <?= (int) $pageNumber ?>

                                                </span>

                                            </li>

                                        <?php else: ?>

                                            <li class="page-item">

                                                <a
                                                    class="page-link"
                                                    href="<?= wishlistEscape(
                                                                wishlistPageUrl(
                                                                    (int) $pageNumber,
                                                                    $sort
                                                                )
                                                            ) ?>">

                                                    <?= (int) $pageNumber ?>

                                                </a>

                                            </li>

                                        <?php endif; ?>

                                    <?php endforeach; ?>


                                    <!-- Next Page -->

                                    <li class="page-item <?= !$wishlistData['has_next']
                                                                ? 'disabled'
                                                                : '' ?>">

                                        <?php if ($wishlistData['has_next']): ?>

                                            <a
                                                class="page-link"
                                                href="<?= wishlistEscape(
                                                            wishlistPageUrl(
                                                                $currentPage + 1,
                                                                $sort
                                                            )
                                                        ) ?>"
                                                aria-label="Next page">

                                                <i class="bi bi-chevron-right"></i>

                                            </a>

                                        <?php else: ?>

                                            <span
                                                class="page-link"
                                                aria-disabled="true">

                                                <i class="bi bi-chevron-right"></i>

                                            </span>

                                        <?php endif; ?>

                                    </li>

                                </ul>

                            </nav>

                        </div>

                    <?php endif; ?>


                    <!-- ==================================
                         CONTINUE SHOPPING
                    =================================== -->

                    <div class="wishlist-continue-shopping">

                        <div class="wishlist-continue-content">

                            <div class="wishlist-continue-icon">

                                <i class="bi bi-bag-heart"></i>

                            </div>

                            <div>

                                <h3>Discover More Styles</h3>

                                <p>
                                    Find more outfits to add
                                    to your favourite collection.
                                </p>

                            </div>

                        </div>

                        <a
                            href="<?= wishlistEscape(
                                        productCatalogueUrl()
                                    ) ?>"
                            class="wishlist-primary-btn">

                            Continue Shopping

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>


                <?php else: ?>


                    <!-- ==================================
                         EMPTY WISHLIST
                    =================================== -->

                    <div
                        class="wishlist-empty-state"
                        id="wishlistEmptyState">

                        <div class="wishlist-empty-illustration">

                            <div class="wishlist-empty-circle">

                                <i class="bi bi-heart"></i>

                            </div>

                            <span class="wishlist-empty-sparkle wishlist-sparkle-one">

                                <i class="bi bi-stars"></i>

                            </span>

                            <span class="wishlist-empty-sparkle wishlist-sparkle-two">

                                <i class="bi bi-star"></i>

                            </span>

                        </div>

                        <span class="wishlist-empty-eyebrow">
                            SAVE WHAT YOU LOVE
                        </span>

                        <h2>Your Wishlist is Empty</h2>

                        <p>
                            Haven't found your favourite outfit yet?
                            Explore our collection of beautiful clothes
                            available for purchase and rent.
                        </p>

                        <div class="wishlist-empty-actions">

                            <a
                                href="<?= wishlistEscape(
                                            productCatalogueUrl()
                                        ) ?>"
                                class="wishlist-primary-btn">

                                <i class="bi bi-bag"></i>

                                Explore Products

                            </a>

                            <a
                                href="<?= wishlistEscape(productUrl()) ?>"
                                class="wishlist-outline-btn">

                                <i class="bi bi-house-door"></i>

                                Back to Home

                            </a>

                        </div>

                    </div>


                    <!-- ==================================
                         EXPLORE COLLECTIONS
                    =================================== -->

                    <div class="wishlist-explore-section">

                        <div class="wishlist-explore-heading">

                            <span>FIND YOUR PERFECT STYLE</span>

                            <h2>Explore Our Collections</h2>

                        </div>

                        <div class="row g-3">


                            <div class="col-6 col-lg-3">

                                <a
                                    href="<?= wishlistEscape(
                                                productCatalogueUrl([
                                                    'gender' => 'men'
                                                ])
                                            ) ?>"
                                    class="wishlist-explore-card">

                                    <div class="wishlist-explore-icon">

                                        <i class="bi bi-person-standing"></i>

                                    </div>

                                    <h3>Men's Fashion</h3>

                                    <p>Explore stylish menswear</p>

                                    <span>
                                        Shop Now
                                        <i class="bi bi-arrow-right"></i>
                                    </span>

                                </a>

                            </div>


                            <div class="col-6 col-lg-3">

                                <a
                                    href="<?= wishlistEscape(
                                                productCatalogueUrl([
                                                    'gender' => 'women'
                                                ])
                                            ) ?>"
                                    class="wishlist-explore-card">

                                    <div class="wishlist-explore-icon">

                                        <i class="bi bi-person-standing-dress"></i>

                                    </div>

                                    <h3>Women's Fashion</h3>

                                    <p>Discover beautiful outfits</p>

                                    <span>
                                        Shop Now
                                        <i class="bi bi-arrow-right"></i>
                                    </span>

                                </a>

                            </div>


                            <div class="col-6 col-lg-3">

                                <a
                                    href="<?= wishlistEscape(
                                                productCatalogueUrl([
                                                    'listing_type' => 'rent'
                                                ])
                                            ) ?>"
                                    class="wishlist-explore-card">

                                    <div class="wishlist-explore-icon">

                                        <i class="bi bi-calendar-heart"></i>

                                    </div>

                                    <h3>Rent Clothes</h3>

                                    <p>Premium looks for less</p>

                                    <span>
                                        Explore Rentals
                                        <i class="bi bi-arrow-right"></i>
                                    </span>

                                </a>

                            </div>


                            <div class="col-6 col-lg-3">

                                <a
                                    href="<?= wishlistEscape(
                                                productCatalogueUrl([
                                                    'sort' => 'newest'
                                                ])
                                            ) ?>"
                                    class="wishlist-explore-card">

                                    <div class="wishlist-explore-icon">

                                        <i class="bi bi-stars"></i>

                                    </div>

                                    <h3>New Arrivals</h3>

                                    <p>Discover the latest styles</p>

                                    <span>
                                        Explore Now
                                        <i class="bi bi-arrow-right"></i>
                                    </span>

                                </a>

                            </div>

                        </div>

                    </div>


                <?php endif; ?>

            <?php endif; ?>

        </div>

    </section>


    <!-- ==================================================
         WISHLIST BENEFITS
    =================================================== -->

    <section class="wishlist-benefits-section">

        <div class="container-fluid wishlist-container">

            <div class="row g-3">


                <div class="col-6 col-lg-3">

                    <div class="wishlist-benefit-card">

                        <i class="bi bi-heart"></i>

                        <div>

                            <h3>Save Your Favourites</h3>

                            <p>Find your saved outfits anytime.</p>

                        </div>

                    </div>

                </div>


                <div class="col-6 col-lg-3">

                    <div class="wishlist-benefit-card">

                        <i class="bi bi-patch-check"></i>

                        <div>

                            <h3>Verified Sellers</h3>

                            <p>Discover listings from verified sellers.</p>

                        </div>

                    </div>

                </div>


                <div class="col-6 col-lg-3">

                    <div class="wishlist-benefit-card">

                        <i class="bi bi-arrow-repeat"></i>

                        <div>

                            <h3>Buy or Rent</h3>

                            <p>Choose your preferred shopping option.</p>

                        </div>

                    </div>

                </div>


                <div class="col-6 col-lg-3">

                    <div class="wishlist-benefit-card">

                        <i class="bi bi-phone"></i>

                        <div>

                            <h3>Access Anywhere</h3>

                            <p>Your favourites follow your account.</p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

</main>


<!-- ======================================================
     WISHLIST CONFIRMATION MODAL
======================================================= -->

<div
    class="modal fade wishlist-confirm-modal"
    id="wishlistConfirmModal"
    tabindex="-1"
    aria-labelledby="wishlistConfirmTitle"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h2
                    class="modal-title"
                    id="wishlistConfirmTitle">
                    Confirm Action
                </h2>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"></button>

            </div>

            <div class="modal-body">

                <div class="wishlist-confirm-icon">

                    <i class="bi bi-exclamation-triangle"></i>

                </div>

                <p id="wishlistConfirmMessage">

                    Are you sure you want to continue?

                </p>

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="wishlist-outline-btn"
                    data-bs-dismiss="modal">
                    Cancel
                </button>

                <button
                    type="button"
                    class="wishlist-danger-btn"
                    id="wishlistConfirmButton">

                    <i class="bi bi-trash3"></i>

                    Confirm

                </button>

            </div>

        </div>

    </div>

</div>


<!-- ======================================================
     WISHLIST TOAST NOTIFICATION
======================================================= -->

<div
    class="wishlist-toast"
    id="wishlistToast"
    role="status"
    aria-live="polite"
    aria-atomic="true"
    hidden>

    <div class="wishlist-toast-icon">

        <i
            class="bi bi-check-circle-fill"
            id="wishlistToastIcon"></i>

    </div>

    <div class="wishlist-toast-content">

        <strong id="wishlistToastTitle">
            Wishlist Updated
        </strong>

        <span id="wishlistToastMessage"></span>

    </div>

    <button
        type="button"
        class="wishlist-toast-close"
        id="wishlistToastClose"
        aria-label="Close notification">

        <i class="bi bi-x-lg"></i>

    </button>

</div>


<?php

/* ==========================================================
   COMMON FOOTER
========================================================== */

require __DIR__ . '/includes/footer.php';

?>