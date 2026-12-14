<?php

/* ==================================================
   LOAD COMMON FUNCTIONS
================================================== */

require_once __DIR__ . '/common.php';


/* ==================================================
   PAGE CONFIGURATION
================================================== */

$pageTitle = $pageTitle ?? 'My Account';

$pageDescription = $pageDescription
    ?? 'Manage your ClothOnRent account, orders, rentals and addresses.';

$bodyClass = $bodyClass ?? 'customer-page';

$fullPageTitle = $pageTitle . ' | ClothOnRent';


/* ==================================================
   ASSET CONFIGURATION
================================================== */

$customerCssPath = ROOT_PATH . '/assets/css/customer.css';

$customerCssVersion = is_file($customerCssPath)
    ? filemtime($customerCssPath)
    : '1.0';

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <!-- Character Encoding -->

    <meta charset="UTF-8">


    <!-- Responsive Viewport -->

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">


    <!-- Page Title -->

    <title>
        <?= customerEscape($fullPageTitle) ?>
    </title>


    <!-- Page Description -->

    <meta name="description"
        content="<?= customerEscape($pageDescription) ?>">


    <!-- Browser Theme Color -->

    <meta name="theme-color"
        content="#243d30">


    <!-- Prevent Search Engine Indexing of Account Pages -->

    <meta name="robots"
        content="noindex, nofollow">


    <!-- Application Base URL -->

    <meta name="app-base-url"
        content="<?= customerEscape(BASE_URL) ?>">


    <!-- Google Fonts -->

    <link rel="preconnect"
        href="https://fonts.googleapis.com">

    <link rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">


    <!-- Bootstrap 5 CSS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- Bootstrap Icons -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">


    <!-- Customer Portal CSS -->

    <link rel="stylesheet"
        href="<?= customerEscape(
                    BASE_URL
                        . 'assets/css/customer.css?v='
                        . $customerCssVersion
                ) ?>">


    <!-- Optional Favicon -->

    <?php if (is_file(ROOT_PATH . '/assets/images/favicon.ico')): ?>

        <link rel="icon"
            type="image/x-icon"
            href="<?= customerEscape(
                        BASE_URL . 'assets/images/favicon.ico'
                    ) ?>">

    <?php endif; ?>

</head>

<body class="<?= customerEscape($bodyClass) ?>">

    <!-- JavaScript Disabled Warning -->

    <noscript>

        <div class="alert alert-warning text-center rounded-0 mb-0">

            <i class="bi bi-exclamation-triangle me-2"></i>

            JavaScript is disabled in your browser.
            Some website features may not work correctly.

        </div>

    </noscript>