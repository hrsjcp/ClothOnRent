<?php

/* ==========================================================
   CLOTHONRENT - PUBLIC FOOTER
   File: includes/footer.php
========================================================== */

require_once __DIR__ . '/../config/config.php';
require_once ROOT_PATH . '/includes/product-common.php';
require_once ROOT_PATH . '/customer/includes/common.php';


/* ==========================================================
   1. CUSTOMER SESSION
========================================================== */

$footerCustomer = customerCurrentUser();

$footerIsLoggedIn = $footerCustomer !== null;

$footerCurrentYear = date('Y');


/* ==========================================================
   2. FETCH FOOTER CATEGORIES
========================================================== */

$footerCategories = [];

try {

    if (
        isset($navbarCategories)
        && is_array($navbarCategories)
    ) {

        $footerCategories = $navbarCategories;
    } else {

        $footerCategories = productGetCategories();
    }
} catch (Throwable $exception) {

    error_log(
        'ClothOnRent Footer Error: '
            . $exception->getMessage()
    );
}


/* ==========================================================
   3. FOOTER LINK CONFIGURATION
========================================================== */

$footerShoppingLinks = [

    [
        'label' => 'All Products',
        'url' => productCatalogueUrl(),
        'file' => 'products.php'
    ],

    [
        'label' => 'Rent Clothes',
        'url' => productCatalogueUrl([
            'listing_type' => 'rent'
        ]),
        'file' => 'products.php'
    ],

    [
        'label' => 'Buy Clothes',
        'url' => productCatalogueUrl([
            'listing_type' => 'sell'
        ]),
        'file' => 'products.php'
    ],

    [
        'label' => 'New Arrivals',
        'url' => productCatalogueUrl([
            'sort' => 'newest'
        ]),
        'file' => 'products.php'
    ]

];


$footerCompanyLinks = [

    [
        'label' => 'About Us',
        'file' => 'about-us.php'
    ],

    [
        'label' => 'Contact Us',
        'file' => 'contact-us.php'
    ],

    [
        'label' => 'Frequently Asked Questions',
        'file' => 'faq.php'
    ],

    [
        'label' => 'Become a Seller',
        'file' => 'seller/register.php'
    ],

    [
        'label' => 'Seller Login',
        'file' => 'seller/login.php'
    ]

];


$footerPolicyLinks = [

    [
        'label' => 'Privacy Policy',
        'file' => 'privacy-policy.php'
    ],

    [
        'label' => 'Terms & Conditions',
        'file' => 'terms-and-conditions.php'
    ],

    [
        'label' => 'Rental Policy',
        'file' => 'rental-policy.php'
    ],

    [
        'label' => 'Refund Policy',
        'file' => 'refund-policy.php'
    ]

];


/* ==========================================================
   4. CUSTOMER ACCOUNT LINKS
========================================================== */

if ($footerIsLoggedIn) {

    $footerAccountLinks = [

        [
            'label' => 'My Dashboard',
            'file' => 'customer/dashboard.php'
        ],

        [
            'label' => 'My Profile',
            'file' => 'customer/profile.php'
        ],

        [
            'label' => 'My Addresses',
            'file' => 'customer/addresses/list.php'
        ],

        [
            'label' => 'Change Password',
            'file' => 'customer/change-password.php'
        ]

    ];
} else {

    $footerAccountLinks = [

        [
            'label' => 'Customer Login',
            'file' => 'customer/login.php'
        ],

        [
            'label' => 'Create Account',
            'file' => 'customer/register.php'
        ]

    ];
}


/* ==========================================================
   5. FOOTER LINK RENDERER
========================================================== */

