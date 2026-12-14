<?php

require_once __DIR__ . '/../config/config.php';
require_once ROOT_PATH . '/includes/session.php';


// ==========================================
// ALLOW ONLY POST REQUEST
// ==========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);

    header('Allow: POST');

    exit('Method not allowed.');
}


// ==========================================
// VALIDATE CSRF TOKEN
// ==========================================

$csrfToken = $_POST['csrf_token'] ?? '';

if (
    !is_string($csrfToken) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals(
        $_SESSION['csrf_token'],
        $csrfToken
    )
) {

    http_response_code(403);

    exit('Invalid request.');
}


// ==========================================
// CLEAR SESSION DATA
// ==========================================

$_SESSION = [];


// Remove session cookie

if (ini_get('session.use_cookies')) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax'
        ]
    );
}


// Destroy session

session_destroy();


// Redirect to seller login

header(
    'Location: ' .
        BASE_URL .
        'seller/login.php'
);

exit;
