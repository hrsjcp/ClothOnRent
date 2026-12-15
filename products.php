<?php

declare(strict_types=1);

/* ==========================================================
   CLOTHONRENT - PUBLIC PRODUCT CATALOGUE
   File: products.php
========================================================== */

require_once __DIR__ . '/includes/product-common.php';
require_once ROOT_PATH . '/includes/wishlist-common.php';
header('Cache-Control: private, no-store, max-age=0');


/* ==========================================================
   1. INITIALIZE PAGE
========================================================== */

$filters = productGetFilters();

$pageTitle = 'Explore Our Collection | ClothOnRent';

$pageDescription =
    'Discover premium clothes available to buy or rent '
    . 'directly from verified clothing owners.';

$bodyClass = 'product-catalogue-page';

$catalogueError = false;

$products = [];

$totalProducts = 0;

$totalPages = 0;

$currentPage = 1;

$fromProduct = 0;

$toProduct = 0;

$hasPrevious = false;

$hasNext = false;

$catalogueCategories = [];

$catalogueSubcategories = [];


/* ==========================================================
   2. FETCH PRODUCTS FROM DATABASE
========================================================== */

try {

    $result = productGetAll(
        $filters,
        PRODUCT_PER_PAGE
    );

    $products = $result['products'];

    $totalProducts = $result['total_products'];

    $totalPages = $result['total_pages'];

    $currentPage = $result['current_page'];

    $fromProduct = $result['from'];

    $toProduct = $result['to'];

    $hasPrevious = $result['has_previous'];

    $hasNext = $result['has_next'];


    /* Fetch Category Information */

    $catalogueCategories = productGetCategories();

    $catalogueSubcategories = productGetSubcategories();
} catch (PDOException $exception) {

    $catalogueError = true;

    http_response_code(503);

    error_log(
        'ClothOnRent catalogue error: '
            . $exception->getMessage()
    );
}


/* ==========================================================
   3. PREPARE CATEGORY LOOKUP MAPS
========================================================== */

$categoryNames = [];

$subcategoryNames = [];

foreach ($catalogueCategories as $category) {

    $categoryNames[(int) $category['id']] =
        $category['name'];
}

foreach ($catalogueSubcategories as $subcategory) {

    $subcategoryNames[(int) $subcategory['id']] =
        $subcategory['name'];
}


/* ==========================================================
   4. PREPARE PAGE HEADING
========================================================== */

$catalogueHeading = 'Explore Our Collection';

$catalogueDescription =
    'Discover premium fashion available to buy or rent '
    . 'directly from verified clothing owners.';


if ($filters['listing_type'] === 'sell') {

    $catalogueHeading = 'Shop Premium Clothes';

    $catalogueDescription =
        'Discover quality clothing at affordable prices '
        . 'from verified sellers.';
} elseif ($filters['listing_type'] === 'rent') {

    $catalogueHeading = 'Rent Your Perfect Outfit';

    $catalogueDescription =
        'Find stylish outfits for weddings, parties '
        . 'and every special occasion.';
} elseif ($filters['listing_type'] === 'both') {

    $catalogueHeading = 'Buy or Rent Clothes';

    $catalogueDescription =
        'Explore flexible clothing listings available '
        . 'for both purchase and rental.';
}


/* Category Heading */

if (
    $filters['category_id'] > 0 &&
    isset($categoryNames[$filters['category_id']])
) {

    $catalogueHeading =
        $categoryNames[$filters['category_id']]
        . ' Collection';
}


/* Subcategory Heading */

if (
    $filters['subcategory_id'] > 0 &&
    isset($subcategoryNames[$filters['subcategory_id']])
) {

    $catalogueHeading =
        $subcategoryNames[$filters['subcategory_id']]
        . ' Collection';
}


/* Search Heading */

if ($filters['search'] !== '') {

    $catalogueHeading = 'Search Results';

    $catalogueDescription =
        'Explore products matching your search for "'
        . $filters['search']
        . '".';
}


/* Dynamic Page Title */

$pageTitle = $catalogueHeading . ' | ClothOnRent';

$pageDescription = $catalogueDescription;


/* ==========================================================
   5. SORTING OPTIONS
========================================================== */

