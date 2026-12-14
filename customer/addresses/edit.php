<?php

declare(strict_types=1);


/* ==================================================
   CUSTOMER AUTHENTICATION
================================================== */

require_once __DIR__ . '/../includes/auth.php';


/* ==================================================
   PAGE CONFIGURATION
================================================== */

$pageTitle = 'Edit Address';

$pageDescription =
    'Update your saved delivery address.';

$activeMenu = 'addresses';

$bodyClass = 'customer-page customer-addresses-page';


/* ==================================================
   VALIDATE ADDRESS ID
================================================== */

$addressId = filter_var(
    $_GET['id'] ?? null,
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 1
        ]
    ]
);

if ($addressId === false || $addressId === null) {

    customerSetFlash(
        'Invalid address selected.',
        'danger'
    );

    customerRedirect('addresses/list.php');
}


/* ==================================================
   INITIALIZE VARIABLES
================================================== */

$errors = [];


/* ==================================================
   FETCH EXISTING ADDRESS
================================================== */

try {

    $address = customerQuery(
        "SELECT
            id,
            recipient,
            mobile,
            address_line,
            city,
            state,
            pin_code,
            is_default
         FROM customer_addresses
         WHERE id = ?
           AND user_id = ?
         LIMIT 1",
        [
            $addressId,
            $customerId
        ]
    )->fetch(PDO::FETCH_ASSOC);

    if (!$address) {

        customerSetFlash(
            'Address not found.',
            'danger'
        );

        customerRedirect('addresses/list.php');
    }
} catch (Throwable $e) {

    error_log(
        'Customer fetch address error: '
            . $e->getMessage()
    );

    customerSetFlash(
        'Unable to load the selected address.',
        'danger'
    );

    customerRedirect('addresses/list.php');
}


/* ==================================================
   POPULATE FORM VARIABLES
================================================== */

$recipient = (string) $address['recipient'];

$mobile = (string) $address['mobile'];

$addressLine = (string) $address['address_line'];

$city = (string) $address['city'];

$state = (string) $address['state'];

$pinCode = (string) $address['pin_code'];

$wasDefault =
    (int) $address['is_default'] === 1;

$isDefault = $wasDefault;


/* ==================================================
   INDIAN STATES AND UNION TERRITORIES
================================================== */

$indianStates = [

    'Andaman and Nicobar Islands',
    'Andhra Pradesh',
    'Arunachal Pradesh',
    'Assam',
    'Bihar',
    'Chandigarh',
    'Chhattisgarh',
    'Dadra and Nagar Haveli and Daman and Diu',
    'Delhi',
    'Goa',
    'Gujarat',
    'Haryana',
    'Himachal Pradesh',
    'Jammu and Kashmir',
    'Jharkhand',
    'Karnataka',
    'Kerala',
    'Ladakh',
    'Lakshadweep',
    'Madhya Pradesh',
    'Maharashtra',
    'Manipur',
    'Meghalaya',
    'Mizoram',
    'Nagaland',
    'Odisha',
    'Puducherry',
    'Punjab',
    'Rajasthan',
    'Sikkim',
    'Tamil Nadu',
    'Telangana',
    'Tripura',
    'Uttar Pradesh',
    'Uttarakhand',
    'West Bengal'

];


/* ==================================================
   HANDLE UPDATE REQUEST
================================================== */

