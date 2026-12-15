<?php

require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/includes/session.php';
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/includes/product-common.php';

/* ==========================================================
   PAGE CONFIGURATION
========================================================== */

$pageTitle = 'Rental Policy | ClothOnRent';

$pageDescription = 'Understand ClothOnRent rental policies, rental duration, security deposits, clothing care, returns and rental responsibilities.';

$bodyClass = 'cor-public-page rental-policy-page';
$activeMenu = 'rental-policy';

$pageStyles = ['assets/css/pages.css'];
$pageScripts = [];

$policyEffectiveDate = 'To be announced';


/* ==========================================================
   RENTAL POLICY CONTENT
========================================================== */

$rentalSections = [

    'introduction' => [

        'title' => 'Introduction',

        'paragraphs' => [
            'ClothOnRent is an online clothing marketplace that connects individual clothing owners and businesses with customers interested in renting clothes.',
            'This Rental Policy describes the proposed conditions, responsibilities and procedures associated with renting clothing through ClothOnRent.',
            'Rental transactions will be governed by the applicable product listing, confirmed booking details and published marketplace policies.'
        ]
    ],

    'rental-eligibility' => [

        'title' => 'Rental Eligibility',

        'paragraphs' => [
            'Customers must have an eligible registered account to complete a rental booking once the booking service becomes available.'
        ],

        'items' => [
            'Customers must provide accurate account and contact information.',
            'Customers must provide valid delivery or pickup information.',
            'Customers must review the applicable rental conditions before confirming a booking.',
            'Customers must satisfy the applicable payment and security deposit requirements.',
            'Customers must be legally eligible to enter into the rental agreement.'
        ]
    ],

    'rental-products' => [

        'title' => 'Products Available for Rent',

        'paragraphs' => [
            'Products listed under Rent or Both Sale and Rent may be available for rental.',
            'Rental products may include wedding wear, traditional clothing, party wear, designer outfits, casual clothing and accessories.'
        ],

        'items' => [
            'Rental availability depends on the individual product listing.',
            'Product sizes, colors, fabrics and conditions may vary.',
            'Customers should review product images and descriptions carefully.',
            'Sellers are responsible for accurately describing their rental products.'
        ]
    ],

    'rental-duration' => [

        'title' => 'Rental Duration',

        'paragraphs' => [
            'Each rental product may have a minimum and maximum rental duration configured by the seller.',
            'Customers must select rental dates within the permitted duration.'
        ],

        'items' => [
            'The rental start date and rental end date are both included in the rental duration.',
            'Rental duration is calculated in calendar days.',
            'Rental start dates cannot be in the past.',
            'The rental end date cannot be earlier than the rental start date.',
            'The product must be available throughout the selected rental period.'
        ]
    ],

    'rental-availability' => [

        'title' => 'Product Availability and Booking',

        'paragraphs' => [
            'Rental products are subject to availability for the selected rental period.',
            'Sellers may block specific dates when a product is unavailable.',
            'The current product availability check considers seller-blocked dates and provides a preliminary result.',
            'A preliminary availability result does not reserve or guarantee a product.',
            'Once booking functionality is introduced, confirmed rentals and temporary reservations must also be considered before accepting a new booking.'
        ]
    ],

    'rental-pricing' => [

        'title' => 'Rental Pricing and Charges',

        'paragraphs' => [
            'Rental prices are generally displayed as a daily rental amount in Indian Rupees.',
            'The rental charge is calculated using the daily rental price and the total number of rental days.'
        ],

        'items' => [
            'Daily rental charges.',
            'Applicable security deposit.',
            'Delivery and return transportation charges, where applicable.',
            'Applicable taxes and disclosed platform service fees.',
            'Other charges expressly disclosed and agreed before booking.'
        ]
    ],

    'security-deposit' => [

        'title' => 'Security Deposit',

        'paragraphs' => [
            'Certain rental products may require a refundable security deposit in addition to the rental charges.',
            'The applicable security deposit amount is configured in the product listing and must be disclosed before booking confirmation.',
            'A security deposit is separate from the rental charge and is not multiplied by the number of rental days.'
        ],

        'items' => [
            'The deposit may be used to cover eligible charges under the agreed rental terms.',
            'Any deduction must be supported by appropriate evidence.',
            'Normal wear and tear should be distinguished from actual damage.',
            'Customers must be informed of applicable deductions.',
            'The remaining refundable deposit will be processed according to the final refund policy.'
        ]
    ],

    'booking-confirmation' => [

        'title' => 'Rental Booking Confirmation',

        'paragraphs' => [
            'Rental bookings will become confirmed only after the applicable booking requirements have been completed.',
            'Adding a product to a wishlist or shopping cart will not by itself confirm a rental booking.',
            'The final booking process must validate availability, pricing, rental duration and applicable payment requirements.',
            'Online rental booking and payment functionality are currently under development.'
        ]
    ],

    'delivery-pickup' => [

        'title' => 'Delivery and Self Pickup',

        'paragraphs' => [
            'Rental products may be available through delivery, self pickup or both, depending on the seller configuration.'
        ],

        'items' => [
            'Customers must select an available delivery or pickup option.',
            'Delivery addresses and contact information must be accurate.',
            'Pickup and delivery arrangements must be agreed before booking confirmation.',
            'Applicable transportation charges must be disclosed before payment.',
            'Return transportation responsibilities must be clearly communicated.'
        ]
    ],

    'product-inspection' => [

        'title' => 'Product Condition and Inspection',

        'paragraphs' => [
            'Sellers are responsible for providing accurate information about the condition of rental products.',
            'Customers should inspect rented products upon receiving or collecting them.'
        ],

        'items' => [
            'Check the product size, color and description.',
            'Check for existing stains, tears, missing accessories or damage.',
            'Report significant discrepancies as soon as reasonably possible.',
            'Retain photographs or other relevant evidence when reporting an issue.',
            'Do not use a product that is unsafe or materially different from the agreed listing.'
        ]
    ],

    'clothing-care' => [

        'title' => 'Clothing Care and Usage',

        'paragraphs' => [
            'Customers are expected to handle rented clothing responsibly throughout the rental period.'
        ],

        'items' => [
            'Use rented clothing for its intended purpose.',
            'Avoid activities that may cause unreasonable damage.',
            'Follow the care instructions provided by the seller.',
            'Do not make permanent alterations without seller approval.',
            'Do not remove labels, decorative elements or accessories.',
            'Do not transfer or sub-rent clothing without authorization.',
            'Keep all accessories and packaging required for the return.'
        ]
    ],

    'cleaning-hygiene' => [

        'title' => 'Cleaning and Hygiene',

        'paragraphs' => [
            'Sellers should provide rental clothing in a reasonably clean, hygienic and wearable condition.',
            'Customers should follow product-specific cleaning and care instructions.'
        ],

        'items' => [
            'Do not use unsuitable detergents or cleaning chemicals.',
            'Do not wash delicate or dry-clean-only clothing without appropriate instructions.',
            'Report significant stains or cleaning requirements to the seller or support team.',
            'Any additional cleaning charges must be permitted under the agreed rental conditions.',
            'Routine cleaning responsibilities will be specified in the applicable rental agreement.'
        ]
    ],

    'rental-extension' => [

        'title' => 'Rental Period Extension',

        'paragraphs' => [
            'Customers may request an extension of the rental period once extension functionality becomes available.',
            'Rental extensions are subject to product availability and the applicable booking conditions.'
        ],

        'items' => [
            'An extension must be requested before the existing rental period expires.',
            'An extension cannot conflict with another confirmed rental booking.',
            'Additional rental charges must be disclosed before extension confirmation.',
            'An extension is not confirmed until the required approval and payment conditions are completed.'
        ]
    ],

    'late-return' => [

        'title' => 'Late Returns',

        'paragraphs' => [
            'Customers are expected to return rented products according to the agreed return date, time and method.',
            'Late returns may affect subsequent rental bookings.'
        ],

        'items' => [
            'Customers should report anticipated delays as soon as possible.',
            'Applicable late return charges must be disclosed before booking.',
            'Any approved rental extension will be considered when determining the return deadline.',
            'Late return charges must comply with the agreed rental conditions and applicable law.'
        ]
    ],

    'damage-loss' => [

        'title' => 'Damage, Loss and Missing Items',

        'paragraphs' => [
            'Customers may be responsible for eligible damage or loss occurring during the rental period, subject to the agreed rental conditions and applicable law.'
        ],

        'items' => [
            'Significant tears, burns or permanent stains.',
            'Unauthorized permanent alterations.',
            'Missing buttons, decorative elements or included accessories.',
            'Damage caused by inappropriate cleaning or handling.',
            'Loss or failure to return the rented product.'
        ]
    ],

    'damage-assessment' => [

        'title' => 'Damage Assessment and Disputes',

        'paragraphs' => [
            'Damage assessment should consider the original product condition, return condition, normal wear and tear and available supporting evidence.',
            'Sellers should document relevant product conditions before and after rental.',
            'Customers should be informed of proposed deductions and given an opportunity to raise concerns.',
            'Charges should reflect reasonable repair, cleaning or replacement costs under the applicable agreement.',
            'The final damage assessment and dispute resolution procedures will be published before rental services become commercially available.'
        ]
    ],

    'product-return' => [

        'title' => 'Returning Rental Products',

        'items' => [
            'Return the product within the agreed rental period.',
            'Follow the agreed return delivery or pickup method.',
            'Return all included accessories and required packaging.',
            'Do not conceal damage or missing items.',
            'Retain return receipts or other proof of handover.',
            'Cooperate with reasonable return inspection requirements.'
        ]
    ],

    'seller-responsibilities' => [

        'title' => 'Seller Responsibilities',

        'items' => [
            'Maintain accurate product descriptions and images.',
            'Disclose existing damage, defects and alterations.',
            'Maintain accurate rental availability.',
            'Provide clothing in the agreed condition.',
            'Honor confirmed rental bookings subject to applicable terms.',
            'Communicate relevant care and return instructions.',
            'Perform reasonable and evidence-based return inspections.',
            'Avoid undisclosed or unauthorized additional charges.'
        ]
    ],

    'cancellation-refunds' => [

        'title' => 'Rental Cancellation and Refunds',

        'paragraphs' => [
            'Rental cancellation eligibility and applicable refund amounts will depend on the confirmed booking details and the published cancellation and refund policy.',
            'Rental charges and refundable security deposits will be accounted for separately.',
            'Nothing in this policy is intended to restrict mandatory consumer rights.'
        ]
    ],

    'policy-changes' => [

        'title' => 'Changes to This Rental Policy',

        'paragraphs' => [
            'ClothOnRent may update this Rental Policy as marketplace services and applicable legal requirements evolve.',
            'Material changes will be communicated where required.',
            'Updated conditions will not automatically override existing confirmed rental agreements contrary to applicable law.'
        ]
    ],

    'contact' => [

        'title' => 'Contact and Rental Support',

        'paragraphs' => [
            'For rental-related questions, product concerns, damage disputes or return assistance, contact the ClothOnRent support team.',
            'Include the relevant product code and booking reference when available.',
            'Do not include passwords, OTPs or confidential payment credentials in support inquiries.'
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
                <a href="<?= productEscape(BASE_URL) ?>">
                    Home
                </a>

                <i class="bi bi-chevron-right"></i>

                <span>Rental Policy</span>
            </nav>

            <div class="cor-page-hero-content">

                <span class="cor-page-eyebrow">
                    <i class="bi bi-calendar-heart"></i>
                    Rent With Confidence
                </span>

                <h1 class="cor-page-title">
                    Rental Policy
                </h1>

                <p class="cor-page-description">
                    Everything you need to know about renting
                    clothing, security deposits, product care
                    and rental returns.
                </p>

            </div>
        </div>
    </section>


    <!-- RENTAL HIGHLIGHTS -->

    <section class="cor-page-section cor-page-section-white">
        <div class="cor-page-container">

            <div class="row g-4">

                <div class="col-sm-6 col-lg-3">

                    <article class="cor-info-card cor-info-card-hover">

                        <div class="cor-info-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>

                        <h3>Flexible Rental Dates</h3>

                        <p>
                            Select rental dates according to
                            product availability and permitted
                            rental duration.
                        </p>

                    </article>

                </div>

                <div class="col-sm-6 col-lg-3">

                    <article class="cor-info-card cor-info-card-hover">

                        <div class="cor-info-icon">
                            <i class="bi bi-cash-stack"></i>
                        </div>

                        <h3>Transparent Pricing</h3>

                        <p>
                            Review daily rental prices and
                            applicable security deposits
                            before booking.
                        </p>

                    </article>

                </div>

                <div class="col-sm-6 col-lg-3">

                    <article class="cor-info-card cor-info-card-hover">

                        <div class="cor-info-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>

                        <h3>Responsible Renting</h3>

                        <p>
                            Follow clothing care instructions
                            and agreed rental conditions.
                        </p>

                    </article>

                </div>

                <div class="col-sm-6 col-lg-3">

                    <article class="cor-info-card cor-info-card-hover">

                        <div class="cor-info-icon">
                            <i class="bi bi-arrow-return-left"></i>
                        </div>

                        <h3>Planned Returns</h3>

                        <p>
                            Return rented clothing according
                            to the agreed date and method.
                        </p>

                    </article>

                </div>

            </div>

        </div>
    </section>


    <!-- RENTAL POLICY DOCUMENT -->

    <section class="cor-page-section">
        <div class="cor-page-container">

            <div class="cor-policy-layout">

                <!-- TABLE OF CONTENTS -->

                <aside class="cor-policy-sidebar">

                    <h3>Table of Contents</h3>

                    <nav class="cor-policy-nav">

                        <?php $sectionNumber = 1; ?>

                        <?php foreach ($rentalSections as $key => $section): ?>

                            <a href="#<?= productEscape($key) ?>">

                                <?= $sectionNumber++ ?>.

                                <?= productEscape($section['title']) ?>

                            </a>

                        <?php endforeach; ?>

                    </nav>

                </aside>


                <!-- POLICY CONTENT -->

                <article class="cor-policy-document">

                    <div class="cor-policy-document-header">

                        <h2>ClothOnRent Rental Policy</h2>

                        <div class="cor-policy-updated">

                            <i class="bi bi-calendar-event"></i>

                            Effective Date:
                            <?= productEscape($policyEffectiveDate) ?>

                        </div>

                    </div>


                    <!-- DEVELOPMENT NOTICE -->

                    <div class="cor-page-notice cor-page-notice-warning">

                        <i class="bi bi-info-circle"></i>

                        <p>
                            This is a preliminary rental policy.
                            Online rental booking, payments,
                            deposit settlement and return management
                            are currently under development.
                            Final commercial conditions must be
                            approved before launch.
                        </p>

                    </div>


                    <?php $sectionNumber = 1; ?>

                    <?php foreach ($rentalSections as $key => $section): ?>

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


                            <!-- RENTAL CALCULATION EXAMPLE -->

                            <?php if ($key === 'rental-pricing'): ?>

                                <div class="cor-policy-example">

                                    <h3>
                                        <i class="bi bi-calculator"></i>
                                        Rental Calculation Example
                                    </h3>

                                    <div class="table-responsive">

                                        <table class="table cor-policy-table">

                                            <tbody>

                                                <tr>
                                                    <td>Daily Rental Price</td>
                                                    <td>₹500</td>
                                                </tr>

                                                <tr>
                                                    <td>Rental Start Date</td>
                                                    <td>20 January</td>
                                                </tr>

                                                <tr>
                                                    <td>Rental End Date</td>
                                                    <td>22 January</td>
                                                </tr>

                                                <tr>
                                                    <td>Total Rental Days</td>
                                                    <td>3 Days</td>
                                                </tr>

                                                <tr>
                                                    <td>Rental Amount</td>
                                                    <td>₹1,500</td>
                                                </tr>

                                                <tr>
                                                    <td>Security Deposit</td>
                                                    <td>₹1,000</td>
                                                </tr>

                                                <tr class="cor-policy-total-row">

                                                    <th>Estimated Total</th>

                                                    <th>₹2,500</th>

                                                </tr>

                                            </tbody>

                                        </table>

                                    </div>

                                    <small class="text-secondary">
                                        Illustrative calculation only.
                                        Delivery charges, taxes and other
                                        applicable fees are not included.
                                    </small>

                                </div>

                            <?php endif; ?>


                            <!-- REFUND POLICY LINK -->

                            <?php if ($key === 'cancellation-refunds'): ?>

                                <?php if (is_file(ROOT_PATH . '/refund-policy.php')): ?>

                                    <p>

                                        For more information, read our

                                        <a href="<?= productEscape(productUrl('refund-policy.php')) ?>">
                                            Refund and Cancellation Policy
                                        </a>.

                                    </p>

                                <?php endif; ?>

                            <?php endif; ?>


                            <!-- CONTACT SUPPORT -->

                            <?php if ($key === 'contact'): ?>

                                <a
                                    href="<?= productEscape(productUrl('contact-us.php')) ?>"
                                    class="cor-btn-primary text-decoration-none">
                                    <i class="bi bi-headset"></i>
                                    Contact Rental Support
                                </a>

                            <?php endif; ?>

                        </section>

                    <?php endforeach; ?>

                </article>

            </div>

        </div>
    </section>


    <!-- CALL TO ACTION -->

    <section class="cor-page-section cor-page-section-white">
        <div class="cor-page-container">

            <div class="cor-page-cta">

                <h2>Find Your Perfect Rental Outfit</h2>

                <p>
                    Explore clothing collections for weddings,
                    celebrations and special occasions.
                </p>

                <div class="cor-page-cta-actions">

                    <a
                        href="<?= productEscape(productCatalogueUrl(['listing_type' => 'rent'])) ?>"
                        class="cor-btn-gold">
                        <i class="bi bi-calendar-heart"></i>
                        Explore Rental Clothes
                    </a>

                    <a
                        href="<?= productEscape(productUrl('faq.php')) ?>"
                        class="cor-btn-secondary">
                        <i class="bi bi-question-circle"></i>
                        View FAQs
                    </a>

                </div>

            </div>

        </div>
    </section>

</main>

<?php require ROOT_PATH . '/includes/footer.php'; ?>