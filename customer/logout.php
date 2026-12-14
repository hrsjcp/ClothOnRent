<?php

declare(strict_types=1);


/* ==================================================
   LOAD CUSTOMER COMMON FUNCTIONS
================================================== */

require_once __DIR__ . '/includes/common.php';


/* ==================================================
   PREVENT CACHING
================================================== */

customerNoCache();


/* ==================================================
   ALLOW ONLY POST REQUEST
================================================== */

if (!customerIsPost()) {

    http_response_code(405);

    header('Allow: POST');

    exit('Method not allowed.');
}


/* ==================================================
   VERIFY CSRF TOKEN
================================================== */

customerVerifyCsrf();


/* ==================================================
   PRESERVE LOGIN RATE LIMIT INFORMATION
================================================== */

$failedAttempts = (int) (
    $_SESSION['customer_fail'] ?? 0
);

$lockedUntil = (int) (
    $_SESSION['customer_lock'] ?? 0
);


/* ==================================================
   CLEAR CUSTOMER SESSION

   Seller and Admin session variables
   will remain available.
================================================== */

customerClearSession();


/* ==================================================
   RESTORE ACTIVE LOGIN RATE LIMIT
================================================== */

if ($lockedUntil > time()) {

    $_SESSION['customer_fail'] =
        $failedAttempts;

    $_SESSION['customer_lock'] =
        $lockedUntil;
} elseif (
    $lockedUntil === 0 &&
    $failedAttempts > 0
) {

    $_SESSION['customer_fail'] =
        $failedAttempts;
}


/* ==================================================
   SAVE SESSION CHANGES
================================================== */

if (
    session_status() === PHP_SESSION_ACTIVE
) {

    session_write_close();
}


/* ==================================================
   REDIRECT TO PUBLIC HOMEPAGE
================================================== */

header(
    'Location: ' . BASE_URL,
    true,
    303
);

exit;
