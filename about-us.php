<?php

require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/includes/session.php';
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/includes/product-common.php';

$pageTitle = 'About Us | ClothOnRent';
$pageDescription = 'Discover ClothOnRent, a marketplace for buying, renting and listing clothes.';
$bodyClass = 'cor-public-page about-page';
$activeMenu = 'about';

$pageStyles = ['assets/css/pages.css'];
$pageScripts = [];

$values = [
    [
        'icon' => 'bi-wallet2',
        'title' => 'Affordable Fashion',
        'description' => 'Discover beautiful outfits without spending more than necessary.'
    ],
    [
        'icon' => 'bi-arrow-repeat',
        'title' => 'Sustainable Fashion',
        'description' => 'Give clothes a second life by encouraging reuse and responsible consumption.'
    ],
    [
        'icon' => 'bi-people',
        'title' => 'Direct Connections',
        'description' => 'Connect clothing owners directly with customers looking for their next outfit.'
    ],
    [
        'icon' => 'bi-patch-check',
        'title' => 'Trusted Marketplace',
        'description' => 'Discover listings from sellers who have completed our platform verification process.'
    ]
];

$customerSteps = [
    [
        'icon' => 'bi-search',
        'title' => 'Discover Outfits',
        'description' => 'Explore collections and filter products by category, size, price and location.'
    ],
    [
        'icon' => 'bi-bag-heart',
        'title' => 'Choose Buy or Rent',
        'description' => 'Select a purchase or rental option according to the product listing.'
    ],
    [
        'icon' => 'bi-calendar-check',
        'title' => 'Plan Your Order',
        'description' => 'Review the price, rental dates, availability and delivery options.'
    ],
    [
        'icon' => 'bi-stars',
        'title' => 'Wear With Confidence',
        'description' => 'Enjoy your outfit and return rented clothing according to the agreed terms.'
    ]
];

$sellerSteps = [
    [
        'icon' => 'bi-person-plus',
        'title' => 'Create Seller Account',
        'description' => 'Register as an individual clothing owner or a business.'
    ],
    [
        'icon' => 'bi-shield-check',
        'title' => 'Complete Verification',
        'description' => 'Submit your seller information for platform approval.'
    ],
    [
        'icon' => 'bi-camera',
        'title' => 'List Your Clothes',
        'description' => 'Upload product images, descriptions, prices and rental availability.'
    ],
    [
        'icon' => 'bi-graph-up-arrow',
        'title' => 'Grow Your Business',
        'description' => 'Reach customers interested in purchasing or renting your clothing.'
    ]
];

require ROOT_PATH . '/includes/header.php';
require ROOT_PATH . '/includes/navbar.php';

?>

