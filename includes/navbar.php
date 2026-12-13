<?php

require_once __DIR__ . '/../config/config.php';

// Check customer login status
$isLoggedIn = isset($_SESSION['user_id'])
    && in_array('CUSTOMER', $_SESSION['roles'] ?? [], true);

$userName = $_SESSION['user_name'] ?? 'Customer';

// Temporary session-based item counts
$cartCount = (int) ($_SESSION['cart_count'] ?? 0);
$wishlistCount = (int) ($_SESSION['wishlist_count'] ?? 0);

// Get current page
$currentPage = basename($_SERVER['PHP_SELF']);

// Preserve search keyword
$searchKeyword = $_GET['search'] ?? '';

if (!is_string($searchKeyword)) {
    $searchKeyword = '';
}

?>

<!-- Announcement Bar -->

<div class="cor-top-banner">

    <span class="cor-top-banner-icon">
        <i class="bi bi-stars"></i>
    </span>

    <span class="cor-top-banner-text">
        Premium Fashion. Affordable Prices. Buy, Sell &amp; Rent.
    </span>

</div>


<!-- Main Header -->

<header class="main-header">

    <div class="container">

        <div class="row align-items-center py-3 g-3">

            <!-- Website Logo -->

            <div class="col-6 col-lg-3">

                <a href="<?= BASE_URL ?>"
                    class="website-logo">

                    ClothOnRent<span>.</span>

                </a>

                <div class="website-tagline">

                    Fashion for everyone

                </div>

            </div>


            <!-- Desktop Search Bar -->

            <div class="col-lg-5 d-none d-lg-block">

                <form action="<?= BASE_URL ?>products.php"
                    method="GET"
                    class="navbar-search-form">

                    <div class="input-group">

                        <input
                            type="search"
                            name="search"
                            class="form-control navbar-search-input"
                            placeholder="Search for clothes, brands and more..."
                            aria-label="Search products"
                            value="<?= htmlspecialchars(
                                        $searchKeyword,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>">

                        <button
                            type="submit"
                            class="btn navbar-search-btn"
                            aria-label="Search">

                            <i class="bi bi-search"></i>

                        </button>

                    </div>

                </form>

            </div>


            <!-- Account, Wishlist and Cart -->

            <div class="col-6 col-lg-4">

                <div class="header-actions">


                    <!-- Customer Account -->

                    <div class="dropdown">

                        <button
                            class="header-action account-button"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            aria-label="Customer account">

                            <i class="bi bi-person"></i>

                            <span class="action-label">

                                <?php if ($isLoggedIn): ?>

                                    <?= htmlspecialchars(
                                        $userName,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                <?php else: ?>

                                    Account

                                <?php endif; ?>

                            </span>

                        </button>


                        <ul class="dropdown-menu dropdown-menu-end account-dropdown">

                            <?php if ($isLoggedIn): ?>

                                <li class="dropdown-header">

                                    Welcome,

                                    <strong>

                                        <?= htmlspecialchars(
                                            $userName,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </strong>

                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>

                                    <a class="dropdown-item"
                                        href="<?= BASE_URL ?>customer/profile.php">

                                        <i class="bi bi-person me-2"></i>

                                        My Profile

                                    </a>

                                </li>

                                <li>

                                    <a class="dropdown-item"
                                        href="<?= BASE_URL ?>customer/my-orders.php">

                                        <i class="bi bi-box-seam me-2"></i>

                                        My Orders

                                    </a>

                                </li>

                                <li>

                                    <a class="dropdown-item"
                                        href="<?= BASE_URL ?>customer/my-rentals.php">

                                        <i class="bi bi-calendar-check me-2"></i>

                                        My Rentals

                                    </a>

                                </li>

                                <li>

                                    <a class="dropdown-item"
                                        href="<?= BASE_URL ?>customer/addresses.php">

                                        <i class="bi bi-geo-alt me-2"></i>

                                        My Addresses

                                    </a>

                                </li>

                                <li>

                                    <a class="dropdown-item"
                                        href="<?= BASE_URL ?>customer/notifications.php">

                                        <i class="bi bi-bell me-2"></i>

                                        Notifications

                                    </a>

                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>

                                    <form action="<?= BASE_URL ?>logout.php"
                                        method="POST">

                                        <input type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars(
                                                        $_SESSION['csrf_token'] ?? '',
                                                        ENT_QUOTES,
                                                        'UTF-8'
                                                    ) ?>">

                                        <button type="submit"
                                            class="dropdown-item text-danger">

                                            <i class="bi bi-box-arrow-right me-2"></i>

                                            Logout

                                        </button>

                                    </form>

                                </li>

                            <?php else: ?>

                                <li class="dropdown-header">

                                    Welcome to Cloth On Rent

                                </li>

                                <li>

                                    <a class="dropdown-item"
                                        href="<?= BASE_URL ?>login.php">

                                        <i class="bi bi-box-arrow-in-right me-2"></i>

                                        Login

                                    </a>

                                </li>

                                <li>

                                    <a class="dropdown-item"
                                        href="<?= BASE_URL ?>register.php">

                                        <i class="bi bi-person-plus me-2"></i>

                                        Create Account

                                    </a>

                                </li>

                            <?php endif; ?>

                        </ul>

                    </div>


                    <!-- Wishlist -->

                    <a href="<?= BASE_URL ?>wishlist.php"
                        class="header-action"
                        aria-label="Wishlist">

                        <div class="action-icon-wrapper">

                            <i class="bi bi-heart"></i>

                            <?php if ($wishlistCount > 0): ?>

                                <span class="action-count">

                                    <?= $wishlistCount > 99
                                        ? '99+'
                                        : $wishlistCount ?>

                                </span>

                            <?php endif; ?>

                        </div>

                        <span class="action-label">

                            Wishlist

                        </span>

                    </a>


                    <!-- Shopping Cart -->

                    <a href="<?= BASE_URL ?>cart.php"
                        class="header-action"
                        aria-label="Shopping cart">

                        <div class="action-icon-wrapper">

                            <i class="bi bi-bag"></i>

                            <?php if ($cartCount > 0): ?>

                                <span class="action-count">

                                    <?= $cartCount > 99
                                        ? '99+'
                                        : $cartCount ?>

                                </span>

                            <?php endif; ?>

                        </div>

                        <span class="action-label">

                            Cart

                        </span>

                    </a>

                </div>

            </div>


            <!-- Mobile Search Bar -->

            <div class="col-12 d-lg-none">

                <form action="<?= BASE_URL ?>products.php"
                    method="GET">

                    <div class="input-group">

                        <input
                            type="search"
                            name="search"
                            class="form-control navbar-search-input"
                            placeholder="Search for clothes..."
                            aria-label="Search products"
                            value="<?= htmlspecialchars(
                                        $searchKeyword,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>">

                        <button
                            type="submit"
                            class="btn navbar-search-btn"
                            aria-label="Search">

                            <i class="bi bi-search"></i>

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</header>


<!-- Main Navigation -->

<nav class="navbar navbar-expand-lg main-navbar"
    aria-label="Main navigation">

    <div class="container">


        <!-- Mobile Menu Toggle -->

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavigation"
            aria-controls="mainNavigation"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <i class="bi bi-list"></i>

            <span class="ms-1">Menu</span>

        </button>


        <!-- Mobile Seller Button -->

        <a href="<?= BASE_URL ?>seller/register.php"
            class="btn become-seller-btn d-lg-none">

            <i class="bi bi-shop me-1"></i>

            Become a Seller

        </a>


        <!-- Navigation Links -->

        <div class="collapse navbar-collapse"
            id="mainNavigation">

            <ul class="navbar-nav me-auto">


                <!-- Home -->

                <li class="nav-item">

                    <a class="nav-link
                        <?= $currentPage === 'index.php'
                            ? 'active'
                            : '' ?>"
                        href="<?= BASE_URL ?>">

                        Home

                    </a>

                </li>


                <!-- Men -->

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                        Men

                    </a>

                    <ul class="dropdown-menu">

                        <li>

                            <a class="dropdown-item"
                                href="<?= BASE_URL ?>products.php?gender=men">

                                All Men's Clothing

                            </a>

                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>

                            <a class="dropdown-item"
                                href="<?= BASE_URL ?>products.php?gender=men&category=sherwani">

                                Sherwani

                            </a>

                        </li>

                        <li>

                            <a class="dropdown-item"
                                href="<?= BASE_URL ?>products.php?gender=men&category=kurta">

                                Kurta & Pajama

                            </a>

                        </li>

                        <li>

                            <a class="dropdown-item"
                                href="<?= BASE_URL ?>products.php?gender=men&category=suit">

                                Suits & Blazers

                            </a>

                        </li>

                        <li>

                            <a class="dropdown-item"
                                href="<?= BASE_URL ?>products.php?gender=men&category=indo-western">

                                Indo-Western

                            </a>

                        </li>

                        <li>

                            <a class="dropdown-item"
                                href="<?= BASE_URL ?>products.php?gender=men&category=casual">

                                Casual Wear

                            </a>

                        </li>

                    </ul>

                </li>


                <!-- Women -->

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                        Women

                    </a>

                    <ul class="dropdown-menu">

                        <li>

                            <a class="dropdown-item"
                                href="<?= BASE_URL ?>products.php?gender=women">

                                All Women's Clothing

                            </a>

                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>

                            <a class="dropdown-item"
                                href="<?= BASE_URL ?>products.php?gender=women&category=lehenga">

                                Lehenga

                            </a>

                        </li>

                        <li>

                            <a class="dropdown-item"
                                href="<?= BASE_URL ?>products.php?gender=women&category=saree">

                                Saree

                            </a>

                        </li>

                        <li>

                            <a class="dropdown-item"
                                href="<?= BASE_URL ?>products.php?gender=women&category=gown">

                                Gowns

                            </a>

                        </li>

                        <li>

                            <a class="dropdown-item"
                                href="<?= BASE_URL ?>products.php?gender=women&category=salwar-suit">

                                Salwar Suits

                            </a>

                        </li>

                        <li>

                            <a class="dropdown-item"
                                href="<?= BASE_URL ?>products.php?gender=women&category=western">

                                Western Wear

                            </a>

                        </li>

                    </ul>

                </li>


                <!-- Kids -->

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                        Kids

                    </a>

                    <ul class="dropdown-menu">

                        <li>

                            <a class="dropdown-item"
                                href="<?= BASE_URL ?>products.php?gender=kids">

                                All Kids' Clothing

                            </a>

                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>

                            <a class="dropdown-item"
                                href="<?= BASE_URL ?>products.php?gender=kids&category=boys">

                                Boys Clothing

                            </a>

                        </li>

                        <li>

                            <a class="dropdown-item"
                                href="<?= BASE_URL ?>products.php?gender=kids&category=girls">

                                Girls Clothing

                            </a>

                        </li>

                        <li>

                            <a class="dropdown-item"
                                href="<?= BASE_URL ?>products.php?gender=kids&category=traditional">

                                Traditional Wear

                            </a>

                        </li>

                    </ul>

                </li>


                <!-- Rent Clothes -->

                <li class="nav-item">

                    <a class="nav-link"
                        href="<?= BASE_URL ?>products.php?type=rent">

                        <i class="bi bi-calendar2-check me-1"></i>

                        Rent Clothes

                    </a>

                </li>


                <!-- Buy Clothes -->

                <li class="nav-item">

                    <a class="nav-link"
                        href="<?= BASE_URL ?>products.php?type=sell">

                        <i class="bi bi-bag-check me-1"></i>

                        Buy Clothes

                    </a>

                </li>


                <!-- Newly Added -->

                <li class="nav-item">

                    <a class="nav-link"
                        href="<?= BASE_URL ?>products.php?sort=newest">

                        New Arrivals

                    </a>

                </li>


                <!-- About Us -->

                <li class="nav-item">

                    <a class="nav-link
                        <?= $currentPage === 'about-us.php'
                            ? 'active'
                            : '' ?>"
                        href="<?= BASE_URL ?>about-us.php">

                        About Us

                    </a>

                </li>

            </ul>


            <!-- Desktop Seller Button -->

            <div class="d-none d-lg-block">

                <a href="<?= BASE_URL ?>seller/register.php"
                    class="btn become-seller-btn">

                    <i class="bi bi-shop me-2"></i>

                    Become a Seller

                </a>

            </div>

        </div>

    </div>

</nav>