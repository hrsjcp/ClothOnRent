<?php

/* ==========================================================
   CLOTHONRENT - PUBLIC HOMEPAGE
   File: index.php
========================================================== */

require_once __DIR__ . '/config/config.php';

require_once ROOT_PATH . '/includes/session.php';

require_once ROOT_PATH . '/config/database.php';

require_once ROOT_PATH . '/includes/product-common.php';

require_once ROOT_PATH . '/customer/includes/common.php';
require_once ROOT_PATH . '/includes/wishlist-common.php';


/* ==========================================================
   1. PAGE CONFIGURATION
========================================================== */

$pageTitle = 'ClothOnRent - Rent, Buy and Sell Clothes';

$pageDescription = 'Discover premium fashion directly from '
    . 'clothing owners. Buy or rent wedding outfits, '
    . 'traditional wear, party wear and more.';

$bodyClass = 'home-page';

$activeMenu = 'home';


/* ==========================================================
   2. CUSTOMER SESSION
========================================================== */

$publicCustomer = customerCurrentUser();

$isCustomerLoggedIn = $publicCustomer !== null;

header('Cache-Control: private, no-store, max-age=0');


/* ==========================================================
   3. INITIALIZE HOMEPAGE DATA
========================================================== */

$categories = [];

$categoryCounts = [];

$latestProducts = [];

$rentalProducts = [];

$saleProducts = [];

$menProducts = [];

$womenProducts = [];

$kidsProducts = [];

$homepageDataError = false;


/* ==========================================================
   4. FETCH DATABASE DATA
========================================================== */

try {

    /* Active categories */

    $categories = productGetCategories();


    /* Product count by category */

    foreach (productGetCategoryCounts() as $categoryCount) {

        $categoryCounts[(int) $categoryCount['id']] =
            (int) $categoryCount['total_products'];
    }


    /* Newly arrived products */

    $latestProducts = productGetLatest(8);


    /* Rental products */

    $rentalProducts = productGetLatest(4, 'rent');


    /* Products available for purchase */

    $saleProducts = productGetLatest(4, 'sell');


    /* Men's collection */

    $menResult = productGetAll([

        'gender' => 'men',

        'sort' => 'newest',

        'page' => 1

    ], 4);

    $menProducts = $menResult['products'] ?? [];


    /* Women's collection */

    $womenResult = productGetAll([

        'gender' => 'women',

        'sort' => 'newest',

        'page' => 1

    ], 4);

    $womenProducts = $womenResult['products'] ?? [];


    /* Kids' collection */

    $kidsResult = productGetAll([

        'gender' => 'kids',

        'sort' => 'newest',

        'page' => 1

    ], 4);

    $kidsProducts = $kidsResult['products'] ?? [];
} catch (Throwable $exception) {

    $homepageDataError = true;

    error_log(

        'ClothOnRent Homepage Error: '
            . $exception->getMessage()

    );
}


/* ==========================================================
   5. HOMEPAGE ASSET HELPER
========================================================== */

function homeAssetUrl(
    string $relativePath,
    bool $fallback = false
): string {

    $relativePath = ltrim($relativePath, '/');

    $filePath = ROOT_PATH . '/' . $relativePath;

    if (is_file($filePath)) {

        return productUrl($relativePath);
    }

    if ($fallback) {

        return productUrl(
            'assets/images/product-placeholder.svg'
        );
    }

    return '';
}


/* ==========================================================
   6. CATEGORY IMAGE CONFIGURATION
========================================================== */

$categoryImageMap = [

    'men' => 'men.jpg',

    'women' => 'women.jpg',

    'kids' => 'kids.jpg',

    'accessories' => 'accessories.jpg',

    'unisex' => 'unisex.jpg'

];

$categoryIconMap = [

    'men' => 'bi-person-standing',

    'women' => 'bi-person-standing-dress',

    'kids' => 'bi-emoji-smile',

    'accessories' => 'bi-handbag',

    'unisex' => 'bi-people'

];


/* ==========================================================
   7. HERO BANNER CONFIGURATION
========================================================== */

