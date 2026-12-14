<?php

require_once __DIR__ . '/../includes/seller-auth.php';

$pageTitle = 'Seller Dashboard';

$activeMenu = 'dashboard';

require_once __DIR__ . '/includes/header.php';

require_once __DIR__ . '/includes/navbar.php';

require_once __DIR__ . '/includes/sidebar.php';

?>


<!-- =========================================
     MAIN PAGE CONTENT
========================================== -->

<main class="seller-main-content">

    <div class="mb-4">

        <h2 class="fw-bold">

            Seller Dashboard

        </h2>

        <p class="text-muted">

            Welcome back,

            <?= sellerEscape($sellerDisplayName) ?>!

        </p>

    </div>


    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <h5>Welcome to ClothOnRent Seller Central</h5>

            <p class="text-muted mb-0">

                Manage your products, orders,
                rentals and earnings from one place.

            </p>

        </div>

    </div>

</main>


<?php

require_once __DIR__ . '/includes/footer.php';

?>