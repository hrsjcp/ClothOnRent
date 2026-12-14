<?php

declare(strict_types=1);

/* ==================================================
   APPLICATION CONFIGURATION
================================================== */

require_once __DIR__ . '/../../config/config.php';
require_once ROOT_PATH . '/includes/session.php';
require_once ROOT_PATH . '/config/database.php';


/* ==================================================
   SESSION CONFIGURATION
================================================== */

const CUSTOMER_SESSION_TIMEOUT = 1800;

const CUSTOMER_MAX_LOGIN_ATTEMPTS = 5;

const CUSTOMER_LOGIN_LOCK_DURATION = 300;


/* ==================================================
   DATABASE CONNECTION
================================================== */

function customerDb(): PDO
{
    global $pdo;

    if (!isset($pdo) || !($pdo instanceof PDO)) {

        throw new RuntimeException(
            'Database connection is not available.'
        );
    }

    return $pdo;
}


/* ==================================================
   EXECUTE DATABASE QUERY
================================================== */

function customerQuery(
    string $sql,
    array $params = []
): PDOStatement {

    $statement = customerDb()->prepare($sql);

    $statement->execute($params);

    return $statement;
}


/* ==================================================
   HTML ESCAPING
================================================== */

function customerEscape($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}


/* ==================================================
   CUSTOMER URL
================================================== */

function customerUrl(string $path = ''): string
{
    return BASE_URL
        . 'customer/'
        . ltrim($path, '/');
}


/* ==================================================
   CUSTOMER REDIRECTION
================================================== */

function customerRedirect(string $path): void
{
    header(
        'Location: ' . customerUrl($path)
    );

    exit;
}


/* ==================================================
   REDIRECT TO PUBLIC HOMEPAGE
================================================== */

function customerRedirectHome(): void
{
    header('Location: ' . BASE_URL);

    exit;
}


/* ==================================================
   GET POST VALUE
================================================== */

function customerPost(
    string $key,
    string $default = ''
): string {

    $value = $_POST[$key] ?? $default;

    return is_string($value)
        ? trim($value)
        : $default;
}


/* ==================================================
   GET PASSWORD VALUE

   Do not trim password values.
================================================== */

function customerPassword(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value)
        ? $value
        : '';
}


/* ==================================================
   CHECK POST REQUEST
================================================== */

function customerIsPost(): bool
{
    return (
        $_SERVER['REQUEST_METHOD'] ?? ''
    ) === 'POST';
}


/* ==================================================
   CSRF TOKEN GENERATION
================================================== */

function customerCsrfToken(): string
{
    if (
        empty($_SESSION['customer_csrf']) ||
        !is_string($_SESSION['customer_csrf'])
    ) {

        $_SESSION['customer_csrf'] =
            bin2hex(random_bytes(32));
    }

    return $_SESSION['customer_csrf'];
}


/* ==================================================
   CSRF HIDDEN INPUT
================================================== */

function customerCsrfField(): string
{
    return '<input type="hidden" name="csrf" value="'
        . customerEscape(customerCsrfToken())
        . '">';
}


/* ==================================================
   CSRF TOKEN VALIDATION
================================================== */

function customerVerifyCsrf(): void
{
    $sessionToken =
        $_SESSION['customer_csrf'] ?? '';

    $submittedToken =
        $_POST['csrf'] ?? '';

    if (
        !is_string($sessionToken) ||
        !is_string($submittedToken) ||
        $sessionToken === '' ||
        $submittedToken === '' ||
        !hash_equals(
            $sessionToken,
            $submittedToken
        )
    ) {

        http_response_code(403);

        exit('Invalid or expired security token. '
            . 'Please refresh the page and try again.');
    }
}


/* ==================================================
   REQUIRE SECURE POST REQUEST
================================================== */

function customerRequirePost(): void
{
    if (!customerIsPost()) {

        http_response_code(405);

        header('Allow: POST');

        exit('Method not allowed.');
    }

    customerVerifyCsrf();
}


/* ==================================================
   NAME VALIDATION
================================================== */

function customerValidName(string $name): bool
{
    $length = mb_strlen($name, 'UTF-8');

    return $length >= 2
        && $length <= 100;
}


/* ==================================================
   EMAIL VALIDATION
================================================== */