$heroSlides = [

    [

        'eyebrow' => 'RENT. WEAR. REPEAT.',

        'title' => 'Luxury Looks.',

        'highlight' => 'Affordable Prices.',

        'description' =>
        'Discover beautiful outfits directly from '
            . 'clothing owners. Rent for your special '
            . 'occasion or buy what you love.',

        'image' => 'assets/images/banners/hero-1.jpg',

        'class' => 'home-hero-slide-primary',

        'primary_text' => 'Explore Collection',

        'primary_url' => productCatalogueUrl(),

        'secondary_text' => 'Rent Clothes',

        'secondary_url' => productCatalogueUrl([
            'listing_type' => 'rent'
        ])

    ],

    [

        'eyebrow' => 'MAKE EVERY OCCASION SPECIAL',

        'title' => 'Dress for the',

        'highlight' => 'Perfect Moment.',

        'description' =>
        'Explore elegant wedding outfits, traditional '
            . 'wear and occasion-ready fashion without '
            . 'spending a fortune.',

        'image' => 'assets/images/banners/hero-2.jpg',

        'class' => 'home-hero-slide-wedding',

        'primary_text' => 'Explore Rental Collection',

        'primary_url' => productCatalogueUrl([
            'listing_type' => 'rent'
        ]),

        'secondary_text' => 'Shop All Products',

        'secondary_url' => productCatalogueUrl()

    ],

    [

        'eyebrow' => 'YOUR WARDROBE. YOUR OPPORTUNITY.',

        'title' => 'Give Your Clothes',

        'highlight' => 'A Second Life.',

        'description' =>
        'Turn your unused outfits into earning '
            . 'opportunities. Connect directly with '
            . 'customers looking to buy or rent clothes.',

        'image' => 'assets/images/banners/hero-3.jpg',

        'class' => 'home-hero-slide-seller',

        'primary_text' => 'Become a Seller',

        'primary_url' => productUrl(
            'seller/register.php'
        ),

        'secondary_text' => 'Explore Marketplace',

        'secondary_url' => productCatalogueUrl()

    ]

];


/* ==========================================================
   8. PLATFORM BENEFITS
========================================================== */

$platformBenefits = [

    [

        'icon' => 'bi-patch-check',

        'title' => 'Verified Sellers',

        'description' => 'Shop from approved clothing owners'

    ],

    [

        'icon' => 'bi-wallet2',

        'title' => 'Affordable Fashion',

        'description' => 'Find outfits for different budgets'

    ],

    [

        'icon' => 'bi-arrow-repeat',

        'title' => 'Sustainable Style',

        'description' => 'Reuse fashion and reduce waste'

    ],

    [

        'icon' => 'bi-truck',

        'title' => 'Flexible Delivery',

        'description' => 'Delivery or pickup as listed'

    ]

];


/* ==========================================================
   9. SHOP BY OCCASION
========================================================== */

$occasions = [

    [

        'name' => 'Wedding',

        'description' => 'Make your big day memorable',

        'image' => 'wedding.jpg',

        'icon' => 'bi-heart',

        'search' => 'Wedding'

    ],

    [

        'name' => 'Engagement',

        'description' => 'Celebrate your special beginning',

        'image' => 'engagement.jpg',

        'icon' => 'bi-gem',

        'search' => 'Engagement'

    ],

    [

        'name' => 'Festive Wear',

        'description' => 'Celebrate traditions in style',

        'image' => 'festive.jpg',

        'icon' => 'bi-stars',

        'search' => 'Festive'

    ],

    [

        'name' => 'Party Wear',

        'description' => 'Stand out at every celebration',

        'image' => 'party.jpg',

        'icon' => 'bi-music-note-beamed',

        'search' => 'Party'

    ],

    [

        'name' => 'Formal Wear',

        'description' => 'Dress confidently and elegantly',

        'image' => 'formal.jpg',

        'icon' => 'bi-briefcase',

        'search' => 'Formal'

    ],

    [

        'name' => 'Casual Wear',

        'description' => 'Everyday fashion made affordable',

        'image' => 'casual.jpg',

        'icon' => 'bi-sun',

        'search' => 'Casual'

    ]

];


/* ==========================================================
   10. HOMEPAGE FAQ DATA
========================================================== */

$homeFaqs = [

    [

        'question' => 'What is ClothOnRent?',

        'answer' =>
        'ClothOnRent is a marketplace designed to '
            . 'connect clothing owners directly with '
            . 'customers who want to buy or rent clothes.'

    ],

    [

        'question' => 'Can I buy and rent clothes?',

        'answer' =>
        'Yes. Depending on the listing, clothes may '
            . 'be offered for purchase, rental or both. '
            . 'You can explore these options from the '
            . 'product catalogue.'

    ],

    [

        'question' => 'How is the rental price calculated?',

        'answer' =>
        'The daily rental price is multiplied by '
            . 'the selected rental duration. A refundable '
            . 'security deposit may also apply, subject '
            . 'to the applicable rental terms.'

    ],

    [

        'question' => 'Can I list my own clothes?',

        'answer' =>
        'Yes. You can register as a seller, create '
            . 'your seller profile and submit clothing '
            . 'listings for approval.'

    ],

    [

        'question' => 'How are sellers verified?',

        'answer' =>
        'Seller profiles are reviewed through the '
            . 'ClothOnRent admin portal. Only approved '
            . 'products from active, verified sellers '
            . 'are publicly displayed.'

    ],

    [

        'question' => 'Can I place an order right now?',

        'answer' =>
        'You can currently browse products and '
            . 'explore purchase and rental options. '
            . 'Online ordering, checkout and payment '
            . 'features are under development.'

    ]

];


