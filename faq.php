<?php

require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/includes/session.php';
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/includes/product-common.php';

$pageTitle = 'Frequently Asked Questions | ClothOnRent';
$pageDescription = 'Find answers to common questions about buying, renting and selling clothes on ClothOnRent.';
$bodyClass = 'cor-public-page faq-page';
$activeMenu = 'faq';

$pageStyles = ['assets/css/pages.css'];
$pageScripts = [];


/* ==========================================================
   1. FAQ DATA
========================================================== */

$faqCategories = [

    'general' => [

        'title' => 'General Questions',
        'icon' => 'bi-info-circle',

        'questions' => [

            [
                'question' => 'What is ClothOnRent?',
                'answer' => 'ClothOnRent is an online marketplace that connects clothing owners and businesses with customers interested in buying or renting clothes.'
            ],
            [
                'question' => 'Is ClothOnRent a clothing shop?',
                'answer' => 'ClothOnRent is a marketplace. Products are listed by individual clothing owners and businesses rather than necessarily being owned by ClothOnRent.'
            ],
            [
                'question' => 'Can I browse products without creating an account?',
                'answer' => 'Yes. You can browse available products, search collections and view product details without creating an account.'
            ],
            [
                'question' => 'Is customer registration free?',
                'answer' => 'Customer registration is currently free. Any applicable charges for future shopping or rental services will be displayed separately.'
            ],
            [
                'question' => 'Which types of clothing are available?',
                'answer' => 'Available categories depend on seller listings and may include wedding wear, traditional clothing, party wear, casual wear, kids clothing and accessories.'
            ]
        ]
    ],

    'account' => [

        'title' => 'Customer Account',
        'icon' => 'bi-person-circle',

        'questions' => [

            [
                'question' => 'How do I create a customer account?',
                'answer' => 'Open the Account menu, select Create Account, provide the required information and complete the registration process.'
            ],
            [
                'question' => 'How can I update my personal information?',
                'answer' => 'Log in to your customer account, open My Profile and use the available profile editing options.'
            ],
            [
                'question' => 'Can I save multiple delivery addresses?',
                'answer' => 'Yes. Open My Addresses in your customer account to add, edit or manage your saved addresses.'
            ],
            [
                'question' => 'How do I change my password?',
                'answer' => 'Log in to your customer account and open Change Password. Enter your current password and choose a new password.'
            ],
            [
                'question' => 'What should I do if I cannot access my account?',
                'answer' => 'Submit an inquiry using the Contact Us page. Never share your password or OTP with anyone.'
            ]
        ]
    ],

    'buying' => [

        'title' => 'Buying Clothes',
        'icon' => 'bi-bag-check',

        'questions' => [

            [
                'question' => 'How can I find clothes available for purchase?',
                'answer' => 'Select Buy Clothes from the navigation menu or apply the Buy filter on the product catalogue.'
            ],
            [
                'question' => 'Are all products brand new?',
                'answer' => 'No. Products may be new, like new, in good condition or in fair condition. Review the product description, images and condition before making a decision.'
            ],
            [
                'question' => 'Can I purchase products online right now?',
                'answer' => 'Product browsing is available. Online cart, checkout, payment and order management features are currently under development.'
            ],
            [
                'question' => 'How do I know whether a product is suitable for me?',
                'answer' => 'Check the available size, brand, fabric, condition, description and product images. Clothing sizes may differ between brands and sellers.'
            ]
        ]
    ],

    'renting' => [

        'title' => 'Renting Clothes',
        'icon' => 'bi-calendar-heart',

        'questions' => [

            [
                'question' => 'How do I find rental clothes?',
                'answer' => 'Select Rent Clothes from the navigation menu to explore products that sellers have listed for rental.'
            ],
            [
                'question' => 'How is the rental price calculated?',
                'answer' => 'The current rental estimate is calculated by multiplying the daily rental price by the number of rental days. Both the start date and end date are included.'
            ],
            [
                'question' => 'What is a security deposit?',
                'answer' => 'A security deposit is an amount that may be required in addition to rental charges. Final deduction and refund conditions will be specified in the applicable rental terms before booking.'
            ],
            [
                'question' => 'Is there a minimum rental duration?',
                'answer' => 'Yes. Each rental listing may have its own minimum and maximum rental duration, which can be viewed on the product details page.'
            ],
            [
                'question' => 'Can I check rental availability?',
                'answer' => 'You can select rental dates on eligible product pages to check against seller-blocked dates. This is a preliminary availability check and does not reserve the product.'
            ],
            [
                'question' => 'Can I extend my rental period?',
                'answer' => 'Rental extension functionality is planned for a future release. Extensions will depend on product availability and the applicable rental agreement.'
            ],
            [
                'question' => 'What happens if rented clothing is damaged?',
                'answer' => 'Damage assessment and applicable charges will depend on the rental agreement, product condition and published rental policy. Final damage and deposit rules have not yet been introduced.'
            ]
        ]
    ],

    'seller' => [

        'title' => 'Seller Registration and Listings',
        'icon' => 'bi-shop-window',

        'questions' => [

            [
                'question' => 'Who can become a seller?',
                'answer' => 'Individual clothing owners and clothing businesses can apply for seller registration, subject to platform eligibility and verification.'
            ],
            [
                'question' => 'How do I register as a seller?',
                'answer' => 'Select Become a Seller, complete the seller registration form and submit the required information.'
            ],
            [
                'question' => 'Is seller verification required?',
                'answer' => 'Yes. Sellers must complete the applicable verification process before their approved products can become publicly visible.'
            ],
            [
                'question' => 'Can I list a product for both sale and rent?',
                'answer' => 'Yes. Sellers can choose Sale, Rent or Both while creating a product listing.'
            ],
            [
                'question' => 'Can I set my own product price?',
                'answer' => 'Yes. Sellers can configure selling prices, daily rental prices and applicable security deposits for their products.'
            ],
            [
                'question' => 'Can I block unavailable rental dates?',
                'answer' => 'Yes. The seller product availability module allows sellers to block dates when a rental product is unavailable.'
            ],
            [
                'question' => 'Why is my product not visible on the website?',
                'answer' => 'A product must be active and approved, and its seller and associated categories must meet the platform visibility requirements.'
            ],
            [
                'question' => 'How will sellers receive payments?',
                'answer' => 'Seller earnings, payment settlement and payout functionality are planned for a future development phase.'
            ]
        ]
    ],

    'delivery' => [

        'title' => 'Delivery and Pickup',
        'icon' => 'bi-truck',

        'questions' => [

            [
                'question' => 'Is home delivery available?',
                'answer' => 'Delivery options depend on the individual product listing. Sellers may offer delivery, self pickup or both.'
            ],
            [
                'question' => 'Can I collect clothes directly from the seller?',
                'answer' => 'Self pickup may be available when the seller has enabled that option for the product.'
            ],
            [
                'question' => 'How much does delivery cost?',
                'answer' => 'Delivery charges have not yet been finalized. Applicable charges will be disclosed before confirming an order once checkout becomes available.'
            ]
        ]
    ],

    'payments' => [

        'title' => 'Payments, Returns and Refunds',
        'icon' => 'bi-credit-card',

        'questions' => [

            [
                'question' => 'Which payment methods are supported?',
                'answer' => 'Online payment integration is currently under development. Supported payment methods will be displayed when the checkout service becomes available.'
            ],
            [
                'question' => 'Can I cancel an order?',
                'answer' => 'Order cancellation functionality is planned. Applicable cancellation conditions will be provided before an order is confirmed.'
            ],
            [
                'question' => 'Can I return purchased clothes?',
                'answer' => 'Return eligibility will depend on the applicable return policy, product condition, transaction details and consumer rights.'
            ],
            [
                'question' => 'When will I receive my security deposit refund?',
                'answer' => 'Deposit refund processing will depend on the final rental policy and return inspection. A refund timeline has not yet been finalized.'
            ]
        ]
    ],

    'support' => [

        'title' => 'Help and Support',
        'icon' => 'bi-headset',

        'questions' => [

            [
                'question' => 'How can I contact ClothOnRent?',
                'answer' => 'Visit the Contact Us page and submit your inquiry using the contact form.'
            ],
            [
                'question' => 'How can I report an inappropriate product listing?',
                'answer' => 'Submit a complaint through the Contact Us page and include the product name, product code and relevant details.'
            ],
            [
                'question' => 'How can I report a technical issue?',
                'answer' => 'Select Technical Issue in the contact form and describe the problem, including the affected page and steps to reproduce it.'
            ]
        ]
    ]
];