function customerValidEmail(string $email): bool
{
    return strlen($email) <= 150
        && filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        ) !== false;
}


/* ==================================================
   INDIAN MOBILE NUMBER VALIDATION
================================================== */

function customerValidMobile(string $mobile): bool
{
    return preg_match(
        '/^[6-9][0-9]{9}$/D',
        $mobile
    ) === 1;
}


/* ==================================================
   PASSWORD VALIDATION
================================================== */

function customerValidPassword(
    string $password
): bool {

    return mb_strlen($password, 'UTF-8') >= 8
        && strlen($password) <= 72
        && !str_contains($password, "\0");
}


/* ==================================================
   PASSWORD CONFIRMATION VALIDATION
================================================== */

function customerPasswordsMatch(
    string $password,
    string $confirmPassword
): bool {

    return $password !== ''
        && $confirmPassword !== ''
        && $password === $confirmPassword;
}


/* ==================================================
   PIN CODE VALIDATION
================================================== */

function customerValidPinCode(string $pinCode): bool
{
    return preg_match(
        '/^[1-9][0-9]{5}$/D',
        $pinCode
    ) === 1;
}


/* ==================================================
   SET FLASH MESSAGE
================================================== */

function customerSetFlash(
    string $message,
    string $type = 'success'
): void {

    $allowedTypes = [
        'success',
        'danger',
        'warning',
        'info'
    ];

    if (!in_array($type, $allowedTypes, true)) {

        $type = 'info';
    }

    $_SESSION['customer_flash'] = [
        'message' => $message,
        'type' => $type
    ];
}


/* ==================================================
   GET AND REMOVE FLASH MESSAGE
================================================== */

function customerGetFlash(): ?array
{
    $flash = $_SESSION['customer_flash'] ?? null;

    unset($_SESSION['customer_flash']);

    return is_array($flash)
        ? $flash
        : null;
}


/* ==================================================
   DISPLAY FLASH MESSAGE
================================================== */

function customerShowFlash(): void
{
    $flash = customerGetFlash();

    if (!$flash) {

        return;
    }

    $type = $flash['type'] ?? 'info';

    $allowedTypes = [
        'success',
        'danger',
        'warning',
        'info'
    ];

    if (!in_array($type, $allowedTypes, true)) {

        $type = 'info';
    }

    echo '<div class="alert alert-'
        . customerEscape($type)
        . ' alert-dismissible fade show" role="alert">';

    echo customerEscape(
        $flash['message'] ?? ''
    );

    echo '<button type="button"'
        . ' class="btn-close"'
        . ' data-bs-dismiss="alert"'
        . ' aria-label="Close"></button>';

    echo '</div>';
}


/* ==================================================
   CLEAR CUSTOMER SESSION

   Does not remove Seller or Admin session variables.
================================================== */

function customerClearSession(): void
{
    foreach (array_keys($_SESSION) as $key) {

        if (
            str_starts_with(
                (string) $key,
                'customer_'
            )
        ) {

            unset($_SESSION[$key]);
        }
    }

    if (
        session_status() === PHP_SESSION_ACTIVE
    ) {

        session_regenerate_id(true);
    }
}


/* ==================================================
   INITIALIZE CUSTOMER LOGIN SESSION
================================================== */

function customerCreateSession(array $customer): void
{
    customerClearSession();

    $_SESSION['customer_id'] =
        (int) $customer['id'];

    $_SESSION['customer_name'] =
        $customer['name'];

    $_SESSION['customer_email'] =
        $customer['email'];

    $_SESSION['customer_mobile'] =
        $customer['mobile'] ?? '';

    $_SESSION['customer_logged_in'] = true;

    $_SESSION['customer_role'] = 'CUSTOMER';

    $_SESSION['customer_login_time'] = time();

    $_SESSION['customer_activity'] = time();

    $_SESSION['customer_csrf'] =
        bin2hex(random_bytes(32));

    $_SESSION['customer_fail'] = 0;

    $_SESSION['customer_lock'] = 0;
}


/* ==================================================
   CHECK CUSTOMER SESSION
================================================== */

