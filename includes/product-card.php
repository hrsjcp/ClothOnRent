<?php

/* ==========================================================
   CLOTHONRENT - REUSABLE PRODUCT CARD
   File: includes/product-card.php
========================================================== */

require_once __DIR__ . '/product-common.php';
require_once __DIR__ . '/wishlist-common.php';


/* ==========================================================
   1. VALIDATE PRODUCT DATA
========================================================== */

if (
    !isset($product) ||
    !is_array($product) ||
    empty($product['id']) ||
    ($product['status'] ?? '') !== 'active'
) {
    return;
}


/* ==========================================================
   2. PREPARE PRODUCT INFORMATION
========================================================== */

$cardProductId = (int) $product['id'];

$cardProductName = (string) (
    $product['name'] ?? 'Untitled Product'
);

$cardProductCode = (string) (
    $product['product_code'] ?? ''
);

$cardProductUrl = productDetailsUrl(
    $cardProductId
);

$cardImageUrl = productImageUrl(
    $product['primary_image'] ?? null
);

$cardPlaceholderUrl = productUrl(
    'assets/images/product-placeholder.svg'
);

$cardCategory = (string) (
    $product['category_name'] ?? ''
);

$cardSubcategory = (string) (
    $product['subcategory_name'] ?? ''
);

$cardGender = productGenderLabel(
    $product['gender'] ?? ''
);

$cardSize = (string) (
    $product['size'] ?? ''
);

$cardBrand = (string) (
    $product['brand'] ?? ''
);

$cardCondition = productConditionLabel(
    $product['clothing_condition'] ?? ''
);

$cardListingType = (string) (
    $product['listing_type'] ?? ''
);

$cardListingLabel = productListingLabel(
    $cardListingType
);

$cardBadgeClass = productListingBadgeClass(
    $cardListingType
);


/* ==========================================================
   3. PRODUCT PRICING
========================================================== */

$cardCanBuy = productCanBuy($product);

$cardCanRent = productCanRent($product);

$cardOriginalPrice = (float) (
    $product['original_price'] ?? 0
);

$cardSellingPrice = (float) (
    $product['selling_price'] ?? 0
);

$cardRentalPrice = (float) (
    $product['rent_per_day'] ?? 0
);

$cardDiscount = $cardCanBuy
    ? productDiscountPercentage($product)
    : 0;

$cardIsNew = productIsNew($product, 7);


/* ==========================================================
   4. SELLER INFORMATION
========================================================== */

$cardSellerName = productSellerName(
    $product
);

$cardSellerLocation = productSellerLocation(
    $product
);

$cardSellerVerified = (
    $product['seller_verification_status'] ?? ''
) === 'verified';


/* ==========================================================
   5. WISHLIST CONFIGURATION

   Wishlist functionality will be enabled when
   the wishlist module is implemented.
========================================================== */

// Wishlist state is loaded from the current customer session.

?>


<!-- ======================================================
     PRODUCT CARD
======================================================= -->

<article
    class="product-card"
    data-product-id="<?= $cardProductId ?>"
    data-listing-type="<?= productEscape($cardListingType) ?>">


    <!-- ==================================================
         PRODUCT IMAGE SECTION
    =================================================== -->

    <div class="product-card-image-wrapper">


        <!-- Product Image -->

        <a
            href="<?= productEscape($cardProductUrl) ?>"
            class="product-card-image-link"
            aria-label="<?= productEscape($cardProductName) ?>">

            <img
                src="<?= productEscape($cardImageUrl) ?>"
                alt="<?= productEscape($cardProductName) ?>"
                class="product-card-image"
                loading="lazy"
                decoding="async"
                width="600"
                height="750"
                data-fallback="<?= productEscape($cardPlaceholderUrl) ?>">

        </a>


        <!-- Product Badges -->

        <div class="product-card-badges">


            <!-- Listing Type Badge -->

            <span
                class="product-badge <?= productEscape($cardBadgeClass) ?>">

                <?php if ($cardListingType === 'sell'): ?>

                    <i class="bi bi-bag-check"></i>

                <?php elseif ($cardListingType === 'rent'): ?>

                    <i class="bi bi-calendar-check"></i>

                <?php elseif ($cardListingType === 'both'): ?>

                    <i class="bi bi-arrow-left-right"></i>

                <?php endif; ?>

                <?= productEscape($cardListingLabel) ?>

            </span>


            <!-- Discount Badge -->

            <?php if ($cardDiscount > 0): ?>

                <span class="product-badge product-badge-discount">

                    <?= $cardDiscount ?>% OFF

                </span>

            <?php endif; ?>


            <!-- New Arrival Badge -->

            <?php if ($cardIsNew): ?>

                <span class="product-badge product-badge-new">

                    New Arrival

                </span>

            <?php endif; ?>

        </div>


        <!-- Wishlist Button -->

        <div class="product-card-actions">

            <?php
