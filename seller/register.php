<?php

require_once __DIR__ . '/../config/config.php';
require_once ROOT_PATH . '/includes/session.php';
require_once ROOT_PATH . '/config/database.php';

$pageTitle = 'Become a Seller';

$pageDescription = 'Become a seller on Cloth On Rent
and start earning by selling or renting your clothes.';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];
$success = false;

// Initialize form fields
$name = '';
$email = '';
$mobile = '';
$sellerType = 'individual';
$businessName = '';
$city = '';
$state = '';
$pinCode = '';

// Indian states and union territories
$states = [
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

// Helper functions
function sellerEscape(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function sellerPost(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}


// ==========================================
// PROCESS SELLER REGISTRATION
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = sellerPost('name');
    $email = strtolower(sellerPost('email'));
    $mobile = sellerPost('mobile');
    $sellerType = sellerPost('seller_type');
    $businessName = sellerPost('business_name');
    $city = sellerPost('city');
    $state = sellerPost('state');
    $pinCode = sellerPost('pin_code');

    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $password = is_string($password) ? $password : '';
    $confirmPassword = is_string($confirmPassword)
        ? $confirmPassword : '';

    $termsAccepted = sellerPost('terms') === '1';

    $csrfToken = sellerPost('csrf_token');


    // ======================================
    // SERVER-SIDE VALIDATION
    // ======================================

    if (
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $csrfToken)
    ) {
        $errors[] = 'Invalid request. Please refresh the page.';
    }

    if (strlen($name) < 2 || strlen($name) > 100) {
        $errors[] = 'Please enter a valid full name.';
    }

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 150
    ) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (!preg_match('/^[6-9][0-9]{9}$/', $mobile)) {
        $errors[] = 'Please enter a valid 10-digit mobile number.';
    }

    if (!in_array(
        $sellerType,
        ['individual', 'business'],
        true
    )) {
        $errors[] = 'Please select a valid seller type.';
    }

    if ($sellerType === 'business' && empty($businessName)) {
        $errors[] = 'Please enter your business name.';
    }

    if (strlen($businessName) > 150) {
        $errors[] = 'Business name is too long.';
    }

    if (empty($city) || strlen($city) > 100) {
        $errors[] = 'Please enter a valid city.';
    }

    if (!in_array($state, $states, true)) {
        $errors[] = 'Please select your state.';
    }

    if (!preg_match('/^[1-9][0-9]{5}$/', $pinCode)) {
        $errors[] = 'Please enter a valid 6-digit PIN code.';
    }

    if (strlen($password) < 8 || strlen($password) > 72) {
        $errors[] = 'Password must contain 8 to 72 bytes.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Password and confirm password do not match.';
    }

    if (!$termsAccepted) {
        $errors[] = 'Please accept the Terms and Conditions.';
    }


    // ======================================
    // DATABASE OPERATIONS
    // ======================================

    if (empty($errors)) {

        try {

            // Check existing email or mobile

            $checkUser = $pdo->prepare(
                "SELECT id
                 FROM users
                 WHERE email = :email
                    OR mobile = :mobile
                 LIMIT 1"
            );

            $checkUser->execute([
                'email' => $email,
                'mobile' => $mobile
            ]);

            if ($checkUser->fetch()) {

                $errors[] = 'An account already exists with
                             this email or mobile number.
                             Please log in.';
            } else {

                $pdo->beginTransaction();


                // Create user account

                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $insertUser = $pdo->prepare(
                    "INSERT INTO users (
                        name,
                        email,
                        mobile,
                        password_hash,
                        status
                    ) VALUES (
                        :name,
                        :email,
                        :mobile,
                        :password_hash,
                        'active'
                    )"
                );

                $insertUser->execute([
                    'name' => $name,
                    'email' => $email,
                    'mobile' => $mobile,
                    'password_hash' => $passwordHash
                ]);

                $userId = $pdo->lastInsertId();


                // Get seller role

                $roleQuery = $pdo->prepare(
                    "SELECT id
                     FROM roles
                     WHERE role_name = :role_name
                     LIMIT 1"
                );

                $roleQuery->execute([
                    'role_name' => 'SELLER'
                ]);

                $roleId = $roleQuery->fetchColumn();

                if (!$roleId) {
                    throw new RuntimeException(
                        'Seller role is not configured.'
                    );
                }


                // Assign seller role

                $assignRole = $pdo->prepare(
                    "INSERT INTO user_roles (
                        user_id,
                        role_id
                    ) VALUES (
                        :user_id,
                        :role_id
                    )"
                );

                $assignRole->execute([
                    'user_id' => $userId,
                    'role_id' => $roleId
                ]);


                // Generate unique seller code
                // Example: SLR00000001

                $sellerCode = 'SLR' . str_pad(
                    $userId,
                    8,
                    '0',
                    STR_PAD_LEFT
                );


                // Create seller profile

                $insertSeller = $pdo->prepare(
                    "INSERT INTO seller_profiles (
                        user_id,
                        seller_code,
                        seller_type,
                        business_name,
                        city,
                        state,
                        pin_code,
                        verification_status,
                        status
                    ) VALUES (
                        :user_id,
                        :seller_code,
                        :seller_type,
                        :business_name,
                        :city,
                        :state,
                        :pin_code,
                        'pending',
                        'active'
                    )"
                );

                $insertSeller->execute([
                    'user_id' => $userId,
                    'seller_code' => $sellerCode,
                    'seller_type' => $sellerType,
                    'business_name' =>
                    $sellerType === 'business'
                        ? $businessName
                        : null,
                    'city' => $city,
                    'state' => $state,
                    'pin_code' => $pinCode
                ]);


                // Commit transaction

                $pdo->commit();

                $_SESSION['seller_registration_success'] = true;

                $_SESSION['csrf_token'] = bin2hex(
                    random_bytes(32)
                );

                // Prevent duplicate form submission
                header(
                    'Location: ' .
                        BASE_URL .
                        'seller/register.php'
                );

                exit;
            }
        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());

            if (
                $e instanceof PDOException &&
                ($e->errorInfo[1] ?? null) === 1062
            ) {
                $errors[] = 'An account already exists
                             with these details.';
            } else {
                $errors[] = 'Registration failed.
                             Please try again later.';
            }
        }
    }
}