$totalFaqs = 0;

foreach ($faqCategories as $category) {
    $totalFaqs += count($category['questions']);
}

require ROOT_PATH . '/includes/header.php';
require ROOT_PATH . '/includes/navbar.php';

?>

<main class="cor-info-page">

    <!-- FAQ HERO -->

    <section class="cor-page-hero">
        <div class="cor-page-container">

            <nav class="cor-page-breadcrumb" aria-label="Breadcrumb">
                <a href="<?= productEscape(BASE_URL) ?>">Home</a>
                <i class="bi bi-chevron-right"></i>
                <span>FAQs</span>
            </nav>

            <div class="cor-page-hero-content">

                <span class="cor-page-eyebrow">
                    <i class="bi bi-question-circle"></i>
                    Help Center
                </span>

                <h1 class="cor-page-title">
                    Frequently Asked Questions
                </h1>

                <p class="cor-page-description">
                    Find answers to common questions about
                    ClothOnRent.
                </p>

                <div class="cor-faq-search">

                    <i class="bi bi-search"></i>

                    <input
                        type="search"
                        id="faqSearchInput"
                        placeholder="Search questions..."
                        aria-label="Search frequently asked questions"
                        autocomplete="off">

                </div>

            </div>
        </div>
    </section>


    <!-- FAQ CONTENT -->

    <section class="cor-page-section">
        <div class="cor-page-container">

            <div class="cor-policy-layout">

                <!-- FAQ SIDEBAR -->

                <aside class="cor-policy-sidebar">

                    <h3>Browse Categories</h3>

                    <nav class="cor-policy-nav">

                        <?php foreach ($faqCategories as $key => $category): ?>

                            <a
                                href="#faq-<?= productEscape($key) ?>"
                                data-faq-nav="<?= productEscape($key) ?>">

                                <i class="bi <?= productEscape($category['icon']) ?> me-2"></i>

                                <?= productEscape($category['title']) ?>

                            </a>

                        <?php endforeach; ?>

                    </nav>

                </aside>


                <!-- FAQ QUESTIONS -->

                <div>

                    <p
                        class="text-secondary mb-4"
                        id="faqResultCount"
                        aria-live="polite">
                        Showing <?= $totalFaqs ?> questions
                    </p>


                    <?php foreach ($faqCategories as $key => $category): ?>

                        <section
                            class="cor-faq-category"
                            id="faq-<?= productEscape($key) ?>"
                            data-faq-category="<?= productEscape($key) ?>">

                            <h2 class="cor-faq-category-title">

                                <i class="bi <?= productEscape($category['icon']) ?>"></i>

                                <?= productEscape($category['title']) ?>

                            </h2>

                            <div
                                class="accordion cor-faq-accordion"
                                id="accordion-<?= productEscape($key) ?>">

                                <?php foreach ($category['questions'] as $index => $faq): ?>

                                    <?php
                                    $faqId = $key . '-' . $index;
                                    ?>

                                    <div class="accordion-item" data-faq-item>

                                        <h3
                                            class="accordion-header"
                                            id="heading-<?= productEscape($faqId) ?>">

                                            <button
                                                type="button"
                                                class="accordion-button collapsed"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#answer-<?= productEscape($faqId) ?>"
                                                aria-expanded="false"
                                                aria-controls="answer-<?= productEscape($faqId) ?>">

                                                <?= productEscape($faq['question']) ?>

                                            </button>

                                        </h3>

                                        <div
                                            id="answer-<?= productEscape($faqId) ?>"
                                            class="accordion-collapse collapse"
                                            aria-labelledby="heading-<?= productEscape($faqId) ?>"
                                            data-bs-parent="#accordion-<?= productEscape($key) ?>">

                                            <div class="accordion-body">

                                                <p>
                                                    <?= productEscape($faq['answer']) ?>
                                                </p>

                                            </div>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                        </section>

                    <?php endforeach; ?>


                    <!-- NO SEARCH RESULTS -->

                    <div
                        class="cor-faq-empty"
                        id="faqEmptyState"
                        hidden>

                        <i class="bi bi-search fs-1"></i>

                        <h3 class="mt-3 fs-5">
                            No matching questions found
                        </h3>

                        <p>
                            Try a different keyword or contact
                            our support team.
                        </p>

                        <button
                            type="button"
                            class="cor-btn-secondary"
                            id="faqClearSearch">
                            Clear Search
                        </button>

                    </div>

                </div>

            </div>

        </div>
    </section>


    <!-- SUPPORT CTA -->

    <section class="cor-page-section cor-page-section-white">
        <div class="cor-page-container">

            <div class="cor-page-cta">

                <h2>Still Have Questions?</h2>

                <p>
                    If you cannot find the answer you are
                    looking for, send us your inquiry.
                </p>

                <div class="cor-page-cta-actions">

                    <a
                        href="<?= productEscape(productUrl('contact-us.php')) ?>"
                        class="cor-btn-gold">
                        <i class="bi bi-headset"></i>
                        Contact Support
                    </a>

                </div>

            </div>

        </div>
    </section>

