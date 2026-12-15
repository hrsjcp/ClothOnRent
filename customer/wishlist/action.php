
<?php

require_once __DIR__ . '/../../includes/wishlist-common.php';


/* ==========================================================
   SECURITY HEADERS
========================================================== */

header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');


/* ==========================================================
   CHECK AJAX REQUEST
========================================================== */

function wishlistIsAjaxRequest(): bool
{
    $requestedWith = strtolower(
        $_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''
    );

    $accept = strtolower(
        $_SERVER['HTTP_ACCEPT'] ?? ''
    );

    return $requestedWith === 'xmlhttprequest'
        || str_contains($accept, 'application/json');
}


/* ==========================================================
   SEND JSON RESPONSE
========================================================== */

function wishlistJsonResponse(
    array $response,
    int $statusCode = 200
): never {
    http_response_code($statusCode);

    header('Content-Type: application/json; charset=UTF-8');

    echo json_encode(
        $response,
        JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_INVALID_UTF8_SUBSTITUTE
    );

    exit;
}


/* ==========================================================
   GET POST VALUE
========================================================== */

function wishlistPostValue(
    string $key,
    string $default = ''
): string {
    $value = $_POST[$key] ?? $default;

    return is_string($value)
        ? trim($value)
        : $default;
}


/* ==========================================================
   GET PRODUCT ID
========================================================== */

function wishlistPostProductId(): int
{
    $value = $_POST['product_id'] ?? null;

    if (!is_string($value) && !is_int($value)) {
        return 0;
    }

    $productId = filter_var(
        $value,
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 1
            ]
        ]
    );

    return $productId === false
        ? 0
        : (int) $productId;
}


/* ==========================================================
   SEND RESPONSE

   AJAX request:
       Return JSON response.

   Normal form request:
       Store flash message and redirect.
========================================================== */

function wishlistActionResponse(
    array $response,
    string $returnUrl,
    int $statusCode = 200
): never {
    if (wishlistIsAjaxRequest()) {
        wishlistJsonResponse(
            $response,
            $statusCode
        );
    }

    $success = (bool) (
        $response['success'] ?? false
    );

    $message = $response['message']
        ?? 'Unable to process your request.';

    customerSetFlash(
        $message,
        $success ? 'success' : 'danger'
    );

    header(
        'Location: ' .
            wishlistSafeReturnUrl($returnUrl),
        true,
        303
    );

    exit;
}


/* ==========================================================
   VALIDATE REQUEST METHOD

   Wishlist operations must only accept POST requests.
========================================================== */

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {

    header('Allow: POST');

    if (wishlistIsAjaxRequest()) {

        wishlistJsonResponse([
            'success' => false,
            'code' => 'METHOD_NOT_ALLOWED',
            'message' => 'Only POST requests are allowed.'
        ], 405);
    }

    http_response_code(405);

    header('Content-Type: text/plain; charset=UTF-8');

    echo 'Method Not Allowed';

    exit;
}


/* ==========================================================
   GET SAFE RETURN URL
========================================================== */

$returnUrl = wishlistSafeReturnUrl(
    wishlistPostValue('return_url')
);


/* ==========================================================
   MAIN WISHLIST ACTION HANDLER
========================================================== */

