<?php

// ==========================================
// LOAD CONFIGURATION AND SELLER AUTHENTICATION
// ==========================================

require_once __DIR__ . '/../../config/config.php';

require_once ROOT_PATH . '/includes/seller-auth.php';


// ==========================================
// DEFAULT PAGE CONFIGURATION
// ==========================================

$pageTitle = $pageTitle ?? 'Seller Dashboard';

$pageDescription = $pageDescription ??
    'Manage your products, orders, rentals and earnings
     with ClothOnRent Seller Central.';

$activeMenu = $activeMenu ?? 'dashboard';


// ==========================================
// SELLER INFORMATION
// ==========================================

$sellerName = $_SESSION['user_name'] ?? 'Seller';

$sellerEmail = $_SESSION['user_email'] ?? '';

$sellerCode = $_SESSION['seller_code'] ?? '';

$sellerType = $_SESSION['seller_type'] ?? 'individual';

$sellerBusinessName = $_SESSION['business_name'] ?? '';

$sellerProfileImage =
    $_SESSION['seller_profile_image'] ?? '';

$sellerVerificationStatus =
    $_SESSION['seller_verification_status'] ?? 'pending';


// Seller display name

$sellerDisplayName = (
    $sellerType === 'business' &&
    !empty($sellerBusinessName)
)
    ? $sellerBusinessName
    : $sellerName;


// ==========================================
// CSS CACHE VERSION
// ==========================================

$sellerCssPath = ROOT_PATH . '/assets/css/seller.css';

$sellerCssVersion = file_exists($sellerCssPath)
    ? filemtime($sellerCssPath)
    : '1.0.0';


// ==========================================
// SECURITY HELPER
// ==========================================

if (!function_exists('sellerEscape')) {

    function sellerEscape($value): string
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <!-- =====================================
         BASIC META TAGS
    ====================================== -->

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <meta
        http-equiv="X-UA-Compatible"
        content="IE=edge">

    <meta
        name="description"
        content="<?= sellerEscape($pageDescription) ?>">

    <meta
        name="author"
        content="ClothOnRent">

    <meta
        name="theme-color"
        content="#243d30">


    <!-- Prevent search engine indexing -->

    <meta
        name="robots"
        content="noindex, nofollow">


    <!-- =====================================
         PAGE TITLE
    ====================================== -->

    <title>
        <?= sellerEscape($pageTitle) ?>
        | ClothOnRent Seller Central
    </title>


    <!-- =====================================
         FAVICON
    ====================================== -->

    <?php if (
        file_exists(
            ROOT_PATH . '/assets/images/favicon.ico'
        )
    ): ?>

        <link
            rel="icon"
            type="image/x-icon"
            href="<?= ASSETS_URL ?>images/favicon.ico">

    <?php endif; ?>


    <!-- =====================================
         GOOGLE FONTS
    ====================================== -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap"
        rel="stylesheet">


    <!-- =====================================
         BOOTSTRAP CSS
    ====================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- =====================================
         BOOTSTRAP ICONS
    ====================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">


    <!-- =====================================
         SELLER PORTAL CSS
    ====================================== -->

    <link
        rel="stylesheet"
        href="<?= ASSETS_URL ?>css/seller.css?v=<?= $sellerCssVersion ?>">


    <!-- =====================================
         OPTIONAL PAGE-SPECIFIC CSS
    ====================================== -->

    <?php if (
        !empty($pageStyles) &&
        is_array($pageStyles)
    ): ?>

        <?php foreach ($pageStyles as $stylesheet): ?>

            <link
                rel="stylesheet"
                href="<?= sellerEscape($stylesheet) ?>">

        <?php endforeach; ?>

    <?php endif; ?>


    <!-- =====================================
         CSRF TOKEN
    ====================================== -->

    <meta
        name="csrf-token"
        content="<?= sellerEscape(
                        $_SESSION['csrf_token'] ?? ''
                    ) ?>">


    <!-- =====================================
         APPLICATION CONFIGURATION
    ====================================== -->

    <script>
        window.SELLER_CONFIG = Object.freeze({

            baseUrl: <?= json_encode(
                            BASE_URL,
                            JSON_HEX_TAG |
                                JSON_HEX_AMP |
                                JSON_HEX_APOS |
                                JSON_HEX_QUOT
                        ) ?>,

            sellerUrl: <?= json_encode(
                            BASE_URL . 'seller/',
                            JSON_HEX_TAG |
                                JSON_HEX_AMP |
                                JSON_HEX_APOS |
                                JSON_HEX_QUOT
                        ) ?>,

            assetsUrl: <?= json_encode(
                            ASSETS_URL,
                            JSON_HEX_TAG |
                                JSON_HEX_AMP |
                                JSON_HEX_APOS |
                                JSON_HEX_QUOT
                        ) ?>

        });
    </script>

</head>

<body class="seller-portal-body"
    data-active-menu="<?= sellerEscape($activeMenu) ?>">


    <!-- =====================================
         SELLER PORTAL MAIN WRAPPER
    ====================================== -->

    <div class="seller-portal-wrapper"
        id="sellerPortalWrapper">