$sortOptions = [

    'newest' => 'Newest First',

    'oldest' => 'Oldest First',

    'price_low_high' => 'Price: Low to High',

    'price_high_low' => 'Price: High to Low',

    'name_asc' => 'Name: A to Z',

    'name_desc' => 'Name: Z to A'
];


/* ==========================================================
   6. LISTING TYPE NAVIGATION
========================================================== */

$catalogueListingTypes = [

    '' => [

        'label' => 'All Products',

        'icon' => 'bi-grid'
    ],

    'sell' => [

        'label' => 'Buy Clothes',

        'icon' => 'bi-bag-check'
    ],

    'rent' => [

        'label' => 'Rent Clothes',

        'icon' => 'bi-calendar-check'
    ],

    'both' => [

        'label' => 'Buy or Rent',

        'icon' => 'bi-arrow-left-right'
    ]
];


/* ==========================================================
   7. PREPARE ACTIVE FILTER TAGS
========================================================== */

$activeFilterTags = [];


/* Search */

if ($filters['search'] !== '') {

    $activeFilterTags['search'] =
        'Search: ' . $filters['search'];
}


/* Listing Type */

if ($filters['listing_type'] !== '') {

    $activeFilterTags['listing_type'] =
        productListingLabel(
            $filters['listing_type']
        );
}


/* Gender */

if ($filters['gender'] !== '') {

    $activeFilterTags['gender'] =
        productGenderLabel(
            $filters['gender']
        );
}


/* Category */

if ($filters['category_id'] > 0) {

    $activeFilterTags['category_id'] =
        'Category: '
        . (
            $categoryNames[$filters['category_id']]
            ?? 'Unknown Category'
        );
}


/* Subcategory */

if ($filters['subcategory_id'] > 0) {

    $activeFilterTags['subcategory_id'] =
        'Subcategory: '
        . (
            $subcategoryNames[$filters['subcategory_id']]
            ?? 'Unknown Subcategory'
        );
}


/* Size */

if ($filters['size'] !== '') {

    $activeFilterTags['size'] =
        'Size: ' . $filters['size'];
}


/* Brand */

if ($filters['brand'] !== '') {

    $activeFilterTags['brand'] =
        'Brand: ' . $filters['brand'];
}


/* Color */

if ($filters['color'] !== '') {

    $activeFilterTags['color'] =
        'Color: ' . $filters['color'];
}


/* Clothing Condition */

if ($filters['condition'] !== '') {

    $activeFilterTags['condition'] =
        productConditionLabel(
            $filters['condition']
        );
}


/* Minimum Price */

if ($filters['min_price'] !== '') {

    $activeFilterTags['min_price'] =
        'Min: '
        . productMoney($filters['min_price']);
}


/* Maximum Price */

if ($filters['max_price'] !== '') {

    $activeFilterTags['max_price'] =
        'Max: '
        . productMoney($filters['max_price']);
}


/* State */

if ($filters['state'] !== '') {

    $activeFilterTags['state'] =
        'State: ' . $filters['state'];
}


/* City */

if ($filters['city'] !== '') {

    $activeFilterTags['city'] =
        'City: ' . $filters['city'];
}


/* Delivery Type */

if ($filters['delivery_type'] !== '') {

    $activeFilterTags['delivery_type'] =
        productDeliveryLabel(
            $filters['delivery_type']
        );
}


$activeFilterCount = count(
    $activeFilterTags
);


/* ==========================================================
   8. REMOVE INDIVIDUAL FILTER URL
========================================================== */

$catalogueRemoveFilterUrl = static function (
    string $filterKey
) use ($filters): string {

    $updatedFilters = $filters;

    unset($updatedFilters[$filterKey]);


    /* Remove dependent subcategory */

    if ($filterKey === 'category_id') {

        unset(
            $updatedFilters['subcategory_id']
        );
    }


    /* Remove dependent city */

    if ($filterKey === 'state') {

        unset(
            $updatedFilters['city']
        );
    }


    /*
     * Price meaning changes when listing type changes.
     * Clear existing price limits.
     */

    if ($filterKey === 'listing_type') {

        unset(

            $updatedFilters['min_price'],

            $updatedFilters['max_price']
        );
    }

    return productPageUrl(
        1,
        $updatedFilters
    );
};


/* ==========================================================
   9. PREPARE PAGINATION
========================================================== */

$paginationPages = productPaginationPages(

    $currentPage,

    $totalPages,

    2
);


