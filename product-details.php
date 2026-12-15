<?php

declare(strict_types=1);

/* ==========================================================
   CLOTHONRENT - PUBLIC PRODUCT DETAILS
   File: product-details.php
========================================================== */

require_once __DIR__ . '/includes/product-common.php';

require_once ROOT_PATH . '/customer/includes/common.php';
require_once ROOT_PATH . '/includes/wishlist-common.php';
header('Cache-Control: private, no-store, max-age=0');


/* ==========================================================
   1. INITIALIZE CUSTOMER SESSION
========================================================== */

$publicCustomer = customerCurrentUser();

$isCustomerLoggedIn = $publicCustomer !== null;


/* ==========================================================
   2. INITIALIZE VARIABLES
========================================================== */

$productId = filter_var(
    $_GET['id'] ?? null,
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 1
        ]
    ]
);

$product = null;

$productImages = [];

$relatedProducts = [];

$unavailableDates = [];

$pageError = '';

$availabilityError = '';

$availabilitySuccess = '';

$availabilityChecked = false;

$isRentalAvailable = false;

$rentalDays = 0;

$rentalAmount = 0;

$rentalTotal = 0;

$startDate = '';

$endDate = '';

$today = date('Y-m-d');

$pageTitle = 'Product Details | ClothOnRent';

$pageDescription = 'Explore product details on ClothOnRent.';

$bodyClass = 'product-details-page';


/* ==========================================================
   3. LOCAL HELPER FUNCTIONS
========================================================== */

function detailsEscape($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}


function detailsMoney($amount): string
{
    return '₹' . number_format(
        (float) $amount,
        2
    );
}


function detailsLabel(?string $value): string
{
    if (empty($value)) {
        return 'Not specified';
    }

    return ucwords(
        str_replace('_', ' ', $value)
    );
}


function detailsImageUrl(?string $imagePath): string
{
    $placeholder =
        BASE_URL . 'assets/images/product-placeholder.svg';

    if (empty($imagePath)) {
        return $placeholder;
    }

    $imagePath = str_replace('\\', '/', $imagePath);

    /*
     * Only allow local uploaded product images.
     */

    $filename = basename($imagePath);

    if (!preg_match(
        '/^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i',
        $filename
    )) {
        return $placeholder;
    }

    $relativePath = 'uploads/products/' . $filename;

    if (!is_file(ROOT_PATH . '/' . $relativePath)) {
        return $placeholder;
    }

    return BASE_URL . $relativePath;
}


function detailsValidDate(string $date): bool
{
    $parsedDate = DateTimeImmutable::createFromFormat(
        '!Y-m-d',
        $date
    );

    return $parsedDate !== false
        && $parsedDate->format('Y-m-d') === $date;
}


/* ==========================================================
   4. FETCH PRODUCT DETAILS
========================================================== */