$wishId = (int) ($cardProductId);
$wishSaved = false;
$wishCustomer = wishlistCurrentCustomerId();
$wishReady = true;
if ($wishCustomer > 0) {
    try { $wishSaved = wishlistIsSaved($wishCustomer, $wishId); }
    catch (Throwable $e) { error_log('Wishlist state: ' . $e->getMessage()); $wishReady = false; }
}
$wishLabel = $wishSaved ? 'Remove from Wishlist' : 'Add to Wishlist';
?>
<?php if ($wishCustomer > 0): ?>
<form method="POST" action="<?= wishlistEscape(wishlistActionUrl()) ?>" class="wishlist-action-form m-0">
    <?= wishlistCsrfField() ?>
    <input type="hidden" name="action" value="<?= $wishSaved ? 'remove' : 'add' ?>">
    <input type="hidden" name="product_id" value="<?= $wishId ?>">
    <input type="hidden" name="return_url" value="<?= wishlistEscape(wishlistCurrentReturnUrl()) ?>">
    <button type="submit" class="product-wishlist-btn <?= $wishSaved ? 'is-saved active' : '' ?>" data-wishlist-toggle data-wishlist-saved="<?= $wishSaved ? 'true' : 'false' ?>" aria-pressed="<?= $wishSaved ? 'true' : 'false' ?>" aria-label="<?= wishlistEscape($wishLabel) ?>" title="<?= wishlistEscape($wishLabel) ?>" <?= !$wishReady ? 'disabled' : '' ?>>
        <i class="bi <?= $wishSaved ? 'bi-heart-fill' : 'bi-heart' ?>" aria-hidden="true"></i>
        
    </button>
</form>
<?php else: ?>
<a href="<?= wishlistEscape(wishlistLoginUrl()) ?>" class="product-wishlist-btn" aria-label="Log in to add to wishlist" title="Log in to add to wishlist">
    <i class="bi bi-heart" aria-hidden="true"></i>