</main>


<!-- FAQ SEARCH JAVASCRIPT -->

<script>
    document.addEventListener('DOMContentLoaded', function() {

        'use strict';

        const searchInput = document.getElementById('faqSearchInput');
        const clearButton = document.getElementById('faqClearSearch');
        const resultCount = document.getElementById('faqResultCount');
        const emptyState = document.getElementById('faqEmptyState');

        const categories = document.querySelectorAll(
            '[data-faq-category]'
        );

        if (!searchInput) {
            return;
        }

        function filterFaqs() {

            const query = searchInput.value
                .trim()
                .toLowerCase();

            const keywords = query
                .split(/\s+/)
                .filter(Boolean);

            let totalVisible = 0;

            categories.forEach(function(category) {

                const items = category.querySelectorAll(
                    '[data-faq-item]'
                );

                let categoryVisible = 0;

                items.forEach(function(item) {

                    const text = item.textContent.toLowerCase();

                    const matches = keywords.every(function(keyword) {
                        return text.includes(keyword);
                    });

                    item.hidden = !matches;

                    if (matches) {
                        categoryVisible++;
                        totalVisible++;
                    }

                });

                category.hidden = categoryVisible === 0;

                const categoryKey = category.dataset.faqCategory;

                const navLink = document.querySelector(
                    '[data-faq-nav="' + categoryKey + '"]'
                );

                if (navLink) {
                    navLink.hidden = categoryVisible === 0;
                }

            });

            resultCount.textContent =
                'Showing ' + totalVisible +
                (totalVisible === 1 ? ' question' : ' questions');

            emptyState.hidden = totalVisible !== 0;

        }

        searchInput.addEventListener('input', filterFaqs);

        clearButton.addEventListener('click', function() {

            searchInput.value = '';

            filterFaqs();

            searchInput.focus();

        });

        filterFaqs();

    });
</script>

<?php require ROOT_PATH . '/includes/footer.php'; ?>