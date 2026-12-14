<?php

require_once __DIR__ . '/../config/config.php';
require_once ROOT_PATH . '/includes/session.php';
require_once ROOT_PATH . '/config/database.php';


// ==========================================
// CHECK SELLER AUTHENTICATION
// ==========================================

if (
    empty($_SESSION['is_logged_in']) ||
    empty($_SESSION['user_id']) ||
    empty($_SESSION['seller_id']) ||
    ($_SESSION['user_role'] ?? '') !== 'SELLER'
) {

    header(
        'Location: ' .
        BASE_URL .
        'seller/login.php'
    );

    exit;

}


// ==========================================
// SESSION TIMEOUT
// ==========================================

$sessionTimeout = 1800; // 30 minutes

if (
    empty($_SESSION['last_activity']) ||
    (
        time() - $_SESSION['last_activity']
    ) > $sessionTimeout
) {

    $_SESSION = [];

    session_regenerate_id(true);

    header(
        'Location: ' .
        BASE_URL .
        'seller/login.php'
    );

    exit;

}


// ==========================================
// REVALIDATE SELLER ACCOUNT
// ==========================================

$authQuery = $pdo->prepare(
    "SELECT
        sp.verification_status

     FROM users u

     INNER JOIN seller_profiles sp
        ON sp.user_id = u.id

     INNER JOIN user_roles ur
        ON ur.user_id = u.id

     INNER JOIN roles r
        ON r.id = ur.role_id

     WHERE u.id = :user_id

     AND sp.id = :seller_id

     AND u.status = 'active'

     AND sp.status = 'active'

     AND r.role_name = 'SELLER'

     LIMIT 1"
);

$authQuery->execute([
    'user_id' => $_SESSION['user_id'],
    'seller_id' => $_SESSION['seller_id']
]);

$authenticatedSeller = $authQuery->fetch(
    PDO::FETCH_ASSOC
);

if (!$authenticatedSeller) {

    $_SESSION = [];

    session_regenerate_id(true);

    header(
        'Location: ' .
        BASE_URL .
        'seller/login.php'
    );

    exit;

}


// Refresh verification status

$_SESSION['seller_verification_status'] =
    $authenticatedSeller['verification_status'];


// Update last activity

$_SESSION['last_activity'] = time();


// Common seller variables

$loggedInUserId = $_SESSION['user_id'];

$loggedInSellerId = $_SESSION['seller_id'];

$loggedInSellerCode = $_SESSION['seller_code'];

$loggedInSellerName = $_SESSION['user_name'];

?>