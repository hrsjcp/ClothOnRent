<?php

require_once __DIR__ . '/../includes/seller-auth.php';

$pageTitle = 'Seller Dashboard';

require_once ROOT_PATH . '/includes/header.php';
require_once ROOT_PATH . '/includes/navbar.php';

?>

<main class="container py-5">

    <div class="card border-0 shadow-sm p-4">

        <h2 class="fw-bold">

            Welcome,

            <?= htmlspecialchars(
                $_SESSION['user_name'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>!

        </h2>

        <p class="text-muted">

            You have successfully logged in
            to your seller account.

        </p>

        <hr>

        <p>

            <strong>Seller Code:</strong>

            <?= htmlspecialchars(
                $_SESSION['seller_code'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>

        </p>

        <p>

            <strong>Email:</strong>

            <?= htmlspecialchars(
                $_SESSION['user_email'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>

        </p>

        <p>

            <strong>Seller Type:</strong>

            <?= htmlspecialchars(
                ucfirst($_SESSION['seller_type']),
                ENT_QUOTES,
                'UTF-8'
            ) ?>

        </p>

        <p>

            <strong>Verification Status:</strong>

            <?= htmlspecialchars(
                ucfirst(
                    $_SESSION['seller_verification_status']
                ),
                ENT_QUOTES,
                'UTF-8'
            ) ?>

        </p>


        <?php if (
            $_SESSION['seller_verification_status']
            !== 'verified'
        ): ?>

            <div class="alert alert-warning">

                <i class="bi bi-exclamation-triangle me-2"></i>

                Your seller account is not yet verified.

                Complete seller verification before
                publishing products.

            </div>

        <?php endif; ?>


        <div>

            <form method="POST"
                action="<?= BASE_URL ?>seller/logout.php">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(
                                $_SESSION['csrf_token'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>">

                <button type="submit"
                    class="btn btn-danger">

                    <i class="bi bi-box-arrow-right me-2"></i>

                    Logout

                </button>

            </form>

        </div>

    </div>

</main>

<?php

require_once ROOT_PATH . '/includes/footer.php';

?>