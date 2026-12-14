<?php

declare(strict_types=1);


/* ==================================================
   CUSTOMER AUTHENTICATION
================================================== */

require_once __DIR__ . '/../includes/auth.php';


/* ==================================================
   PAGE CONFIGURATION
================================================== */

$pageTitle = 'Add New Address';

$pageDescription =
    'Add a new delivery address to your account.';

$activeMenu = 'addresses';

$bodyClass = 'customer-page customer-addresses-page';


/* ==================================================
   INITIALIZE FORM VARIABLES
================================================== */

$errors = [];

$recipient = $customerName;

$mobile = $customerMobile;

$addressLine = '';

$city = '';

$state = '';

$pinCode = '';

$isDefault = false;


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
   HANDLE ADD ADDRESS REQUEST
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
       SAVE ADDRESS
    ============================================== */

    if (empty($errors)) {

        $pdo = customerDb();

        try {

            $pdo->beginTransaction();


            /* ======================================
               LOCK CUSTOMER RECORD

               Prevent simultaneous address requests
               from creating multiple defaults.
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
               CHECK EXISTING ADDRESSES
            ====================================== */

            $existingAddressCount = (int) customerQuery(
                "SELECT COUNT(*)
                 FROM customer_addresses
                 WHERE user_id = ?",
                [$customerId]
            )->fetchColumn();


            /* ======================================
               CHECK EXISTING DEFAULT ADDRESS
            ====================================== */

            $defaultAddressCount = (int) customerQuery(
                "SELECT COUNT(*)
                 FROM customer_addresses
                 WHERE user_id = ?
                   AND is_default = 1",
                [$customerId]
            )->fetchColumn();


            /* ======================================
               FIRST ADDRESS IS ALWAYS DEFAULT
            ====================================== */

            if (
                $existingAddressCount === 0 ||
                $defaultAddressCount === 0
            ) {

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
               INSERT NEW ADDRESS
            ====================================== */

            customerQuery(
                "INSERT INTO customer_addresses (
                    user_id,
                    recipient,
                    mobile,
                    address_line,
                    city,
                    state,
                    pin_code,
                    is_default
                 ) VALUES (
                    ?, ?, ?, ?, ?, ?, ?, ?
                 )",
                [
                    $customerId,
                    $recipient,
                    $mobile,
                    $addressLine,
                    $city,
                    $state,
                    $pinCode,
                    $isDefault ? 1 : 0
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
                'Your new address has been added successfully.',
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
                'Customer add address error: '
                    . $e->getMessage()
            );

            $errors[] =
                'Unable to save your address. '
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

                <h1>Add New Address</h1>

                <p>

                    Enter your delivery address details.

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
                 ADDRESS FORM
            ====================================== -->

            <div class="col-xl-8">

                <div class="customer-card">

                    <div class="customer-card-header">

                        <div>

                            <h4>

                                <i class="bi bi-geo-alt me-2"></i>

                                Delivery Address

                            </h4>

                            <p class="text-muted small mb-0 mt-2">

                                Fields marked with * are required.

                            </p>

                        </div>

                    </div>


                    <form method="POST"
                        id="customerAddAddressForm"
                        action="<?= customerEscape(
                                    customerUrl('addresses/add.php')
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
                                    placeholder="Enter recipient name"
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
                                    placeholder="Enter mobile number"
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
                                    placeholder="House / Flat No., Building, Street, Area and Landmark"
                                    required><?= customerEscape(
                                                    $addressLine
                                                ) ?></textarea>

                                <div class="form-text">

                                    Include house number,
                                    street, area and landmark.

                                </div>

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
                                    placeholder="Enter city or town"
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
                                    placeholder="Enter 6-digit PIN code"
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
                                    : '' ?>>

                            <label class="form-check-label"
                                for="is_default">

                                Set as my default delivery address

                            </label>

                        </div>


                        <!-- Form Buttons -->

                        <div class="d-flex
                                    flex-wrap
                                    gap-3">

                            <button type="submit"
                                class="customer-btn-primary">

                                <i class="bi bi-check-lg"></i>

                                Save Address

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
                 ADDRESS GUIDELINES
            ====================================== -->

            <div class="col-xl-4">

                <div class="customer-card mb-4">

                    <div class="customer-card-header">

                        <h4>

                            <i class="bi bi-info-circle me-2"></i>

                            Address Guidelines

                        </h4>

                    </div>

                    <div class="customer-section-description">

                        <p>

                            <i class="bi bi-check-circle
                                      text-success me-2"></i>

                            Enter the complete name of the
                            person receiving the delivery.

                        </p>

                        <p>

                            <i class="bi bi-check-circle
                                      text-success me-2"></i>

                            Provide an active mobile number
                            for delivery communication.

                        </p>

                        <p>

                            <i class="bi bi-check-circle
                                      text-success me-2"></i>

                            Include your house number,
                            building name and street.

                        </p>

                        <p>

                            <i class="bi bi-check-circle
                                      text-success me-2"></i>

                            Add a nearby landmark to help
                            locate your address.

                        </p>

                        <p class="mb-0">

                            <i class="bi bi-check-circle
                                      text-success me-2"></i>

                            Verify your city, state
                            and PIN code.

                        </p>

                    </div>

                </div>


                <!-- Default Address Information -->

                <div class="customer-card">

                    <div class="d-flex
                                align-items-center
                                gap-3 mb-3">

                        <div class="customer-quick-action-icon">

                            <i class="bi bi-star"></i>

                        </div>

                        <h6 class="mb-0">

                            Default Address

                        </h6>

                    </div>

                    <p class="customer-section-description mb-0">

                        Your first saved address automatically
                        becomes your default delivery address.

                        You can change your default address
                        at any time from My Addresses.

                    </p>

                </div>

            </div>

        </div>

    </main>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>