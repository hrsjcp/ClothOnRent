<?php

require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/includes/session.php';
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/includes/product-common.php';

$pageTitle = 'Terms and Conditions | ClothOnRent';
$pageDescription = 'Read the terms governing customer accounts, seller listings, purchases and clothing rentals on ClothOnRent.';
$bodyClass = 'cor-public-page terms-page';
$activeMenu = 'terms';

$pageStyles = ['assets/css/pages.css'];
$pageScripts = [];

$termsEffectiveDate = 'To be announced';


/* ==========================================================
   1. TERMS AND CONDITIONS CONTENT
========================================================== */

$termsSections = [

    'introduction' => [

        'title' => 'Introduction and Scope',

        'paragraphs' => [
            'ClothOnRent is an online marketplace intended to connect clothing owners, businesses and customers interested in buying or renting clothing.',
            'These proposed Terms and Conditions describe the rules intended to govern access to and use of the marketplace.',
            'The commercial terms will become applicable only after they are finalized, published and accepted through the appropriate platform processes.'
        ]
    ],

    'eligibility' => [

        'title' => 'Account Eligibility',

        'paragraphs' => [
            'The proposed marketplace eligibility requirement is that registered users must be at least 18 years old and legally capable of entering into applicable agreements.'
        ],

        'items' => [
            'Users must provide accurate registration information.',
            'Users must maintain the confidentiality of their account credentials.',
            'Users must not impersonate another individual or business.',
            'Users must not access accounts without authorization.',
            'Users should report suspected unauthorized account activity.'
        ]
    ],

    'marketplace-role' => [

        'title' => 'Role of ClothOnRent',

        'paragraphs' => [
            'ClothOnRent provides a platform through which independent sellers can display products and customers can discover available clothing.',
            'Unless expressly stated otherwise, the seller is responsible for the clothing offered through their listing.',
            'ClothOnRent may review seller information and product listings. Verification does not guarantee the authenticity, condition or suitability of every product.',
            'Nothing in these terms is intended to exclude responsibilities imposed on ClothOnRent by applicable law.'
        ]
    ],

    'customer-responsibilities' => [

        'title' => 'Customer Responsibilities',

        'items' => [
            'Provide accurate account and delivery information.',
            'Review product descriptions, images, sizes and condition before confirming a transaction.',
            'Review applicable prices, rental dates, deposits and delivery options.',
            'Use the platform for lawful purposes.',
            'Handle rented clothing with reasonable care.',
            'Report transaction issues honestly and provide relevant supporting information.'
        ]
    ],

    'seller-registration' => [

        'title' => 'Seller Registration and Verification',

        'paragraphs' => [
            'Individuals and businesses may apply for seller registration through the marketplace.',
            'Seller accounts are subject to applicable verification and approval requirements.'
        ],

        'items' => [
            'Sellers must provide accurate personal or business information.',
            'Sellers must have the legal right to sell or rent listed products.',
            'Sellers must cooperate with reasonable verification requirements.',
            'Sellers must update information when relevant business or contact details change.',
            'False or misleading registration information may result in rejection or account restrictions.'
        ]
    ],

    'product-listings' => [

        'title' => 'Product Listing Requirements',

        'items' => [
            'Product names, descriptions and images must accurately represent the listed item.',
            'Sellers must disclose relevant damage, defects, alterations and product condition.',
            'Selling prices, rental prices and applicable deposits must be accurately stated.',
            'Sellers must maintain accurate product availability.',
            'Sellers must not list stolen, counterfeit, prohibited or unlawfully obtained products.',
            'Product images and descriptions must not infringe third-party intellectual property rights.',
            'ClothOnRent may reject, restrict or remove listings that violate applicable marketplace rules.'
        ]
    ],

    'purchase-terms' => [

        'title' => 'Purchase of Products',

        'paragraphs' => [
            'Products marked for sale or for both sale and rent may be eligible for purchase.',
            'Product prices and descriptions are provided through seller listings.',
            'A confirmed purchase will be subject to product availability, the final checkout amount and the applicable transaction terms.',
            'Online purchasing and order confirmation functionality are currently under development.'
        ]
    ],

    'rental-terms' => [

        'title' => 'Clothing Rental Terms',

        'paragraphs' => [
            'Products marked for rent or for both sale and rent may be eligible for rental.',
            'Rental duration, daily rental charges, security deposits and delivery options may vary by product.'
        ],

        'items' => [
            'Customers must select rental dates within the permitted minimum and maximum rental duration.',
            'The current rental estimate includes both the rental start date and rental end date.',
            'A preliminary availability check does not constitute a confirmed booking.',
            'Rental confirmation will depend on actual availability and completion of the applicable booking process.',
            'Customers must return rented products according to the agreed return date and method.',
            'Rental extensions will require approval and depend on availability.',
            'Customers must not make unauthorized permanent alterations to rented clothing.'
        ]
    ],

    'security-deposit' => [

        'title' => 'Security Deposits',

        'paragraphs' => [
            'A security deposit may be applicable to certain rental products.',
            'The applicable deposit amount must be disclosed before a rental transaction is confirmed.',
            'Any permitted deduction for damage, loss or other agreed charges must be assessed according to the applicable rental terms and supported by relevant evidence.',
            'Final deposit handling, inspection, deduction, dispute and refund procedures will be published before rental transactions become available.'
        ]
    ],

    'pricing-payments' => [

        'title' => 'Pricing and Payments',

        'paragraphs' => [
            'Product prices are displayed in Indian Rupees unless otherwise stated.',
            'The final payable amount may include the product price, rental charges, security deposit, delivery charges, applicable taxes and disclosed service fees.',
            'Applicable charges must be disclosed before the customer confirms a transaction.',
            'Online payment processing and seller settlement functionality are currently under development.'
        ]
    ],

    'delivery-pickup' => [

        'title' => 'Delivery and Self Pickup',

        'paragraphs' => [
            'Available delivery options depend on the individual product listing.'
        ],

        'items' => [
            'Sellers may offer delivery, self pickup or both.',
            'Customers must provide accurate delivery or pickup information.',
            'Delivery charges and expected timelines must be communicated before order confirmation.',
            'Rental return arrangements must be agreed as part of the rental transaction.',
            'Applicable responsibilities for delivery delays, loss or damage will be specified in the final transaction terms.'
        ]
    ],

    'cancellation-refunds' => [

        'title' => 'Cancellations, Returns and Refunds',

        'paragraphs' => [
            'Cancellation, return and refund eligibility will be governed by the applicable published policies, transaction details and consumer protection requirements.',
            'Any applicable cancellation charges, return conditions and refund processing timelines must be disclosed before confirming a transaction.',
            'Nothing in these terms is intended to restrict mandatory consumer rights under applicable law.',
            'The detailed rental, cancellation and refund policies will be finalized before commercial transactions become available.'
        ]
    ],

    'damage-loss' => [

        'title' => 'Damage, Loss and Late Returns',

        'paragraphs' => [
            'Customers are expected to exercise reasonable care when using rented clothing.',
            'Any assessment of damage, loss or late return must take into account the original product condition, normal wear and tear, available evidence and the applicable rental agreement.',
            'Damage charges, replacement charges and late return fees have not yet been finalized and must be disclosed before booking.'
        ]
    ],

    'seller-fees' => [

        'title' => 'Seller Fees and Earnings',

        'paragraphs' => [
            'ClothOnRent may introduce marketplace service fees, commissions or other charges as part of its commercial services.',
            'Applicable seller fees, settlement schedules, tax deductions and payout conditions must be disclosed before sellers become subject to those charges.',
            'No commission percentage or payout timeline is established by this preliminary document.'
        ]
    ],

    'prohibited-activities' => [

        'title' => 'Prohibited Activities',

        'items' => [
            'Submitting false, fraudulent or misleading information.',
            'Listing counterfeit, stolen or illegal products.',
            'Using another person’s account without authorization.',
            'Attempting to bypass platform security or access restricted information.',
            'Uploading malicious files, harmful code or unlawful content.',
            'Harassing, threatening or abusing other users.',
            'Manipulating future reviews, ratings, orders or transactions.',
            'Using the platform to facilitate unlawful transactions.'
        ]
    ],

    'intellectual-property' => [

        'title' => 'Intellectual Property',

        'paragraphs' => [
            'The ClothOnRent website design, branding and original platform content are subject to applicable intellectual property rights.',
            'Sellers retain their applicable rights in the original product content they submit.',
            'The proposed listing terms will permit ClothOnRent to display and process submitted product content as necessary to operate and promote the relevant listings.',
            'Users must not upload or distribute content that infringes the rights of others.'
        ]
    ],

    'account-restrictions' => [

        'title' => 'Account Suspension and Restrictions',

        'paragraphs' => [
            'ClothOnRent may restrict accounts or listings where reasonably necessary to address fraud, security risks, unlawful activity or violations of applicable marketplace rules.',
            'Where appropriate and legally required, affected users should receive information about the reason for a restriction and available grievance procedures.',
            'Account restrictions do not automatically remove existing lawful transaction obligations.'
        ]
    ],

    'liability' => [

        'title' => 'Platform Availability and Liability',

        'paragraphs' => [
            'ClothOnRent aims to maintain accurate and accessible marketplace services, but temporary interruptions or technical errors may occur.',
            'Users should review product information carefully before entering into transactions.',
            'The final allocation of responsibilities and liability will be subject to applicable law and the agreed transaction terms.',
            'Nothing in these terms excludes liability or consumer remedies that cannot lawfully be excluded.'
        ]
    ],

    'privacy' => [

        'title' => 'Privacy and Personal Information',

        'paragraphs' => [
            'Personal information collected through the marketplace is handled according to the applicable Privacy Policy.',
            'Users must not misuse personal information obtained through their interactions with other customers or sellers.'
        ]
    ],

    'disputes' => [

        'title' => 'Disputes and Governing Law',

        'paragraphs' => [
            'Users may raise transaction concerns, complaints and disputes through the ClothOnRent support process.',
            'The marketplace is intended to operate in accordance with applicable Indian law.',
            'Formal grievance handling procedures, business details and jurisdiction provisions will be finalized before commercial launch.',
            'Users retain access to consumer forums and other remedies available under applicable law.'
        ]
    ],

    'changes' => [

        'title' => 'Changes to These Terms',

        'paragraphs' => [
            'These terms may be updated as marketplace services and applicable legal requirements change.',
            'Material changes will be communicated and user acceptance obtained where required.',
            'Changes will not automatically override existing transaction rights or obligations contrary to applicable law.'
        ]
    ],

    'contact' => [

        'title' => 'Contact Information',

        'paragraphs' => [
            'For questions about marketplace terms, seller registration or customer services, please submit an inquiry through the Contact Us page.',
            'The legal business name, registered address and formal grievance contact information will be provided before commercial launch.'
        ]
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
                <span>Terms and Conditions</span>
            </nav>

            <div class="cor-page-hero-content">

                <span class="cor-page-eyebrow">
                    <i class="bi bi-file-earmark-text"></i>
                    Marketplace Guidelines
                </span>

                <h1 class="cor-page-title">
                    Terms and Conditions
                </h1>

                <p class="cor-page-description">
                    Understand the rules and responsibilities
                    associated with using ClothOnRent.
                </p>

            </div>
        </div>
    </section>


    <!-- TERMS CONTENT -->

    <section class="cor-page-section">
        <div class="cor-page-container">

            <div class="cor-policy-layout">

                <!-- TABLE OF CONTENTS -->

                <aside class="cor-policy-sidebar">

                    <h3>Table of Contents</h3>

                    <nav class="cor-policy-nav">

                        <?php $sectionNumber = 1; ?>

                        <?php foreach ($termsSections as $key => $section): ?>

                            <a href="#<?= productEscape($key) ?>">

                                <?= $sectionNumber++ ?>.

                                <?= productEscape($section['title']) ?>

                            </a>

                        <?php endforeach; ?>

                    </nav>

                </aside>


                <!-- TERMS DOCUMENT -->

                <article class="cor-policy-document">

                    <div class="cor-policy-document-header">

                        <h2>ClothOnRent Terms and Conditions</h2>

                        <div class="cor-policy-updated">

                            <i class="bi bi-calendar-event"></i>

                            Effective Date:
                            <?= productEscape($termsEffectiveDate) ?>

                        </div>

                    </div>


                    <div class="cor-page-notice cor-page-notice-warning">

                        <i class="bi bi-info-circle"></i>

                        <p>
                            These are preliminary marketplace terms.
                            Online checkout, rental booking, payments,
                            returns and seller payouts are under
                            development. Final commercial and legal
                            terms must be approved before launch.
                        </p>

                    </div>


                    <?php $sectionNumber = 1; ?>

                    <?php foreach ($termsSections as $key => $section): ?>

                        <section
                            class="cor-policy-section"
                            id="<?= productEscape($key) ?>">

                            <h2>

                                <?= $sectionNumber++ ?>.

                                <?= productEscape($section['title']) ?>

                            </h2>


                            <?php foreach ($section['paragraphs'] ?? [] as $paragraph): ?>

                                <p>
                                    <?= productEscape($paragraph) ?>
                                </p>

                            <?php endforeach; ?>


                            <?php if (!empty($section['items'])): ?>

                                <ul>

                                    <?php foreach ($section['items'] as $item): ?>

                                        <li>
                                            <?= productEscape($item) ?>
                                        </li>

                                    <?php endforeach; ?>

                                </ul>

                            <?php endif; ?>


                            <!-- RELATED POLICY LINKS -->

                            <?php if ($key === 'privacy'): ?>

                                <p>

                                    Read our

                                    <a href="<?= productEscape(productUrl('privacy-policy.php')) ?>">
                                        Privacy Policy
                                    </a>

                                    for more information.

                                </p>

                            <?php endif; ?>


                            <?php if ($key === 'rental-terms'): ?>

                                <?php if (is_file(ROOT_PATH . '/rental-policy.php')): ?>

                                    <p>

                                        Read our

                                        <a href="<?= productEscape(productUrl('rental-policy.php')) ?>">
                                            Rental Policy
                                        </a>.

                                    </p>

                                <?php endif; ?>

                            <?php endif; ?>


                            <?php if ($key === 'cancellation-refunds'): ?>

                                <?php if (is_file(ROOT_PATH . '/refund-policy.php')): ?>

                                    <p>

                                        Read our

                                        <a href="<?= productEscape(productUrl('refund-policy.php')) ?>">
                                            Refund Policy
                                        </a>.

                                    </p>

                                <?php endif; ?>

                            <?php endif; ?>


                            <?php if ($key === 'contact'): ?>

                                <a
                                    href="<?= productEscape(productUrl('contact-us.php')) ?>"
                                    class="cor-btn-primary text-decoration-none">
                                    <i class="bi bi-headset"></i>
                                    Contact Support
                                </a>

                            <?php endif; ?>

                        </section>

                    <?php endforeach; ?>

                </article>

            </div>
        </div>
    </section>

</main>

<?php require ROOT_PATH . '/includes/footer.php'; ?>