// Registration success message

if (!empty($_SESSION['seller_registration_success'])) {

    $success = true;

    unset($_SESSION['seller_registration_success']);
}


// Include common website layout

require_once ROOT_PATH . '/includes/header.php';
?>
<link rel="stylesheet" href="<?= htmlspecialchars(
    rtrim(BASE_URL, '/') . '/assets/css/seller-auth.css?v=' .
    filemtime(ROOT_PATH . '/assets/css/seller-auth.css'),
    ENT_QUOTES, 'UTF-8'
) ?>">
<?php
require_once ROOT_PATH . '/includes/navbar.php';

?>


<main class="seller-register-page">

    <div class="container py-5">

        <div class="seller-register-card">

            <div class="row g-0">


                <!-- =========================
                     LEFT INFORMATION PANEL
                ========================== -->

                <div class="col-lg-5">

                    <div class="seller-info-panel">

                        <span class="seller-info-label">

                            BECOME A SELLER

                        </span>

                        <h1>

                            Turn Your Wardrobe
                            Into Income.

                        </h1>

                        <p class="seller-info-description">

                            Join our fashion marketplace
                            and start earning by selling
                            or renting your clothes directly
                            to customers.

                        </p>


                        <div class="seller-benefits">


                            <div class="seller-benefit-item">

                                <div class="seller-benefit-icon">

                                    <i class="bi bi-wallet2"></i>

                                </div>

                                <div>

                                    <h5>Earn Extra Income</h5>

                                    <p>
                                        Make money from your
                                        unused clothes.
                                    </p>

                                </div>

                            </div>


                            <div class="seller-benefit-item">

                                <div class="seller-benefit-icon">

                                    <i class="bi bi-bag-check"></i>

                                </div>

                                <div>

                                    <h5>Sell or Rent</h5>

                                    <p>
                                        Choose how you want
                                        to list your outfits.
                                    </p>

                                </div>

                            </div>


                            <div class="seller-benefit-item">

                                <div class="seller-benefit-icon">

                                    <i class="bi bi-sliders"></i>

                                </div>

                                <div>

                                    <h5>Complete Control</h5>

                                    <p>
                                        Manage your products,
                                        pricing and availability.
                                    </p>

                                </div>

                            </div>


                            <div class="seller-benefit-item">

                                <div class="seller-benefit-icon">

                                    <i class="bi bi-people"></i>

                                </div>

                                <div>

                                    <h5>Reach More Customers</h5>

                                    <p>
                                        Connect directly with
                                        clothing lovers.
                                    </p>

                                </div>

                            </div>


                            <div class="seller-benefit-item">

                                <div class="seller-benefit-icon">

                                    <i class="bi bi-person-check"></i>

                                </div>

                                <div>

                                    <h5>Easy Registration</h5>

                                    <p>
                                        Create your seller
                                        account in a few steps.
                                    </p>

                                </div>

                            </div>

                        </div>


                        <div class="seller-info-bottom">

                            <i class="bi bi-stars"></i>

                            Your clothes deserve
                            a second life.

                        </div>

                    </div>

                </div>


                <!-- =========================
                     REGISTRATION FORM
                ========================== -->

                <div class="col-lg-7">

                    <div class="seller-form-panel">


                        <?php if ($success): ?>


                            <!-- Success Message -->

                            <div class="seller-success-panel">

                                <div class="seller-success-icon">

                                    <i class="bi bi-check-lg"></i>

                                </div>

                                <h2>

                                    Registration Successful!

                                </h2>

                                <p>

                                    Your seller account has
                                    been created successfully.

                                    Seller verification is pending.

                                </p>

                                <a href="<?= BASE_URL ?>seller/login.php"
                                    class="btn seller-register-btn">

                                    Login to Seller Account

                                    <i class="bi bi-arrow-right ms-2"></i>

                                </a>

                                <a href="<?= BASE_URL ?>"
                                    class="seller-back-home">

                                    Back to Homepage

                                </a>

                            </div>


                        <?php else: ?>


                            <div class="seller-form-heading">

                                <h2>Create Seller Account</h2>

                                <p>

                                    Start your journey with
                                    Cloth On Rent.

                                </p>

                            </div>


                            <!-- Validation Errors -->

                            <?php if (!empty($errors)): ?>

                                <div class="alert alert-danger">

                                    <ul class="mb-0 ps-3">

                                        <?php foreach ($errors as $error): ?>

                                            <li>

                                                <?= sellerEscape($error) ?>

                                            </li>

                                        <?php endforeach; ?>

                                    </ul>

                                </div>

                            <?php endif; ?>


                            <form method="POST"
                                action="<?= BASE_URL ?>seller/register.php"
                                id="sellerRegisterForm">

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= sellerEscape(
                                                $_SESSION['csrf_token']
                                            ) ?>">


                                <div class="row g-3">


                                    <!-- Full Name -->

                                    <div class="col-12">

                                        <label for="name"
                                            class="seller-form-label">

                                            Full Name
                                            <span>*</span>

                                        </label>

                                        <div class="input-group">

                                            <span class="input-group-text">

                                                <i class="bi bi-person"></i>

                                            </span>

                                            <input
                                                type="text"
                                                name="name"
                                                id="name"
                                                class="form-control"
                                                placeholder="Enter your full name"
                                                maxlength="100"
                                                autocomplete="name"
                                                value="<?= sellerEscape($name) ?>"
                                                required>

                                        </div>

                                    </div>


                                    <!-- Email Address -->

                                    <div class="col-md-6">

                                        <label for="email"
                                            class="seller-form-label">

                                            Email Address
                                            <span>*</span>

                                        </label>

                                        <div class="input-group">

                                            <span class="input-group-text">

                                                <i class="bi bi-envelope"></i>

                                            </span>

                                            <input
                                                type="email"
                                                name="email"
                                                id="email"
                                                class="form-control"
                                                placeholder="Enter email"
                                                maxlength="150"
                                                autocomplete="email"
                                                value="<?= sellerEscape($email) ?>"
                                                required>

                                        </div>

                                    </div>


                                    <!-- Mobile Number -->

                                    <div class="col-md-6">

                                        <label for="mobile"
                                            class="seller-form-label">

                                            Mobile Number
                                            <span>*</span>

                                        </label>

                                        <div class="input-group">

                                            <span class="input-group-text">

                                                +91

                                            </span>

                                            <input
                                                type="tel"
                                                name="mobile"
                                                id="mobile"
                                                class="form-control"
                                                placeholder="Mobile number"
                                                maxlength="10"
                                                inputmode="numeric"
                                                autocomplete="tel-national"
                                                pattern="[6-9][0-9]{9}"
                                                value="<?= sellerEscape($mobile) ?>"
                                                required>

                                        </div>

                                    </div>


                                    <!-- Seller Type -->

                                    <div class="col-12">

                                        <label for="seller_type"
                                            class="seller-form-label">

                                            Seller Type
                                            <span>*</span>

                                        </label>

                                        <select
                                            name="seller_type"
                                            id="seller_type"
                                            class="form-select"
                                            required>

                                            <option
                                                value="individual"
                                                <?= $sellerType === 'individual'
                                                    ? 'selected' : '' ?>>

                                                Individual Clothing Owner

                                            </option>

                                            <option
                                                value="business"
                                                <?= $sellerType === 'business'
                                                    ? 'selected' : '' ?>>

                                                Business / Clothing Store

                                            </option>

                                        </select>

                                    </div>


                                    <!-- Business Name -->

                                    <div class="col-12"
                                        id="businessNameContainer"
                                        <?= $sellerType !== 'business'
                                            ? 'hidden' : '' ?>>

                                        <label for="business_name"
                                            class="seller-form-label">

                                            Business Name
                                            <span>*</span>

                                        </label>

                                        <input
                                            type="text"
                                            name="business_name"
                                            id="business_name"
                                            class="form-control"
                                            placeholder="Enter business name"
                                            maxlength="150"
                                            value="<?= sellerEscape(
                                                        $businessName
                                                    ) ?>">

                                    </div>


                                    <!-- City -->

                                    <div class="col-md-6">

                                        <label for="city"
                                            class="seller-form-label">

                                            City
                                            <span>*</span>

                                        </label>

                                        <input
                                            type="text"
                                            name="city"
                                            id="city"
                                            class="form-control"
                                            placeholder="Enter your city"
                                            maxlength="100"
                                            value="<?= sellerEscape($city) ?>"
                                            required>

                                    </div>


                                    <!-- State -->

                                    <div class="col-md-6">

                                        <label for="state"
                                            class="seller-form-label">

                                            State
                                            <span>*</span>

                                        </label>

                                        <select
                                            name="state"
                                            id="state"
                                            class="form-select"
                                            required>

                                            <option value="">

                                                Select State

                                            </option>

                                            <?php foreach ($states as $item): ?>

                                                <option
                                                    value="<?= sellerEscape($item) ?>"
                                                    <?= $state === $item
                                                        ? 'selected' : '' ?>>

                                                    <?= sellerEscape($item) ?>

                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                    </div>


                                    <!-- PIN Code -->

                                    <div class="col-12">

                                        <label for="pin_code"
                                            class="seller-form-label">

                                            PIN Code
                                            <span>*</span>

                                        </label>

                                        <input
                                            type="text"
                                            name="pin_code"
                                            id="pin_code"
                                            class="form-control"
                                            placeholder="Enter 6-digit PIN code"
                                            maxlength="6"
                                            inputmode="numeric"
                                            pattern="[1-9][0-9]{5}"
                                            autocomplete="postal-code"
                                            value="<?= sellerEscape($pinCode) ?>"
                                            required>

                                    </div>


                                    <!-- Password -->

                                    <div class="col-md-6">

                                        <label for="password"
                                            class="seller-form-label">

                                            Password
                                            <span>*</span>

                                        </label>

                                        <div class="input-group">

                                            <input
                                                type="password"
                                                name="password"
                                                id="password"
                                                class="form-control"
                                                placeholder="Enter password"
                                                minlength="8"
                                                autocomplete="new-password"
                                                required>

                                            <button
                                                type="button"
                                                class="btn password-toggle"
                                                data-password-target="password"
                                                aria-label="Show password"
                                                aria-pressed="false">

                                                <i class="bi bi-eye"></i>

                                            </button>

                                        </div>

                                        <small class="seller-password-hint">

                                            Minimum 8 characters

                                        </small>

                                    </div>


                                    <!-- Confirm Password -->

                                    <div class="col-md-6">

                                        <label for="confirm_password"
                                            class="seller-form-label">

                                            Confirm Password
                                            <span>*</span>

                                        </label>

                                        <div class="input-group">

                                            <input
                                                type="password"
                                                name="confirm_password"
                                                id="confirm_password"
                                                class="form-control"
                                                placeholder="Confirm password"
                                                minlength="8"
                                                autocomplete="new-password"
                                                required>

                                            <button
                                                type="button"
                                                class="btn password-toggle"
                                                data-password-target="confirm_password"
                                                aria-label="Show password"
                                                aria-pressed="false">

                                                <i class="bi bi-eye"></i>

                                            </button>

                                        </div>

                                    </div>


                                    <!-- Terms and Conditions -->

                                    <div class="col-12">

                                        <div class="form-check seller-terms">

                                            <input
                                                type="checkbox"
                                                name="terms"
                                                value="1"
                                                id="terms"
                                                class="form-check-input"
                                                <?= sellerPost('terms') === '1'
                                                    ? 'checked' : '' ?>
                                                required>

                                            <label
                                                class="form-check-label"
                                                for="terms">

                                                I agree to the

                                                <a href="<?= BASE_URL ?>terms-and-conditions.php"
                                                    target="_blank"
                                                    rel="noopener">

                                                    Terms &amp; Conditions

                                                </a>

                                                and

                                                <a href="<?= BASE_URL ?>privacy-policy.php"
                                                    target="_blank"
                                                    rel="noopener">

                                                    Privacy Policy.

                                                </a>

                                            </label>

                                        </div>

                                    </div>


                                    <!-- Registration Button -->

                                    <div class="col-12">

                                        <button
                                            type="submit"
                                            class="btn seller-register-btn w-100">

                                            <i class="bi bi-person-plus me-2"></i>

                                            Create Seller Account

                                            <i class="bi bi-arrow-right ms-2"></i>

                                        </button>

                                    </div>

                                </div>

                            </form>


                            <!-- Login Link -->

                            <div class="seller-login-link">

                                Already have a seller account?

                                <a href="<?= BASE_URL ?>seller/login.php">

                                    Login Here

                                </a>

                            </div>


                        <?php endif; ?>


                    </div>

                </div>

            </div>

        </div>

    </div>