if (!function_exists('publicFooterLink')) {

    function publicFooterLink(array $link): void
    {

        $label = $link['label'] ?? '';

        $file = $link['file'] ?? '';

        $url = $link['url'] ?? productUrl($file);

        $available = $file !== ''
            && is_file(ROOT_PATH . '/' . $file);

        if ($available) {

?>

            <a href="<?= productEscape($url) ?>">

                <?= productEscape($label) ?>

            </a>

        <?php

        } else {

        ?>

            <span
                class="cor-footer-disabled-link"
                aria-disabled="true"
                title="Coming soon">

                <?= productEscape($label) ?>

                <small>Coming Soon</small>

            </span>

<?php

        }
    }
}


/* ==========================================================
   6. OPTIONAL BUSINESS CONTACT CONFIGURATION
========================================================== */

/*
 * Add actual business contact information in config.php
 * when it becomes available.
 */

$footerSupportEmail = defined('SUPPORT_EMAIL')
    ? trim((string) SUPPORT_EMAIL)
    : '';

$footerSupportPhone = defined('SUPPORT_PHONE')
    ? trim((string) SUPPORT_PHONE)
    : '';

$footerHasEmail = filter_var(
    $footerSupportEmail,
    FILTER_VALIDATE_EMAIL
) !== false;

$footerPhoneHref = preg_replace(
    '/[^0-9+]/',
    '',
    $footerSupportPhone
);


/* ==========================================================
   7. OPTIONAL SOCIAL MEDIA CONFIGURATION
========================================================== */

$footerSocialLinks = [

    [
        'label' => 'Instagram',
        'icon' => 'bi-instagram',
        'url' => defined('SOCIAL_INSTAGRAM')
            ? SOCIAL_INSTAGRAM
            : ''
    ],

    [
        'label' => 'Facebook',
        'icon' => 'bi-facebook',
        'url' => defined('SOCIAL_FACEBOOK')
            ? SOCIAL_FACEBOOK
            : ''
    ],

    [
        'label' => 'YouTube',
        'icon' => 'bi-youtube',
        'url' => defined('SOCIAL_YOUTUBE')
            ? SOCIAL_YOUTUBE
            : ''
    ],

    [
        'label' => 'WhatsApp',
        'icon' => 'bi-whatsapp',
        'url' => defined('SOCIAL_WHATSAPP')
            ? SOCIAL_WHATSAPP
            : ''
    ]

];

?>