<main class="cor-info-page">

    <!-- PAGE HERO -->

    <section class="cor-page-hero">
        <div class="cor-page-container">

            <nav class="cor-page-breadcrumb" aria-label="Breadcrumb">
                <a href="<?= productEscape(BASE_URL) ?>">Home</a>
                <i class="bi bi-chevron-right"></i>
                <span>About Us</span>
            </nav>

            <div class="cor-page-hero-content">

                <span class="cor-page-eyebrow">
                    <i class="bi bi-stars"></i>
                    Our Story
                </span>

                <h1 class="cor-page-title">
                    Fashion Without Limits
                </h1>

                <p class="cor-page-description">
                    Making fashion more accessible, affordable
                    and sustainable through a marketplace
                    built for everyone.
                </p>

            </div>
        </div>
    </section>


    <!-- ABOUT CLOTHONRENT -->

    <section class="cor-page-section cor-page-section-white">
        <div class="cor-page-container">

            <div class="row g-5 align-items-center">

                <div class="col-lg-6">

                    <div class="cor-about-story">

                        <span class="cor-section-eyebrow">
                            Who We Are
                        </span>

                        <h2>Welcome to ClothOnRent</h2>

                        <p>
                            ClothOnRent is a clothing marketplace
                            designed to connect clothing owners,
                            fashion businesses and customers
                            on a single platform.
                        </p>

                        <p>
                            Whether you need a sherwani for a wedding,
                            a lehenga for a celebration, a designer
                            outfit for a special occasion or everyday
                            clothing, our platform helps you discover
                            suitable buying and rental options.
                        </p>

                        <p>
                            Clothing owners can list outfits they
                            no longer use frequently and make them
                            available to other customers.
                        </p>

                        <div class="mt-3">

                            <a href="<?= productEscape(productCatalogueUrl()) ?>"
                                class="cor-btn-primary">
                                Explore Collections
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </div>
                </div>

                <div class="col-lg-6">

                    <div class="cor-about-image-wrapper">

                        <?php if (is_file(ROOT_PATH . '/assets/images/about-us.jpg')): ?>

                            <img
                                src="<?= productEscape(productUrl('assets/images/about-us.jpg')) ?>"
                                alt="ClothOnRent fashion collection"
                                loading="lazy">

                        <?php else: ?>

                            <div class="cor-about-image-placeholder">
                                <i class="bi bi-bag-heart"></i>
                                <span>ClothOnRent</span>
                                <small>RENT. WEAR. REPEAT.</small>
                            </div>

                        <?php endif; ?>

                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- MISSION AND VISION -->

    <section class="cor-page-section">
        <div class="cor-page-container">

            <div class="row g-4">

                <div class="col-md-6">
                    <article class="cor-info-card">

                        <div class="cor-info-icon">
                            <i class="bi bi-bullseye"></i>
                        </div>

                        <h3>Our Mission</h3>

                        <p>
                            To make quality fashion accessible
                            and affordable while empowering
                            clothing owners to create value
                            from their wardrobes.
                        </p>

                    </article>
                </div>

                <div class="col-md-6">
                    <article class="cor-info-card">

                        <div class="cor-info-icon">
                            <i class="bi bi-eye"></i>
                        </div>

                        <h3>Our Vision</h3>

                        <p>
                            To build a reliable clothing marketplace
                            where buying, renting and reusing fashion
                            become convenient choices for everyone.
                        </p>

                    </article>
                </div>

            </div>
        </div>
    </section>


    <!-- OUR VALUES -->

    <section class="cor-page-section cor-page-section-white">
        <div class="cor-page-container">

            <div class="cor-section-heading">

                <span class="cor-section-eyebrow">Our Values</span>

                <h2 class="cor-section-title">
                    Why Choose ClothOnRent?
                </h2>

                <p class="cor-section-description">
                    A marketplace designed around affordability,
                    convenience and responsible fashion.
                </p>

            </div>

            <div class="row g-4">

                <?php foreach ($values as $value): ?>

                    <div class="col-sm-6 col-lg-3">

                        <article class="cor-info-card cor-info-card-hover cor-about-value-card">

                            <div class="cor-info-icon">
                                <i class="bi <?= productEscape($value['icon']) ?>"></i>
                            </div>

                            <h3><?= productEscape($value['title']) ?></h3>

                            <p><?= productEscape($value['description']) ?></p>

                        </article>

                    </div>

                <?php endforeach; ?>

            </div>
        </div>
    </section>


    <!-- CUSTOMER PROCESS -->

    <section class="cor-page-section">
        <div class="cor-page-container">

            <div class="cor-section-heading">

                <span class="cor-section-eyebrow">For Customers</span>

                <h2 class="cor-section-title">
                    How Buying and Renting Works
                </h2>

                <p class="cor-section-description">
                    Our planned shopping experience in four simple steps.
                </p>

            </div>

            <div class="row g-4">

                <?php foreach ($customerSteps as $index => $step): ?>

                    <div class="col-sm-6 col-lg-3">

                        <article class="cor-process-card">

                            <span class="cor-process-number">
                                <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?>
                            </span>

                            <div class="cor-process-icon">
                                <i class="bi <?= productEscape($step['icon']) ?>"></i>
                            </div>

                            <h3><?= productEscape($step['title']) ?></h3>

                            <p><?= productEscape($step['description']) ?></p>

                        </article>

                    </div>

                <?php endforeach; ?>

            </div>

            <div class="cor-page-notice mt-4 mb-0">

                <i class="bi bi-info-circle"></i>

                <p>
                    Online checkout, payments and rental booking
                    functionality are currently under development.
                    Customers can explore available product listings.
                </p>

            </div>

        </div>
    </section>


    <!-- SELLER PROCESS -->

    <section class="cor-page-section cor-page-section-white">
        <div class="cor-page-container">

            <div class="cor-section-heading">

                <span class="cor-section-eyebrow">For Sellers</span>

                <h2 class="cor-section-title">
                    Turn Your Wardrobe Into Income
                </h2>

                <p class="cor-section-description">
                    Join as an individual seller or clothing business.
                </p>

            </div>

            <div class="row g-4">

                <?php foreach ($sellerSteps as $index => $step): ?>

                    <div class="col-sm-6 col-lg-3">

                        <article class="cor-process-card">

                            <span class="cor-process-number">
                                <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?>
                            </span>

                            <div class="cor-process-icon">
                                <i class="bi <?= productEscape($step['icon']) ?>"></i>
                            </div>

                            <h3><?= productEscape($step['title']) ?></h3>

                            <p><?= productEscape($step['description']) ?></p>

                        </article>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>
    </section>


    <!-- CALL TO ACTION -->

    <section class="cor-page-section">
        <div class="cor-page-container">

            <div class="cor-page-cta">

                <h2>Be Part of a Better Fashion Future</h2>

                <p>
                    Discover your next favourite outfit or give
                    your existing wardrobe a new purpose.
                </p>

                <div class="cor-page-cta-actions">

                    <a href="<?= productEscape(productCatalogueUrl()) ?>"
                        class="cor-btn-gold">
                        <i class="bi bi-bag-heart"></i>
                        Explore Products
                    </a>

                    <a href="<?= productEscape(productUrl('seller/register.php')) ?>"
                        class="cor-btn-secondary">
                        <i class="bi bi-shop"></i>
                        Become a Seller
                    </a>

                </div>

            </div>
        </div>
    </section>

</main>

<?php require ROOT_PATH . '/includes/footer.php'; ?>