</a>
<?php endif; ?>

        </div>


        <!-- Quick View Details -->

        <div class="product-card-image-overlay">

            <a
                href="<?= productEscape($cardProductUrl) ?>"
                class="product-quick-view">

                <i class="bi bi-eye"></i>

                Quick View

            </a>

        </div>

    </div>


    <!-- ==================================================
         PRODUCT INFORMATION SECTION
    =================================================== -->

    <div class="product-card-body">


        <!-- Category and Subcategory -->

        <div class="product-card-category">

            <?php if ($cardCategory !== ''): ?>

                <a
                    href="<?= productEscape(
                                productCatalogueUrl([
                                    'category_id' => (int) (
                                        $product['category_id'] ?? 0
                                    )
                                ])
                            ) ?>">

                    <?= productEscape($cardCategory) ?>

                </a>

            <?php endif; ?>


            <?php if ($cardSubcategory !== ''): ?>

                <span class="product-category-separator">

                    &bull;

                </span>

                <a
                    href="<?= productEscape(
                                productCatalogueUrl([
                                    'category_id' => (int) (
                                        $product['category_id'] ?? 0
                                    ),
                                    'subcategory_id' => (int) (
                                        $product['subcategory_id'] ?? 0
                                    )
                                ])
                            ) ?>">

                    <?= productEscape($cardSubcategory) ?>

                </a>

            <?php endif; ?>

        </div>


        <!-- Product Name -->

        <h3 class="product-card-title">

            <a
                href="<?= productEscape($cardProductUrl) ?>"
                title="<?= productEscape($cardProductName) ?>">

                <?= productEscape($cardProductName) ?>

            </a>

        </h3>


        <!-- Brand Name -->

        <?php if ($cardBrand !== ''): ?>

            <div class="product-card-brand">

                <?= productEscape($cardBrand) ?>

            </div>

        <?php endif; ?>


        <!-- Seller Information -->

        <div class="product-card-seller">

            <span class="product-card-seller-name">

                <i class="bi bi-shop"></i>

                <?= productEscape($cardSellerName) ?>

            </span>


            <?php if ($cardSellerVerified): ?>

                <span
                    class="product-verified-seller"
                    title="Verified Seller">

                    <i class="bi bi-patch-check-fill"></i>

                    Verified

                </span>

            <?php endif; ?>

        </div>


        <!-- Product Specifications -->

        <div class="product-card-specifications">


            <!-- Size -->

            <?php if ($cardSize !== ''): ?>

                <span class="product-specification-tag">

                    <i class="bi bi-rulers"></i>

                    Size: <?= productEscape($cardSize) ?>

                </span>

            <?php endif; ?>


            <!-- Clothing Condition -->

            <span class="product-specification-tag">

                <i class="bi bi-stars"></i>

                <?= productEscape($cardCondition) ?>

            </span>


            <!-- Gender -->

            <span class="product-specification-tag">

                <i class="bi bi-person"></i>

                <?= productEscape($cardGender) ?>

            </span>

        </div>


        <!-- Seller Location -->

        <div class="product-card-location">

            <i class="bi bi-geo-alt"></i>

            <span>

                <?= productEscape($cardSellerLocation) ?>

            </span>

        </div>


        <!-- Delivery Type -->

        <div class="product-card-delivery">

            <i class="bi bi-truck"></i>

            <span>

                <?= productEscape(
                    productDeliveryLabel(
                        $product['delivery_type'] ?? ''
                    )
                ) ?>

            </span>

        </div>


        <!-- ==============================================
             PRODUCT PRICING SECTION
        =============================================== -->

        <div class="product-card-pricing <?= (
                                                $cardCanBuy && $cardCanRent
                                            ) ? 'product-pricing-dual' : 'product-pricing-single' ?>">


            <!-- Purchase Price -->

            <?php if ($cardCanBuy): ?>

                <div class="product-price-block product-buy-price">

                    <span class="product-price-label">

                        Buy Price

                    </span>

                    <div class="product-price-value">

                        <?= productEscape(
                            productMoney($cardSellingPrice)
                        ) ?>

                    </div>


                    <?php if (
                        $cardOriginalPrice > $cardSellingPrice
                    ): ?>

                        <div class="product-original-price">

                            <del>

                                <?= productEscape(
                                    productMoney($cardOriginalPrice)
                                ) ?>

                            </del>

                        </div>

                    <?php endif; ?>

                </div>

            <?php endif; ?>


            <!-- Price Separator -->

            <?php if ($cardCanBuy && $cardCanRent): ?>

                <div
                    class="product-price-divider"
                    aria-hidden="true"></div>

            <?php endif; ?>


            <!-- Rental Price -->

            <?php if ($cardCanRent): ?>

                <div class="product-price-block product-rent-price">

                    <span class="product-price-label">

                        Rental Price

                    </span>

                    <div class="product-price-value">

                        <?= productEscape(
                            productMoney($cardRentalPrice)
                        ) ?>

                    </div>

                    <span class="product-rental-duration">

                        per day

                    </span>

                </div>

            <?php endif; ?>


            <!-- Price Unavailable -->

            <?php if (!$cardCanBuy && !$cardCanRent): ?>

                <div class="product-price-unavailable">

                    Price unavailable

                </div>

            <?php endif; ?>

        </div>


        <!-- Minimum Rental Duration -->

        <?php if ($cardCanRent): ?>

            <?php

            $cardMinimumRentalDays = max(
                1,
                (int) ($product['min_rental_days'] ?? 1)
            );

            ?>

            <div class="product-card-rental-info">

                <i class="bi bi-calendar-event"></i>

                Minimum rental:

                <?= $cardMinimumRentalDays ?>

                <?= $cardMinimumRentalDays === 1
                    ? 'day'
                    : 'days' ?>

            </div>

        <?php endif; ?>


        <!-- ==============================================
             PRODUCT CARD FOOTER
        =============================================== -->

        <div class="product-card-footer">

            <a
                href="<?= productEscape($cardProductUrl) ?>"
                class="product-view-btn">

                <span>View Details</span>

                <i class="bi bi-arrow-right"></i>

            </a>

        </div>

    </div>

</article>