if ($productId === false) {

    http_response_code(404);

    $pageError = 'The requested product could not be found.';
} else {

    try {

        $statement = $pdo->prepare("
            SELECT
                p.*,

                c.name AS category_name,

                sc.name AS subcategory_name,

                sp.seller_code,
                sp.seller_type,
                sp.business_name,
                sp.city AS seller_city,
                sp.state AS seller_state,
                sp.verification_status,

                u.name AS seller_name

            FROM products p

            INNER JOIN categories c
                ON c.id = p.category_id

            INNER JOIN subcategories sc
                ON sc.id = p.subcategory_id
                AND sc.category_id = p.category_id

            INNER JOIN seller_profiles sp
                ON sp.id = p.seller_id

            INNER JOIN users u
                ON u.id = sp.user_id

            WHERE p.id = :product_id

            AND p.status = 'active'

            AND sp.status = 'active'

            AND sp.verification_status = 'verified'

            AND u.status = 'active'

            AND c.status = 'active'

            AND sc.status = 'active'

            LIMIT 1
        ");

        $statement->execute([
            'product_id' => $productId
        ]);

        $product = $statement->fetch(
            PDO::FETCH_ASSOC
        );

        if (!$product) {

            $product = null;

            http_response_code(404);

            $pageError =
                'This product is unavailable or no longer listed.';
        } else {

            $pageTitle =
                $product['name'] . ' | ClothOnRent';

            $pageDescription =
                mb_substr(
                    strip_tags(
                        (string) $product['description']
                    ),
                    0,
                    160
                );


            /* ==============================================
               FETCH PRODUCT IMAGES
            ============================================== */

            $imageStatement = $pdo->prepare("
                SELECT
                    id,
                    image_path,
                    is_primary,
                    display_order

                FROM product_images

                WHERE product_id = :product_id

                ORDER BY
                    is_primary DESC,
                    display_order ASC,
                    id ASC
            ");

            $imageStatement->execute([
                'product_id' => $productId
            ]);

            $productImages = $imageStatement->fetchAll(
                PDO::FETCH_ASSOC
            );


            /* ==============================================
               FETCH UNAVAILABLE RENTAL DATES
            ============================================== */

            if (in_array(
                $product['listing_type'],
                ['rent', 'both'],
                true
            )) {

                $dateStatement = $pdo->prepare("
                    SELECT
                        start_date,
                        end_date

                    FROM product_unavailable_dates

                    WHERE product_id = :product_id

                    AND end_date >= :today

                    ORDER BY start_date ASC
                ");

                $dateStatement->execute([
                    'product_id' => $productId,
                    'today' => $today
                ]);

                $unavailableDates =
                    $dateStatement->fetchAll(
                        PDO::FETCH_ASSOC
                    );
            }


            /* ==============================================
               FETCH RELATED PRODUCTS
            ============================================== */

            $relatedStatement = $pdo->prepare("
                SELECT
                    p.*,

                    c.name AS category_name,

                    sc.name AS subcategory_name,

                    sp.business_name,
                    sp.city AS seller_city,
                    sp.state AS seller_state,
                    sp.verification_status,

                    u.name AS seller_name,

                    (
                        SELECT pi.image_path

                        FROM product_images pi

                        WHERE pi.product_id = p.id

                        ORDER BY
                            pi.is_primary DESC,
                            pi.display_order ASC,
                            pi.id ASC

                        LIMIT 1

                    ) AS primary_image

                FROM products p

                INNER JOIN categories c
                    ON c.id = p.category_id

                INNER JOIN subcategories sc
                    ON sc.id = p.subcategory_id
                    AND sc.category_id = p.category_id

                INNER JOIN seller_profiles sp
                    ON sp.id = p.seller_id

                INNER JOIN users u
                    ON u.id = sp.user_id

                WHERE p.category_id = :category_id

                AND p.id != :product_id

                AND p.status = 'active'

                AND sp.status = 'active'

                AND sp.verification_status = 'verified'

                AND u.status = 'active'

                AND c.status = 'active'

                AND sc.status = 'active'

                ORDER BY
                    p.created_at DESC,
                    p.id DESC

                LIMIT 4
            ");

            $relatedStatement->execute([
                'category_id' => $product['category_id'],
                'product_id' => $productId
            ]);

            $relatedProducts =
                $relatedStatement->fetchAll(
                    PDO::FETCH_ASSOC
                );
        }
    } catch (PDOException $exception) {

        error_log(
            'Product details error: '
                . $exception->getMessage()
        );

        http_response_code(503);

        $product = null;

        $pageError =
            'Unable to load product details. Please try again later.';
    }
}


/* ==========================================================
   5. PREPARE PRODUCT DISPLAY DATA
========================================================== */

if ($product !== null) {

    $canBuy = in_array(
        $product['listing_type'],
        ['sell', 'both'],
        true
    ) && $product['selling_price'] !== null
        && (float) $product['selling_price'] > 0;


    $canRent = in_array(
        $product['listing_type'],
        ['rent', 'both'],
        true
    ) && $product['rent_per_day'] !== null
        && (float) $product['rent_per_day'] > 0;


    $sellingPrice = (float) (
        $product['selling_price'] ?? 0
    );

    $originalPrice = (float) (
        $product['original_price'] ?? 0
    );

    $rentPerDay = (float) (
        $product['rent_per_day'] ?? 0
    );

    $securityDeposit = max(
        0,
        (float) ($product['security_deposit'] ?? 0)
    );

    $minRentalDays = max(
        1,
        (int) ($product['min_rental_days'] ?? 1)
    );

    $maxRentalDays = max(
        $minRentalDays,
        (int) ($product['max_rental_days'] ?? 30)
    );


    /* Calculate Discount */

    $discountPercentage = 0;

    if (
        $canBuy &&
        $originalPrice > $sellingPrice
    ) {

        $discountPercentage = (int) round(
            (
                ($originalPrice - $sellingPrice)
                / $originalPrice
            ) * 100
        );
    }


    /* Seller Display Name */

    $sellerDisplayName =
        !empty($product['business_name'])
        ? $product['business_name']
        : $product['seller_name'];


    /* Seller Location */

    $sellerLocation = implode(
        ', ',
        array_filter([
            $product['seller_city'] ?? '',
            $product['seller_state'] ?? ''
        ])
    );


    /* Primary Product Image */

    $mainImage = detailsImageUrl(
        $productImages[0]['image_path'] ?? null
    );


    /* Default Purchase Mode */

    $selectedMode = $canBuy ? 'buy' : 'rent';

    $requestedMode = $_GET['mode'] ?? '';

    if ($requestedMode === 'rent' && $canRent) {

        $selectedMode = 'rent';
    } elseif ($requestedMode === 'buy' && $canBuy) {

        $selectedMode = 'buy';
    }


    /* Product Specifications */

    $specifications = [

        [
            'icon' => 'bi-tag',
            'label' => 'Product Code',
            'value' => $product['product_code']
        ],

        [
            'icon' => 'bi-bookmark',
            'label' => 'Brand',
            'value' => $product['brand']
                ?: 'Not specified'
        ],

        [
            'icon' => 'bi-rulers',
            'label' => 'Size',
            'value' => $product['size']
        ],

        [
            'icon' => 'bi-palette',
            'label' => 'Color',
            'value' => $product['color']
        ],

        [
            'icon' => 'bi-layers',
            'label' => 'Fabric',
            'value' => $product['fabric']
                ?: 'Not specified'
        ],

        [
            'icon' => 'bi-people',
            'label' => 'Gender',
            'value' => detailsLabel(
                $product['gender']
            )
        ],

        [
            'icon' => 'bi-stars',
            'label' => 'Condition',
            'value' => detailsLabel(
                $product['clothing_condition']
            )
        ],

        [
            'icon' => 'bi-truck',
            'label' => 'Delivery Type',
            'value' => match ($product['delivery_type']) {
                'pickup' => 'Self Pickup',
                'delivery' => 'Delivery',
                'both' => 'Pickup & Delivery',
                default => 'Not specified'
            }
        ]
    ];
}


/* ==========================================================
   6. SERVER-SIDE RENTAL AVAILABILITY CHECK
========================================================== */

if (
    $product !== null &&
    isset($_GET['check_availability'])
) {

    $availabilityChecked = true;

    $selectedMode = 'rent';

    $startDate = is_string(
        $_GET['start_date'] ?? null
    ) ? trim($_GET['start_date']) : '';

    $endDate = is_string(
        $_GET['end_date'] ?? null
    ) ? trim($_GET['end_date']) : '';


    /* Validate Rental Listing */

    if (!$canRent) {

        $availabilityError =
            'This product is not available for rent.';

        $selectedMode = 'buy';
    } elseif (
        !detailsValidDate($startDate) ||
        !detailsValidDate($endDate)
    ) {

        $availabilityError =
            'Please select valid rental start and end dates.';
    } elseif ($startDate < $today) {

        $availabilityError =
            'Rental start date cannot be in the past.';
    } elseif ($endDate < $startDate) {

        $availabilityError =
            'End date cannot be earlier than start date.';
    } else {

        $start = new DateTimeImmutable($startDate);

        $end = new DateTimeImmutable($endDate);


        /*
         * Inclusive rental duration.
         *
         * Example:
         * 24 January to 26 January = 3 rental days.
         */

        $rentalDays =
            (int) $start->diff($end)->days + 1;


        /* Minimum Rental Duration */

        if ($rentalDays < $minRentalDays) {

            $availabilityError =
                'Minimum rental duration is '
                . $minRentalDays
                . ' day(s).';


            /* Maximum Rental Duration */
        } elseif ($rentalDays > $maxRentalDays) {

            $availabilityError =
                'Maximum rental duration is '
                . $maxRentalDays
                . ' day(s).';
        } else {

            try {

                /*
                 * Check whether any unavailable date
                 * overlaps the requested rental period.
                 */

                $availabilityStatement = $pdo->prepare("
                    SELECT COUNT(*)

                    FROM product_unavailable_dates

                    WHERE product_id = :product_id

                    AND start_date <= :requested_end

                    AND end_date >= :requested_start
                ");

                $availabilityStatement->execute([

                    'product_id' => $productId,

                    'requested_end' => $endDate,

                    'requested_start' => $startDate
                ]);

                $conflictingDates = (int)
                $availabilityStatement->fetchColumn();


                if ($conflictingDates > 0) {

                    $availabilityError =
                        'This product is unavailable during '
                        . 'your selected rental dates. '
                        . 'Please select different dates.';
                } else {

                    $isRentalAvailable = true;

                    $rentalAmount = round(
                        $rentPerDay * $rentalDays,
                        2
                    );

                    $rentalTotal = round(
                        $rentalAmount + $securityDeposit,
                        2
                    );

                    $availabilitySuccess =
                        'The product is currently available '
                        . 'for your selected rental dates.';
                }
            } catch (PDOException $exception) {

                error_log(
                    'Rental availability error: '
                        . $exception->getMessage()
                );

                $availabilityError =
                    'Unable to check availability. '
                    . 'Please try again.';
            }
        }
    }
}


/* ==========================================================
   7. LOAD PRODUCT STYLES AND SCRIPTS
========================================================== */

$productsCssPath =
    ROOT_PATH . '/assets/css/products.css';

$productsJsPath =
    ROOT_PATH . '/assets/js/products.js';

require ROOT_PATH . '/includes/header.php';

?>

<?php if (is_file($productsCssPath)): ?>

    <link
        rel="stylesheet"
        href="<?= detailsEscape(
                    BASE_URL
                        . 'assets/css/products.css?v='
                        . filemtime($productsCssPath)
                ) ?>">

<?php endif; ?>


<?php

require ROOT_PATH . '/includes/navbar.php';

?>


<!-- ======================================================
     MAIN PRODUCT DETAILS PAGE
======================================================= -->

<main class="product-details-main">

    <div class="container-fluid product-catalogue-container">


        <?php if ($product === null): ?>


            <!-- PRODUCT NOT FOUND -->

            <div class="product-empty-state my-5">

                <div class="product-empty-icon">

                    <i class="bi bi-bag-x"></i>

                </div>

                <h2>Product Unavailable</h2>

                <p>

                    <?= detailsEscape($pageError) ?>

                </p>

                <div class="product-empty-actions">

                    <a
                        href="<?= BASE_URL ?>products.php"
                        class="product-empty-primary-btn">

                        <i class="bi bi-grid"></i>

                        Explore Products

                    </a>

                    <a
                        href="<?= BASE_URL ?>"
                        class="product-empty-secondary-btn">

                        Back to Home

                    </a>

                </div>

            </div>


        <?php else: ?>


            <!-- ==========================================
                 BREADCRUMB
            =========================================== -->

            <nav
                class="product-breadcrumb pt-4"
                aria-label="Breadcrumb">

                <a href="<?= BASE_URL ?>">

                    <i class="bi bi-house-door"></i>

                    Home

                </a>

                <i class="bi bi-chevron-right"></i>

                <a href="<?= BASE_URL ?>products.php">

                    Products

                </a>

                <i class="bi bi-chevron-right"></i>

                <a href="<?= detailsEscape(
                                BASE_URL
                                    . 'products.php?category_id='
                                    . (int) $product['category_id']
                            ) ?>">

                    <?= detailsEscape(
                        $product['category_name']
                    ) ?>

                </a>

                <i class="bi bi-chevron-right"></i>

                <a href="<?= detailsEscape(
                                BASE_URL
                                    . 'products.php?category_id='
                                    . (int) $product['category_id']
                                    . '&subcategory_id='
                                    . (int) $product['subcategory_id']
                            ) ?>">

                    <?= detailsEscape(
                        $product['subcategory_name']
                    ) ?>

                </a>

                <i class="bi bi-chevron-right"></i>

                <span aria-current="page">

                    <?= detailsEscape($product['name']) ?>

                </span>

            </nav>


            <!-- ==========================================
                 PRODUCT MAIN CONTENT
            =========================================== -->

            <section class="product-details-layout">

                <div class="row g-4 g-xl-5">


                    <!-- ==================================
                         LEFT SIDE - PRODUCT GALLERY
                    =================================== -->

                    <div class="col-lg-6">

                        <div class="product-details-gallery">


                            <!-- Main Image -->

                            <div class="product-details-main-image">

                                <img
                                    src="<?= detailsEscape(
                                                $mainImage
                                            ) ?>"
                                    alt="<?= detailsEscape(
                                                $product['name']
                                            ) ?>"
                                    id="productMainImage"
                                    class="img-fluid"
                                    fetchpriority="high">


                                <!-- Listing Badges -->

                                <div class="product-details-badges">

                                    <span class="product-badge">

                                        <?= match ($product['listing_type']) {
                                            'sell' => 'For Sale',
                                            'rent' => 'For Rent',
                                            'both' => 'Buy or Rent',
                                            default => 'Product'
                                        } ?>

                                    </span>

                                    <?php if (
                                        $discountPercentage > 0
                                    ): ?>

                                        <span class="
                                            product-badge
                                            product-badge-discount
                                        ">

                                            <?= $discountPercentage ?>% OFF

                                        </span>

                                    <?php endif; ?>

                                </div>

                            </div>


                            <!-- Image Thumbnails -->

                            <?php if (
                                count($productImages) > 1
                            ): ?>

                                <div class="product-gallery-thumbnails">

                                    <?php foreach (
                                        $productImages
                                        as $index => $image
                                    ): ?>

                                        <?php

                                        $imageUrl = detailsImageUrl(
                                            $image['image_path']
                                        );

                                        ?>

                                        <button
                                            type="button"

                                            class="product-gallery-thumbnail
                                            <?= $index === 0
                                                ? 'active'
                                                : '' ?>"

                                            data-product-image="<?= detailsEscape(
                                                                    $imageUrl
                                                                ) ?>"

                                            aria-label="View product image <?= $index + 1 ?>"

                                            aria-pressed="<?= $index === 0
                                                                ? 'true'
                                                                : 'false' ?>">

                                            <img
                                                src="<?= detailsEscape(
                                                            $imageUrl
                                                        ) ?>"
                                                alt="Product image <?= $index + 1 ?>"
                                                loading="lazy">

                                        </button>

                                    <?php endforeach; ?>

                                </div>

                            <?php endif; ?>


                            <!-- Gallery Information -->

                            <div class="product-gallery-note">

                                <i class="bi bi-info-circle"></i>

                                Product images are provided by
                                the clothing owner.

                            </div>

                        </div>

                    </div>


                    <!-- ==================================
                         RIGHT SIDE - PRODUCT INFORMATION
                    =================================== -->

                    <div class="col-lg-6">

                        <div class="product-details-information">


                            <!-- Category -->

                            <div class="product-details-category">

                                <?= detailsEscape(
                                    $product['category_name']
                                ) ?>

                                <span> / </span>

                                <?= detailsEscape(
                                    $product['subcategory_name']
                                ) ?>

                            </div>


                            <!-- Product Name -->

                            <h1 class="product-details-title">

                                <?= detailsEscape(
                                    $product['name']
                                ) ?>

                            </h1>


                            <!-- Brand and Product Code -->

                            <div class="product-details-meta">

                                <?php if (
                                    !empty($product['brand'])
                                ): ?>

                                    <span>

                                        Brand:

                                        <strong>

                                            <?= detailsEscape(
                                                $product['brand']
                                            ) ?>

                                        </strong>

                                    </span>

                                <?php endif; ?>

                                <span>

                                    Product Code:

                                    <strong>

                                        <?= detailsEscape(
                                            $product['product_code']
                                        ) ?>

                                    </strong>

                                </span>

                            </div>


                            <!-- Product Review Placeholder -->

                            <div class="product-details-rating">

                                <i class="bi bi-star"></i>

                                <span>

                                    Reviews coming soon

                                </span>

                            </div>


                            <!-- Seller Information -->

                            <div class="product-details-seller">

                                <div class="product-seller-avatar">

                                    <?= detailsEscape(
                                        customerInitials(
                                            $sellerDisplayName
                                        )
                                    ) ?>

                                </div>

                                <div class="product-seller-information">

                                    <small>Listed By</small>

                                    <h3>

                                        <?= detailsEscape(
                                            $sellerDisplayName
                                        ) ?>

                                    </h3>

                                    <div class="product-seller-location">

                                        <?php if (
                                            $sellerLocation !== ''
                                        ): ?>

                                            <i class="bi bi-geo-alt"></i>

                                            <?= detailsEscape(
                                                $sellerLocation
                                            ) ?>

                                        <?php endif; ?>

                                    </div>

                                </div>

                                <span class="product-seller-verified">

                                    <i class="bi bi-patch-check-fill"></i>

                                    Verified Seller

                                </span>

                            </div>


                            <!-- ==========================
                                 PURCHASE AND RENTAL PRICES
                            =========================== -->

                            <div class="product-details-pricing">

                                <?php if ($canBuy): ?>

                                    <div class="product-details-price-box">

                                        <span class="product-details-price-label">

                                            Purchase Price

                                        </span>

                                        <div class="product-details-price-value">

                                            <?= detailsMoney(
                                                $sellingPrice
                                            ) ?>

                                        </div>

                                        <?php if (
                                            $originalPrice > $sellingPrice
                                        ): ?>

                                            <div class="product-details-original-price">

                                                <del>

                                                    <?= detailsMoney(
                                                        $originalPrice
                                                    ) ?>

                                                </del>

                                                <span>

                                                    Save

                                                    <?= $discountPercentage ?>%

                                                </span>

                                            </div>

                                        <?php endif; ?>

                                    </div>

                                <?php endif; ?>


                                <?php if ($canRent): ?>

                                    <div class="
                                        product-details-price-box
                                        product-details-rental-price
                                    ">

                                        <span class="product-details-price-label">

                                            Rental Price

                                        </span>

                                        <div class="product-details-price-value">

                                            <?= detailsMoney(
                                                $rentPerDay
                                            ) ?>

                                            <small>/ day</small>

                                        </div>

                                        <div class="product-details-deposit">

                                            Security Deposit:

                                            <strong>

                                                <?= detailsMoney(
                                                    $securityDeposit
                                                ) ?>

                                            </strong>

                                        </div>

                                    </div>

                                <?php endif; ?>

                            </div>


                            <!-- ==========================
                                 QUICK SPECIFICATIONS
                            =========================== -->

                            <div class="product-details-quick-specs">

                                <div>

                                    <i class="bi bi-rulers"></i>

                                    <small>Size</small>

                                    <strong>

                                        <?= detailsEscape(
                                            $product['size']
                                        ) ?>

                                    </strong>

                                </div>

                                <div>

                                    <i class="bi bi-palette"></i>

                                    <small>Color</small>

                                    <strong>

                                        <?= detailsEscape(
                                            $product['color']
                                        ) ?>

                                    </strong>

                                </div>

                                <div>

                                    <i class="bi bi-stars"></i>

                                    <small>Condition</small>

                                    <strong>

                                        <?= detailsEscape(
                                            detailsLabel(
                                                $product['clothing_condition']
                                            )
                                        ) ?>

                                    </strong>

                                </div>

                            </div>


                            <!-- ==========================
                                 BUY OR RENT SELECTION
                            =========================== -->

                            <?php if ($canBuy || $canRent): ?>

                                <div
                                    class="product-order-section"
                                    id="productOrderSection">

                                    <h2>Choose Your Option</h2>

                                    <div class="product-order-modes">

                                        <?php if ($canBuy): ?>

                                            <a
                                                href="<?= detailsEscape(
                                                            BASE_URL
                                                                . 'product-details.php?id='
                                                                . $productId
                                                                . '&mode=buy#productOrderSection'
                                                        ) ?>"

                                                class="product-order-mode
                                                <?= $selectedMode === 'buy'
                                                    ? 'active'
                                                    : '' ?>"

                                                data-order-mode="buy"

                                                <?= $selectedMode === 'buy'
                                                    ? 'aria-current="true"'
                                                    : '' ?>>

                                                <i class="bi bi-bag-check"></i>

                                                <span>

                                                    <strong>Buy Now</strong>

                                                    <small>

                                                        Own this outfit

                                                    </small>

                                                </span>

                                            </a>

                                        <?php endif; ?>


                                        <?php if ($canRent): ?>

                                            <a
                                                href="<?= detailsEscape(
                                                            BASE_URL
                                                                . 'product-details.php?id='
                                                                . $productId
                                                                . '&mode=rent#productOrderSection'
                                                        ) ?>"

                                                class="product-order-mode
                                                <?= $selectedMode === 'rent'
                                                    ? 'active'
                                                    : '' ?>"

                                                data-order-mode="rent"

                                                <?= $selectedMode === 'rent'
                                                    ? 'aria-current="true"'
                                                    : '' ?>>

                                                <i class="bi bi-calendar-check"></i>

                                                <span>

                                                    <strong>Rent Now</strong>

                                                    <small>

                                                        Rent for selected dates

                                                    </small>

                                                </span>

                                            </a>

                                        <?php endif; ?>

                                    </div>


                                    <!-- ==================
                                         BUY PANEL
                                    =================== -->

                                    <?php if ($canBuy): ?>

                                        <div
                                            class="product-buy-panel"
                                            id="productBuyPanel"
                                            <?= $selectedMode !== 'buy'
                                                ? 'hidden'
                                                : '' ?>>

                                            <div class="product-order-summary">

                                                <div class="product-order-summary-row">

                                                    <span>Product Price</span>

                                                    <strong>

                                                        <?= detailsMoney(
                                                            $sellingPrice
                                                        ) ?>

                                                    </strong>

                                                </div>

                                                <div class="product-order-summary-row">

                                                    <span>Quantity</span>

                                                    <strong>1</strong>

                                                </div>

                                                <div class="
                                                    product-order-summary-row
                                                    product-order-total
                                                ">

                                                    <span>Subtotal</span>

                                                    <strong>

                                                        <?= detailsMoney(
                                                            $sellingPrice
                                                        ) ?>

                                                    </strong>

                                                </div>

                                            </div>

                                            <p class="product-order-note">

                                                Delivery charges and other
                                                applicable fees are not included.

                                            </p>

                                            <div class="product-order-buttons">

                                                <?php if (
                                                    $isCustomerLoggedIn
                                                ): ?>

                                                    <button
                                                        type="button"
                                                        class="product-add-cart-btn"
                                                        disabled
                                                        title="Cart module coming soon">

                                                        <i class="bi bi-cart-plus"></i>

                                                        Add to Cart

                                                    </button>

                                                <?php else: ?>

                                                    <a
                                                        href="<?= BASE_URL ?>customer/login.php"
                                                        class="product-add-cart-btn">

                                                        <i class="bi bi-person"></i>

                                                        Login to Purchase

                                                    </a>

                                                <?php endif; ?>

                                            </div>

                                        </div>

                                    <?php endif; ?>


                                    <!-- ==================
                                         RENTAL PANEL
                                    =================== -->

                                    <?php if ($canRent): ?>

                                        <div
                                            class="product-rental-panel"
                                            id="productRentalPanel"

                                            data-rent-per-day="<?= detailsEscape(
                                                                    $rentPerDay
                                                                ) ?>"

                                            data-security-deposit="<?= detailsEscape(
                                                                        $securityDeposit
                                                                    ) ?>"

                                            data-min-days="<?= $minRentalDays ?>"

                                            data-max-days="<?= $maxRentalDays ?>"

                                            data-today="<?= detailsEscape(
                                                            $today
                                                        ) ?>"

                                            <?= $selectedMode !== 'rent'
                                                ? 'hidden'
                                                : '' ?>>

                                            <div class="product-rental-rules">

                                                <i class="bi bi-info-circle"></i>

                                                <div>

                                                    Minimum rental:

                                                    <strong>

                                                        <?= $minRentalDays ?> day(s)

                                                    </strong>

                                                    <br>

                                                    Maximum rental:

                                                    <strong>

                                                        <?= $maxRentalDays ?> day(s)

                                                    </strong>

                                                </div>

                                            </div>


                                            <!-- Rental Date Form -->

                                            <form
                                                method="GET"

                                                action="<?= BASE_URL ?>product-details.php#productOrderSection"

                                                id="productRentalForm">

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= $productId ?>">

                                                <input
                                                    type="hidden"
                                                    name="mode"
                                                    value="rent">

                                                <input
                                                    type="hidden"
                                                    name="check_availability"
                                                    value="1">

                                                <div class="row g-3">

                                                    <div class="col-sm-6">

                                                        <label
                                                            for="rentalStartDate"
                                                            class="form-label">

                                                            Rental Start Date

                                                        </label>

                                                        <input
                                                            type="date"
                                                            name="start_date"
                                                            id="rentalStartDate"
                                                            class="form-control"

                                                            min="<?= detailsEscape(
                                                                        $today
                                                                    ) ?>"

                                                            value="<?= detailsEscape(
                                                                        $startDate
                                                                    ) ?>"

                                                            required>

                                                    </div>

                                                    <div class="col-sm-6">

                                                        <label
                                                            for="rentalEndDate"
                                                            class="form-label">

                                                            Rental End Date

                                                        </label>

                                                        <input
                                                            type="date"
                                                            name="end_date"
                                                            id="rentalEndDate"
                                                            class="form-control"

                                                            min="<?= detailsEscape(
                                                                        $today
                                                                    ) ?>"

                                                            value="<?= detailsEscape(
                                                                        $endDate
                                                                    ) ?>"

                                                            required>

                                                    </div>

                                                </div>

                                                <button
                                                    type="submit"
                                                    class="product-check-availability-btn">

                                                    <i class="bi bi-calendar2-check"></i>

                                                    Check Availability

                                                </button>

                                            </form>


                                            <!-- Availability Result -->

                                            <?php if (
                                                $availabilityError !== ''
                                            ): ?>

                                                <div
                                                    class="alert alert-danger mt-3"
                                                    id="productAvailabilityResult"
                                                    role="alert">

                                                    <i class="bi bi-exclamation-circle me-2"></i>

                                                    <?= detailsEscape(
                                                        $availabilityError
                                                    ) ?>

                                                </div>

                                            <?php endif; ?>


                                            <?php if (
                                                $availabilitySuccess !== ''
                                            ): ?>

                                                <div
                                                    class="alert alert-success mt-3"
                                                    id="productAvailabilityResult"
                                                    role="status">

                                                    <i class="bi bi-check-circle me-2"></i>

                                                    <?= detailsEscape(
                                                        $availabilitySuccess
                                                    ) ?>

                                                </div>

                                            <?php endif; ?>


                                            <!-- Rental Price Summary -->

                                            <div
                                                class="product-order-summary mt-3"
                                                id="productRentalSummary">

                                                <div class="product-order-summary-row">

                                                    <span>Rent Per Day</span>

                                                    <strong>

                                                        <?= detailsMoney(
                                                            $rentPerDay
                                                        ) ?>

                                                    </strong>

                                                </div>

                                                <div class="product-order-summary-row">

                                                    <span>Rental Duration</span>

                                                    <strong id="rentalDays">

                                                        <?= $rentalDays > 0
                                                            ? $rentalDays . ' day(s)'
                                                            : '—' ?>

                                                    </strong>

                                                </div>

                                                <div class="product-order-summary-row">

                                                    <span>Rental Charges</span>

                                                    <strong id="rentalAmount">

                                                        <?= $isRentalAvailable
                                                            ? detailsMoney(
                                                                $rentalAmount
                                                            )
                                                            : '—' ?>

                                                    </strong>

                                                </div>

                                                <div class="product-order-summary-row">

                                                    <span>Security Deposit</span>

                                                    <strong>

                                                        <?= detailsMoney(
                                                            $securityDeposit
                                                        ) ?>

                                                    </strong>

                                                </div>

                                                <div class="
                                                    product-order-summary-row
                                                    product-order-total
                                                ">

                                                    <span>Estimated Total</span>

                                                    <strong id="rentalTotal">

                                                        <?= $isRentalAvailable
                                                            ? detailsMoney(
                                                                $rentalTotal
                                                            )
                                                            : '—' ?>

                                                    </strong>

                                                </div>

                                            </div>

                                            <p class="product-order-note">

                                                The security deposit is subject
                                                to the final rental and return
                                                policy. Delivery charges and
                                                applicable fees are excluded.

                                            </p>

                                            <?php if ($isRentalAvailable): ?>

                                                <p class="product-order-note">

                                                    Availability is not a
                                                    confirmed reservation.
                                                    Dates must be checked again
                                                    during checkout.

                                                </p>

                                            <?php endif; ?>


                                            <!-- Rental Cart Button -->

                                            <?php if (
                                                $isCustomerLoggedIn
                                            ): ?>

                                                <button
                                                    type="button"
                                                    class="product-add-cart-btn"
                                                    id="productRentalCartButton"
                                                    disabled
                                                    title="Rental cart coming soon">

                                                    <i class="bi bi-cart-plus"></i>

                                                    Add Rental to Cart

                                                </button>

                                            <?php else: ?>

                                                <a
                                                    href="<?= BASE_URL ?>customer/login.php"
                                                    class="product-add-cart-btn">

                                                    <i class="bi bi-person"></i>

                                                    Login to Rent

                                                </a>

                                            <?php endif; ?>

                                        </div>

                                    <?php endif; ?>

                                </div>

                            <?php else: ?>

                                <div class="alert alert-warning">

                                    Pricing is currently unavailable
                                    for this product.

                                </div>

                            <?php endif; ?>


                            <!-- ==========================
                                 WISHLIST AND SHARE
                            =========================== -->

                            <div class="product-details-secondary-actions">

                                <?php
