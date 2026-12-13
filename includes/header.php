<?php

require_once __DIR__ . '/../config/config.php';

// Default page configuration
$pageTitle = $pageTitle ?? 'Home';

$pageDescription = $pageDescription ??
    'Buy, sell and rent premium clothes directly from clothing owners. 
    Explore wedding wear, traditional outfits, designer clothes and more.';

$pageKeywords = $pageKeywords ??
    'cloth on rent, clothes rental, buy clothes, sell clothes, 
    wedding clothes, sherwani rental, lehenga rental';

$fullTitle = $pageTitle . ' | ' . APP_NAME;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Basic Meta Tags -->
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <meta name="description"
        content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">

    <meta name="keywords"
        content="<?= htmlspecialchars($pageKeywords, ENT_QUOTES, 'UTF-8') ?>">

    <meta name="author"
        content="<?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?>">

    <meta name="theme-color" content="#ffffff">

    <!-- Page Title -->
    <title>
        <?= htmlspecialchars($fullTitle, ENT_QUOTES, 'UTF-8') ?>
    </title>

    <!-- Favicon -->
    <link rel="icon"
        type="image/png"
        href="<?= ASSETS_URL ?>images/logo/favicon.png">

    <!-- Google Fonts Preconnect -->
    <link rel="preconnect"
        href="https://fonts.googleapis.com">

    <link rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <!-- Common Website CSS -->
    <link rel="stylesheet"
        href="<?= ASSETS_URL ?>css/style.css">

</head>

<body>