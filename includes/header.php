<?php

/* ==========================================================
   CLOTHONRENT - PUBLIC HEADER
   File: includes/header.php
========================================================== */

require_once __DIR__ . '/../config/config.php';
require_once ROOT_PATH . '/includes/session.php';


/* ==========================================================
   1. DEFAULT PAGE CONFIGURATION
========================================================== */

$pageTitle = $pageTitle
    ?? 'ClothOnRent - Buy, Sell and Rent Clothes';

$pageDescription = $pageDescription
    ?? 'Discover affordable fashion directly from clothing '
    . 'owners. Buy, sell or rent clothes on ClothOnRent.';

$pageKeywords = $pageKeywords
    ?? 'ClothOnRent, clothes on rent, rental clothes, '
    . 'wedding clothes, sherwani, lehenga, fashion marketplace';

$bodyClass = $bodyClass ?? '';

$activeMenu = $activeMenu ?? '';

$pageRobots = $pageRobots ?? 'index, follow';

$pageStyles = isset($pageStyles) && is_array($pageStyles)
    ? $pageStyles
    : [];

$pageScripts = isset($pageScripts) && is_array($pageScripts)
    ? $pageScripts
    : [];


/* ==========================================================
   2. COMMON HELPER FUNCTIONS
========================================================== */

if (!function_exists('publicEscape')) {

    function publicEscape($value): string
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    }
}


if (!function_exists('publicUrl')) {

    function publicUrl(string $path = ''): string
    {
        return rtrim(BASE_URL, '/')
            . '/'
            . ltrim($path, '/');
    }
}


if (!function_exists('publicAssetUrl')) {

    function publicAssetUrl(string $path): string
    {
        $path = ltrim($path, '/');

        $filePath = ROOT_PATH . '/' . $path;

        $url = publicUrl($path);

        if (is_file($filePath)) {

            $modifiedTime = filemtime($filePath);

            if ($modifiedTime !== false) {

                $url .= '?v=' . $modifiedTime;
            }
        }

        return $url;
    }
}


/* ==========================================================
   3. COMMON AND PAGE-SPECIFIC STYLESHEETS
========================================================== */

$publicStylesheets = array_unique(

    array_merge(

        [
            'assets/css/style.css'
        ],

        $pageStyles

    )

);


/* ==========================================================
   4. FAVICON
========================================================== */

$faviconPath = 'assets/images/favicon.png';

$hasFavicon = is_file(
    ROOT_PATH . '/' . $faviconPath
);


/* ==========================================================
   5. OPEN GRAPH CONFIGURATION
========================================================== */

$ogTitle = $ogTitle ?? $pageTitle;

$ogDescription = $ogDescription ?? $pageDescription;

$ogType = $ogType ?? 'website';

$ogImage = $ogImage ?? '';

$canonicalUrl = $canonicalUrl ?? '';

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <!-- Character encoding -->

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">


    <!-- Page information -->

    <title><?= publicEscape($pageTitle) ?></title>

    <meta
        name="description"
        content="<?= publicEscape($pageDescription) ?>">

    <meta
        name="keywords"
        content="<?= publicEscape($pageKeywords) ?>">

    <meta
        name="robots"
        content="<?= publicEscape($pageRobots) ?>">

    <meta name="author" content="ClothOnRent">

    <meta name="theme-color" content="#243d30">


    <!-- Canonical URL -->

    <?php if ($canonicalUrl !== ''): ?>

        <link
            rel="canonical"
            href="<?= publicEscape($canonicalUrl) ?>">

    <?php endif; ?>


    <!-- Open Graph metadata -->

    <meta
        property="og:site_name"
        content="ClothOnRent">

    <meta
        property="og:title"
        content="<?= publicEscape($ogTitle) ?>">

    <meta
        property="og:description"
        content="<?= publicEscape($ogDescription) ?>">

    <meta
        property="og:type"
        content="<?= publicEscape($ogType) ?>">

    <meta property="og:locale" content="en_IN">

    <?php if ($canonicalUrl !== ''): ?>

        <meta
            property="og:url"
            content="<?= publicEscape($canonicalUrl) ?>">

    <?php endif; ?>

    <?php if ($ogImage !== ''): ?>

        <meta
            property="og:image"
            content="<?= publicEscape($ogImage) ?>">

    <?php endif; ?>


    <!-- Favicon -->

    <?php if ($hasFavicon): ?>

        <link
            rel="icon"
            type="image/png"
            href="<?= publicEscape(
                        publicAssetUrl($faviconPath)
                    ) ?>">

    <?php endif; ?>


    <!-- Google Fonts -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,500;1,600&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">


    <!-- Bootstrap CSS -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- Bootstrap Icons -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">


    <!-- Website stylesheets -->

    <?php foreach ($publicStylesheets as $stylesheet): ?>

        <?php if (
            is_string($stylesheet)
            && is_file(ROOT_PATH . '/' . $stylesheet)
        ): ?>

            <link
                rel="stylesheet"
                href="<?= publicEscape(
                            publicAssetUrl($stylesheet)
                        ) ?>">

        <?php endif; ?>

    <?php endforeach; ?>

</head>


<body class="<?= publicEscape(
                    trim('cor-public-page ' . $bodyClass)
                ) ?>">

    <!-- Accessibility skip link -->

    <a
        href="#publicMainContent"
        class="cor-skip-link visually-hidden-focusable">
        Skip to main content
    </a>