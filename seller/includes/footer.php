<?php

require_once __DIR__ . '/../../config/config.php';


// ==========================================
// JAVASCRIPT CACHE VERSION
// ==========================================

$sellerJsPath = ROOT_PATH . '/assets/js/seller.js';

$sellerJsVersion = file_exists($sellerJsPath)
    ? filemtime($sellerJsPath)
    : '1.0.0';

$currentYear = date('Y');

?>

<!-- =========================================
     SELLER PORTAL FOOTER
========================================== -->

<footer class="seller-footer">

    <div class="seller-footer-container">

        <!-- Copyright Information -->

        <div class="seller-footer-copyright">

            &copy; <?= $currentYear ?>

            <a href="<?= BASE_URL ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="seller-footer-brand">

                ClothOnRent.

            </a>

            All Rights Reserved.

        </div>


        <!-- Footer Links -->

        <div class="seller-footer-links">

            <a href="<?= BASE_URL ?>"
                target="_blank"
                rel="noopener noreferrer">

                <i class="bi bi-globe me-1"></i>

                Visit Website

            </a>

            <span class="seller-footer-separator">|</span>

            <a href="<?= BASE_URL ?>terms-and-conditions.php">

                Terms &amp; Conditions

            </a>

            <span class="seller-footer-separator">|</span>

            <a href="<?= BASE_URL ?>privacy-policy.php">

                Privacy Policy

            </a>

            <span class="seller-footer-separator">|</span>

            <a href="<?= BASE_URL ?>seller/help-support.php">

                <i class="bi bi-headset me-1"></i>

                Help &amp; Support

            </a>

        </div>


        <!-- Application Version -->

        <div class="seller-footer-version">

            Version 1.0.0

        </div>

    </div>

</footer>


<!-- =========================================
     CLOSE SELLER PORTAL WRAPPER
========================================== -->

</div>


<!-- =========================================
     BOOTSTRAP JAVASCRIPT
========================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<!-- =========================================
     SELLER PORTAL JAVASCRIPT
========================================== -->

<?php if (file_exists($sellerJsPath)): ?>

    <script
        src="<?= ASSETS_URL ?>js/seller.js?v=<?= $sellerJsVersion ?>">
    </script>

<?php endif; ?>


<!-- =========================================
     OPTIONAL PAGE-SPECIFIC JAVASCRIPT
========================================== -->

<?php if (
    !empty($pageScripts) &&
    is_array($pageScripts)
): ?>

    <?php foreach ($pageScripts as $script): ?>

        <script
            src="<?= htmlspecialchars(
                        $script,
                        ENT_QUOTES | ENT_SUBSTITUTE,
                        'UTF-8'
                    ) ?>">
        </script>

    <?php endforeach; ?>

<?php endif; ?>


</body>

</html>