<?php

require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/includes/session.php';
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/includes/product-common.php';
require_once ROOT_PATH . '/customer/includes/common.php';


/* ==========================================================
   1. PAGE CONFIGURATION
========================================================== */

$pageTitle = 'Contact Us | ClothOnRent';
$pageDescription = 'Contact ClothOnRent for customer support, seller inquiries and assistance.';
$bodyClass = 'cor-public-page contact-page';
$activeMenu = 'contact';

$pageStyles = ['assets/css/pages.css'];
$pageScripts = [];

header('Cache-Control: no-store, private');

$contactCustomer = customerCurrentUser();

$errors = [];
$successMessage = '';

$inquiryTypes = [
    'general'   => 'General Inquiry',
    'buying'    => 'Buying Clothes',
    'renting'   => 'Renting Clothes',
    'selling'   => 'Seller Support',
    'payment'   => 'Payment Related',
    'technical' => 'Technical Issue',
    'complaint' => 'Complaint',
    'other'     => 'Other'
];


/* ==========================================================
   2. CSRF TOKEN
========================================================== */

if (empty($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
}

$contactCsrf = $_SESSION['contact_csrf'];


/* ==========================================================
   3. DEFAULT FORM VALUES
========================================================== */

$formData = [
    'name' => $contactCustomer['name'] ?? '',
    'email' => $contactCustomer['email'] ?? '',
    'mobile' => $contactCustomer['mobile'] ?? '',
    'inquiry_type' => 'general',
    'subject' => '',
    'message' => ''
];

if (!empty($_SESSION['contact_success'])) {
    $successMessage = $_SESSION['contact_success'];
    unset($_SESSION['contact_success']);
}


/* ==========================================================
   4. PROCESS CONTACT FORM
========================================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($formData as $key => $value) {

        $formData[$key] = isset($_POST[$key])
            && is_string($_POST[$key])
            ? trim($_POST[$key])
            : '';
    }

    $submittedToken = isset($_POST['csrf'])
        && is_string($_POST['csrf'])
        ? $_POST['csrf']
        : '';

    if (!hash_equals($contactCsrf, $submittedToken)) {
        $errors[] = 'Invalid request. Please refresh the page.';
    }

    // Basic bot protection using a honeypot field.

    if (!empty($_POST['website'])) {
        $errors[] = 'Unable to submit your inquiry.';
    }

    // Limit successful submissions from the same session.

    $lastSubmission = (int) (
        $_SESSION['contact_last_submission'] ?? 0
    );

    if ((time() - $lastSubmission) < 60) {
        $errors[] = 'Please wait one minute before submitting another inquiry.';
    }


    /* ======================================================
       5. SERVER-SIDE VALIDATION
    ====================================================== */

    if (
        mb_strlen($formData['name']) < 2
        || mb_strlen($formData['name']) > 100
    ) {
        $errors[] = 'Please enter a valid name between 2 and 100 characters.';
    }

    if (
        !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)
        || strlen($formData['email']) > 150
    ) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (
        $formData['mobile'] !== ''
        && !preg_match('/^[6-9][0-9]{9}$/', $formData['mobile'])
    ) {
        $errors[] = 'Please enter a valid 10-digit Indian mobile number.';
    }

    if (!array_key_exists(
        $formData['inquiry_type'],
        $inquiryTypes
    )) {
        $errors[] = 'Please select a valid inquiry type.';
    }

    if (
        mb_strlen($formData['subject']) < 5
        || mb_strlen($formData['subject']) > 200
    ) {
        $errors[] = 'Subject must contain between 5 and 200 characters.';
    }

    if (
        mb_strlen($formData['message']) < 10
        || mb_strlen($formData['message']) > 2000
    ) {
        $errors[] = 'Message must contain between 10 and 2000 characters.';
    }

    if (($_POST['consent'] ?? '') !== '1') {
        $errors[] = 'Please accept the contact information consent.';
    }


    /* ======================================================
       6. SAVE CONTACT MESSAGE
    ====================================================== */

    if (empty($errors)) {

        try {

            $statement = $pdo->prepare("
                INSERT INTO contact_messages (
                    user_id,
                    name,
                    email,
                    mobile,
                    inquiry_type,
                    subject,
                    message,
                    status
                ) VALUES (
                    :user_id,
                    :name,
                    :email,
                    :mobile,
                    :inquiry_type,
                    :subject,
                    :message,
                    'new'
                )
            ");

            $statement->execute([
                'user_id' => $contactCustomer['id'] ?? null,
                'name' => $formData['name'],
                'email' => $formData['email'],
                'mobile' => $formData['mobile'] !== ''
                    ? $formData['mobile']
                    : null,
                'inquiry_type' => $formData['inquiry_type'],
                'subject' => $formData['subject'],
                'message' => $formData['message']
            ]);

            $messageId = $pdo->lastInsertId();

            $referenceNumber = 'COR-' . str_pad(
                (string) $messageId,
                8,
                '0',
                STR_PAD_LEFT
            );

            $_SESSION['contact_last_submission'] = time();

            $_SESSION['contact_success'] =
                'Your inquiry has been submitted successfully. '
                . 'Your reference number is '
                . $referenceNumber . '.';

            $_SESSION['contact_csrf'] =
                bin2hex(random_bytes(32));

            header(
                'Location: ' . productUrl('contact-us.php'),
                true,
                303
            );

            exit;
        } catch (PDOException $exception) {

            error_log(
                'ClothOnRent contact insert error: '
                    . $exception->getMessage()
            );

            $errors[] = 'Unable to submit your message right now. Please try again later.';
        }
    }
}


