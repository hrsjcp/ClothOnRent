<?php

/* ==========================================================
   CLOTHONRENT - PUBLIC PRODUCT FILTERS
   File: includes/product-filters.php
========================================================== */

require_once __DIR__ . '/product-common.php';


/* ==========================================================
   1. INITIALIZE FILTERS
========================================================== */

$filters = productNormalizeFilters(
    isset($filters) && is_array($filters)
        ? $filters
        : $_GET
);

$filterActiveCount = productActiveFilterCount(
    $filters
);


/* ==========================================================
   2. FETCH DYNAMIC FILTER OPTIONS
========================================================== */

$filterCategories = productGetCategories();

$filterSubcategories = productGetSubcategories();

$filterSizes = productGetSizes($filters);

$filterBrands = productGetBrands($filters);

$filterColors = productGetColors($filters);

$filterStates = productGetStates($filters);

$filterCities = productGetCities($filters);

$filterPriceRange = productGetPriceRange(
    $filters
);


/* ==========================================================
   3. PRESERVE SELECTED FILTER OPTIONS

   Preserve selected values even when other filters
   result in zero matching products.
========================================================== */

$filterPreserveValue = static function (
    array $options,
    string $selected
): array {

    if (
        $selected !== '' &&
        !in_array($selected, $options, true)
    ) {
        $options[] = $selected;
    }

    return $options;
};

$filterSizes = $filterPreserveValue(
    $filterSizes,
    $filters['size']
);

$filterBrands = $filterPreserveValue(
    $filterBrands,
    $filters['brand']
);

$filterColors = $filterPreserveValue(
    $filterColors,
    $filters['color']
);

$filterStates = $filterPreserveValue(
    $filterStates,
    $filters['state']
);

$filterCities = $filterPreserveValue(
    $filterCities,
    $filters['city']
);


/* ==========================================================
   4. STATIC FILTER OPTIONS
========================================================== */

$filterListingTypes = [

    '' => 'All Products',

    'sell' => 'Buy Clothes',

    'rent' => 'Rent Clothes',

    'both' => 'Buy or Rent'
];

$filterGenders = [

    '' => 'All Genders',

    'men' => 'Men',

    'women' => 'Women',

    'kids' => 'Kids',

    'unisex' => 'Unisex'
];

$filterConditions = [

    'new' => 'Brand New',

    'like_new' => 'Like New',

    'good' => 'Good Condition',

    'fair' => 'Fair Condition'
];

$filterDeliveryTypes = [

    '' => 'All Options',

    'pickup' => 'Self Pickup',

    'delivery' => 'Delivery Available',

    'both' => 'Delivery & Pickup'
];


/* ==========================================================
   5. PRICE FILTER LABEL
========================================================== */

if ($filters['listing_type'] === 'rent') {

    $filterPriceLabel = 'Daily Rental Price';

    $filterPriceHelp =
        'Filter products by rental price per day.';
} elseif (
    $filters['listing_type'] === 'sell' ||
    $filters['listing_type'] === 'both'
) {

    $filterPriceLabel = 'Purchase Price';

    $filterPriceHelp =
        'Filter products by their selling price.';
} else {

    $filterPriceLabel = 'Price Range';

    $filterPriceHelp =
        'Purchase price for sale listings and daily rent '
        . 'for rent-only listings.';
}


/* ==========================================================
   6. FILTER URLS
========================================================== */

$filterFormUrl = productCatalogueUrl();

$filterResetUrl = productCatalogueUrl();

?>

<!-- ======================================================
     MOBILE FILTER OVERLAY
======================================================= -->

<div
    class="product-filter-overlay"
    id="productFilterOverlay"
    aria-hidden="true"
    hidden></div>


<!-- ======================================================
     PRODUCT FILTER SIDEBAR
======================================================= -->

