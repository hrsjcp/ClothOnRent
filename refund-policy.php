<?php

require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/includes/session.php';
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/includes/product-common.php';


/* ==========================================================
   PAGE CONFIGURATION
========================================================== */

$pageTitle = 'Refund and Cancellation Policy | ClothOnRent';

$pageDescription = 'Understand ClothOnRent cancellation, return, refund and rental security deposit policies.';

$bodyClass = 'cor-public-page refund-policy-page';
$activeMenu = 'refund-policy';

$pageStyles = ['assets/css/pages.css'];
$pageScripts = [];

$policyEffectiveDate = 'To be announced';


/* ==========================================================
   REFUND POLICY CONTENT
========================================================== */

$refundSections = [

    'introduction' => [

        'title' => 'Introduction',

        'paragraphs' => [
            'This Refund and Cancellation Policy describes the proposed procedures for order cancellations, product returns, rental cancellations and security deposit refunds on ClothOnRent.',
            'ClothOnRent operates as a marketplace connecting customers with independent clothing owners and businesses.',
            'Refund eligibility will depend on the applicable transaction conditions, product details, cancellation circumstances and consumer protection requirements.'
        ]
    ],

    'policy-scope' => [

        'title' => 'Scope of This Policy',

        'paragraphs' => [
            'This policy is intended to apply to eligible transactions completed through ClothOnRent.'
        ],

        'items' => [
            'Purchase orders.',
            'Clothing rental bookings.',
            'Order cancellations.',
            'Rental cancellations.',
            'Product return requests.',
            'Rental security deposit refunds.',
            'Payment-related refund requests.',
            'Seller-initiated cancellations.'
        ]
    ],

    'purchase-cancellation' => [

        'title' => 'Purchase Order Cancellation',

        'paragraphs' => [
            'Customers may request cancellation of eligible purchase orders once order management functionality becomes available.',
            'Cancellation eligibility will depend on the order status and the applicable transaction conditions.'
        ],

        'items' => [
            'Orders awaiting confirmation may be eligible for cancellation.',
            'Confirmed orders may be subject to applicable cancellation conditions.',
            'Orders already dispatched may require a return request instead of cancellation.',
            'Applicable cancellation charges must be disclosed before purchase.',
            'Cancellation requests must not restrict mandatory consumer rights.'
        ]
    ],

    'rental-cancellation' => [

        'title' => 'Rental Booking Cancellation',

        'paragraphs' => [
            'Customers may request cancellation of eligible rental bookings before the agreed rental period begins.',
            'Refund eligibility may depend on the time remaining before the rental start date, booking status and applicable rental conditions.',
            'Rental cancellation windows and applicable cancellation charges have not yet been finalized.'
        ],

        'items' => [
            'Cancellation before rental commencement.',
            'Cancellation after rental confirmation.',
            'Cancellation after product dispatch.',
            'Cancellation after product collection.',
            'Cancellation due to seller unavailability.',
            'Cancellation due to product condition or listing discrepancies.'
        ]
    ],

    'seller-cancellation' => [

        'title' => 'Cancellation by Seller',

        'paragraphs' => [
            'A seller may be unable to fulfil a confirmed order or rental booking due to product unavailability, damage or other legitimate circumstances.',
            'Sellers must communicate cancellation reasons accurately and promptly.',
            'Where a seller cannot fulfil a confirmed transaction, the customer should receive an appropriate refund of amounts paid for the unfulfilled transaction, subject to applicable law.'
        ],

        'items' => [
            'Product becomes unavailable.',
            'Product is damaged before fulfilment.',
            'Seller cannot complete the agreed delivery.',
            'Product fails the required condition checks.',
            'Other legitimate reasons preventing fulfilment.'
        ]
    ],

    'return-eligibility' => [

        'title' => 'Purchased Product Return Eligibility',

        'paragraphs' => [
            'Purchased products may be eligible for return according to the applicable return conditions and consumer protection requirements.',
            'Return conditions and any applicable return window must be disclosed before purchase.'
        ],

        'items' => [
            'Incorrect product received.',
            'Product materially different from its description.',
            'Undisclosed damage or defects.',
            'Missing items or accessories included in the listing.',
            'Other reasons covered by the applicable return policy or law.'
        ]
    ],

    'return-conditions' => [

        'title' => 'Product Return Conditions',

        'paragraphs' => [
            'Customers should take reasonable care of products while a return request is being reviewed.'
        ],

        'items' => [
            'Provide the relevant order reference.',
            'Describe the reason for the return.',
            'Provide photographs or other evidence where reasonably necessary.',
            'Return included accessories and relevant packaging where applicable.',
            'Follow the agreed return delivery or pickup process.',
            'Avoid unnecessary use or alteration of the product while awaiting return instructions.'
        ]
    ],

    'non-returnable-products' => [

        'title' => 'Return Restrictions',

        'paragraphs' => [
            'Certain products may be subject to clearly disclosed return restrictions for legitimate hygiene, customization or product-specific reasons.',
            'Any such restrictions must be communicated before purchase and comply with applicable law.',
            'A return restriction does not remove mandatory consumer remedies for defective, incorrect, counterfeit or materially misrepresented products.'
        ]
    ],

    'incorrect-product' => [

        'title' => 'Incorrect or Misrepresented Products',

        'paragraphs' => [
            'Customers should report products that materially differ from the confirmed product listing or order details.'
        ],

        'items' => [
            'Incorrect product delivered.',
            'Incorrect size compared with the confirmed listing.',
            'Incorrect color or design.',
            'Missing included accessories.',
            'Materially inaccurate product condition.',
            'Suspected counterfeit or unauthorized products.'
        ]
    ],

    'damaged-product' => [

        'title' => 'Damaged or Defective Products',

        'paragraphs' => [
            'Customers should report significant damage or defects that were not disclosed in the product listing.',
            'Existing disclosed wear and tear should be distinguished from undisclosed defects or damage occurring during fulfilment.'
        ],

        'items' => [
            'Inspect the product upon receipt.',
            'Retain relevant photographs or other supporting evidence.',
            'Report the issue as soon as reasonably possible.',
            'Avoid using the product if it is unsafe.',
            'Follow reasonable return or inspection instructions.'
        ]
    ],

    'size-fitting' => [

        'title' => 'Size and Fitting Issues',

        'paragraphs' => [
            'Customers should review available size information and product measurements before purchasing or renting clothing.',
            'Clothing sizes may vary between brands, manufacturers and sellers.',
            'Return eligibility for fitting preferences will depend on the applicable disclosed return conditions.',
            'Where a seller provides materially inaccurate measurements or size information, applicable consumer remedies will remain available.'
        ]
    ],

    'rental-returns' => [

        'title' => 'Rental Product Returns',

        'paragraphs' => [
            'Rental products must be returned according to the agreed rental conditions.',
            'Returning a rental product at the end of the agreed rental period is a normal rental return and does not automatically create eligibility for a refund of rental charges.'
        ],

        'items' => [
            'Return the product by the agreed deadline.',
            'Follow the agreed return transportation method.',
            'Return all included accessories.',
            'Provide relevant proof of return.',
            'Cooperate with reasonable product condition inspections.'
        ]
    ],

    'early-rental-return' => [

        'title' => 'Early Rental Returns',

        'paragraphs' => [
            'Customers may request to return rented clothing before the agreed rental end date.',
            'An early return does not automatically guarantee a refund for unused rental days.',
            'Eligibility for a partial rental refund will depend on the applicable booking conditions and circumstances.',
            'Early returns caused by defective or materially misrepresented products will be assessed separately under applicable consumer protection requirements.'
        ]
    ],

    'security-deposit-refund' => [

        'title' => 'Security Deposit Refund',

        'paragraphs' => [
            'A rental security deposit is separate from the rental charge.',
            'The refundable security deposit balance will be determined after the product is returned and the applicable inspection process is completed.',
            'Where no valid deductions apply, the refundable deposit should be returned in full.'
        ],

        'items' => [
            'Confirmation of product return.',
            'Verification of included accessories.',
            'Review of the returned product condition.',
            'Assessment of any valid and disclosed charges.',
            'Communication of proposed deductions where applicable.',
            'Processing of the remaining refundable deposit.'
        ]
    ],

    'deposit-deductions' => [

        'title' => 'Security Deposit Deductions',

        'paragraphs' => [
            'Security deposit deductions may apply only where permitted under the agreed rental conditions and applicable law.',
            'Any deduction must be reasonable, supported by relevant evidence and communicated to the customer.'
        ],

        'items' => [
            'Eligible repair costs for damage beyond normal wear and tear.',
            'Eligible additional cleaning charges.',
            'Missing accessories or included items.',
            'Disclosed and applicable late return charges.',
            'Eligible loss or replacement costs.'
        ]
    ],

    'refund-calculation' => [

        'title' => 'Refund Amount Calculation',

        'paragraphs' => [
            'The final refund amount will depend on the amount paid, eligible refundable components and valid applicable deductions.',
            'Rental charges, security deposits, delivery charges, taxes and service fees must be accounted for separately.',
            'Any non-refundable charges must have been properly disclosed and must comply with applicable law.'
        ]
    ],

    'delivery-charges' => [

        'title' => 'Delivery and Return Charges',

        'paragraphs' => [
            'Refund eligibility for delivery charges and return transportation charges will depend on the reason for cancellation or return.',
            'Customers must be informed of applicable return transportation responsibilities.',
            'Where an incorrect, defective or materially misrepresented product has been supplied, return transportation arrangements must comply with applicable consumer protection requirements.',
            'Final delivery and return charge rules will be published before commercial transactions become available.'
        ]
    ],

    'payment-failure' => [

        'title' => 'Failed and Duplicate Payments',

        'paragraphs' => [
            'If an amount is debited without successful order confirmation, the transaction must be verified with the relevant payment provider.',
            'Duplicate payments and failed payment transactions will be reviewed using the available transaction records.',
            'Eligible refunds or payment reversals will be processed according to applicable payment provider procedures and regulatory requirements.',
            'Online payment integration is currently under development.'
        ]
    ],

    'refund-method' => [

        'title' => 'Refund Payment Method',

        'paragraphs' => [
            'Approved refunds will generally be processed through the original payment method where supported.',
            'Alternative refund methods may be used where necessary, lawful and appropriately agreed with the customer.',
            'ClothOnRent will not require customers to disclose banking passwords, UPI PINs, card CVV codes or OTPs to receive a refund.'
        ]
    ],

    'refund-timeline' => [

        'title' => 'Refund Processing Timeline',

        'paragraphs' => [
            'Refund processing may involve verification, product return confirmation, inspection and payment provider processing.',
            'The applicable refund timeline will be disclosed when commercial payment and refund services become available.',
            'Refund processing must comply with applicable legal and regulatory requirements.',
            'No fixed refund processing period is established by this preliminary policy.'
        ]
    ],

    'refund-status' => [

        'title' => 'Refund Request Status',

        'paragraphs' => [
            'Customers will be able to track eligible refund requests through their account once refund management functionality becomes available.'
        ],

        'items' => [
            'Refund requested.',
            'Under review.',
            'Return or inspection pending.',
            'Refund approved.',
            'Refund processing.',
            'Refund completed.',
            'Refund declined with an applicable reason.'
        ]
    ],

    'refund-disputes' => [

        'title' => 'Refund Disputes and Grievances',

        'paragraphs' => [
            'Customers may raise concerns about rejected refunds, disputed deductions, incorrect refund amounts or processing delays.',
            'Sellers and customers should provide accurate information and relevant supporting evidence.',
            'ClothOnRent will establish a formal grievance handling and dispute resolution process before commercial launch.',
            'Nothing in this policy restricts access to remedies available under applicable law.'
        ]
    ],

    'fraudulent-requests' => [

        'title' => 'Fraudulent Refund Requests',

        'paragraphs' => [
            'ClothOnRent may investigate suspected fraudulent or abusive refund requests.'
        ],

        'items' => [
            'Submitting false product damage claims.',
            'Providing manipulated or misleading evidence.',
            'Returning a different product from the one received.',
            'Claiming duplicate refunds for the same transaction.',
            'Misusing cancellation or return procedures.'
        ]
    ],

    'policy-changes' => [

        'title' => 'Changes to This Refund Policy',

        'paragraphs' => [
            'This policy may be updated as marketplace functionality, payment arrangements and applicable legal requirements change.',
            'Material changes will be communicated where required.',
            'Updated policies will not automatically remove existing transaction rights or obligations contrary to applicable law.'
        ]
    ],

    'contact' => [

        'title' => 'Contact Refund Support',

        'paragraphs' => [
            'For cancellation, return, payment or refund-related inquiries, contact the ClothOnRent support team.',
            'Include your order reference, rental booking reference or payment transaction reference where available.',
            'Never share passwords, OTPs, UPI PINs or confidential banking credentials.'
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

                <span>Refund Policy</span>

            </nav>

            <div class="cor-page-hero-content">

                <span class="cor-page-eyebrow">
                    <i class="bi bi-arrow-repeat"></i>
                    Customer Protection
                </span>

                <h1 class="cor-page-title">
                    Refund and Cancellation Policy
                </h1>

                <p class="cor-page-description">
                    Understand our proposed cancellation,
                    product return, refund and security
                    deposit settlement procedures.
                </p>

            </div>

        </div>
    </section>


    <!-- POLICY HIGHLIGHTS -->

    <section class="cor-page-section cor-page-section-white">
        <div class="cor-page-container">

            <div class="row g-4">

                <div class="col-sm-6 col-lg-3">

                    <article class="cor-info-card cor-info-card-hover">

                        <div class="cor-info-icon">
                            <i class="bi bi-x-circle"></i>
                        </div>

                        <h3>Order Cancellation</h3>

                        <p>
                            Request cancellation of eligible
                            purchase orders and rental bookings.
                        </p>

                    </article>

                </div>

                <div class="col-sm-6 col-lg-3">

                    <article class="cor-info-card cor-info-card-hover">

                        <div class="cor-info-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <h3>Product Returns</h3>

                        <p>
                            Return eligible products according
                            to applicable transaction conditions.
                        </p>

                    </article>

                </div>

                <div class="col-sm-6 col-lg-3">

                    <article class="cor-info-card cor-info-card-hover">

                        <div class="cor-info-icon">
                            <i class="bi bi-wallet2"></i>
                        </div>

                        <h3>Deposit Refunds</h3>

                        <p>
                            Receive the eligible security
                            deposit balance after rental
                            return assessment.
                        </p>

                    </article>

                </div>

                <div class="col-sm-6 col-lg-3">

                    <article class="cor-info-card cor-info-card-hover">

                        <div class="cor-info-icon">
                            <i class="bi bi-headset"></i>
                        </div>

                        <h3>Customer Support</h3>

                        <p>
                            Contact our support team for
                            cancellation and refund concerns.
                        </p>

                    </article>

                </div>

            </div>

        </div>
    </section>


    <!-- REFUND POLICY DOCUMENT -->

    <section class="cor-page-section">
        <div class="cor-page-container">

            <div class="cor-policy-layout">

                <!-- TABLE OF CONTENTS -->

                <aside class="cor-policy-sidebar">

                    <h3>Table of Contents</h3>

                    <nav class="cor-policy-nav">

                        <?php $sectionNumber = 1; ?>

                        <?php foreach ($refundSections as $key => $section): ?>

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

                        <h2>
                            ClothOnRent Refund and Cancellation Policy
                        </h2>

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
                            This is a preliminary refund and
                            cancellation policy. Order management,
                            online payments, returns and refund
                            processing are currently under development.
                            Final cancellation windows, charges and
                            refund timelines must be approved
                            before commercial launch.
                        </p>

                    </div>


                    <?php $sectionNumber = 1; ?>

                    <?php foreach ($refundSections as $key => $section): ?>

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


                            <!-- REFUND CALCULATION EXAMPLE -->

                            <?php if ($key === 'refund-calculation'): ?>

                                <div class="cor-policy-example">

                                    <h3>
                                        <i class="bi bi-calculator"></i>
                                        Security Deposit Refund Example
                                    </h3>

                                    <div class="table-responsive">

                                        <table class="table cor-policy-table">

                                            <tbody>

                                                <tr>

                                                    <td>Rental Amount Paid</td>

                                                    <td>₹1,500</td>

                                                </tr>

                                                <tr>

                                                    <td>Security Deposit Paid</td>

                                                    <td>₹1,000</td>

                                                </tr>

                                                <tr>

                                                    <td>Original Total Paid</td>

                                                    <td>₹2,500</td>

                                                </tr>

                                                <tr>

                                                    <td>
                                                        Eligible Damage Deduction
                                                    </td>

                                                    <td class="text-danger">
                                                        - ₹200
                                                    </td>

                                                </tr>

                                                <tr class="cor-policy-total-row">

                                                    <th>
                                                        Refundable Deposit
                                                    </th>

                                                    <th>₹800</th>

                                                </tr>

                                            </tbody>

                                        </table>

                                    </div>

                                    <small class="text-secondary">
                                        Illustrative example only.
                                        The deduction is assumed to be
                                        valid, disclosed and supported
                                        by evidence. Rental charges are
                                        assumed to be non-refundable
                                        in this completed rental example.
                                    </small>

                                </div>

                            <?php endif; ?>


                            <!-- RENTAL POLICY LINK -->

                            <?php if ($key === 'rental-returns'): ?>

                                <p>

                                    For more information, read our

                                    <a href="<?= productEscape(productUrl('rental-policy.php')) ?>">
                                        Rental Policy
                                    </a>.

                                </p>

                            <?php endif; ?>


                            <!-- TERMS AND CONDITIONS LINK -->

                            <?php if ($key === 'policy-scope'): ?>

                                <p>

                                    This policy should be read together with our

                                    <a href="<?= productEscape(productUrl('terms-and-conditions.php')) ?>">
                                        Terms and Conditions
                                    </a>.

                                </p>

                            <?php endif; ?>


                            <!-- CONTACT SUPPORT -->

                            <?php if ($key === 'contact'): ?>

                                <a
                                    href="<?= productEscape(productUrl('contact-us.php')) ?>"
                                    class="cor-btn-primary text-decoration-none">
                                    <i class="bi bi-headset"></i>
                                    Contact Refund Support
                                </a>

                            <?php endif; ?>

                        </section>

                    <?php endforeach; ?>

                </article>

            </div>

        </div>
    </section>


    <!-- SUPPORT CTA -->

    <section class="cor-page-section cor-page-section-white">
        <div class="cor-page-container">

            <div class="cor-page-cta">

                <h2>Need Help With a Refund?</h2>

                <p>
                    Contact our support team for assistance
                    with cancellations, returns, security
                    deposits and refund-related concerns.
                </p>

                <div class="cor-page-cta-actions">

                    <a
                        href="<?= productEscape(productUrl('contact-us.php')) ?>"
                        class="cor-btn-gold">
                        <i class="bi bi-headset"></i>
                        Contact Support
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