</main>


<script>
    document.addEventListener('DOMContentLoaded', function() {

        // Show business name for business sellers

        const sellerType =
            document.getElementById('seller_type');

        const businessContainer =
            document.getElementById('businessNameContainer');

        const businessName =
            document.getElementById('business_name');

        function toggleBusinessName() {

            if (!sellerType || !businessContainer || !businessName) {
                return;
            }

            const isBusiness =
                sellerType.value === 'business';

            businessContainer.hidden = !isBusiness;

            businessName.required = isBusiness;

            businessName.disabled = !isBusiness;

        }

        if (sellerType) {

            sellerType.addEventListener(
                'change',
                toggleBusinessName
            );

            toggleBusinessName();

        }


        // Show or hide password

        document.querySelectorAll('.password-toggle')
            .forEach(function(button) {

                button.addEventListener('click', function() {

                    const target = document.getElementById(
                        button.dataset.passwordTarget
                    );

                    const icon = button.querySelector('i');

                    const showPassword =
                        target.type === 'password';

                    target.type = showPassword ?
                        'text' :
                        'password';

                    icon.classList.toggle(
                        'bi-eye',
                        !showPassword
                    );

                    icon.classList.toggle(
                        'bi-eye-slash',
                        showPassword
                    );

                    button.setAttribute(
                        'aria-label',
                        showPassword ?
                        'Hide password' :
                        'Show password'
                    );

                    button.setAttribute(
                        'aria-pressed',
                        String(showPassword)
                    );

                });

            });


        // Allow only numbers in mobile and PIN code

        ['mobile', 'pin_code'].forEach(function(id) {

            const input = document.getElementById(id);

            if (input) {

                input.addEventListener('input', function() {

                    this.value = this.value.replace(
                        /[^0-9]/g,
                        ''
                    );

                });

            }

        });


        // Confirm password validation

        const password =
            document.getElementById('password');

        const confirmPassword =
            document.getElementById('confirm_password');

        function validatePassword() {

            if (!password || !confirmPassword) {
                return;
            }

            confirmPassword.setCustomValidity(

                password.value !== confirmPassword.value

                ?
                'Passwords do not match.'

                :
                ''

            );

        }

        if (password && confirmPassword) {

            password.addEventListener(
                'input',
                validatePassword
            );

            confirmPassword.addEventListener(
                'input',
                validatePassword
            );

        }

    });
</script>


<?php

require_once ROOT_PATH . '/includes/footer.php';

?>