$wishId = (int) ($productId);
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
    <button type="submit" class="product-details-wishlist-btn <?= $wishSaved ? 'is-saved active' : '' ?>" data-wishlist-toggle data-wishlist-saved="<?= $wishSaved ? 'true' : 'false' ?>" aria-pressed="<?= $wishSaved ? 'true' : 'false' ?>" aria-label="<?= wishlistEscape($wishLabel) ?>" title="<?= wishlistEscape($wishLabel) ?>" <?= !$wishReady ? 'disabled' : '' ?>>
        <i class="bi <?= $wishSaved ? 'bi-heart-fill' : 'bi-heart' ?>" aria-hidden="true"></i>
        <span data-wishlist-label><?= wishlistEscape($wishLabel) ?></span>
    </button>
</form>
<?php else: ?>
<a href="<?= wishlistEscape(wishlistLoginUrl()) ?>" class="product-details-wishlist-btn" aria-label="Log in to add to wishlist" title="Log in to add to wishlist">
    <i class="bi bi-heart" aria-hidden="true"></i> <span>Add to Wishlist</span>
</a>
<?php endif; ?>


                                <button
                                    type="button"
                                    class="product-details-share-btn"
                                    id="productShareButton"

                                    data-share-title="<?= detailsEscape(
                                                            $product['name']
                                                        ) ?>"

                                    data-share-url="<?= detailsEscape(
                                                        BASE_URL
                                                            . 'product-details.php?id='
                                                            . $productId
                                                    ) ?>">

                                    <i class="bi bi-share"></i>

                                    Share Product

                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            </section>


            <!-- ==========================================
                 PRODUCT DESCRIPTION
            =========================================== -->

            <section class="product-details-content-section">

                <div class="product-details-section-heading">

                    <i class="bi bi-card-text"></i>

                    <h2>Product Description</h2>

                </div>

                <div class="product-description-content">

                    <?php if (
                        !empty($product['description'])
                    ): ?>

                        <?= nl2br(
                            detailsEscape(
                                $product['description']
                            )
                        ) ?>

                    <?php else: ?>

                        No description has been provided
                        for this product.

                    <?php endif; ?>

                </div>

            </section>


            <!-- ==========================================
                 PRODUCT SPECIFICATIONS
            =========================================== -->

            <section class="product-details-content-section">

                <div class="product-details-section-heading">

                    <i class="bi bi-list-check"></i>

                    <h2>Product Specifications</h2>

                </div>

                <div class="row g-3">

                    <?php foreach (
                        $specifications as $specification
                    ): ?>

                        <div class="col-6 col-md-4 col-xl-3">

                            <div class="product-details-specification">

                                <div class="product-specification-icon">

                                    <i class="bi <?= detailsEscape(
                                                        $specification['icon']
                                                    ) ?>"></i>

                                </div>

                                <div>

                                    <span>

                                        <?= detailsEscape(
                                            $specification['label']
                                        ) ?>

                                    </span>

                                    <strong>

                                        <?= detailsEscape(
                                            $specification['value']
                                        ) ?>

                                    </strong>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- ==========================================
                 RENTAL AVAILABILITY INFORMATION
            =========================================== -->

            <?php if ($canRent): ?>

                <section class="product-details-content-section">

                    <div class="product-details-section-heading">

                        <i class="bi bi-calendar3"></i>

                        <h2>Rental Availability</h2>

                    </div>

                    <p class="product-details-section-description">

                        The following rental periods are
                        currently marked unavailable.

                    </p>

                    <?php if (
                        !empty($unavailableDates)
                    ): ?>

                        <div class="table-responsive">

                            <table class="
                                table
                                product-availability-table
                                align-middle
                            ">

                                <thead>

                                    <tr>

                                        <th>Start Date</th>

                                        <th>End Date</th>

                                        <th>Status</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php foreach (
                                        $unavailableDates as $date
                                    ): ?>

                                        <tr>

                                            <td>

                                                <?= detailsEscape(
                                                    date(
                                                        'd M Y',
                                                        strtotime(
                                                            $date['start_date']
                                                        )
                                                    )
                                                ) ?>

                                            </td>

                                            <td>

                                                <?= detailsEscape(
                                                    date(
                                                        'd M Y',
                                                        strtotime(
                                                            $date['end_date']
                                                        )
                                                    )
                                                ) ?>

                                            </td>

                                            <td>

                                                <span class="product-unavailable-badge">

                                                    <i class="bi bi-x-circle"></i>

                                                    Unavailable

                                                </span>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    <?php else: ?>

                        <div class="product-availability-empty">

                            <i class="bi bi-calendar-check"></i>

                            <div>

                                <strong>

                                    No unavailable dates listed

                                </strong>

                                <p>

                                    Select your preferred rental
                                    dates to check availability.

                                </p>

                            </div>

                        </div>

                    <?php endif; ?>

                </section>

            <?php endif; ?>


            <!-- ==========================================
                 DELIVERY INFORMATION
            =========================================== -->

            <section class="product-details-content-section">

                <div class="product-details-section-heading">

                    <i class="bi bi-truck"></i>

                    <h2>Delivery & Pickup</h2>

                </div>

                <div class="row g-3">

                    <?php if (in_array(
                        $product['delivery_type'],
                        ['pickup', 'both'],
                        true
                    )): ?>

                        <div class="col-md-6">

                            <div class="product-delivery-option">

                                <i class="bi bi-geo-alt"></i>

                                <div>

                                    <h3>Self Pickup</h3>

                                    <p>

                                        Collect the product from
                                        the seller's agreed
                                        pickup location.

                                    </p>

                                    <?php if (
                                        $sellerLocation !== ''
                                    ): ?>

                                        <strong>

                                            <?= detailsEscape(
                                                $sellerLocation
                                            ) ?>

                                        </strong>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>

                    <?php endif; ?>


                    <?php if (in_array(
                        $product['delivery_type'],
                        ['delivery', 'both'],
                        true
                    )): ?>

                        <div class="col-md-6">

                            <div class="product-delivery-option">

                                <i class="bi bi-box-seam"></i>

                                <div>

                                    <h3>Home Delivery</h3>

                                    <p>

                                        Delivery is offered by
                                        the seller. Serviceability
                                        and charges must be confirmed
                                        during checkout.

                                    </p>

                                </div>

                            </div>

                        </div>

                    <?php endif; ?>

                </div>

            </section>


            <!-- ==========================================
                 CUSTOMER REVIEWS
            =========================================== -->

            <section class="product-details-content-section">

                <div class="product-details-section-heading">

                    <i class="bi bi-star"></i>

                    <h2>Customer Reviews</h2>

                </div>

                <div class="product-reviews-empty">

                    <i class="bi bi-chat-square-text"></i>

                    <h3>Reviews Coming Soon</h3>

                    <p>

                        Customers will be able to share
                        their experience after completing
                        a purchase or rental.

                    </p>

                </div>

            </section>


            <!-- ==========================================
                 RELATED PRODUCTS
            =========================================== -->

            <?php if (!empty($relatedProducts)): ?>

                <section class="product-related-section">

                    <div class="product-section-header">

                        <div>

                            <span class="product-section-eyebrow">

                                You May Also Like

                            </span>

                            <h2 class="product-section-title">

                                Related Products

                            </h2>

                            <p class="product-section-description">

                                Explore similar outfits from
                                our collection.

                            </p>

                        </div>

                        <a
                            href="<?= detailsEscape(
                                        BASE_URL
                                            . 'products.php?category_id='
                                            . (int) $product['category_id']
                                    ) ?>"
                            class="product-section-view-all">

                            View All

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                    <div class="row g-3 g-xl-4">

                        <?php foreach (
                            $relatedProducts as $relatedProduct
                        ): ?>

                            <div class="
                                col-6
                                col-md-4
                                col-xl-3
                                product-grid-item
                            ">

                                <article class="product-card">

                                    <div class="product-card-image-wrapper">

                                        <a
                                            href="<?= detailsEscape(
                                                        BASE_URL
                                                            . 'product-details.php?id='
                                                            . (int) $relatedProduct['id']
                                                    ) ?>"
                                            class="product-card-image-link">

                                            <img
                                                src="<?= detailsEscape(
                                                            detailsImageUrl(
                                                                $relatedProduct['primary_image']
                                                            )
                                                        ) ?>"
                                                alt="<?= detailsEscape(
                                                            $relatedProduct['name']
                                                        ) ?>"
                                                class="product-card-image"
                                                loading="lazy">

                                        </a>

                                        <div class="product-card-badges">

                                            <span class="product-badge">

                                                <?= match ($relatedProduct['listing_type']) {
                                                    'sell' => 'For Sale',
                                                    'rent' => 'For Rent',
                                                    'both' => 'Buy or Rent',
                                                    default => 'Product'
                                                } ?>

                                            </span>

                                        </div>
