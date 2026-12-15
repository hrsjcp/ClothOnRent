<?php

require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/includes/session.php';
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/includes/product-common.php';

$pageTitle = 'Privacy Policy | ClothOnRent';
$pageDescription = 'Learn how ClothOnRent collects, uses and protects personal information.';
$bodyClass = 'cor-public-page privacy-policy-page';
$activeMenu = 'privacy';

$pageStyles = ['assets/css/pages.css'];
$pageScripts = [];

// Set a fixed effective date after legal approval.

$policyEffectiveDate = 'To be announced';

$supportEmail = defined('SUPPORT_EMAIL')
    ? trim((string) SUPPORT_EMAIL)
    : '';


/* ==========================================================
   1. PRIVACY POLICY CONTENT
========================================================== */

$policySections = [

    'introduction' => [

        'title' => 'Introduction',

        'paragraphs' => [
            'ClothOnRent is a clothing marketplace that connects clothing owners, businesses and customers interested in buying or renting clothing.',
            'This Privacy Policy describes the personal information collected through our website, how it is used, and the choices available to users.',
            'This policy applies to visitors, customers, sellers and other individuals who interact with the platform.'
        ]
    ],

    'information-collected' => [

        'title' => 'Information We Collect',

        'paragraphs' => [
            'Depending on the services you use, we may collect the following information:'
        ],

        'items' => [
            'Account information, including name, email address and mobile number.',
            'Authentication information, including securely hashed account passwords.',
            'Customer profile information and saved delivery addresses.',
            'Seller information, including business name, seller type, address and verification status.',
            'Product listings, descriptions, prices, images and rental availability.',
            'Messages, complaints and inquiries submitted through our contact form.',
            'Technical information such as browser information, IP addresses and access logs where recorded by our hosting infrastructure.',
            'Order, rental and transaction information when the corresponding services become available.'
        ]
    ],

    'information-usage' => [

        'title' => 'How We Use Your Information',

        'paragraphs' => [
            'We use personal information for purposes connected with operating, securing and improving ClothOnRent.'
        ],

        'items' => [
            'Creating and managing customer and seller accounts.',
            'Authenticating users and protecting account access.',
            'Reviewing seller registrations and product listings.',
            'Displaying marketplace products and relevant seller information.',
            'Responding to support inquiries and complaints.',
            'Preventing fraud, abuse and unauthorized platform activity.',
            'Maintaining platform security and technical performance.',
            'Facilitating orders, rentals, delivery and payments when those services become available.',
            'Meeting applicable legal and regulatory obligations.'
        ]
    ],

    'seller-information' => [

        'title' => 'Public Seller and Product Information',

        'paragraphs' => [
            'Certain information associated with approved seller accounts and product listings may be publicly displayed to help customers make informed decisions.',
            'Public information may include the seller or business name, city, state, verification status, product images, descriptions, prices and available delivery options.',
            'Sellers should avoid including unnecessary personal information, identity documents or private contact details in public product descriptions and images.'
        ]
    ],

    'cookies' => [

        'title' => 'Cookies and Sessions',

        'paragraphs' => [
            'ClothOnRent uses session cookies to maintain authentication, remember account sessions and support website security.',
            'Session information may also be used to protect forms against unauthorized submissions and maintain temporary website preferences.',
            'You can manage cookies through your browser settings. Disabling essential cookies may prevent account login and other website features from working correctly.',
            'Any future use of optional analytics or advertising cookies should be disclosed and managed according to applicable requirements.'
        ]
    ],

    'information-sharing' => [

        'title' => 'Sharing of Information',

        'paragraphs' => [
            'Personal information may be shared where necessary to operate the marketplace, provide requested services or comply with applicable law.'
        ],

        'items' => [
            'Authorized platform administrators and support personnel.',
            'Hosting and technical service providers supporting website operations.',
            'Relevant sellers or customers where information is necessary to fulfil an authorized transaction.',
            'Payment and delivery service providers when those integrations become available.',
            'Government authorities or other parties where disclosure is legally required.'
        ]
    ],

    'payments' => [

        'title' => 'Payment Information',

        'paragraphs' => [
            'Online payment functionality is currently under development.',
            'Before introducing payment services, ClothOnRent will disclose the applicable payment provider arrangements and the handling of transaction information.',
            'Users should not submit card numbers, CVV codes, UPI PINs, banking passwords or OTPs through contact forms or product listings.'
        ]
    ],

    'data-security' => [

        'title' => 'Data Security',

        'paragraphs' => [
            'ClothOnRent uses technical and organizational safeguards intended to protect personal information against unauthorized access, disclosure, modification and misuse.',
            'Current application safeguards include password hashing, authenticated sessions, role-based access checks, prepared database statements and protection against unauthorized form submissions.',
            'No internet-based service can guarantee absolute security. Users should choose strong passwords, keep credentials confidential and report suspected unauthorized access.'
        ]
    ],

    'data-retention' => [

        'title' => 'Data Retention',

        'paragraphs' => [
            'Personal information should be retained only for as long as reasonably necessary for the purposes for which it was collected, subject to applicable legal obligations.',
            'Retention periods may differ for account records, product listings, support inquiries and future transaction records.',
            'A detailed retention and deletion schedule will be established before the commercial launch of the platform.'
        ]
    ],

    'user-rights' => [

        'title' => 'Your Privacy Rights',

        'paragraphs' => [
            'Subject to applicable law, users may have rights relating to their personal information.'
        ],

        'items' => [
            'Request information about personal data being processed.',
            'Request correction or updating of inaccurate information.',
            'Request deletion of personal information where applicable.',
            'Withdraw consent where processing depends on consent.',
            'Raise privacy concerns and request grievance resolution.',
            'Exercise other rights available under applicable data protection law.'
        ]
    ],

    'children' => [

        'title' => 'Children and Account Eligibility',

        'paragraphs' => [
            'Clothing categories may include products intended for children. This does not mean that the marketplace is intended for independent use by children.',
            'The proposed account eligibility requirement is that users must be at least 18 years old.',
            'Age eligibility and any applicable parental consent requirements must be implemented before the commercial launch of the platform.'
        ]
    ],

    'third-party-services' => [

        'title' => 'Third-Party Services',

        'paragraphs' => [
            'ClothOnRent may use external services for website libraries, fonts, hosting and other technical functionality.',
            'The current website may load Bootstrap, Bootstrap Icons and Google Fonts from external providers. These providers may receive technical request information such as IP addresses.',
            'External websites and services are subject to their own privacy practices.'
        ]
    ],

    'policy-changes' => [

        'title' => 'Changes to This Privacy Policy',

        'paragraphs' => [
            'This Privacy Policy may be updated as marketplace functionality, operational practices and applicable legal requirements change.',
            'Material changes will be communicated where required, and the effective date will be updated when a revised policy becomes applicable.'
        ]
    ],

    'contact' => [

        'title' => 'Contact and Privacy Grievances',

        'paragraphs' => [
            'If you have questions about personal information or wish to raise a privacy concern, submit an inquiry through our Contact Us page.',
            'The formal business identity, privacy contact and grievance officer details will be published before commercial launch.'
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
                <span>Privacy Policy</span>
            </nav>

            <div class="cor-page-hero-content">

                <span class="cor-page-eyebrow">
                    <i class="bi bi-shield-lock"></i>
                    Privacy and Security
                </span>

                <h1 class="cor-page-title">Privacy Policy</h1>

                <p class="cor-page-description">
                    Understand how ClothOnRent collects,
                    uses and handles your personal information.
                </p>

            </div>
        </div>
    </section>


    <!-- POLICY CONTENT -->

    <section class="cor-page-section">
        <div class="cor-page-container">

            <div class="cor-policy-layout">

                <!-- TABLE OF CONTENTS -->

                <aside class="cor-policy-sidebar">

                    <h3>Table of Contents</h3>

                    <nav class="cor-policy-nav">

                        <?php $sectionNumber = 1; ?>

                        <?php foreach ($policySections as $key => $section): ?>

                            <a href="#<?= productEscape($key) ?>">

                                <?= $sectionNumber++ ?>.

                                <?= productEscape($section['title']) ?>

                            </a>

                        <?php endforeach; ?>

                    </nav>

                </aside>


                <!-- PRIVACY DOCUMENT -->

                <article class="cor-policy-document">

                    <div class="cor-policy-document-header">

                        <h2>ClothOnRent Privacy Policy</h2>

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
                            This is a preliminary policy for the
                            development version of ClothOnRent.
                            Final business details, data retention
                            practices and applicable legal requirements
                            must be confirmed before commercial launch.
                        </p>

                    </div>


                    <?php $sectionNumber = 1; ?>

                    <?php foreach ($policySections as $key => $section): ?>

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


                            <?php if ($key === 'contact'): ?>

                                <?php if (filter_var($supportEmail, FILTER_VALIDATE_EMAIL)): ?>

                                    <p>

                                        Email:

                                        <a href="mailto:<?= productEscape($supportEmail) ?>">
                                            <?= productEscape($supportEmail) ?>
                                        </a>

                                    </p>

                                <?php endif; ?>

                                <a
                                    href="<?= productEscape(productUrl('contact-us.php')) ?>"
                                    class="cor-btn-primary text-decoration-none">
                                    <i class="bi bi-envelope"></i>
                                    Contact Us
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