/* ==========================================================
   10. PREPARE CSS AND JAVASCRIPT
========================================================== */

$productsCssPath =
    ROOT_PATH . '/assets/css/products.css';

$productsJsPath =
    ROOT_PATH . '/assets/js/products.js';

$productsCssExists = is_file(
    $productsCssPath
);

$productsJsExists = is_file(
    $productsJsPath
);

$productsCssVersion = $productsCssExists
    ? filemtime($productsCssPath)
    : '1.0';

$productsJsVersion = $productsJsExists
    ? filemtime($productsJsPath)
    : '1.0';


/* ==========================================================
   11. PREPARE CUSTOMER AUTHENTICATION

   Initialize authentication before rendering HTML.
========================================================== */

require_once ROOT_PATH
    . '/customer/includes/common.php';

$publicCustomer = customerCurrentUser();


/* ==========================================================
   12. INCLUDE PUBLIC HEADER
========================================================== */

require ROOT_PATH . '/includes/header.php';

?>


<!-- Product Catalogue Stylesheet -->

<?php if ($productsCssExists): ?>

    <link
        rel="stylesheet"
        href="<?= productEscape(
                    productUrl(
                        'assets/css/products.css?v='
                            . $productsCssVersion
                    )
                ) ?>">

<?php endif; ?>


<?php

/* ==========================================================
   13. INCLUDE PUBLIC NAVBAR
========================================================== */

require ROOT_PATH . '/includes/navbar.php';

?>


<!-- ======================================================
     MAIN PRODUCT CATALOGUE
======================================================= -->