<footer class="cor-footer">


    <!-- ==================================================
         8. FOOTER BENEFITS STRIP
    =================================================== -->

    <div class="cor-footer-benefits">

        <div class="container-fluid cor-footer-container">

            <div class="row g-3">


                <div class="col-6 col-lg-3">

                    <div class="cor-footer-benefit">

                        <i class="bi bi-patch-check"></i>

                        <div>

                            <strong>Verified Sellers</strong>

                            <small>Approved clothing owners</small>

                        </div>

                    </div>

                </div>


                <div class="col-6 col-lg-3">

                    <div class="cor-footer-benefit">

                        <i class="bi bi-wallet2"></i>

                        <div>

                            <strong>Affordable Fashion</strong>

                            <small>Style for every budget</small>

                        </div>

                    </div>

                </div>


                <div class="col-6 col-lg-3">

                    <div class="cor-footer-benefit">

                        <i class="bi bi-arrow-repeat"></i>

                        <div>

                            <strong>Sustainable Shopping</strong>

                            <small>Reuse and reduce waste</small>

                        </div>

                    </div>

                </div>


                <div class="col-6 col-lg-3">

                    <div class="cor-footer-benefit">

                        <i class="bi bi-truck"></i>

                        <div>

                            <strong>Flexible Delivery</strong>

                            <small>Delivery or self pickup</small>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- ==================================================
         9. MAIN FOOTER
    =================================================== -->

    <div class="cor-footer-main">

        <div class="container-fluid cor-footer-container">

            <div class="row g-4 g-xl-5">


                <!-- BRAND INFORMATION -->

                <div class="col-lg-4 col-xl-3">

                    <div class="cor-footer-brand">

                        <a
                            href="<?= productEscape(BASE_URL) ?>"
                            class="cor-footer-logo">

                            <i class="bi bi-bag-heart"></i>

                            <span>

                                Cloth<span>OnRent</span>

                            </span>

                        </a>


                        <div class="cor-footer-tagline">

                            RENT. WEAR. REPEAT.

                        </div>


                        <p class="cor-footer-description">

                            ClothOnRent is a fashion marketplace

                            connecting clothing owners directly

                            with customers who want to buy or

                            rent beautiful outfits at affordable

                            prices.

                        </p>


                        <div class="cor-footer-contact">


                            <?php if ($footerHasEmail): ?>

                                <a
                                    href="mailto:<?= productEscape(
                                                        $footerSupportEmail
                                                    ) ?>">

                                    <i class="bi bi-envelope"></i>

                                    <?= productEscape(
                                        $footerSupportEmail
                                    ) ?>

                                </a>

                            <?php endif; ?>


                            <?php if ($footerPhoneHref !== ''): ?>

                                <a
                                    href="tel:<?= productEscape(
                                                    $footerPhoneHref
                                                ) ?>">

                                    <i class="bi bi-telephone"></i>

                                    <?= productEscape(
                                        $footerSupportPhone
                                    ) ?>

                                </a>

                            <?php endif; ?>


                            <div>

                                <i class="bi bi-geo-alt"></i>

                                India

                            </div>

                        </div>


                        <!-- SOCIAL MEDIA -->

                        <div class="cor-footer-social">

                            <?php foreach (
                                $footerSocialLinks as $social
                            ): ?>

                                <?php

                                $socialUrl = trim(
                                    (string) $social['url']
                                );

                                $validSocialUrl =
                                    filter_var(
                                        $socialUrl,
                                        FILTER_VALIDATE_URL
                                    )
                                    && strtolower(
                                        (string) parse_url(
                                            $socialUrl,
                                            PHP_URL_SCHEME
                                        )
                                    ) === 'https';

                                ?>

                                <?php if ($validSocialUrl): ?>

                                    <a
                                        href="<?= productEscape(
                                                    $socialUrl
                                                ) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="<?= productEscape(
                                                        $social['label']
                                                    ) ?>"
                                        title="<?= productEscape(
                                                    $social['label']
                                                ) ?>">

                                        <i class="bi <?= productEscape(
                                                            $social['icon']
                                                        ) ?>"></i>

                                    </a>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </div>

                    </div>

                </div>


                <!-- SHOPPING LINKS -->

                <div class="col-6 col-md-3 col-lg-2">

                    <div class="cor-footer-column">

                        <h3>Shop With Us</h3>

                        <ul class="cor-footer-links">

                            <?php foreach (
                                $footerShoppingLinks as $link
                            ): ?>

                                <li>

                                    <?php publicFooterLink($link); ?>

                                </li>

                            <?php endforeach; ?>

                        </ul>

                    </div>

                </div>


                <!-- DYNAMIC CATEGORIES -->

                <div class="col-6 col-md-3 col-lg-2">

                    <div class="cor-footer-column">

                        <h3>Categories</h3>

                        <ul class="cor-footer-links">

                            <?php foreach (
                                $footerCategories as $category
                            ): ?>

                                <li>

                                    <a href="<?= productEscape(
                                                    productCatalogueUrl([

                                                        'category_id' =>
                                                        (int) $category['id']

                                                    ])
                                                ) ?>">

                                        <?= productEscape(
                                            $category['name']
                                        ) ?>

                                    </a>

                                </li>

                            <?php endforeach; ?>


                            <?php if (empty($footerCategories)): ?>

                                <li>

                                    <a href="<?= productEscape(
                                                    productCatalogueUrl()
                                                ) ?>">

                                        Explore Collections

                                    </a>

                                </li>

                            <?php endif; ?>

                        </ul>

                    </div>

                </div>


                <!-- CUSTOMER ACCOUNT -->

                <div class="col-6 col-md-3 col-lg-2">

                    <div class="cor-footer-column">

                        <h3>My Account</h3>

                        <ul class="cor-footer-links">

                            <?php foreach (
                                $footerAccountLinks as $link
                            ): ?>

                                <li>

                                    <?php publicFooterLink($link); ?>

                                </li>

                            <?php endforeach; ?>


                            <li>

                                <span class="cor-footer-disabled-link">

                                    My Orders

                                    <small>Coming Soon</small>

                                </span>

                            </li>


                            <li>

                                <span class="cor-footer-disabled-link">

                                    My Rentals

                                    <small>Coming Soon</small>

                                </span>

                            </li>


                            <li>

                                <span class="cor-footer-disabled-link">

                                    My Wishlist

                                    <small>Coming Soon</small>

                                </span>

                            </li>

                        </ul>

                    </div>

                </div>


                <!-- COMPANY INFORMATION -->

                <div class="col-6 col-md-3 col-lg-2 col-xl-3">

                    <div class="cor-footer-column">

                        <h3>Company & Support</h3>

                        <ul class="cor-footer-links">

                            <?php foreach (
                                $footerCompanyLinks as $link
                            ): ?>

                                <li>

                                    <?php publicFooterLink($link); ?>

                                </li>

                            <?php endforeach; ?>

                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- ==================================================
         10. SELLER PROMOTION STRIP
    =================================================== -->

    <div class="cor-footer-seller-strip">

        <div class="container-fluid cor-footer-container">

            <div class="cor-footer-seller-content">

                <div class="cor-footer-seller-text">

                    <div class="cor-footer-seller-icon">

                        <i class="bi bi-shop-window"></i>

                    </div>

                    <div>

                        <h4>Turn Your Wardrobe Into Income</h4>

                        <p>

                            List your clothes and connect with

                            customers on ClothOnRent.

                        </p>

                    </div>

                </div>


                <a
                    href="<?= productEscape(
                                productUrl('seller/register.php')
                            ) ?>"
                    class="cor-footer-seller-btn">

                    Become a Seller

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

        </div>

    </div>


    <!-- ==================================================
         11. POLICY LINKS
    =================================================== -->

    <div class="cor-footer-policy-section">

        <div class="container-fluid cor-footer-container">

            <nav
                class="cor-footer-policy-links"
                aria-label="Website policies">

                <?php foreach (
                    $footerPolicyLinks as $link
                ): ?>

                    <?php publicFooterLink($link); ?>

                <?php endforeach; ?>

            </nav>

        </div>

    </div>


    <!-- ==================================================
         12. COPYRIGHT SECTION
    =================================================== -->

    <div class="cor-footer-bottom">

        <div class="container-fluid cor-footer-container">

            <div class="cor-footer-bottom-layout">

                <p>

                    &copy; <?= productEscape($footerCurrentYear) ?>

                    ClothOnRent. All Rights Reserved.

                </p>


                <div class="cor-footer-made-in">

                    Made with

                    <i class="bi bi-heart-fill"></i>

                    in India

                </div>

            </div>

        </div>

    </div>

</footer>


<!-- ======================================================
     13. COMMON JAVASCRIPT
======================================================= -->

<!-- Bootstrap JavaScript Bundle -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    defer></script>


<?php

/* ==========================================================
   14. PAGE-SPECIFIC JAVASCRIPT
========================================================== */

$pageScripts = isset($pageScripts)
    && is_array($pageScripts)
    ? $pageScripts
    : [];

$publicScripts = array_unique(

    array_merge(

        [
            'assets/js/main.js'
        ],

        $pageScripts

    )

);

?>


<?php foreach ($publicScripts as $script): ?>

    <?php if (
        is_string($script)
        && is_file(ROOT_PATH . '/' . $script)
    ): ?>

        <script
            src="<?= productEscape(
                        publicAssetUrl($script)
                    ) ?>"
            defer></script>

    <?php endif; ?>

<?php endforeach; ?>


</body>

</html>