/* ==========================================================
   11. REUSABLE PRODUCT SECTION
========================================================== */

function homeRenderProductSection(

    string $sectionId,

    string $eyebrow,

    string $title,

    string $description,

    array $products,

    string $viewAllUrl,

    string $emptyMessage,

    string $sectionClass = ''

): void {

?>

    <section
        id="<?= productEscape($sectionId) ?>"
        class="home-section home-product-section
               <?= productEscape($sectionClass) ?>">

        <div class="container-fluid home-container">

            <div class="home-section-header">

                <div class="home-section-heading">

                    <span class="home-section-eyebrow">

                        <?= productEscape($eyebrow) ?>

                    </span>

                    <h2 class="home-section-title">

                        <?= productEscape($title) ?>

                    </h2>

                    <p class="home-section-description">

                        <?= productEscape($description) ?>

                    </p>

                </div>

                <a
                    href="<?= productEscape($viewAllUrl) ?>"
                    class="home-view-all-btn">

                    View All

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>


            <?php if (!empty($products)): ?>

                <div class="row g-3 g-lg-4">

                    <?php foreach ($products as $product): ?>

                        <div
                            class="col-6 col-md-4 col-xl-3
                                   home-product-column">

                            <?php

                            require ROOT_PATH
                                . '/includes/product-card.php';

                            ?>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="home-empty-state">

                    <div class="home-empty-icon">

                        <i class="bi bi-bag"></i>

                    </div>

                    <h3>Collection Coming Soon</h3>

                    <p>

                        <?= productEscape($emptyMessage) ?>

                    </p>

                    <a
                        href="<?= productEscape(
                                    productCatalogueUrl()
                                ) ?>"
                        class="home-outline-btn">

                        Explore Other Products

                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            <?php endif; ?>

        </div>

    </section>

<?php

}


/* ==========================================================
   12. HEADER AND NAVBAR
========================================================== */

require ROOT_PATH . '/includes/header.php';

?>

<!-- Homepage stylesheets -->

<?php

$homeStylesheets = [

    'assets/css/products.css',

    'assets/css/home.css'

];

?>

<?php foreach ($homeStylesheets as $stylesheet): ?>

    <?php if (is_file(ROOT_PATH . '/' . $stylesheet)): ?>

        <link
            rel="stylesheet"
            href="<?= productEscape(

                        productUrl($stylesheet)
                            . '?v='
                            . filemtime(ROOT_PATH . '/' . $stylesheet)

                    ) ?>">

    <?php endif; ?>

<?php endforeach; ?>


<?php require ROOT_PATH . '/includes/navbar.php'; ?>