<main class="product-catalogue">


    <!-- ==================================================
         CATALOGUE HERO SECTION
    =================================================== -->

    <section class="product-catalogue-hero">

        <div class="container-fluid product-catalogue-container">


            <!-- Breadcrumb -->

            <nav
                class="product-breadcrumb"
                aria-label="Breadcrumb">

                <a href="<?= productEscape(BASE_URL) ?>">

                    <i class="bi bi-house-door"></i>

                    Home

                </a>

                <i class="bi bi-chevron-right"></i>

                <a href="<?= productEscape(
                                productCatalogueUrl()
                            ) ?>">

                    Products

                </a>


                <?php if (
                    $filters['category_id'] > 0 &&
                    isset(
                        $categoryNames[$filters['category_id']]
                    )
                ): ?>

                    <i class="bi bi-chevron-right"></i>

                    <a href="<?= productEscape(
                                    productCatalogueUrl([
                                        'category_id' =>
                                        $filters['category_id']
                                    ])
                                ) ?>">

                        <?= productEscape(
                            $categoryNames[$filters['category_id']]
                        ) ?>

                    </a>

                <?php endif; ?>


                <?php if (
                    $filters['subcategory_id'] > 0 &&
                    isset(
                        $subcategoryNames[$filters['subcategory_id']]
                    )
                ): ?>

                    <i class="bi bi-chevron-right"></i>

                    <span aria-current="page">

                        <?= productEscape(
                            $subcategoryNames[$filters['subcategory_id']]
                        ) ?>

                    </span>

                <?php endif; ?>

            </nav>


            <!-- Hero Content -->

            <div class="product-catalogue-hero-content">

                <div class="product-catalogue-hero-text">

                    <span class="product-catalogue-eyebrow">

                        <i class="bi bi-stars"></i>

                        Fashion Without Limits

                    </span>

                    <h1>

                        <?= productEscape(
                            $catalogueHeading
                        ) ?>

                    </h1>

                    <p>

                        <?= productEscape(
                            $catalogueDescription
                        ) ?>

                    </p>

                </div>


                <!-- Product Count -->

                <?php if (!$catalogueError): ?>

                    <div class="product-catalogue-hero-count">

                        <i class="bi bi-bag-heart"></i>

                        <strong>

                            <?= number_format(
                                $totalProducts
                            ) ?>

                        </strong>

                        <span>

                            <?= $totalProducts === 1
                                ? 'Product Found'
                                : 'Products Found' ?>

                        </span>

                    </div>

                <?php endif; ?>

            </div>


            <!-- Listing Type Navigation -->

            <nav
                class="product-listing-tabs"
                aria-label="Product listing types">

                <?php foreach (
                    $catalogueListingTypes
                    as $listingValue => $listingOption
                ): ?>

                    <?php

                    $listingFilters = $filters;

                    $listingFilters['listing_type'] =
                        $listingValue;

                    /*
                     * Reset price limits when switching
                     * between purchase and rental modes.
                     */

                    if (
                        $listingValue !==
                        $filters['listing_type']
                    ) {

                        unset(

                            $listingFilters['min_price'],

                            $listingFilters['max_price']
                        );
                    }

                    $listingUrl = productPageUrl(
                        1,
                        $listingFilters
                    );

                    $listingIsActive =
                        $filters['listing_type'] ===
                        $listingValue;

                    ?>

                    <a
                        href="<?= productEscape(
                                    $listingUrl
                                ) ?>"

                        class="product-listing-tab <?= $listingIsActive
                                                        ? 'active'
                                                        : '' ?>"

                        <?= $listingIsActive
                            ? 'aria-current="page"'
                            : '' ?>>

                        <i class="bi <?= productEscape(
                                            $listingOption['icon']
                                        ) ?>"></i>

                        <span>

                            <?= productEscape(
                                $listingOption['label']
                            ) ?>

                        </span>

                    </a>

                <?php endforeach; ?>

            </nav>

        </div>

    </section>


    <!-- ==================================================
         PRODUCT CATALOGUE CONTENT
    =================================================== -->

    <section class="product-catalogue-section">

        <div class="container-fluid product-catalogue-container">


            <?php if ($catalogueError): ?>


                <!-- ======================================
                     DATABASE ERROR STATE
                ======================================= -->

                <div class="product-empty-state">

                    <div class="product-empty-icon">

                        <i class="bi bi-exclamation-circle"></i>

                    </div>

                    <h2>

                        Unable to Load Products

                    </h2>

                    <p>

                        We are unable to load the collection
                        right now. Please try again later.

                    </p>

                    <div class="product-empty-actions">

                        <a
                            href="<?= productEscape(
                                        productPageUrl(
                                            $currentPage,
                                            $filters
                                        )
                                    ) ?>"
                            class="product-empty-primary-btn">

                            <i class="bi bi-arrow-clockwise"></i>

                            Try Again

                        </a>

                        <a
                            href="<?= productEscape(BASE_URL) ?>"
                            class="product-empty-secondary-btn">

                            Back to Home

                        </a>

                    </div>

                </div>


            <?php else: ?>


                <div class="row g-4 product-catalogue-layout">


                    <!-- ==================================
                         LEFT FILTER SIDEBAR
                    =================================== -->

                    <div class="col-lg-3 product-filter-column">

                        <?php

                        /*
                         * Buffer sidebar rendering so that
                         * a database failure does not leave
                         * partially rendered filter HTML.
                         */

                        $filterBufferLevel = ob_get_level();

                        ob_start();

                        try {

                            require ROOT_PATH
                                . '/includes/product-filters.php';

                            $filterSidebarHtml =
                                ob_get_clean();

                            echo $filterSidebarHtml;
                        } catch (PDOException $exception) {

                            while (
                                ob_get_level() >
                                $filterBufferLevel
                            ) {

                                ob_end_clean();
                            }

                            error_log(
                                'Product filters error: '
                                    . $exception->getMessage()
                            );

                        ?>

                            <div class="alert alert-warning">

                                Product filters are temporarily
                                unavailable.

                            </div>

                        <?php
                        }

                        ?>

                    </div>


                    <!-- ==================================
                         RIGHT PRODUCT CONTENT
                    =================================== -->

                    <div class="col-lg-9 product-results-column">


                        <!-- ==============================
                             RESULTS TOOLBAR
                        =============================== -->

                        <div class="product-results-toolbar">


                            <!-- Product Count -->

                            <div class="product-results-info">

                                <h2>

                                    <?php if (
                                        $filters['search'] !== ''
                                    ): ?>

                                        Search Results

                                    <?php else: ?>

                                        Our Collection

                                    <?php endif; ?>

                                </h2>

                                <p>

                                    <?php if (
                                        $totalProducts > 0
                                    ): ?>

                                        Showing

                                        <strong>

                                            <?= number_format(
                                                $fromProduct
                                            ) ?>

                                            -

                                            <?= number_format(
                                                $toProduct
                                            ) ?>

                                        </strong>

                                        of

                                        <strong>

                                            <?= number_format(
                                                $totalProducts
                                            ) ?>

                                        </strong>

                                        products

                                    <?php else: ?>

                                        No matching products

                                    <?php endif; ?>

                                </p>

                            </div>


                            <!-- Toolbar Actions -->

                            <div class="product-toolbar-actions">


                                <!-- Mobile Filter Button -->

                                <button
                                    type="button"
                                    class="product-mobile-filter-btn d-lg-none"
                                    id="productFilterToggle"
                                    aria-controls="productFilterSidebar"
                                    aria-expanded="false">

                                    <i class="bi bi-sliders"></i>

                                    Filters

                                    <?php if (
                                        $activeFilterCount > 0
                                    ): ?>

                                        <span class="product-mobile-filter-count">

                                            <?= $activeFilterCount ?>

                                        </span>

                                    <?php endif; ?>

                                </button>


                                <!-- Sorting Form -->

                                <form
                                    method="GET"
                                    action="<?= productEscape(
                                                productCatalogueUrl()
                                            ) ?>"
                                    id="productSortForm"
                                    class="product-sort-form">

                                    <?php

                                    /*
                                     * Preserve all current
                                     * filters while sorting.
                                     *
                                     * Reset page to 1.
                                     */

                                    foreach (
                                        $filters
                                        as $filterKey => $filterValue
                                    ):

                                        if (
                                            in_array(
                                                $filterKey,
                                                ['sort', 'page'],
                                                true
                                            )
                                        ) {
                                            continue;
                                        }

                                        if (
                                            $filterValue === '' ||
                                            $filterValue === null ||
                                            $filterValue === 0
                                        ) {
                                            continue;
                                        }

                                    ?>

                                        <input
                                            type="hidden"
                                            name="<?= productEscape(
                                                        $filterKey
                                                    ) ?>"
                                            value="<?= productEscape(
                                                        $filterValue
                                                    ) ?>">

                                    <?php endforeach; ?>


                                    <label
                                        for="productSort"
                                        class="product-sort-label">

                                        <i class="bi bi-sort-down"></i>

                                        Sort by:

                                    </label>

                                    <select
                                        name="sort"
                                        id="productSort"
                                        class="form-select product-sort-select">

                                        <?php foreach (
                                            $sortOptions
                                            as $sortValue => $sortLabel
                                        ): ?>

                                            <option
                                                value="<?= productEscape(
                                                            $sortValue
                                                        ) ?>"

                                                <?= $filters['sort'] ===
                                                    $sortValue
                                                    ? 'selected'
                                                    : '' ?>>

                                                <?= productEscape(
                                                    $sortLabel
                                                ) ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>


                                    <!--
                                        JS will automatically
                                        submit on selection.
                                        Keep button available
                                        until JS is loaded.
                                    -->

                                    <button
                                        type="submit"
                                        class="product-sort-submit"
                                        id="productSortSubmit">

                                        Apply

                                    </button>

                                </form>

                            </div>

                        </div>


                        <!-- ==============================
                             ACTIVE FILTER TAGS
                        =============================== -->

                        <?php if (
                            !empty($activeFilterTags)
                        ): ?>

                            <div class="product-active-filters">

                                <span class="product-active-filter-label">

                                    Active Filters:

                                </span>


                                <?php foreach (
                                    $activeFilterTags
                                    as $filterKey => $filterLabel
                                ): ?>

                                    <a
                                        href="<?= productEscape(
                                                    $catalogueRemoveFilterUrl(
                                                        $filterKey
                                                    )
                                                ) ?>"
                                        class="product-active-filter-tag"
                                        aria-label="<?= productEscape(
                                                        'Remove filter: '
                                                            . $filterLabel
                                                    ) ?>">

                                        <span>

                                            <?= productEscape(
                                                $filterLabel
                                            ) ?>

                                        </span>

                                        <i class="bi bi-x-lg"></i>

                                    </a>

                                <?php endforeach; ?>


                                <a
                                    href="<?= productEscape(
                                                productCatalogueUrl()
                                            ) ?>"
                                    class="product-active-filter-clear">

                                    Clear All

                                </a>

                            </div>

                        <?php endif; ?>


                        <!-- ==============================
                             SEARCH RESULT INFORMATION
                        =============================== -->

                        <?php if (
                            $filters['search'] !== ''
                        ): ?>

                            <div class="product-search-summary">

                                <i class="bi bi-search"></i>

                                <span>

                                    Search results for

                                    <strong>

                                        "<?= productEscape(
                                                $filters['search']
                                            ) ?>"

                                    </strong>

                                </span>

                            </div>

                        <?php endif; ?>


                        <!-- ==============================
                             PRODUCT GRID
                        =============================== -->

                        <?php if (!empty($products)): ?>

                            <div
                                class="row g-3 g-xl-4 product-grid"
                                id="productGrid">

                                <?php foreach (
                                    $products as $product
                                ): ?>

                                    <div class="
                                        col-6
                                        col-md-4
                                        col-xxl-3
                                        product-grid-item
                                    ">

                                        <?php

                                        require ROOT_PATH
                                            . '/includes/product-card.php';

                                        ?>

                                    </div>

                                <?php endforeach; ?>

                            </div>


                            <!-- ==========================
                                 PAGINATION
                            =========================== -->

                            <?php if ($totalPages > 1): ?>

                                <div class="product-pagination-wrapper">


                                    <!-- Pagination Summary -->

                                    <div class="product-pagination-summary">

                                        Page

                                        <strong>

                                            <?= $currentPage ?>

                                        </strong>

                                        of

                                        <strong>

                                            <?= $totalPages ?>

                                        </strong>

                                    </div>


                                    <!-- Pagination Navigation -->

                                    <nav aria-label="Product pagination">

                                        <ul class="pagination product-pagination">


                                            <!-- First Page -->

                                            <li class="page-item <?= !$hasPrevious
                                                                        ? 'disabled'
                                                                        : '' ?>">

                                                <?php if ($hasPrevious): ?>

                                                    <a
                                                        class="page-link"
                                                        href="<?= productEscape(
                                                                    productPageUrl(
                                                                        1,
                                                                        $filters
                                                                    )
                                                                ) ?>"
                                                        aria-label="First page">

                                                        <i class="bi bi-chevron-double-left"></i>

                                                    </a>

                                                <?php else: ?>

                                                    <span
                                                        class="page-link"
                                                        aria-disabled="true">

                                                        <i class="bi bi-chevron-double-left"></i>

                                                    </span>

                                                <?php endif; ?>

                                            </li>


                                            <!-- Previous Page -->

                                            <li class="page-item <?= !$hasPrevious
                                                                        ? 'disabled'
                                                                        : '' ?>">

                                                <?php if ($hasPrevious): ?>

                                                    <a
                                                        class="page-link"
                                                        href="<?= productEscape(
                                                                    productPageUrl(
                                                                        $currentPage - 1,
                                                                        $filters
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

                                            <?php foreach (
                                                $paginationPages
                                                as $pageNumber
                                            ): ?>

                                                <?php if (
                                                    $pageNumber === '...'
                                                ): ?>

                                                    <li class="page-item disabled">

                                                        <span class="page-link">

                                                            ...

                                                        </span>

                                                    </li>

                                                <?php elseif (
                                                    $pageNumber ===
                                                    $currentPage
                                                ): ?>

                                                    <li class="page-item active">

                                                        <span
                                                            class="page-link"
                                                            aria-current="page">

                                                            <?= $pageNumber ?>

                                                        </span>

                                                    </li>

                                                <?php else: ?>

                                                    <li class="page-item">

                                                        <a
                                                            class="page-link"
                                                            href="<?= productEscape(
                                                                        productPageUrl(
                                                                            (int) $pageNumber,
                                                                            $filters
                                                                        )
                                                                    ) ?>">

                                                            <?= (int) $pageNumber ?>

                                                        </a>

                                                    </li>

                                                <?php endif; ?>

                                            <?php endforeach; ?>


                                            <!-- Next Page -->

                                            <li class="page-item <?= !$hasNext
                                                                        ? 'disabled'
                                                                        : '' ?>">

                                                <?php if ($hasNext): ?>

                                                    <a
                                                        class="page-link"
                                                        href="<?= productEscape(
                                                                    productPageUrl(
                                                                        $currentPage + 1,
                                                                        $filters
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


                                            <!-- Last Page -->

                                            <li class="page-item <?= !$hasNext
                                                                        ? 'disabled'
                                                                        : '' ?>">

                                                <?php if ($hasNext): ?>

                                                    <a
                                                        class="page-link"
                                                        href="<?= productEscape(
                                                                    productPageUrl(
                                                                        $totalPages,
                                                                        $filters
                                                                    )
                                                                ) ?>"
                                                        aria-label="Last page">

                                                        <i class="bi bi-chevron-double-right"></i>

                                                    </a>

                                                <?php else: ?>

                                                    <span
                                                        class="page-link"
                                                        aria-disabled="true">

                                                        <i class="bi bi-chevron-double-right"></i>

                                                    </span>

                                                <?php endif; ?>

                                            </li>

                                        </ul>

                                    </nav>

                                </div>

                            <?php endif; ?>


                        <?php else: ?>


                            <!-- ==========================
                                 NO PRODUCTS FOUND
                            =========================== -->

                            <div class="product-empty-state">

                                <div class="product-empty-icon">

                                    <i class="bi bi-bag-x"></i>

                                </div>


                                <?php if (
                                    $activeFilterCount > 0
                                ): ?>

                                    <h2>No Products Found</h2>

                                    <p>

                                        We couldn't find any
                                        products matching your
                                        selected filters.

                                        Try changing your search
                                        or removing some filters.

                                    </p>

                                <?php else: ?>

                                    <h2>Our Collection Is Growing</h2>

                                    <p>

                                        There are currently no
                                        approved products available.

                                        Please check back soon
                                        to explore new arrivals.

                                    </p>

                                <?php endif; ?>


                                <div class="product-empty-actions">

                                    <?php if (
                                        $activeFilterCount > 0
                                    ): ?>

                                        <a
                                            href="<?= productEscape(
                                                        productCatalogueUrl()
                                                    ) ?>"
                                            class="product-empty-primary-btn">

                                            <i class="bi bi-arrow-counterclockwise"></i>

                                            Clear All Filters

                                        </a>

                                    <?php endif; ?>


                                    <a
                                        href="<?= productEscape(
                                                    BASE_URL
                                                ) ?>"
                                        class="product-empty-secondary-btn">

                                        <i class="bi bi-house-door"></i>

                                        Back to Home

                                    </a>

                                </div>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endif; ?>

        </div>

    </section>


    <!-- ==================================================
         MARKETPLACE FEATURES SECTION
    =================================================== -->

    <section class="product-marketplace-benefits">

        <div class="container-fluid product-catalogue-container">

            <div class="row g-3">


                <!-- Verified Sellers -->

                <div class="col-6 col-lg-3">

                    <div class="product-benefit-card">

                        <div class="product-benefit-icon">

                            <i class="bi bi-shield-check"></i>

                        </div>

                        <div>

                            <h3>Verified Sellers</h3>

                            <p>

                                Shop from approved clothing owners.

                            </p>

                        </div>

                    </div>

                </div>


                <!-- Buy or Rent -->

                <div class="col-6 col-lg-3">

                    <div class="product-benefit-card">

                        <div class="product-benefit-icon">

                            <i class="bi bi-arrow-left-right"></i>

                        </div>

                        <div>

                            <h3>Buy or Rent</h3>

                            <p>

                                Choose the option that suits you.

                            </p>

                        </div>

                    </div>

                </div>


                <!-- Affordable Fashion -->

                <div class="col-6 col-lg-3">

                    <div class="product-benefit-card">

                        <div class="product-benefit-icon">

                            <i class="bi bi-wallet2"></i>

                        </div>

                        <div>

                            <h3>Affordable Fashion</h3>

                            <p>

                                Explore clothes for different budgets.

                            </p>

                        </div>

                    </div>

                </div>


                <!-- Sustainable Fashion -->

                <div class="col-6 col-lg-3">

                    <div class="product-benefit-card">

                        <div class="product-benefit-icon">

                            <i class="bi bi-recycle"></i>

                        </div>

                        <div>

                            <h3>Sustainable Fashion</h3>

                            <p>

                                Give quality clothes another life.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

</main>


<!-- ======================================================
     PRODUCT CATALOGUE JAVASCRIPT
======================================================= -->

<?php if ($productsJsExists): ?>

    <script
        src="<?= productEscape(
                    productUrl(
                        'assets/js/products.js?v='
                            . $productsJsVersion
                    )
                ) ?>"
        defer></script>

<?php endif; ?>


<?php

/* ==========================================================
   14. INCLUDE PUBLIC FOOTER
========================================================== */

require ROOT_PATH . '/includes/footer.php';

?>