<?php

require_once __DIR__ . '/../config/config.php';

$currentYear = date('Y');

?>


<!-- =====================================
     WEBSITE SERVICE FEATURES
====================================== -->

<section class="footer-features">

    <div class="container">

        <div class="row g-4">

            <!-- Verified Sellers -->

            <div class="col-6 col-lg-3">

                <div class="footer-feature-item">

                    <div class="footer-feature-icon">

                        <i class="bi bi-patch-check"></i>

                    </div>

                    <div class="footer-feature-content">

                        <h6>Verified Sellers</h6>

                        <p>Trusted clothing owners</p>

                    </div>

                </div>

            </div>


            <!-- Secure Payments -->

            <div class="col-6 col-lg-3">

                <div class="footer-feature-item">

                    <div class="footer-feature-icon">

                        <i class="bi bi-shield-lock"></i>

                    </div>

                    <div class="footer-feature-content">

                        <h6>Secure Payments</h6>

                        <p>Safe transactions</p>

                    </div>

                </div>

            </div>


            <!-- Easy Delivery -->

            <div class="col-6 col-lg-3">

                <div class="footer-feature-item">

                    <div class="footer-feature-icon">

                        <i class="bi bi-truck"></i>

                    </div>

                    <div class="footer-feature-content">

                        <h6>Easy Delivery</h6>

                        <p>At your doorstep</p>

                    </div>

                </div>

            </div>


            <!-- Customer Support -->

            <div class="col-6 col-lg-3">

                <div class="footer-feature-item">

                    <div class="footer-feature-icon">

                        <i class="bi bi-headset"></i>

                    </div>

                    <div class="footer-feature-content">

                        <h6>Customer Support</h6>

                        <p>Here to help you</p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =====================================
     MAIN FOOTER
====================================== -->