<div class="product-card-actions"><?php
$wishId = (int) ($relatedProduct['id']);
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
<?php endif; ?></div>


                                    </div>

                                    <div class="product-card-body">

                                        <div class="product-card-category">

                                            <?= detailsEscape(
                                                $relatedProduct['category_name']
                                            ) ?>

                                        </div>

                                        <h3 class="product-card-title">

                                            <a href="<?= detailsEscape(
                                                            BASE_URL
                                                                . 'product-details.php?id='
                                                                . (int) $relatedProduct['id']
                                                        ) ?>">

                                                <?= detailsEscape(
                                                    $relatedProduct['name']
                                                ) ?>

                                            </a>

                                        </h3>

                                        <div class="product-card-specifications">

                                            <span class="product-specification-tag">

                                                Size:

                                                <?= detailsEscape(
                                                    $relatedProduct['size']
                                                ) ?>

                                            </span>

                                            <span class="product-specification-tag">

                                                <?= detailsEscape(
                                                    detailsLabel(
                                                        $relatedProduct['clothing_condition']
                                                    )
                                                ) ?>

                                            </span>

                                        </div>

                                        <div class="product-card-pricing">

                                            <?php if (
                                                in_array(
                                                    $relatedProduct['listing_type'],
                                                    ['sell', 'both'],
                                                    true
                                                ) &&
                                                (float) $relatedProduct['selling_price'] > 0
                                            ): ?>

                                                <div class="product-price-block">

                                                    <span class="product-price-label">

                                                        Buy Price

                                                    </span>

                                                    <strong class="product-price-value">

                                                        <?= detailsMoney(
                                                            $relatedProduct['selling_price']
                                                        ) ?>

                                                    </strong>

                                                </div>

                                            <?php endif; ?>

                                            <?php if (
                                                in_array(
                                                    $relatedProduct['listing_type'],
                                                    ['rent', 'both'],
                                                    true
                                                ) &&
                                                (float) $relatedProduct['rent_per_day'] > 0
                                            ): ?>

                                                <div class="
                                                    product-price-block
                                                    product-rent-price
                                                ">

                                                    <span class="product-price-label">

                                                        Rent / Day

                                                    </span>

                                                    <strong class="product-price-value">

                                                        <?= detailsMoney(
                                                            $relatedProduct['rent_per_day']
                                                        ) ?>

                                                    </strong>

                                                </div>

                                            <?php endif; ?>

                                        </div>

                                        <div class="product-card-footer">

                                            <a
                                                href="<?= detailsEscape(
                                                            BASE_URL
                                                                . 'product-details.php?id='
                                                                . (int) $relatedProduct['id']
                                                        ) ?>"
                                                class="product-view-btn">

                                                View Details

                                                <i class="bi bi-arrow-right"></i>

                                            </a>

                                        </div>

                                    </div>

                                </article>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </section>

            <?php endif; ?>


        <?php endif; ?>

    </div>

</main>


<!-- ======================================================
     PRODUCT JAVASCRIPT
======================================================= -->

<?php if (is_file($productsJsPath)): ?>

    <script
        src="<?= detailsEscape(
                    BASE_URL
                        . 'assets/js/products.js?v='
                        . filemtime($productsJsPath)
                ) ?>"
        defer></script>

<?php endif; ?>


<?php

require ROOT_PATH . '/includes/footer.php';

?>