function customerHasSession(): bool
{
    if (
        empty($_SESSION['customer_id']) ||
        empty($_SESSION['customer_activity'])
    ) {

        return false;
    }

    $customerId =
        (int) $_SESSION['customer_id'];

    $lastActivity =
        (int) $_SESSION['customer_activity'];

    if ($customerId <= 0) {

        return false;
    }

    if (
        time() - $lastActivity
        >= CUSTOMER_SESSION_TIMEOUT
    ) {

        return false;
    }

    return true;
}


/* ==================================================
   GET CURRENT LOGGED-IN CUSTOMER

   Validates the session, account status and role.
================================================== */

function customerCurrentUser(): ?array
{
    if (!customerHasSession()) {

        if (
            isset($_SESSION['customer_id']) ||
            isset($_SESSION['customer_logged_in'])
        ) {

            customerClearSession();
        }

        return null;
    }

    $customer = customerQuery(
        "SELECT
            u.id,
            u.name,
            u.email,
            u.mobile,
            u.status,
            u.created_at,
            u.last_login_at
         FROM users u
         INNER JOIN user_roles ur
            ON ur.user_id = u.id
         INNER JOIN roles r
            ON r.id = ur.role_id
         WHERE u.id = ?
           AND u.status = 'active'
           AND r.role_name = 'CUSTOMER'
         LIMIT 1",
        [
            (int) $_SESSION['customer_id']
        ]
    )->fetch(PDO::FETCH_ASSOC);

    if (!$customer) {

        customerClearSession();

        return null;
    }

    // Refresh customer session information
    $_SESSION['customer_name'] =
        $customer['name'];

    $_SESSION['customer_email'] =
        $customer['email'];

    $_SESSION['customer_mobile'] =
        $customer['mobile'] ?? '';

    $_SESSION['customer_activity'] = time();

    $_SESSION['customer_logged_in'] = true;

    $_SESSION['customer_role'] = 'CUSTOMER';

    return $customer;
}


/* ==================================================
   CHECK CUSTOMER LOGIN STATUS
================================================== */

function customerIsLoggedIn(): bool
{
    return customerCurrentUser() !== null;
}


/* ==================================================
   REQUIRE CUSTOMER LOGIN
================================================== */

function customerRequireLogin(): array
{
    $customer = customerCurrentUser();

    if (!$customer) {

        customerSetFlash(
            'Please sign in to access your account.',
            'warning'
        );

        customerRedirect('login.php');
    }

    return $customer;
}


/* ==================================================
   REDIRECT ALREADY LOGGED-IN CUSTOMER
================================================== */

function customerRequireGuest(): void
{
    if (customerIsLoggedIn()) {

        customerRedirect('dashboard.php');
    }
}


/* ==================================================
   PREVENT CACHING OF PRIVATE PAGES
================================================== */

function customerNoCache(): void
{
    header(
        'Cache-Control: no-store, no-cache, must-revalidate'
    );

    header('Pragma: no-cache');

    header('Expires: 0');
}


/* ==================================================
   DISPLAY VALIDATION ERRORS
================================================== */

function customerShowErrors(array $errors): void
{
    if (empty($errors)) {

        return;
    }

    echo '<div class="alert alert-danger" role="alert">';

    echo '<ul class="mb-0 ps-3">';

    foreach ($errors as $error) {

        echo '<li>'
            . customerEscape($error)
            . '</li>';
    }

    echo '</ul>';

    echo '</div>';
}


/* ==================================================
   FORMAT CURRENCY
================================================== */

function customerMoney($amount): string
{
    return '₹' . number_format(
        (float) $amount,
        2
    );
}


/* ==================================================
   FORMAT DATE
================================================== */

function customerFormatDate(
    ?string $date,
    string $format = 'd M Y'
): string {

    if (empty($date)) {

        return '-';
    }

    $timestamp = strtotime($date);

    return $timestamp !== false
        ? date($format, $timestamp)
        : '-';
}


/* ==================================================
   GET CUSTOMER INITIALS
================================================== */

function customerInitials(string $name): string
{
    $words = preg_split(
        '/\s+/u',
        trim($name),
        -1,
        PREG_SPLIT_NO_EMPTY
    );

    if (!$words) {

        return 'C';
    }

    $initials = '';

    foreach (array_slice($words, 0, 2) as $word) {

        $initials .= mb_substr(
            $word,
            0,
            1,
            'UTF-8'
        );
    }

    return mb_strtoupper(
        $initials,
        'UTF-8'
    );
}