/* ==========================================================
   7. BUSINESS CONTACT INFORMATION
========================================================== */

$supportEmail = defined('SUPPORT_EMAIL')
    ? trim((string) SUPPORT_EMAIL)
    : '';

$supportPhone = defined('SUPPORT_PHONE')
    ? trim((string) SUPPORT_PHONE)
    : '';

$supportPhoneHref = preg_replace(
    '/[^0-9+]/',
    '',
    $supportPhone
);

require ROOT_PATH . '/includes/header.php';
require ROOT_PATH . '/includes/navbar.php';

?>

<main class="cor-info-page">

    <!-- PAGE HERO -->

    <section class="cor-page-hero">
        <div class="cor-page-container">

            <nav class="cor-page-breadcrumb" aria-label="Breadcrumb">
                <a href="<?= productEscape(BASE_URL) ?>">Home</a>
                <i class="bi bi-chevron-right"></i>
                <span>Contact Us</span>
            </nav>

            <div class="cor-page-hero-content">

                <span class="cor-page-eyebrow">
                    <i class="bi bi-headset"></i>
                    Customer Support
                </span>

                <h1 class="cor-page-title">
                    How Can We Help You?
                </h1>

                <p class="cor-page-description">
                    Have a question about buying, renting,
                    selling or using ClothOnRent?
                    Send us your inquiry.
                </p>

            </div>
        </div>
    </section>


    <!-- CONTACT CONTENT -->

    <section class="cor-page-section">
        <div class="cor-page-container">

            <div class="row g-4">

                <!-- CONTACT INFORMATION -->

                <div class="col-lg-4">

                    <div class="d-flex flex-column gap-3">

                        <div class="cor-contact-card">

                            <div class="cor-contact-card-icon">
                                <i class="bi bi-envelope"></i>
                            </div>

                            <div>
                                <h3>Email Support</h3>

                                <?php if (filter_var($supportEmail, FILTER_VALIDATE_EMAIL)): ?>

                                    <p>Send us an email.</p>

                                    <a href="mailto:<?= productEscape($supportEmail) ?>">
                                        <?= productEscape($supportEmail) ?>
                                    </a>

                                <?php else: ?>

                                    <p>
                                        Use our contact form
                                        to submit your inquiry.
                                    </p>

                                <?php endif; ?>

                            </div>
                        </div>


                        <?php if ($supportPhoneHref !== ''): ?>

                            <div class="cor-contact-card">

                                <div class="cor-contact-card-icon">
                                    <i class="bi bi-telephone"></i>
                                </div>

                                <div>

                                    <h3>Phone Support</h3>

                                    <a href="tel:<?= productEscape($supportPhoneHref) ?>">
                                        <?= productEscape($supportPhone) ?>
                                    </a>

                                </div>

                            </div>

                        <?php endif; ?>


                        <div class="cor-contact-card">

                            <div class="cor-contact-card-icon">
                                <i class="bi bi-person-circle"></i>
                            </div>

                            <div>

                                <h3>Customer Support</h3>

                                <p>
                                    Assistance with accounts,
                                    products and marketplace inquiries.
                                </p>

                            </div>

                        </div>


                        <div class="cor-contact-card">

                            <div class="cor-contact-card-icon">
                                <i class="bi bi-shop"></i>
                            </div>

                            <div>

                                <h3>Seller Support</h3>

                                <p>
                                    Assistance with registration,
                                    verification and product listings.
                                </p>

                                <a href="<?= productEscape(productUrl('seller/login.php')) ?>">
                                    Seller Login
                                    <i class="bi bi-arrow-right"></i>
                                </a>

                            </div>

                        </div>


                        <div class="cor-contact-card">

                            <div class="cor-contact-card-icon">
                                <i class="bi bi-question-circle"></i>
                            </div>

                            <div>

                                <h3>Frequently Asked Questions</h3>

                                <p>
                                    Find answers to common
                                    marketplace questions.
                                </p>

                                <?php if (is_file(ROOT_PATH . '/faq.php')): ?>

                                    <a href="<?= productEscape(productUrl('faq.php')) ?>">
                                        Explore FAQs
                                        <i class="bi bi-arrow-right"></i>
                                    </a>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- CONTACT FORM -->

                <div class="col-lg-8">

                    <div class="cor-contact-form-card">

                        <h2>Send Us a Message</h2>

                        <p class="cor-contact-form-description">
                            Fill in the information below to submit
                            your inquiry. Fields marked with *
                            are mandatory.
                        </p>


                        <!-- SUCCESS MESSAGE -->

                        <?php if ($successMessage !== ''): ?>

                            <div class="alert alert-success" role="status">

                                <i class="bi bi-check-circle-fill me-2"></i>

                                <?= productEscape($successMessage) ?>

                            </div>

                        <?php endif; ?>


                        <!-- VALIDATION ERRORS -->

                        <?php if (!empty($errors)): ?>

                            <div class="alert alert-danger" role="alert">

                                <strong>Please correct the following:</strong>

                                <ul class="mb-0 mt-2">

                                    <?php foreach ($errors as $error): ?>

                                        <li><?= productEscape($error) ?></li>

                                    <?php endforeach; ?>

                                </ul>

                            </div>

                        <?php endif; ?>


                        <form
                            method="POST"
                            action="<?= productEscape(productUrl('contact-us.php')) ?>"
                            class="cor-page-form needs-validation"
                            novalidate>

                            <input
                                type="hidden"
                                name="csrf"
                                value="<?= productEscape($contactCsrf) ?>">

                            <!-- BOT HONEYPOT -->

                            <div hidden aria-hidden="true">

                                <label for="website">Website</label>

                                <input
                                    type="text"
                                    id="website"
                                    name="website"
                                    tabindex="-1"
                                    autocomplete="off">

                            </div>


                            <div class="row g-3">

                                <!-- FULL NAME -->

                                <div class="col-md-6">

                                    <label for="contactName" class="form-label">
                                        Full Name
                                        <span class="cor-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="contactName"
                                        name="name"
                                        class="form-control"
                                        placeholder="Enter your full name"
                                        value="<?= productEscape($formData['name']) ?>"
                                        minlength="2"
                                        maxlength="100"
                                        autocomplete="name"
                                        required>

                                    <div class="invalid-feedback">
                                        Please enter your name.
                                    </div>

                                </div>


                                <!-- EMAIL -->

                                <div class="col-md-6">

                                    <label for="contactEmail" class="form-label">
                                        Email Address
                                        <span class="cor-required">*</span>
                                    </label>

                                    <input
                                        type="email"
                                        id="contactEmail"
                                        name="email"
                                        class="form-control"
                                        placeholder="Enter email address"
                                        value="<?= productEscape($formData['email']) ?>"
                                        maxlength="150"
                                        autocomplete="email"
                                        required>

                                    <div class="invalid-feedback">
                                        Please enter a valid email.
                                    </div>

                                </div>


                                <!-- MOBILE NUMBER -->

                                <div class="col-md-6">

                                    <label for="contactMobile" class="form-label">
                                        Mobile Number
                                    </label>

                                    <input
                                        type="tel"
                                        id="contactMobile"
                                        name="mobile"
                                        class="form-control"
                                        placeholder="Enter mobile number"
                                        value="<?= productEscape($formData['mobile']) ?>"
                                        maxlength="10"
                                        pattern="[6-9][0-9]{9}"
                                        inputmode="numeric"
                                        autocomplete="tel-national">

                                    <div class="invalid-feedback">
                                        Enter a valid Indian mobile number.
                                    </div>

                                </div>


                                <!-- INQUIRY TYPE -->

                                <div class="col-md-6">

                                    <label for="inquiryType" class="form-label">
                                        Inquiry Type
                                        <span class="cor-required">*</span>
                                    </label>

                                    <select
                                        id="inquiryType"
                                        name="inquiry_type"
                                        class="form-select"
                                        required>

                                        <?php foreach ($inquiryTypes as $key => $label): ?>

                                            <option
                                                value="<?= productEscape($key) ?>"
                                                <?= $formData['inquiry_type'] === $key ? 'selected' : '' ?>>
                                                <?= productEscape($label) ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>


                                <!-- SUBJECT -->

                                <div class="col-12">

                                    <label for="contactSubject" class="form-label">
                                        Subject
                                        <span class="cor-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="contactSubject"
                                        name="subject"
                                        class="form-control"
                                        placeholder="Briefly describe your inquiry"
                                        value="<?= productEscape($formData['subject']) ?>"
                                        minlength="5"
                                        maxlength="200"
                                        required>

                                    <div class="invalid-feedback">
                                        Please enter a valid subject.
                                    </div>

                                </div>


                                <!-- MESSAGE -->

                                <div class="col-12">

                                    <label for="contactMessage" class="form-label">
                                        Message
                                        <span class="cor-required">*</span>
                                    </label>

                                    <textarea
                                        id="contactMessage"
                                        name="message"
                                        class="form-control"
                                        rows="6"
                                        placeholder="Describe your inquiry in detail..."
                                        minlength="10"
                                        maxlength="2000"
                                        required><?= productEscape($formData['message']) ?></textarea>

                                    <div class="form-text">
                                        Maximum 2000 characters.
                                        Do not include passwords, OTPs
                                        or payment card information.
                                    </div>

                                    <div class="invalid-feedback">
                                        Please enter at least 10 characters.
                                    </div>

                                </div>


                                <!-- CONSENT -->

                                <div class="col-12">

                                    <div class="form-check">

                                        <input
                                            type="checkbox"
                                            class="form-check-input"
                                            id="contactConsent"
                                            name="consent"
                                            value="1"
                                            required
                                            <?= ($_POST['consent'] ?? '') === '1' ? 'checked' : '' ?>>

                                        <label class="form-check-label" for="contactConsent">

                                            I agree that ClothOnRent may
                                            use the information provided
                                            to respond to my inquiry.

                                            <?php if (is_file(ROOT_PATH . '/privacy-policy.php')): ?>

                                                Read our

                                                <a
                                                    href="<?= productEscape(productUrl('privacy-policy.php')) ?>"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="text-decoration-underline">
                                                    Privacy Policy
                                                </a>.

                                            <?php endif; ?>

                                        </label>

                                        <div class="invalid-feedback">
                                            Please provide your consent.
                                        </div>

                                    </div>

                                </div>


                                <!-- SUBMIT BUTTON -->

                                <div class="col-12 mt-4">

                                    <button
                                        type="submit"
                                        class="cor-form-submit-btn">
                                        <i class="bi bi-send"></i>
                                        Submit Inquiry
                                    </button>

                                </div>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>

</main>

<?php require ROOT_PATH . '/includes/footer.php'; ?>