<?php

$pageTitle = 'Home';

$pageDescription = 'Buy, sell and rent premium clothes
directly from clothing owners.';

require_once __DIR__ . '/config/config.php';

require_once ROOT_PATH . '/includes/session.php';

require_once ROOT_PATH . '/includes/header.php';

require_once ROOT_PATH . '/includes/navbar.php';

?>

<!-- =====================================
     MAIN WEBSITE CONTENT
====================================== -->

<main>

    <section class="container py-5">

        <div class="text-center py-5">

            <h1 class="fw-bold">

                Welcome to Cloth On Rent

            </h1>

            <p class="text-muted">

                Buy, Sell and Rent Premium Clothes.

            </p>

            <a href="<?= BASE_URL ?>products.php"
                class="btn btn-dark">

                Explore Products

            </a>

        </div>

    </section>

</main>


<?php

require_once ROOT_PATH . '/includes/footer.php';

?>