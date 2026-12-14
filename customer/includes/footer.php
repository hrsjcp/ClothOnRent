<?php

/* ==================================================
   LOAD CUSTOMER COMMON FUNCTIONS
================================================== */

require_once __DIR__ . '/common.php';


/* ==================================================
   FOOTER CONFIGURATION
================================================== */

$showCustomerFooter = $showCustomerFooter ?? true;

$currentYear = date('Y');


/* ==================================================
   JAVASCRIPT ASSET CONFIGURATION
================================================== */

$customerJsPath = ROOT_PATH . '/assets/js/customer.js';

$customerJsVersion = is_file($customerJsPath)
    ? filemtime($customerJsPath)
    : '1.0';

?>


<!-- ==================================================
     CUSTOMER FOOTER
================================================== -->

<?php if ($showCustomerFooter): ?>

    <footer class="customer-footer">

        <div class="container-fluid">

            <div class="customer-footer-content">


                <!-- ==================================
                     LEFT SECTION
                ================================== -->

                <div class="customer-footer-left">

                    <a href="<?= customerEscape(BASE_URL) ?>"
                        class="customer-footer-brand">

                        ClothOnRent<span>.</span>

                    </a>

                    <p class="customer-footer-copyright">

                        &copy; <?= customerEscape($currentYear) ?>
                        ClothOnRent. All rights reserved.

                    </p>

                </div>


                <!-- ==================================
                     CENTER SECTION
                ================================== -->

                <div class="customer-footer-center">

                    <span class="customer-footer-secure">

                        <i class="bi bi-shield-check"></i>

                        Secure Customer Portal

                    </span>

                </div>


                <!-- ==================================
                     RIGHT SECTION
                ================================== -->

                <div class="customer-footer-right">

                    <a href="<?= customerEscape(BASE_URL) ?>"
                        class="customer-footer-link">

                        <i class="bi bi-house-door"></i>

                        Home

                    </a>

                    <a href="<?= customerEscape(BASE_URL) ?>"
                        class="customer-footer-link">

                        <i class="bi bi-bag"></i>

                        Continue Shopping

                    </a>

                    <?php if (
                        is_file(ROOT_PATH . '/privacy-policy.php')
                    ): ?>

                        <a href="<?= customerEscape(
                                        BASE_URL . 'privacy-policy.php'
                                    ) ?>"
                            class="customer-footer-link">

                            Privacy Policy

                        </a>

                    <?php endif; ?>


                    <?php if (
                        is_file(ROOT_PATH . '/terms-and-conditions.php')
                    ): ?>

                        <a href="<?= customerEscape(
                                        BASE_URL . 'terms-and-conditions.php'
                                    ) ?>"
                            class="customer-footer-link">

                            Terms &amp; Conditions

                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </footer>

<?php endif; ?>


<!-- ==================================================
     BACK TO TOP BUTTON
================================================== -->

<button type="button"
    class="customer-back-to-top"
    id="customerBackToTop"
    aria-label="Back to top"
    title="Back to top"
    hidden>

    <i class="bi bi-arrow-up"></i>

</button>


<!-- ==================================================
     BOOTSTRAP JAVASCRIPT BUNDLE

     Includes Popper.js for dropdowns and tooltips.
================================================== -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<!-- ==================================================
     CUSTOMER PORTAL JAVASCRIPT
================================================== -->

<?php if (is_file($customerJsPath)): ?>

    <script src="<?= customerEscape(
                        BASE_URL
                            . 'assets/js/customer.js?v='
                            . $customerJsVersion
                    ) ?>">
    </script>

<?php endif; ?>


<!-- ==================================================
     CLOSE HTML DOCUMENT
================================================== -->

</body>

</html>