<footer class="main-footer">

    <div class="container">

        <div class="row g-4 footer-top">


            <!-- Company Information -->

            <div class="col-lg-4 col-md-6">

                <div class="footer-about">

                    <a href="<?= BASE_URL ?>"
                        class="footer-logo">

                        ClothOnRent<span>.</span>

                    </a>

                    <p class="footer-tagline">

                        Fashion for everyone

                    </p>

                    <p class="footer-description">

                        Cloth On Rent is a peer-to-peer fashion
                        marketplace where you can buy, sell and
                        rent premium clothes directly from
                        clothing owners.

                        Discover beautiful outfits for every
                        occasion at affordable prices.

                    </p>


                    <!-- Social Media -->

                    <h6 class="footer-social-title">

                        Follow Us

                    </h6>

                    <div class="footer-social-links">

                        <!-- Replace these URLs with actual profiles -->

                        <a href="https://www.facebook.com/"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Facebook">

                            <i class="bi bi-facebook"></i>

                        </a>

                        <a href="https://www.instagram.com/"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Instagram">

                            <i class="bi bi-instagram"></i>

                        </a>

                        <a href="https://www.youtube.com/"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="YouTube">

                            <i class="bi bi-youtube"></i>

                        </a>

                        <a href="https://www.linkedin.com/"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="LinkedIn">

                            <i class="bi bi-linkedin"></i>

                        </a>

                    </div>

                </div>

            </div>


            <!-- Quick Links -->

            <div class="col-lg-2 col-md-6 col-6">

                <h5 class="footer-heading">

                    Quick Links

                </h5>

                <ul class="footer-links">

                    <li>

                        <a href="<?= BASE_URL ?>">

                            Home

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>products.php">

                            All Products

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>products.php?gender=men">

                            Men's Clothing

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>products.php?gender=women">

                            Women's Clothing

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>products.php?gender=kids">

                            Kids' Clothing

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>products.php?type=rent">

                            Rent Clothes

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>products.php?type=sell">

                            Buy Clothes

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>about-us.php">

                            About Us

                        </a>

                    </li>

                </ul>

            </div>


            <!-- Customer Support -->

            <div class="col-lg-3 col-md-6 col-6">

                <h5 class="footer-heading">

                    Customer Support

                </h5>

                <ul class="footer-links">

                    <li>

                        <a href="<?= BASE_URL ?>customer/profile.php">

                            My Account

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>customer/my-orders.php">

                            My Orders

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>customer/my-rentals.php">

                            My Rentals

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>wishlist.php">

                            My Wishlist

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>faq.php">

                            Frequently Asked Questions

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>shipping-policy.php">

                            Shipping & Delivery

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>return-refund-policy.php">

                            Return & Refund Policy

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>contact-us.php">

                            Contact Us

                        </a>

                    </li>

                </ul>

            </div>


            <!-- Seller Information -->

            <div class="col-lg-3 col-md-6">

                <h5 class="footer-heading">

                    For Sellers

                </h5>

                <ul class="footer-links">

                    <li>

                        <a href="<?= BASE_URL ?>seller/register.php">

                            Become a Seller

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>seller/login.php">

                            Seller Login

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>how-it-works.php">

                            How It Works

                        </a>

                    </li>

                    <li>

                        <a href="<?= BASE_URL ?>seller-guidelines.php">

                            Seller Guidelines

                        </a>

                    </li>

                </ul>


                <!-- Seller Registration Button -->

                <a href="<?= BASE_URL ?>seller/register.php"
                    class="btn footer-seller-btn">

                    <i class="bi bi-shop me-2"></i>

                    Start Selling Today

                </a>


                <!-- Contact Information -->

                <div class="footer-contact">

                    <h6>Need Help?</h6>

                    <div class="footer-contact-item">

                        <i class="bi bi-envelope"></i>

                        <a href="<?= BASE_URL ?>contact-us.php">

                            Contact our support team

                        </a>

                    </div>

                    <div class="footer-contact-item">

                        <i class="bi bi-geo-alt"></i>

                        <span>Gujarat, India</span>

                    </div>

                </div>

            </div>

        </div>


        <!-- =====================================
             PAYMENT METHODS
        ====================================== -->

        <div class="footer-payment-section">

            <div class="row align-items-center g-3">

                <div class="col-md-6">

                    <div class="footer-payment-title">

                        <i class="bi bi-credit-card me-2"></i>

                        Payment Methods (Coming Soon)

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="footer-payment-methods">

                        <span class="payment-method visa">

                            VISA

                        </span>

                        <span class="payment-method mastercard">

                            Mastercard

                        </span>

                        <span class="payment-method rupay">

                            RuPay

                        </span>

                        <span class="payment-method upi">

                            UPI

                        </span>

                        <span class="payment-method netbanking">

                            Net Banking

                        </span>

                    </div>

                </div>

            </div>

        </div>


        <!-- =====================================
             COPYRIGHT SECTION
        ====================================== -->

        <div class="footer-bottom">

            <div class="row align-items-center g-3">

                <div class="col-lg-6">

                    <p class="footer-copyright">

                        &copy; <?= $currentYear ?>

                        <?= htmlspecialchars(
                            APP_NAME,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>.

                        All Rights Reserved.

                    </p>

                </div>

                <div class="col-lg-6">

                    <div class="footer-policy-links">

                        <a href="<?= BASE_URL ?>privacy-policy.php">

                            Privacy Policy

                        </a>

                        <span>|</span>

                        <a href="<?= BASE_URL ?>terms-and-conditions.php">

                            Terms & Conditions

                        </a>

                        <span>|</span>

                        <a href="<?= BASE_URL ?>return-refund-policy.php">

                            Refund Policy

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</footer>


<!-- =====================================
     BACK TO TOP BUTTON
====================================== -->

<button type="button"
    id="backToTop"
    class="back-to-top"
    aria-label="Back to top"
    title="Back to top">

    <i class="bi bi-arrow-up"></i>

</button>


<!-- =====================================
     COMMON JAVASCRIPT FILES
====================================== -->

<!-- Bootstrap JavaScript Bundle -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<!-- Custom Website JavaScript -->

<script src="<?= ASSETS_URL ?>js/main.js"></script>


</body>

</html>