<aside
    class="product-filter-sidebar"
    id="productFilterSidebar"
    aria-label="Product filters">


    <!-- ==================================================
         FILTER HEADER
    =================================================== -->

    <div class="product-filter-header">

        <div class="product-filter-heading">

            <i class="bi bi-sliders"></i>

            <h2>Filters</h2>

            <?php if ($filterActiveCount > 0): ?>

                <span class="product-filter-count">

                    <?= $filterActiveCount ?>

                </span>

            <?php endif; ?>

        </div>


        <div class="product-filter-header-actions">

            <a
                href="<?= productEscape($filterResetUrl) ?>"
                class="product-filter-clear">

                Clear All

            </a>

            <button
                type="button"
                class="product-filter-close d-lg-none"
                id="productFilterClose"
                aria-label="Close filters">

                <i class="bi bi-x-lg"></i>

            </button>

        </div>

    </div>


    <!-- ==================================================
         FILTER FORM
    =================================================== -->

    <form
        method="GET"
        action="<?= productEscape($filterFormUrl) ?>"
        id="productFilterForm"
        class="product-filter-form">


        <!-- Preserve Current Sorting -->

        <input
            type="hidden"
            name="sort"
            value="<?= productEscape($filters['sort']) ?>">


        <!-- ==============================================
             SEARCH PRODUCTS
        =============================================== -->

        <div class="product-filter-section">

            <label
                for="filterSearch"
                class="product-filter-title">

                Search Products

            </label>

            <div class="product-filter-search">

                <i class="bi bi-search"></i>

                <input
                    type="search"
                    name="search"
                    id="filterSearch"
                    class="form-control product-filter-control"
                    placeholder="Search clothes..."
                    maxlength="150"
                    value="<?= productEscape(
                                $filters['search']
                            ) ?>">

            </div>

        </div>


        <!-- ==============================================
             LISTING TYPE
        =============================================== -->

        <fieldset class="product-filter-section">

            <legend class="product-filter-title">

                Listing Type

            </legend>

            <div class="product-filter-options">

                <?php foreach (
                    $filterListingTypes as $value => $label
                ): ?>

                    <?php

                    $filterOptionId =
                        'filterListing_' .
                        ($value === '' ? 'all' : $value);

                    ?>

                    <div class="form-check product-filter-option">

                        <input
                            type="radio"
                            class="form-check-input"
                            name="listing_type"
                            id="<?= productEscape($filterOptionId) ?>"
                            value="<?= productEscape($value) ?>"
                            <?= $filters['listing_type'] === $value
                                ? 'checked'
                                : '' ?>>

                        <label
                            class="form-check-label"
                            for="<?= productEscape($filterOptionId) ?>">

                            <?= productEscape($label) ?>

                        </label>

                    </div>

                <?php endforeach; ?>

            </div>

        </fieldset>


        <!-- ==============================================
             GENDER FILTER
        =============================================== -->

        <fieldset class="product-filter-section">

            <legend class="product-filter-title">

                Gender

            </legend>

            <div class="product-filter-options">

                <?php foreach (
                    $filterGenders as $value => $label
                ): ?>

                    <?php

                    $filterOptionId =
                        'filterGender_' .
                        ($value === '' ? 'all' : $value);

                    ?>

                    <div class="form-check product-filter-option">

                        <input
                            type="radio"
                            class="form-check-input"
                            name="gender"
                            id="<?= productEscape($filterOptionId) ?>"
                            value="<?= productEscape($value) ?>"
                            <?= $filters['gender'] === $value
                                ? 'checked'
                                : '' ?>>

                        <label
                            class="form-check-label"
                            for="<?= productEscape($filterOptionId) ?>">

                            <?= productEscape($label) ?>

                        </label>

                    </div>

                <?php endforeach; ?>

            </div>

        </fieldset>


        <!-- ==============================================
             CATEGORY FILTER
        =============================================== -->

        <div class="product-filter-section">

            <label
                for="filterCategory"
                class="product-filter-title">

                Category

            </label>

            <select
                name="category_id"
                id="filterCategory"
                class="form-select product-filter-control">

                <option value="">

                    All Categories

                </option>

                <?php foreach (
                    $filterCategories as $filterCategory
                ): ?>

                    <option
                        value="<?= (int) $filterCategory['id'] ?>"
                        <?= $filters['category_id'] ===
                            (int) $filterCategory['id']
                            ? 'selected'
                            : '' ?>>

                        <?= productEscape(
                            $filterCategory['name']
                        ) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <!-- ==============================================
             SUBCATEGORY FILTER
        =============================================== -->

        <div class="product-filter-section">

            <label
                for="filterSubcategory"
                class="product-filter-title">

                Subcategory

            </label>

            <select
                name="subcategory_id"
                id="filterSubcategory"
                class="form-select product-filter-control">

                <option value="">

                    All Subcategories

                </option>

                <?php foreach (
                    $filterSubcategories as $filterSubcategory
                ): ?>

                    <option
                        value="<?= (int) $filterSubcategory['id'] ?>"

                        data-category-id="<?= (int) (
                                                $filterSubcategory['category_id']
                                            ) ?>"

                        <?= $filters['subcategory_id'] ===
                            (int) $filterSubcategory['id']
                            ? 'selected'
                            : '' ?>>

                        <?= productEscape(
                            $filterSubcategory['category_name']
                                . ' - '
                                . $filterSubcategory['name']
                        ) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <small class="product-filter-help">

                Select a category to narrow subcategories.

            </small>

        </div>


        <!-- ==============================================
             SIZE FILTER
        =============================================== -->

        <div class="product-filter-section">

            <label
                for="filterSize"
                class="product-filter-title">

                Size

            </label>

            <select
                name="size"
                id="filterSize"
                class="form-select product-filter-control">

                <option value="">

                    All Sizes

                </option>

                <?php foreach ($filterSizes as $filterSize): ?>

                    <option
                        value="<?= productEscape($filterSize) ?>"
                        <?= $filters['size'] === $filterSize
                            ? 'selected'
                            : '' ?>>

                        <?= productEscape($filterSize) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <!-- ==============================================
             BRAND FILTER
        =============================================== -->

        <div class="product-filter-section">

            <label
                for="filterBrand"
                class="product-filter-title">

                Brand

            </label>

            <select
                name="brand"
                id="filterBrand"
                class="form-select product-filter-control">

                <option value="">

                    All Brands

                </option>

                <?php foreach ($filterBrands as $filterBrand): ?>

                    <option
                        value="<?= productEscape($filterBrand) ?>"
                        <?= $filters['brand'] === $filterBrand
                            ? 'selected'
                            : '' ?>>

                        <?= productEscape($filterBrand) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <!-- ==============================================
             COLOR FILTER
        =============================================== -->

        <div class="product-filter-section">

            <label
                for="filterColor"
                class="product-filter-title">

                Color

            </label>

            <select
                name="color"
                id="filterColor"
                class="form-select product-filter-control">

                <option value="">

                    All Colors

                </option>

                <?php foreach ($filterColors as $filterColor): ?>

                    <option
                        value="<?= productEscape($filterColor) ?>"
                        <?= $filters['color'] === $filterColor
                            ? 'selected'
                            : '' ?>>

                        <?= productEscape($filterColor) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <!-- ==============================================
             CLOTHING CONDITION FILTER
        =============================================== -->

        <div class="product-filter-section">

            <label
                for="filterCondition"
                class="product-filter-title">

                Clothing Condition

            </label>

            <select
                name="condition"
                id="filterCondition"
                class="form-select product-filter-control">

                <option value="">

                    All Conditions

                </option>

                <?php foreach (
                    $filterConditions as $value => $label
                ): ?>

                    <option
                        value="<?= productEscape($value) ?>"
                        <?= $filters['condition'] === $value
                            ? 'selected'
                            : '' ?>>

                        <?= productEscape($label) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <!-- ==============================================
             PRICE RANGE FILTER
        =============================================== -->

        <div class="product-filter-section">

            <h3
                class="product-filter-title"
                id="productFilterPriceTitle">

                <?= productEscape($filterPriceLabel) ?>

            </h3>


            <div class="product-filter-price-range">

                <div class="row g-2">


                    <!-- Minimum Price -->

                    <div class="col-6">

                        <label
                            for="filterMinPrice"
                            class="product-filter-small-label">

                            Minimum

                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                ₹

                            </span>

                            <input
                                type="number"
                                name="min_price"
                                id="filterMinPrice"
                                class="form-control product-filter-control"
                                min="0"
                                max="9999999999.99"
                                step="0.01"
                                placeholder="Min"
                                value="<?= productEscape(
                                            $filters['min_price']
                                        ) ?>">

                        </div>

                    </div>


                    <!-- Maximum Price -->

                    <div class="col-6">

                        <label
                            for="filterMaxPrice"
                            class="product-filter-small-label">

                            Maximum

                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                ₹

                            </span>

                            <input
                                type="number"
                                name="max_price"
                                id="filterMaxPrice"
                                class="form-control product-filter-control"
                                min="0"
                                max="9999999999.99"
                                step="0.01"
                                placeholder="Max"
                                value="<?= productEscape(
                                            $filters['max_price']
                                        ) ?>">

                        </div>

                    </div>

                </div>

            </div>


            <!-- Available Price Range -->

            <?php if (
                $filterPriceRange['max_price'] > 0
            ): ?>

                <div class="product-filter-available-price">

                    Available range:

                    <strong>

                        <?= productEscape(
                            productMoney(
                                $filterPriceRange['min_price']
                            )
                        ) ?>

                        -

                        <?= productEscape(
                            productMoney(
                                $filterPriceRange['max_price']
                            )
                        ) ?>

                    </strong>

                </div>

            <?php endif; ?>


            <small
                class="product-filter-help"
                id="productFilterPriceHelp">

                <?= productEscape($filterPriceHelp) ?>

            </small>

        </div>


        <!-- ==============================================
             SELLER LOCATION
        =============================================== -->

        <div class="product-filter-section">

            <h3 class="product-filter-title">

                <i class="bi bi-geo-alt"></i>

                Seller Location

            </h3>


            <!-- State -->

            <div class="mb-3">

                <label
                    for="filterState"
                    class="product-filter-small-label">

                    State

                </label>

                <select
                    name="state"
                    id="filterState"
                    class="form-select product-filter-control">

                    <option value="">

                        All States

                    </option>

                    <?php foreach (
                        $filterStates as $filterState
                    ): ?>

                        <option
                            value="<?= productEscape($filterState) ?>"
                            <?= $filters['state'] === $filterState
                                ? 'selected'
                                : '' ?>>

                            <?= productEscape($filterState) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- City -->

            <div>

                <label
                    for="filterCity"
                    class="product-filter-small-label">

                    City

                </label>

                <select
                    name="city"
                    id="filterCity"
                    class="form-select product-filter-control">

                    <option value="">

                        All Cities

                    </option>

                    <?php foreach (
                        $filterCities as $filterCity
                    ): ?>

                        <option
                            value="<?= productEscape($filterCity) ?>"
                            <?= $filters['city'] === $filterCity
                                ? 'selected'
                                : '' ?>>

                            <?= productEscape($filterCity) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <small class="product-filter-help">

                    Apply filters after changing the state
                    to refresh available cities.

                </small>

            </div>

        </div>


        <!-- ==============================================
             DELIVERY TYPE FILTER
        =============================================== -->

        <div class="product-filter-section">

            <label
                for="filterDeliveryType"
                class="product-filter-title">

                Delivery Type

            </label>

            <select
                name="delivery_type"
                id="filterDeliveryType"
                class="form-select product-filter-control">

                <?php foreach (
                    $filterDeliveryTypes as $value => $label
                ): ?>

                    <option
                        value="<?= productEscape($value) ?>"
                        <?= $filters['delivery_type'] === $value
                            ? 'selected'
                            : '' ?>>

                        <?= productEscape($label) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <!-- ==============================================
             FILTER ACTION BUTTONS
        =============================================== -->

        <div class="product-filter-footer">

            <button
                type="submit"
                class="product-filter-apply-btn">

                <i class="bi bi-funnel"></i>

                Apply Filters

            </button>


            <a
                href="<?= productEscape($filterResetUrl) ?>"
                class="product-filter-reset-btn">

                <i class="bi bi-arrow-counterclockwise"></i>

                Reset Filters

            </a>

        </div>

    </form>

</aside>