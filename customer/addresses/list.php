<?php

declare(strict_types=1);


/* ==================================================
   CUSTOMER AUTHENTICATION
================================================== */

require_once __DIR__ . '/../includes/auth.php';


/* ==================================================
   PAGE CONFIGURATION
================================================== */

$pageTitle = 'My Addresses';

$pageDescription =
    'Manage your saved delivery addresses.';

$activeMenu = 'addresses';

$bodyClass = 'customer-page customer-addresses-page';


/* ==================================================
   INITIALIZE VARIABLES
================================================== */

$addresses = [];

$errors = [];


/* ==================================================
   FETCH CUSTOMER ADDRESSES
================================================== */

try {

    $addresses = customerQuery(
        "SELECT
            id,
            recipient,
            mobile,
            address_line,
            city,
            state,
            pin_code,
            is_default,
            created_at
         FROM customer_addresses
         WHERE user_id = ?
         ORDER BY is_default DESC, id DESC",
        [$customerId]
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {

    error_log(
        'Customer address list error: '
            . $e->getMessage()
    );

    $errors[] =
        'Unable to load your saved addresses. '
        . 'Please try again later.';
}


/* ==================================================
   TOTAL ADDRESSES
================================================== */

$totalAddresses = count($addresses);


/* ==================================================
   LOAD COMMON LAYOUT
================================================== */

require __DIR__ . '/../includes/header.php';

require __DIR__ . '/../includes/navbar.php';

?>

<div class="customer-layout">

    <?php
    require __DIR__ . '/../includes/sidebar.php';
    ?>

    <main class="customer-main-content">


        <!-- Flash Messages -->

        <?php customerShowFlash(); ?>

        <?php customerShowErrors($errors); ?>


        <!-- ==========================================
             PAGE HEADING
        ========================================== -->

        <div class="customer-page-heading">

            <div>

                <h1>My Addresses</h1>

                <p>

                    Manage your delivery addresses
                    for purchases and rental bookings.

                </p>

            </div>

            <a href="<?= customerEscape(
                            customerUrl('addresses/add.php')
                        ) ?>"
                class="customer-btn-primary">

                <i class="bi bi-plus-lg"></i>

                Add New Address

            </a>

        </div>


        <!-- ==========================================
             ADDRESS INFORMATION
        ========================================== -->

        <div class="customer-card mb-4">

            <div class="d-flex
                        align-items-center
                        flex-wrap
                        gap-3">

                <div class="customer-quick-action-icon">

                    <i class="bi bi-geo-alt"></i>

                </div>

                <div class="flex-grow-1">

                    <h6 class="mb-1">

                        Your Saved Addresses

                    </h6>

                    <p class="text-muted small mb-0">

                        <?php if (empty($errors)): ?>

                            You have
                            <?= $totalAddresses ?>
                            saved
                            <?= $totalAddresses === 1
                                ? 'address'
                                : 'addresses' ?>.

                        <?php else: ?>

                            Address information is unavailable.

                        <?php endif; ?>

                        Your default address will be
                        selected automatically during checkout.

                    </p>

                </div>

            </div>

        </div>


        <?php if (empty($errors)): ?>


            <?php if (empty($addresses)): ?>


                <!-- ==================================
                     EMPTY ADDRESS STATE
                ================================== -->

                <div class="customer-card">

                    <div class="customer-empty-state">

                        <div class="customer-empty-icon">

                            <i class="bi bi-geo-alt"></i>

                        </div>

                        <h4>No Saved Addresses</h4>

                        <p>

                            You have not added any delivery
                            addresses yet. Add your first
                            address to make future purchases
                            and rental bookings easier.

                        </p>

                        <a href="<?= customerEscape(
                                        customerUrl('addresses/add.php')
                                    ) ?>"
                            class="customer-btn-primary">

                            <i class="bi bi-plus-lg"></i>

                            Add Your First Address

                        </a>

                    </div>

                </div>


            <?php else: ?>


                <!-- ==================================
                     ADDRESS CARDS
                ================================== -->

                <div class="row g-4">

                    <?php foreach ($addresses as $address): ?>

                        <?php

                        $addressId = (int) $address['id'];

                        $isDefault =
                            (int) $address['is_default'] === 1;

                        ?>

                        <div class="col-md-6 col-xl-4">

                            <div class="customer-address-card
                                        <?= $isDefault
                                            ? 'default'
                                            : '' ?>">


                                <!-- Address Header -->

                                <div class="customer-address-header">

                                    <div class="customer-address-icon">

                                        <i class="bi bi-geo-alt"></i>

                                    </div>

                                    <?php if ($isDefault): ?>

                                        <span class="customer-address-default-badge">

                                            <i class="bi bi-check-circle me-1"></i>

                                            Default Address

                                        </span>

                                    <?php endif; ?>

                                </div>


                                <!-- Recipient Name -->

                                <h5 class="customer-address-name">

                                    <?= customerEscape(
                                        $address['recipient']
                                    ) ?>

                                </h5>


                                <!-- Complete Address -->

                                <div class="customer-address-text">

                                    <?= nl2br(customerEscape(
                                        $address['address_line']
                                    )) ?>

                                    <br>

                                    <?= customerEscape(
                                        $address['city']
                                    ) ?>,

                                    <?= customerEscape(
                                        $address['state']
                                    ) ?>

                                    <br>

                                    PIN:
                                    <?= customerEscape(
                                        $address['pin_code']
                                    ) ?>

                                    <br>

                                    India

                                </div>


                                <!-- Mobile Number -->

                                <div class="customer-address-mobile">

                                    <i class="bi bi-telephone"></i>

                                    +91

                                    <?= customerEscape(
                                        $address['mobile']
                                    ) ?>

                                </div>


                                <!-- Address Actions -->

                                <div class="customer-address-actions">


                                    <!-- Edit Address -->

                                    <a href="<?= customerEscape(
                                                    customerUrl(
                                                        'addresses/edit.php?id='
                                                            . $addressId
                                                    )
                                                ) ?>"
                                        class="customer-btn-outline">

                                        <i class="bi bi-pencil-square"></i>

                                        Edit

                                    </a>


                                    <!-- Set Default Address -->

                                    <?php if (!$isDefault): ?>

                                        <form method="POST"
                                            action="<?= customerEscape(
                                                        customerUrl(
                                                            'addresses/action.php'
                                                        )
                                                    ) ?>">

                                            <?= customerCsrfField() ?>

                                            <input type="hidden"
                                                name="action"
                                                value="set_default">

                                            <input type="hidden"
                                                name="address_id"
                                                value="<?= $addressId ?>">

                                            <button type="submit"
                                                class="customer-btn-outline">

                                                <i class="bi bi-check-circle"></i>

                                                Set Default

                                            </button>

                                        </form>

                                    <?php endif; ?>


                                    <!-- Delete Address -->

                                    <form method="POST"
                                        action="<?= customerEscape(
                                                    customerUrl(
                                                        'addresses/action.php'
                                                    )
                                                ) ?>"
                                        onsubmit="return confirm(
                                              'Are you sure you want to delete this address?'
                                          );">

                                        <?= customerCsrfField() ?>

                                        <input type="hidden"
                                            name="action"
                                            value="delete">

                                        <input type="hidden"
                                            name="address_id"
                                            value="<?= $addressId ?>">

                                        <button type="submit"
                                            class="customer-btn-danger">

                                            <i class="bi bi-trash"></i>

                                            Delete

                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>


                    <!-- ==================================
                         ADD NEW ADDRESS CARD
                    ================================== -->

                    <div class="col-md-6 col-xl-4">

                        <a href="<?= customerEscape(
                                        customerUrl('addresses/add.php')
                                    ) ?>"
                            class="customer-add-address-card">

                            <i class="bi bi-plus-circle"></i>

                            <h5>Add New Address</h5>

                            <p>

                                Add another delivery address
                                to your account.

                            </p>

                        </a>

                    </div>

                </div>

            <?php endif; ?>

        <?php endif; ?>

    </main>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>