if (customerIsPost()) {

    customerVerifyCsrf();


    /* ==============================================
       READ FORM DATA
    ============================================== */

    $recipient = customerPost('recipient');

    $mobile = customerPost('mobile');

    $addressLine = customerPost('address_line');

    $city = customerPost('city');

    $state = customerPost('state');

    $pinCode = customerPost('pin_code');

    $isDefault =
        $wasDefault ||
        ($_POST['is_default'] ?? '') === '1';


    /* ==============================================
       VALIDATE RECIPIENT
    ============================================== */

    if (!customerValidName($recipient)) {

        $errors[] =
            'Please enter a valid recipient name.';
    }


    /* ==============================================
       VALIDATE MOBILE NUMBER
    ============================================== */

    if (!customerValidMobile($mobile)) {

        $errors[] =
            'Please enter a valid 10-digit mobile number.';
    }


    /* ==============================================
       VALIDATE ADDRESS
    ============================================== */

    if (
        mb_strlen($addressLine, 'UTF-8') < 5 ||
        mb_strlen($addressLine, 'UTF-8') > 255
    ) {

        $errors[] =
            'Address must contain between '
            . '5 and 255 characters.';
    }


    /* ==============================================
       VALIDATE CITY
    ============================================== */

    if (
        mb_strlen($city, 'UTF-8') < 2 ||
        mb_strlen($city, 'UTF-8') > 100
    ) {

        $errors[] =
            'Please enter a valid city or town.';
    }


    /* ==============================================
       VALIDATE STATE
    ============================================== */

    if (!in_array($state, $indianStates, true)) {

        $errors[] =
            'Please select a valid state.';
    }


    /* ==============================================
       VALIDATE PIN CODE
    ============================================== */

    if (!customerValidPinCode($pinCode)) {

        $errors[] =
            'Please enter a valid 6-digit PIN code.';
    }


    /* ==============================================
       UPDATE ADDRESS
    ============================================== */

    if (empty($errors)) {

        $pdo = customerDb();

        try {

            $pdo->beginTransaction();


            /* ======================================
               LOCK CUSTOMER RECORD
            ====================================== */

            $lockedCustomer = customerQuery(
                "SELECT id
                 FROM users
                 WHERE id = ?
                   AND status = 'active'
                 FOR UPDATE",
                [$customerId]
            )->fetch(PDO::FETCH_ASSOC);

            if (!$lockedCustomer) {

                throw new RuntimeException(
                    'Customer account is unavailable.'
                );
            }


            /* ======================================
               REVALIDATE ADDRESS OWNERSHIP
            ====================================== */

            $currentAddress = customerQuery(
                "SELECT id, is_default
                 FROM customer_addresses
                 WHERE id = ?
                   AND user_id = ?
                 FOR UPDATE",
                [
                    $addressId,
                    $customerId
                ]
            )->fetch(PDO::FETCH_ASSOC);

            if (!$currentAddress) {

                $pdo->rollBack();

                customerSetFlash(
                    'Address no longer exists.',
                    'danger'
                );

                customerRedirect(
                    'addresses/list.php'
                );
            }


            /* ======================================
               PRESERVE CURRENT DEFAULT ADDRESS
            ====================================== */

            $isDefault =
                (int) $currentAddress['is_default'] === 1 ||
                ($_POST['is_default'] ?? '') === '1';


            /* ======================================
               ENSURE DEFAULT ADDRESS EXISTS
            ====================================== */

            $defaultAddressCount = (int) customerQuery(
                "SELECT COUNT(*)
                 FROM customer_addresses
                 WHERE user_id = ?
                   AND is_default = 1",
                [$customerId]
            )->fetchColumn();

            if ($defaultAddressCount === 0) {

                $isDefault = true;
            }


            /* ======================================
               REMOVE PREVIOUS DEFAULT
            ====================================== */

            if ($isDefault) {

                customerQuery(
                    "UPDATE customer_addresses
                     SET is_default = 0
                     WHERE user_id = ?",
                    [$customerId]
                );
            }


            /* ======================================
               UPDATE SELECTED ADDRESS
            ====================================== */

            customerQuery(
                "UPDATE customer_addresses
                 SET
                    recipient = ?,
                    mobile = ?,
                    address_line = ?,
                    city = ?,
                    state = ?,
                    pin_code = ?,
                    is_default = ?
                 WHERE id = ?
                   AND user_id = ?",
                [
                    $recipient,
                    $mobile,
                    $addressLine,
                    $city,
                    $state,
                    $pinCode,
                    $isDefault ? 1 : 0,
                    $addressId,
                    $customerId
                ]
            );


            /* ======================================
               COMMIT TRANSACTION
            ====================================== */

            $pdo->commit();


            /* ======================================
               SUCCESS MESSAGE
            ====================================== */

            customerSetFlash(
                'Your address has been updated successfully.',
                'success'
            );

            customerRedirect(
                'addresses/list.php'
            );
        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {

                $pdo->rollBack();
            }

            error_log(
                'Customer edit address error: '
                    . $e->getMessage()
            );

            $errors[] =
                'Unable to update your address. '
                . 'Please try again later.';
        }
    }
}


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


        <!-- ==========================================
             PAGE HEADING
        ========================================== -->

        <div class="customer-page-heading">

            <div>

                <h1>Edit Address</h1>

                <p>

                    Update your saved delivery address.

                </p>

            </div>

            <a href="<?= customerEscape(
                            customerUrl('addresses/list.php')
                        ) ?>"
                class="customer-btn-outline">

                <i class="bi bi-arrow-left"></i>

                Back to Addresses

            </a>

        </div>


        <?php customerShowFlash(); ?>

        <?php customerShowErrors($errors); ?>


        <div class="row g-4">


            <!-- ======================================
                 EDIT ADDRESS FORM
            ====================================== -->

            <div class="col-xl-8">

                <div class="customer-card">

                    <div class="customer-card-header">

                        <div>

                            <h4>

                                <i class="bi bi-pencil-square me-2"></i>

                                Edit Delivery Address

                            </h4>

                            <p class="text-muted small mb-0 mt-2">

                                Update the required information.

                            </p>

                        </div>

                        <?php if ($wasDefault): ?>

                            <span class="customer-address-default-badge">

                                <i class="bi bi-check-circle me-1"></i>

                                Default Address

                            </span>

                        <?php endif; ?>

                    </div>


                    <form method="POST"
                        id="customerEditAddressForm"
                        action="<?= customerEscape(
                                    customerUrl(
                                        'addresses/edit.php?id='
                                            . $addressId
                                    )
                                ) ?>">

                        <?= customerCsrfField() ?>


                        <!-- Contact Information -->

                        <h6 class="mb-3">

                            Contact Information

                        </h6>

                        <div class="row g-3 mb-4">


                            <!-- Recipient Name -->

                            <div class="col-md-6">

                                <label for="recipient"
                                    class="form-label">

                                    Recipient Name

                                    <span class="customer-required">*</span>

                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="recipient"
                                    name="recipient"
                                    maxlength="100"
                                    minlength="2"
                                    autocomplete="name"
                                    value="<?= customerEscape(
                                                $recipient
                                            ) ?>"
                                    required>

                            </div>


                            <!-- Mobile Number -->

                            <div class="col-md-6">

                                <label for="mobile"
                                    class="form-label">

                                    Mobile Number

                                    <span class="customer-required">*</span>

                                </label>

                                <input type="tel"
                                    class="form-control"
                                    id="mobile"
                                    name="mobile"
                                    maxlength="10"
                                    minlength="10"
                                    pattern="[6-9][0-9]{9}"
                                    inputmode="numeric"
                                    autocomplete="tel-national"
                                    value="<?= customerEscape(
                                                $mobile
                                            ) ?>"
                                    required>

                            </div>

                        </div>


                        <hr class="my-4">


                        <!-- Address Information -->

                        <h6 class="mb-3">

                            Address Information

                        </h6>

                        <div class="row g-3">


                            <!-- Complete Address -->

                            <div class="col-12">

                                <label for="address_line"
                                    class="form-label">

                                    Complete Address

                                    <span class="customer-required">*</span>

                                </label>

                                <textarea class="form-control"
                                    id="address_line"
                                    name="address_line"
                                    rows="4"
                                    minlength="5"
                                    maxlength="255"
                                    autocomplete="street-address"
                                    required><?= customerEscape(
                                                    $addressLine
                                                ) ?></textarea>

                            </div>


                            <!-- City -->

                            <div class="col-md-6">

                                <label for="city"
                                    class="form-label">

                                    City / Town

                                    <span class="customer-required">*</span>

                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="city"
                                    name="city"
                                    maxlength="100"
                                    minlength="2"
                                    autocomplete="address-level2"
                                    value="<?= customerEscape(
                                                $city
                                            ) ?>"
                                    required>

                            </div>


                            <!-- State -->

                            <div class="col-md-6">

                                <label for="state"
                                    class="form-label">

                                    State

                                    <span class="customer-required">*</span>

                                </label>

                                <select class="form-select"
                                    id="state"
                                    name="state"
                                    autocomplete="address-level1"
                                    required>

                                    <option value="">

                                        Select State

                                    </option>

                                    <?php foreach (
                                        $indianStates as $stateName
                                    ): ?>

                                        <option value="<?= customerEscape(
                                                            $stateName
                                                        ) ?>"
                                            <?= $state === $stateName
                                                ? 'selected'
                                                : '' ?>>

                                            <?= customerEscape(
                                                $stateName
                                            ) ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>


                            <!-- PIN Code -->

                            <div class="col-md-6">

                                <label for="pin_code"
                                    class="form-label">

                                    PIN Code

                                    <span class="customer-required">*</span>

                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="pin_code"
                                    name="pin_code"
                                    maxlength="6"
                                    minlength="6"
                                    pattern="[1-9][0-9]{5}"
                                    inputmode="numeric"
                                    autocomplete="postal-code"
                                    value="<?= customerEscape(
                                                $pinCode
                                            ) ?>"
                                    required>

                            </div>


                            <!-- Country -->

                            <div class="col-md-6">

                                <label class="form-label">

                                    Country

                                </label>

                                <input type="text"
                                    class="form-control"
                                    value="India"
                                    readonly>

                            </div>

                        </div>


                        <hr class="my-4">


                        <!-- Default Address -->

                        <div class="form-check mb-4">

                            <input type="checkbox"
                                class="form-check-input"
                                id="is_default"
                                name="is_default"
                                value="1"
                                <?= $isDefault
                                    ? 'checked'
                                    : '' ?>
                                <?= $wasDefault
                                    ? 'disabled'
                                    : '' ?>>

                            <label class="form-check-label"
                                for="is_default">

                                Set as my default delivery address

                            </label>

                            <?php if ($wasDefault): ?>

                                <div class="form-text">

                                    This is your current default
                                    address. To change it, select
                                    another address as default
                                    from My Addresses.

                                </div>

                            <?php endif; ?>

                        </div>


                        <!-- Form Buttons -->

                        <div class="d-flex
                                    flex-wrap
                                    gap-3">

                            <button type="submit"
                                class="customer-btn-primary">

                                <i class="bi bi-check-lg"></i>

                                Update Address

                            </button>

                            <a href="<?= customerEscape(
                                            customerUrl('addresses/list.php')
                                        ) ?>"
                                class="customer-btn-outline">

                                Cancel

                            </a>

                        </div>

                    </form>

                </div>

            </div>


            <!-- ======================================
                 CURRENT ADDRESS PREVIEW
            ====================================== -->

            <div class="col-xl-4">

                <div class="customer-card mb-4">

                    <div class="customer-card-header">

                        <h4>

                            <i class="bi bi-geo-alt me-2"></i>

                            Saved Address

                        </h4>

                    </div>

                    <h5 class="customer-address-name">

                        <?= customerEscape(
                            $address['recipient']
                        ) ?>

                    </h5>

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

                    <div class="customer-address-mobile mb-0">

                        <i class="bi bi-telephone"></i>

                        +91

                        <?= customerEscape(
                            $address['mobile']
                        ) ?>

                    </div>

                </div>


                <!-- Important Information -->

                <div class="customer-card">

                    <div class="customer-card-header">

                        <h4>

                            <i class="bi bi-info-circle me-2"></i>

                            Important Information

                        </h4>

                    </div>

                    <p class="customer-section-description mb-0">

                        Changes to this address will be used
                        for future purchases and rental bookings.

                        Always verify your delivery details
                        before placing an order.

                    </p>

                </div>

            </div>

        </div>

    </main>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>