try {

    /* ------------------------------------------------------
       VALIDATE CUSTOMER AUTHENTICATION
    ------------------------------------------------------ */

    $customer = wishlistCurrentCustomer();

    if (!$customer || empty($customer['id'])) {

        $loginUrl = wishlistLoginUrl($returnUrl);

        if (wishlistIsAjaxRequest()) {

            wishlistJsonResponse([
                'success' => false,

                'code' => 'LOGIN_REQUIRED',

                'login_required' => true,

                'message' =>
                'Please log in to manage your wishlist.',

                'login_url' => $loginUrl

            ], 401);
        }

        customerSetFlash(
            'Please log in to manage your wishlist.',
            'warning'
        );

        header(
            'Location: ' . $loginUrl,
            true,
            303
        );

        exit;
    }


    /* ------------------------------------------------------
       GET AUTHENTICATED CUSTOMER ID

       Never accept user_id from the submitted form.
    ------------------------------------------------------ */

    $userId = (int) $customer['id'];


    /* ------------------------------------------------------
       VALIDATE CSRF TOKEN
    ------------------------------------------------------ */

    $csrfToken = wishlistPostValue('csrf');

    $sessionToken = $_SESSION['customer_csrf'] ?? '';

    if (
        $csrfToken === '' ||
        !is_string($sessionToken) ||
        $sessionToken === '' ||
        !hash_equals($sessionToken, $csrfToken)
    ) {

        wishlistActionResponse([

            'success' => false,

            'code' => 'INVALID_CSRF_TOKEN',

            'message' =>
            'Your session has expired. Please refresh the page and try again.'

        ], $returnUrl, 403);
    }


    /* ------------------------------------------------------
       GET REQUEST ACTION
    ------------------------------------------------------ */

    $action = strtolower(
        wishlistPostValue('action')
    );

    $allowedActions = [
        'add',
        'remove',
        'clear',
        'remove_unavailable',
        'count'
    ];

    if (!in_array($action, $allowedActions, true)) {

        wishlistActionResponse([

            'success' => false,

            'code' => 'INVALID_ACTION',

            'message' => 'Invalid wishlist action.'

        ], $returnUrl, 400);
    }


    /* ------------------------------------------------------
       VALIDATE PRODUCT ID

       Required only for add and remove operations.
    ------------------------------------------------------ */

    $productId = 0;

    if (in_array($action, ['add', 'remove'], true)) {

        $productId = wishlistPostProductId();

        if ($productId <= 0) {

            wishlistActionResponse([

                'success' => false,

                'code' => 'INVALID_PRODUCT_ID',

                'message' => 'Invalid product selected.'

            ], $returnUrl, 422);
        }
    }


    /* ======================================================
       PROCESS WISHLIST ACTION
    ====================================================== */

    switch ($action) {

        /* --------------------------------------------------
           ADD PRODUCT TO WISHLIST
        -------------------------------------------------- */

        case 'add':

            $result = wishlistAdd(
                $userId,
                $productId
            );

            $result['action'] = 'add';

            $result['product_id'] = $productId;

            $result['code'] = $result['success']
                ? 'PRODUCT_SAVED'
                : 'PRODUCT_UNAVAILABLE';

            wishlistActionResponse(
                $result,
                $returnUrl,
                $result['success'] ? 200 : 409
            );

            break;


        /* --------------------------------------------------
           REMOVE PRODUCT FROM WISHLIST
        -------------------------------------------------- */

        case 'remove':

            $result = wishlistRemove(
                $userId,
                $productId
            );

            $result['action'] = 'remove';

            $result['product_id'] = $productId;

            $result['code'] = $result['success']
                ? 'PRODUCT_REMOVED'
                : 'REMOVE_FAILED';

            wishlistActionResponse(
                $result,
                $returnUrl,
                $result['success'] ? 200 : 422
            );

            break;


        /* --------------------------------------------------
           CLEAR COMPLETE WISHLIST
        -------------------------------------------------- */

        case 'clear':

            $result = wishlistClear($userId);

            $result['action'] = 'clear';

            $result['code'] = 'WISHLIST_CLEARED';

            wishlistActionResponse(
                $result,
                $returnUrl
            );

            break;


        /* --------------------------------------------------
           REMOVE UNAVAILABLE PRODUCTS
        -------------------------------------------------- */

        case 'remove_unavailable':

            $result = wishlistRemoveUnavailable(
                $userId
            );

            $result['action'] = 'remove_unavailable';

            $result['code'] =
                'UNAVAILABLE_PRODUCTS_REMOVED';

            wishlistActionResponse(
                $result,
                $returnUrl
            );

            break;


        /* --------------------------------------------------
           GET CURRENT WISHLIST COUNT
        -------------------------------------------------- */

        case 'count':

            $wishlistCount = wishlistGetCount(
                $userId
            );

            if (wishlistIsAjaxRequest()) {

                wishlistJsonResponse([

                    'success' => true,

                    'code' => 'WISHLIST_COUNT',

                    'action' => 'count',

                    'wishlist_count' => $wishlistCount

                ]);
            }

            header(
                'Location: ' . $returnUrl,
                true,
                303
            );

            exit;


            /* --------------------------------------------------
           INVALID ACTION FALLBACK
        -------------------------------------------------- */

        default:

            wishlistActionResponse([

                'success' => false,

                'code' => 'INVALID_ACTION',

                'message' => 'Invalid wishlist action.'

            ], $returnUrl, 400);
    }
} catch (Throwable $exception) {

    /* ======================================================
       ERROR HANDLING

       Log actual errors on the server.
       Never expose database errors to customers.
    ====================================================== */

    error_log(
        '[ClothOnRent Wishlist] ' .
            $exception->getMessage() .
            ' | File: ' .
            $exception->getFile() .
            ' | Line: ' .
            $exception->getLine()
    );

    wishlistActionResponse([

        'success' => false,

        'code' => 'SERVER_ERROR',

        'message' =>
        'Unable to process your wishlist request. Please try again later.'

    ], $returnUrl, 500);
}