<main class="home-main" id="homeMain">


    <!-- ==================================================
         13. HERO CAROUSEL
    =================================================== -->

    <section class="home-hero-section">

        <div
            id="homeHeroCarousel"
            class="carousel slide carousel-fade home-hero-carousel"
            data-bs-interval="6000"
            data-bs-touch="true">

            <div class="carousel-indicators">

                <?php foreach ($heroSlides as $index => $slide): ?>

                    <button
                        type="button"
                        data-bs-target="#homeHeroCarousel"
                        data-bs-slide-to="<?= $index ?>"
                        class="<?= $index === 0 ? 'active' : '' ?>"
                        <?= $index === 0
                            ? 'aria-current="true"'
                            : '' ?>
                        aria-label="Slide <?= $index + 1 ?>"></button>

                <?php endforeach; ?>

            </div>


            <div class="carousel-inner">

                <?php foreach ($heroSlides as $index => $slide): ?>

                    <?php

                    $heroImage = homeAssetUrl(
                        $slide['image']
                    );

                    ?>

                    <div
                        class="carousel-item
                               <?= $index === 0 ? 'active' : '' ?>">

                        <div
                            class="home-hero-slide
                                   <?= productEscape(
                                        $slide['class']
                                    ) ?>">

                            <div class="container-fluid home-container">

                                <div class="row align-items-center">

                                    <div class="col-lg-6">

                                        <div class="home-hero-content">

                                            <div class="home-hero-eyebrow">

                                                <span></span>

                                                <?= productEscape(
                                                    $slide['eyebrow']
                                                ) ?>

                                            </div>


                                            <?php if ($index === 0): ?>

                                                <h1 class="home-hero-title">

                                                    <?= productEscape(
                                                        $slide['title']
                                                    ) ?>

                                                    <span>

                                                        <?= productEscape(
                                                            $slide['highlight']
                                                        ) ?>

                                                    </span>

                                                </h1>

                                            <?php else: ?>

                                                <h2 class="home-hero-title">

                                                    <?= productEscape(
                                                        $slide['title']
                                                    ) ?>

                                                    <span>

                                                        <?= productEscape(
                                                            $slide['highlight']
                                                        ) ?>

                                                    </span>

                                                </h2>

                                            <?php endif; ?>


                                            <p class="home-hero-description">

                                                <?= productEscape(
                                                    $slide['description']
                                                ) ?>

                                            </p>


                                            <div class="home-hero-actions">

                                                <a
                                                    href="<?= productEscape(
                                                                $slide['primary_url']
                                                            ) ?>"
                                                    class="home-primary-btn">

                                                    <?= productEscape(
                                                        $slide['primary_text']
                                                    ) ?>

                                                    <i class="bi bi-arrow-right"></i>

                                                </a>


                                                <a
                                                    href="<?= productEscape(
                                                                $slide['secondary_url']
                                                            ) ?>"
                                                    class="home-outline-btn">

                                                    <?= productEscape(
                                                        $slide['secondary_text']
                                                    ) ?>

                                                </a>

                                            </div>


                                            <div class="home-hero-trust">

                                                <span>

                                                    <i class="bi bi-patch-check"></i>

                                                    Verified Sellers

                                                </span>

                                                <span>

                                                    <i class="bi bi-arrow-repeat"></i>

                                                    Buy or Rent

                                                </span>

                                            </div>

                                        </div>

                                    </div>


                                    <div class="col-lg-6">

                                        <div class="home-hero-visual">

                                            <?php if ($heroImage !== ''): ?>

                                                <img
                                                    src="<?= productEscape(
                                                                $heroImage
                                                            ) ?>"
                                                    alt="<?= productEscape(
                                                                $slide['title']
                                                                    . ' '
                                                                    . $slide['highlight']
                                                            ) ?>"
                                                    class="home-hero-image"
                                                    loading="<?= $index === 0
                                                                    ? 'eager'
                                                                    : 'lazy' ?>"
                                                    <?= $index === 0
                                                        ? 'fetchpriority="high"'
                                                        : '' ?>>

                                            <?php else: ?>

                                                <div class="home-hero-placeholder">

                                                    <i class="bi bi-bag-heart"></i>

                                                    <span>ClothOnRent</span>

                                                    <small>

                                                        RENT. WEAR. REPEAT.

                                                    </small>

                                                </div>

                                            <?php endif; ?>


                                            <div class="home-hero-floating-card">

                                                <div class="home-floating-icon">

                                                    <i class="bi bi-stars"></i>

                                                </div>

                                                <div>

                                                    <strong>

                                                        Premium Fashion

                                                    </strong>

                                                    <small>

                                                        For Every Occasion

                                                    </small>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>


            <button
                class="carousel-control-prev home-carousel-control"
                type="button"
                data-bs-target="#homeHeroCarousel"
                data-bs-slide="prev"
                aria-label="Previous slide">

                <i class="bi bi-chevron-left"></i>

            </button>


            <button
                class="carousel-control-next home-carousel-control"
                type="button"
                data-bs-target="#homeHeroCarousel"
                data-bs-slide="next"
                aria-label="Next slide">

                <i class="bi bi-chevron-right"></i>

            </button>

        </div>

    </section>


    <!-- ==================================================
         14. PLATFORM BENEFITS
    =================================================== -->

    <section class="home-benefits-section">

        <div class="container-fluid home-container">

            <div class="row g-3">

                <?php foreach ($platformBenefits as $benefit): ?>

                    <div class="col-6 col-lg-3">

                        <div class="home-benefit-card">

                            <div class="home-benefit-icon">

                                <i class="bi <?= productEscape(
                                                    $benefit['icon']
                                                ) ?>"></i>

                            </div>

                            <div class="home-benefit-content">

                                <h3>

                                    <?= productEscape(
                                        $benefit['title']
                                    ) ?>

                                </h3>

                                <p>

                                    <?= productEscape(
                                        $benefit['description']
                                    ) ?>

                                </p>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </section>


    <!-- ==================================================
         15. DATABASE ERROR MESSAGE
    =================================================== -->

    <?php if ($homepageDataError): ?>

        <div class="container-fluid home-container mt-4">

            <div class="alert alert-warning" role="alert">

                <i class="bi bi-exclamation-circle me-2"></i>

                Some collections are temporarily unavailable.

                Please try again later.

            </div>

        </div>

    <?php endif; ?>


    <!-- ==================================================
         16. SHOP BY CATEGORY
    =================================================== -->

    <section class="home-section home-category-section">

        <div class="container-fluid home-container">

            <div class="home-section-header home-section-centered">

                <div class="home-section-heading">

                    <span class="home-section-eyebrow">

                        FIND YOUR STYLE

                    </span>

                    <h2 class="home-section-title">

                        Shop by Category

                    </h2>

                    <p class="home-section-description">

                        Explore fashion for every style,

                        personality and occasion.

                    </p>

                </div>

            </div>


            <?php if (!empty($categories)): ?>

                <div class="home-category-grid">

                    <?php foreach ($categories as $category): ?>

                        <?php

                        $categoryId = (int) $category['id'];

                        $categoryName = $category['name'];

                        $categoryKey = strtolower(
                            trim($categoryName)
                        );

                        $categoryImage = '';

                        if (isset(
                            $categoryImageMap[$categoryKey]
                        )) {

                            $categoryImage = homeAssetUrl(

                                'assets/images/categories/'

                                    . $categoryImageMap[$categoryKey]

                            );
                        }

                        $categoryIcon =
                            $categoryIconMap[$categoryKey]
                            ?? 'bi-bag';

                        $totalCategoryProducts =
                            $categoryCounts[$categoryId] ?? 0;

                        $categoryUrl = productCatalogueUrl([

                            'category_id' => $categoryId

                        ]);

                        ?>

                        <a
                            href="<?= productEscape($categoryUrl) ?>"
                            class="home-category-card">

                            <div class="home-category-image-wrapper">

                                <?php if ($categoryImage !== ''): ?>

                                    <img
                                        src="<?= productEscape(
                                                    $categoryImage
                                                ) ?>"
                                        alt="<?= productEscape(
                                                    $categoryName
                                                ) ?> collection"
                                        class="home-category-image"
                                        loading="lazy"
                                        decoding="async">

                                <?php else: ?>

                                    <div class="home-category-placeholder">

                                        <i class="bi <?= productEscape(
                                                            $categoryIcon
                                                        ) ?>"></i>

                                    </div>

                                <?php endif; ?>


                                <div class="home-category-overlay"></div>

                                <div class="home-category-arrow">

                                    <i class="bi bi-arrow-up-right"></i>

                                </div>

                            </div>


                            <div class="home-category-content">

                                <h3>

                                    <?= productEscape(
                                        $categoryName
                                    ) ?>

                                </h3>

                                <p>

                                    <?= number_format(
                                        $totalCategoryProducts
                                    ) ?>

                                    <?= $totalCategoryProducts === 1
                                        ? 'Product'
                                        : 'Products' ?>

                                </p>

                            </div>

                        </a>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="home-empty-state">

                    <i class="bi bi-grid home-empty-icon"></i>

                    <h3>Categories Coming Soon</h3>

                    <p>

                        New collections will appear here

                        when they become available.

                    </p>

                </div>

            <?php endif; ?>

        </div>

    </section>


    <!-- ==================================================
         17. BUY OR RENT COLLECTION BANNERS
    =================================================== -->

    <section class="home-section home-shopping-modes">

        <div class="container-fluid home-container">

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="home-mode-card home-rent-mode">

                        <div class="home-mode-content">

                            <span class="home-mode-eyebrow">

                                SMARTER FASHION

                            </span>

                            <h2>Rent the Look</h2>

                            <p>

                                Wear something extraordinary

                                without owning it forever.

                            </p>

                            <a
                                href="<?= productEscape(
                                            productCatalogueUrl([
                                                'listing_type' => 'rent'
                                            ])
                                        ) ?>"
                                class="home-mode-btn">

                                Explore Rentals

                                <i class="bi bi-arrow-right"></i>

                            </a>

                        </div>

                        <div class="home-mode-icon">

                            <i class="bi bi-calendar-heart"></i>

                        </div>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="home-mode-card home-buy-mode">

                        <div class="home-mode-content">

                            <span class="home-mode-eyebrow">

                                MAKE IT YOURS

                            </span>

                            <h2>Buy What You Love</h2>

                            <p>

                                Discover unique outfits directly

                                from clothing owners.

                            </p>

                            <a
                                href="<?= productEscape(
                                            productCatalogueUrl([
                                                'listing_type' => 'sell'
                                            ])
                                        ) ?>"
                                class="home-mode-btn">

                                Shop Collection

                                <i class="bi bi-arrow-right"></i>

                            </a>

                        </div>

                        <div class="home-mode-icon">

                            <i class="bi bi-bag-heart"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- ==================================================
         18. NEWLY ARRIVED PRODUCTS
    =================================================== -->

    <?php

    homeRenderProductSection(

        'new-arrivals',

        'FRESHLY LISTED',

        'Newly Arrived',

        'Discover the latest outfits added to ClothOnRent.',

        $latestProducts,

        productCatalogueUrl([
            'sort' => 'newest'
        ]),

        'New products will appear here after approval.',

        'home-new-arrivals-section'

    );

    ?>


    <!-- ==================================================
         19. RENTAL COLLECTION
    =================================================== -->

    <?php

    homeRenderProductSection(

        'rental-collection',

        'RENT SMART',

        'Available for Rent',

        'Explore beautiful outfits available at daily rental prices.',

        $rentalProducts,

        productCatalogueUrl([
            'listing_type' => 'rent'
        ]),

        'Rental listings will appear here when available.',

        'home-rental-section home-section-alt'

    );

    ?>


    <!-- ==================================================
         20. PURCHASE COLLECTION
    =================================================== -->

    <?php

    homeRenderProductSection(

        'purchase-collection',

        'OWN YOUR STYLE',

        'Available for Purchase',

        'Find clothing you can make a permanent part of your wardrobe.',

        $saleProducts,

        productCatalogueUrl([
            'listing_type' => 'sell'
        ]),

        'Products available for purchase will appear here.',

        'home-purchase-section'

    );

    ?>


    <!-- ==================================================
         21. SHOP BY OCCASION
    =================================================== -->

    <section class="home-section home-occasion-section">

        <div class="container-fluid home-container">

            <div class="home-section-header home-section-centered">

                <div class="home-section-heading">

                    <span class="home-section-eyebrow">

                        DRESS FOR THE MOMENT

                    </span>

                    <h2 class="home-section-title">

                        Shop by Occasion

                    </h2>

                    <p class="home-section-description">

                        Find the perfect outfit for

                        life's special moments.

                    </p>

                </div>

            </div>


            <div class="row g-3 g-lg-4">

                <?php foreach ($occasions as $occasion): ?>

                    <?php

                    $occasionImage = homeAssetUrl(

                        'assets/images/occasions/'

                            . $occasion['image']

                    );

                    $occasionUrl = productCatalogueUrl([

                        'search' => $occasion['search']

                    ]);

                    ?>

                    <div class="col-6 col-md-4 col-xl-2">

                        <a
                            href="<?= productEscape($occasionUrl) ?>"
                            class="home-occasion-card">

                            <div class="home-occasion-image-wrapper">

                                <?php if ($occasionImage !== ''): ?>

                                    <img
                                        src="<?= productEscape(
                                                    $occasionImage
                                                ) ?>"
                                        alt="<?= productEscape(
                                                    $occasion['name']
                                                ) ?>"
                                        class="home-occasion-image"
                                        loading="lazy"
                                        decoding="async">

                                <?php else: ?>

                                    <div class="home-occasion-placeholder">

                                        <i class="bi <?= productEscape(
                                                            $occasion['icon']
                                                        ) ?>"></i>

                                    </div>

                                <?php endif; ?>

                            </div>

                            <div class="home-occasion-content">

                                <h3>

                                    <?= productEscape(
                                        $occasion['name']
                                    ) ?>

                                </h3>

                                <p>

                                    <?= productEscape(
                                        $occasion['description']
                                    ) ?>

                                </p>

                                <span class="home-occasion-link">

                                    Explore

                                    <i class="bi bi-arrow-right"></i>

                                </span>

                            </div>

                        </a>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </section>


    <!-- ==================================================
         22. MEN'S COLLECTION
    =================================================== -->

    <?php

    homeRenderProductSection(

        'mens-collection',

        'STYLE FOR HIM',

        "Men's Collection",

        'Explore sherwanis, kurtas, suits and more.',

        $menProducts,

        productCatalogueUrl([
            'gender' => 'men'
        ]),

        "New men's outfits will be added soon.",

        'home-men-section'

    );

    ?>


    <!-- ==================================================
         23. WOMEN'S COLLECTION
    =================================================== -->

    <?php

    homeRenderProductSection(

        'womens-collection',

        'STYLE FOR HER',

        "Women's Collection",

        'Discover elegant lehengas, sarees, gowns and more.',

        $womenProducts,

        productCatalogueUrl([
            'gender' => 'women'
        ]),

        "New women's outfits will be added soon.",

        'home-women-section home-section-alt'

    );

    ?>


    <!-- ==================================================
         24. KIDS' COLLECTION
    =================================================== -->

    <?php

    homeRenderProductSection(

        'kids-collection',

        'LITTLE STARS',

        "Kids' Collection",

        'Find adorable outfits for your little ones.',

        $kidsProducts,

        productCatalogueUrl([
            'gender' => 'kids'
        ]),

        "New kids' outfits will be added soon.",

        'home-kids-section'

    );

    ?>


    <!-- ==================================================
         25. HOW CLOTHONRENT WORKS
    =================================================== -->

    <section class="home-section home-how-section">

        <div class="container-fluid home-container">

            <div class="home-section-header home-section-centered">

                <div class="home-section-heading">

                    <span class="home-section-eyebrow">

                        SIMPLE AND CONVENIENT

                    </span>

                    <h2 class="home-section-title">

                        How ClothOnRent Works

                    </h2>

                    <p class="home-section-description">

                        A smarter way to discover,

                        buy and rent fashion.

                    </p>

                </div>

            </div>


            <div class="home-coming-soon-notice">

                <i class="bi bi-info-circle"></i>

                Ordering and rental checkout features

                are currently under development.

            </div>


            <div class="row g-4">

                <div class="col-6 col-lg-3">

                    <div class="home-step-card">

                        <span class="home-step-number">01</span>

                        <div class="home-step-icon">

                            <i class="bi bi-search"></i>

                        </div>

                        <h3>Explore Outfits</h3>

                        <p>

                            Browse collections from verified

                            clothing owners and find your

                            preferred outfit.

                        </p>

                    </div>

                </div>


                <div class="col-6 col-lg-3">

                    <div class="home-step-card">

                        <span class="home-step-number">02</span>

                        <div class="home-step-icon">

                            <i class="bi bi-calendar-check"></i>

                        </div>

                        <h3>Choose Buy or Rent</h3>

                        <p>

                            Select your preferred listing

                            option and rental dates

                            where applicable.

                        </p>

                    </div>

                </div>


                <div class="col-6 col-lg-3">

                    <div class="home-step-card">

                        <span class="home-step-number">03</span>

                        <div class="home-step-icon">

                            <i class="bi bi-box-seam"></i>

                        </div>

                        <h3>Receive Your Outfit</h3>

                        <p>

                            Choose delivery or self pickup

                            according to the seller's

                            available options.

                        </p>

                    </div>

                </div>


                <div class="col-6 col-lg-3">

                    <div class="home-step-card">

                        <span class="home-step-number">04</span>

                        <div class="home-step-icon">

                            <i class="bi bi-arrow-repeat"></i>

                        </div>

                        <h3>Wear and Repeat</h3>

                        <p>

                            Enjoy your outfit and return

                            rented clothing according

                            to the agreed rental terms.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- ==================================================
         26. BECOME A SELLER
    =================================================== -->

    <section class="home-seller-section">

        <div class="container-fluid home-container">

            <div class="home-seller-banner">

                <div class="row align-items-center g-4">

                    <div class="col-lg-7">

                        <div class="home-seller-content">

                            <span class="home-seller-eyebrow">

                                YOUR WARDROBE. YOUR OPPORTUNITY.

                            </span>

                            <h2>

                                Have Clothes You

                                <span>No Longer Wear?</span>

                            </h2>

                            <p>

                                Give your clothes a second life.

                                Join ClothOnRent as a seller

                                and connect directly with

                                customers looking to buy

                                or rent outfits.

                            </p>


                            <div class="home-seller-benefits">

                                <span>

                                    <i class="bi bi-check-circle"></i>

                                    Create Your Seller Profile

                                </span>

                                <span>

                                    <i class="bi bi-check-circle"></i>

                                    Set Your Own Prices

                                </span>

                                <span>

                                    <i class="bi bi-check-circle"></i>

                                    Manage Your Listings

                                </span>

                                <span>

                                    <i class="bi bi-check-circle"></i>

                                    Sell or Rent Your Clothes

                                </span>

                            </div>


                            <div class="home-seller-actions">

                                <a
                                    href="<?= productEscape(
                                                productUrl(
                                                    'seller/register.php'
                                                )
                                            ) ?>"
                                    class="home-seller-primary-btn">

                                    Become a Seller

                                    <i class="bi bi-arrow-right"></i>

                                </a>

                                <a
                                    href="<?= productEscape(
                                                productUrl(
                                                    'seller/login.php'
                                                )
                                            ) ?>"
                                    class="home-seller-login-btn">

                                    Already a Seller? Login

                                </a>

                            </div>

                        </div>

                    </div>


                    <div class="col-lg-5">

                        <?php

                        $sellerBannerImage = homeAssetUrl(

                            'assets/images/banners/seller-banner.jpg'

                        );

                        ?>

                        <div class="home-seller-visual">

                            <?php if ($sellerBannerImage !== ''): ?>

                                <img
                                    src="<?= productEscape(
                                                $sellerBannerImage
                                            ) ?>"
                                    alt="Clothing owner displaying outfits"
                                    class="home-seller-image"
                                    loading="lazy"
                                    decoding="async">

                            <?php else: ?>

                                <div class="home-seller-placeholder">

                                    <i class="bi bi-shop-window"></i>

                                    <span>

                                        Your Own Clothing Store

                                    </span>

                                </div>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- ==================================================
         27. FREQUENTLY ASKED QUESTIONS
    =================================================== -->

    <section class="home-section home-faq-section">

        <div class="container-fluid home-container">

            <div class="home-section-header home-section-centered">

                <div class="home-section-heading">

                    <span class="home-section-eyebrow">

                        WE ARE HERE TO HELP

                    </span>

                    <h2 class="home-section-title">

                        Frequently Asked Questions

                    </h2>

                    <p class="home-section-description">

                        Everything you need to know

                        about getting started.

                    </p>

                </div>

            </div>


            <div
                class="accordion home-faq-accordion"
                id="homeFaqAccordion">

                <?php foreach ($homeFaqs as $index => $faq): ?>

                    <?php

                    $faqHeadingId = 'homeFaqHeading' . $index;

                    $faqCollapseId = 'homeFaqCollapse' . $index;

                    ?>

                    <div class="accordion-item home-faq-item">

                        <h3
                            class="accordion-header"
                            id="<?= $faqHeadingId ?>">

                            <button
                                class="accordion-button
                                       <?= $index !== 0
                                            ? 'collapsed'
                                            : '' ?>"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#<?= $faqCollapseId ?>"
                                aria-expanded="<?= $index === 0
                                                    ? 'true'
                                                    : 'false' ?>"
                                aria-controls="<?= $faqCollapseId ?>">

                                <?= productEscape(
                                    $faq['question']
                                ) ?>

                            </button>

                        </h3>


                        <div
                            id="<?= $faqCollapseId ?>"
                            class="accordion-collapse collapse
                                   <?= $index === 0 ? 'show' : '' ?>"
                            aria-labelledby="<?= $faqHeadingId ?>"
                            data-bs-parent="#homeFaqAccordion">

                            <div class="accordion-body">

                                <?= productEscape(
                                    $faq['answer']
                                ) ?>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </section>


    <!-- ==================================================
         28. CUSTOMER REGISTRATION CTA
    =================================================== -->

    <?php if (!$isCustomerLoggedIn): ?>

        <section class="home-customer-cta-section">

            <div class="container-fluid home-container">

                <div class="home-customer-cta">

                    <div class="home-customer-cta-content">

                        <span>

                            JOIN THE CLOTHONRENT COMMUNITY

                        </span>

                        <h2>

                            Your Next Great Outfit Awaits.

                        </h2>

                        <p>

                            Create your customer account

                            and start exploring a smarter

                            way to discover fashion.

                        </p>

                    </div>


                    <div class="home-customer-cta-actions">

                        <a
                            href="<?= productEscape(
                                        customerUrl('register.php')
                                    ) ?>"
                            class="home-primary-btn">

                            Create Account

                            <i class="bi bi-arrow-right"></i>

                        </a>

                        <a
                            href="<?= productEscape(
                                        customerUrl('login.php')
                                    ) ?>"
                            class="home-outline-btn">

                            Login

                        </a>

                    </div>

                </div>

            </div>

        </section>

    <?php endif; ?>


    <!-- ==================================================
         29. BACK TO TOP BUTTON
    =================================================== -->

    <button
        type="button"
        id="homeBackToTop"
        class="home-back-to-top"
        aria-label="Back to top"
        title="Back to top"
        hidden>

        <i class="bi bi-arrow-up"></i>

    </button>


</main>


<!-- ======================================================
     30. HOMEPAGE JAVASCRIPT
======================================================= -->

<?php

$homeScripts = [

    'assets/js/products.js',

    'assets/js/home.js'

];

?>

<?php foreach ($homeScripts as $script): ?>

    <?php if (is_file(ROOT_PATH . '/' . $script)): ?>

        <script
            src="<?= productEscape(

                        productUrl($script)

                            . '?v='

                            . filemtime(ROOT_PATH . '/' . $script)

                    ) ?>"
            defer></script>

    <?php endif; ?>

<?php endforeach; ?>


<!-- ======================================================
     31. FOOTER
======================================================= -->

<?php require ROOT_PATH . '/includes/footer.php'; ?>