
<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/product-common.php';
require_once __DIR__ . '/../customer/includes/common.php';


/* ==========================================================
   WISHLIST CONFIGURATION
========================================================== */

const WISHLIST_PER_PAGE = 24;
const WISHLIST_MAX_PER_PAGE = 100;


/* ==========================================================
   DATABASE CONNECTION
========================================================== */

function wishlistDb(): PDO
{
    return productDb();
}


/* ==========================================================
   EXECUTE DATABASE QUERY
========================================================== */

function wishlistQuery(
    string $sql,
    array $params = []
): PDOStatement {
    return productQuery($sql, $params);
}


/* ==========================================================
   ESCAPE HTML
========================================================== */

function wishlistEscape($value): string
{
    return productEscape($value);
}


/* ==========================================================
   WISHLIST PAGE URL
========================================================== */

function wishlistUrl(array $params = []): string
{
    $url = productUrl('wishlist.php');

    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }

    return $url;
}


/* ==========================================================
   WISHLIST ACTION URL
========================================================== */

function wishlistActionUrl(): string
{
    return productUrl('customer/wishlist/action.php');
}


/* ==========================================================
   GET CURRENT CUSTOMER
========================================================== */

function wishlistCurrentCustomer(): ?array
{
    return customerCurrentUser();
}


/* ==========================================================
   GET CURRENT CUSTOMER ID
========================================================== */

function wishlistCurrentCustomerId(): int
{
    $customer = wishlistCurrentCustomer();

    return (int) ($customer['id'] ?? 0);
}


/* ==========================================================
   CHECK CUSTOMER LOGIN
========================================================== */

function wishlistIsLoggedIn(): bool
{
    return wishlistCurrentCustomerId() > 0;
}


/* ==========================================================
   VALIDATE CUSTOMER OWNERSHIP

   Prevents wishlist operations from being performed
   using another customer's ID.
========================================================== */

function wishlistRequireOwner(int $userId): void
{
    $currentUserId = wishlistCurrentCustomerId();

    if (
        $userId <= 0 ||
        $currentUserId <= 0 ||
        $currentUserId !== $userId
    ) {
        throw new RuntimeException(
            'You must log in to access your wishlist.'
        );
    }
}


/* ==========================================================
   REQUEST LEVEL CACHE

   Prevents repeated wishlist queries while rendering
   multiple product cards on the same page.
========================================================== */

function &wishlistCache(): array
{
    static $cache = [
        'counts' => [],
        'product_ids' => []
    ];

    return $cache;
}


/* ==========================================================
   CLEAR WISHLIST CACHE
========================================================== */

function wishlistInvalidateCache(int $userId): void
{
    $cache = &wishlistCache();

    unset($cache['counts'][$userId]);
    unset($cache['product_ids'][$userId]);
}


/* ==========================================================
   GET TOTAL WISHLIST COUNT
========================================================== */

function wishlistGetCount(int $userId): int
{
    if ($userId <= 0) {
        return 0;
    }

    wishlistRequireOwner($userId);

    $cache = &wishlistCache();

    if (isset($cache['counts'][$userId])) {
        return $cache['counts'][$userId];
    }

    $sql = "
        SELECT COUNT(*)
        FROM customer_wishlist
        WHERE user_id = :user_id
    ";

    $stmt = wishlistQuery($sql, [
        'user_id' => $userId
    ]);

    $count = (int) $stmt->fetchColumn();

    $cache['counts'][$userId] = $count;

    return $count;
}


/* ==========================================================
   GET CURRENT CUSTOMER WISHLIST COUNT

   Useful for public navbar and customer dashboard.
========================================================== */

function wishlistGetCurrentCount(): int
{
    $userId = wishlistCurrentCustomerId();

    if ($userId <= 0) {
        return 0;
    }

    return wishlistGetCount($userId);
}


/* ==========================================================
   GET ALL SAVED PRODUCT IDS
========================================================== */

function wishlistGetProductIds(int $userId): array
{
    if ($userId <= 0) {
        return [];
    }

    wishlistRequireOwner($userId);

    $cache = &wishlistCache();

    if (isset($cache['product_ids'][$userId])) {
        return $cache['product_ids'][$userId];
    }

    $sql = "
        SELECT product_id
        FROM customer_wishlist
        WHERE user_id = :user_id
        ORDER BY created_at DESC, id DESC
    ";

    $stmt = wishlistQuery($sql, [
        'user_id' => $userId
    ]);

    $productIds = array_map(
        'intval',
        $stmt->fetchAll(PDO::FETCH_COLUMN)
    );

    $cache['product_ids'][$userId] = $productIds;
    $cache['counts'][$userId] = count($productIds);

    return $productIds;
}


/* ==========================================================
   GET CURRENT CUSTOMER SAVED PRODUCT IDS
========================================================== */

function wishlistGetCurrentProductIds(): array
{
    $userId = wishlistCurrentCustomerId();

    if ($userId <= 0) {
        return [];
    }

    return wishlistGetProductIds($userId);
}


/* ==========================================================
   GET PRODUCT LOOKUP MAP

   Example:
   [
       10 => true,
       15 => true,
       21 => true
   ]

   Useful for fast wishlist checks in product loops.
========================================================== */

function wishlistGetProductMap(int $userId): array
{
    return array_fill_keys(
        wishlistGetProductIds($userId),
        true
    );
}


/* ==========================================================
   CHECK IF PRODUCT IS SAVED
========================================================== */

function wishlistIsSaved(
    int $userId,
    int $productId
): bool {
    if ($userId <= 0 || $productId <= 0) {
        return false;
    }

    $productIds = wishlistGetProductIds($userId);

    return in_array(
        $productId,
        $productIds,
        true
    );
}


/* ==========================================================
   CHECK CURRENT CUSTOMER SAVED PRODUCT
========================================================== */

function wishlistIsCurrentProductSaved(
    int $productId
): bool {
    $userId = wishlistCurrentCustomerId();

    if ($userId <= 0) {
        return false;
    }

    return wishlistIsSaved(
        $userId,
        $productId
    );
}


/* ==========================================================
   VALIDATE PRODUCT ELIGIBILITY

   Uses the existing public product visibility rules.
========================================================== */

function wishlistValidateProduct(int $productId): array
{
    if ($productId <= 0) {
        return [
            'valid' => false,
            'message' => 'Invalid product selected.',
            'product' => null
        ];
    }

    $product = productGetById($productId);

    if (!$product) {
        return [
            'valid' => false,
            'message' => 'This product is currently unavailable.',
            'product' => null
        ];
    }

    if (($product['status'] ?? '') !== 'active') {
        return [
            'valid' => false,
            'message' => 'This product is not available.',
            'product' => null
        ];
    }

    if (
        !productCanBuy($product) &&
        !productCanRent($product)
    ) {
        return [
            'valid' => false,
            'message' => 'This product is not available for purchase or rent.',
            'product' => null
        ];
    }

    return [
        'valid' => true,
        'message' => 'Product is available.',
        'product' => $product
    ];
}


/* ==========================================================
   ADD PRODUCT TO WISHLIST

   The unique database constraint prevents duplicate
   entries even during simultaneous requests.
========================================================== */

function wishlistAdd(
    int $userId,
    int $productId
): array {
    wishlistRequireOwner($userId);

    if ($productId <= 0) {
        return [
            'success' => false,
            'saved' => false,
            'message' => 'Invalid product selected.',
            'wishlist_count' => wishlistGetCount($userId)
        ];
    }

    if (wishlistIsSaved($userId, $productId)) {
        return [
            'success' => true,
            'saved' => true,
            'message' => 'Product is already in your wishlist.',
            'wishlist_count' => wishlistGetCount($userId)
        ];
    }

    $validation = wishlistValidateProduct($productId);

    if (!$validation['valid']) {
        return [
            'success' => false,
            'saved' => false,
            'message' => $validation['message'],
            'wishlist_count' => wishlistGetCount($userId)
        ];
    }

    /*
     * INSERT ... SELECT performs an additional
     * visibility check during insertion.
     */

    $sql = "
        INSERT INTO customer_wishlist (
            user_id,
            product_id
        )
        SELECT
            :user_id,
            p.id
        " . productBaseJoins() . "
        WHERE p.id = :product_id
          AND " . productVisibilityCondition() . "
        ON DUPLICATE KEY UPDATE
            id = customer_wishlist.id
    ";

    wishlistQuery($sql, [
        'user_id' => $userId,
        'product_id' => $productId
    ]);

    wishlistInvalidateCache($userId);

    $saved = wishlistIsSaved(
        $userId,
        $productId
    );

    return [
        'success' => $saved,
        'saved' => $saved,
        'message' => $saved
            ? 'Product added to your wishlist.'
            : 'This product is no longer available.',
        'wishlist_count' => wishlistGetCount($userId)
    ];
}


/* ==========================================================
   REMOVE PRODUCT FROM WISHLIST

   Unavailable and sold products can also be removed.
========================================================== */

function wishlistRemove(
    int $userId,
    int $productId
): array {
    wishlistRequireOwner($userId);

    if ($productId <= 0) {
        return [
            'success' => false,
            'saved' => false,
            'message' => 'Invalid product selected.',
            'wishlist_count' => wishlistGetCount($userId)
        ];
    }

    $sql = "
        DELETE FROM customer_wishlist
        WHERE user_id = :user_id
          AND product_id = :product_id
    ";

    $stmt = wishlistQuery($sql, [
        'user_id' => $userId,
        'product_id' => $productId
    ]);

    $removed = $stmt->rowCount() > 0;

    wishlistInvalidateCache($userId);

    return [
        'success' => true,
        'saved' => false,
        'message' => $removed
            ? 'Product removed from your wishlist.'
            : 'Product is not in your wishlist.',
        'wishlist_count' => wishlistGetCount($userId)
    ];
}


/* ==========================================================
   SET PRODUCT WISHLIST STATUS

   Explicit add/remove operations are safer than toggle
   operations when requests are retried.
========================================================== */

function wishlistSetSaved(
    int $userId,
    int $productId,
    bool $saved
): array {
    if ($saved) {
        return wishlistAdd(
            $userId,
            $productId
        );
    }

    return wishlistRemove(
        $userId,
        $productId
    );
}


/* ==========================================================
   CLEAR COMPLETE WISHLIST
========================================================== */

function wishlistClear(int $userId): array
{
    wishlistRequireOwner($userId);

    $sql = "
        DELETE FROM customer_wishlist
        WHERE user_id = :user_id
    ";

    $stmt = wishlistQuery($sql, [
        'user_id' => $userId
    ]);

    $removedCount = $stmt->rowCount();

    wishlistInvalidateCache($userId);

    return [
        'success' => true,
        'saved' => false,
        'removed_count' => $removedCount,
        'message' => $removedCount > 0
            ? 'Your wishlist has been cleared.'
            : 'Your wishlist is already empty.',
        'wishlist_count' => wishlistGetCount($userId)
    ];
}


/* ==========================================================
   GET WISHLIST SORT OPTIONS
========================================================== */

function wishlistGetSortOptions(): array
{
    return [
        'newest' => 'Recently Added',
        'oldest' => 'Oldest Added',
        'name_asc' => 'Product Name: A to Z',
        'name_desc' => 'Product Name: Z to A',
        'price_low_high' => 'Price: Low to High',
        'price_high_low' => 'Price: High to Low'
    ];
}


/* ==========================================================
   NORMALIZE WISHLIST SORT
========================================================== */

function wishlistNormalizeSort(string $sort): string
{
    $options = wishlistGetSortOptions();

    return array_key_exists($sort, $options)
        ? $sort
        : 'newest';
}


/* ==========================================================
   GET WISHLIST SORT SQL
========================================================== */

function wishlistOrderBy(
    string $sort = 'newest'
): string {
    $sort = wishlistNormalizeSort($sort);

    $priceExpression = "
        CASE
            WHEN p.listing_type = 'rent'
                THEN p.rent_per_day
            ELSE p.selling_price
        END
    ";

    return match ($sort) {

        'oldest' =>
        'cw.created_at ASC, cw.id ASC',

        'name_asc' =>
        'p.name ASC, cw.id DESC',

        'name_desc' =>
        'p.name DESC, cw.id DESC',

        'price_low_high' =>
        "($priceExpression) IS NULL ASC,
             ($priceExpression) ASC,
             cw.id DESC",

        'price_high_low' =>
        "($priceExpression) IS NULL ASC,
             ($priceExpression) DESC,
             cw.id DESC",

        default =>
        'cw.created_at DESC, cw.id DESC'
    };
}


/* ==========================================================
   PRODUCT AVAILABILITY CONDITION

   Includes listing, seller, user, category and
   subcategory visibility checks.
========================================================== */

function wishlistAvailabilityCondition(): string
{
    return "
        (" . productVisibilityCondition() . ")
        AND (
            (
                p.listing_type IN ('sell', 'both')
                AND p.selling_price > 0
            )
            OR
            (
                p.listing_type IN ('rent', 'both')
                AND p.rent_per_day > 0
            )
        )
    ";
}


/* ==========================================================
   GET ALL WISHLIST PRODUCTS WITH PAGINATION

   Unlike the public product catalogue, the wishlist
   also includes products that became unavailable.

   Private product information is removed from the
   returned data for unavailable listings.
========================================================== */

function wishlistGetAll(
    int $userId,
    int $page = 1,
    int $perPage = WISHLIST_PER_PAGE,
    string $sort = 'newest'
): array {
    wishlistRequireOwner($userId);

    $page = max(1, $page);

    $perPage = max(
        1,
        min($perPage, WISHLIST_MAX_PER_PAGE)
    );

    $sort = wishlistNormalizeSort($sort);

    $totalProducts = wishlistGetCount($userId);

    $totalPages = $totalProducts > 0
        ? (int) ceil($totalProducts / $perPage)
        : 0;

    if ($totalPages > 0) {
        $page = min($page, $totalPages);
    } else {
        $page = 1;
    }

    $offset = ($page - 1) * $perPage;

    $orderBy = wishlistOrderBy($sort);

    $availabilityCondition =
        wishlistAvailabilityCondition();

    $sql = "
        SELECT

            " . productSelectColumns() . ",

            cw.id AS wishlist_id,

            cw.created_at AS wishlist_added_at,

            CASE
                WHEN $availabilityCondition
                    THEN 1
                ELSE 0
            END AS wishlist_is_available

        FROM customer_wishlist cw

        INNER JOIN products p
            ON cw.product_id = p.id

        LEFT JOIN seller_profiles sp
            ON p.seller_id = sp.id

        LEFT JOIN users u
            ON sp.user_id = u.id

        LEFT JOIN categories c
            ON p.category_id = c.id

        LEFT JOIN subcategories sc
            ON p.subcategory_id = sc.id
           AND p.category_id = sc.category_id

        WHERE cw.user_id = :user_id

        ORDER BY $orderBy

        LIMIT :limit
        OFFSET :offset
    ";

    $stmt = wishlistQuery($sql, [
        'user_id' => $userId,
        'limit' => $perPage,
        'offset' => $offset
    ]);

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($products as &$product) {

        $product['wishlist_id'] =
            (int) $product['wishlist_id'];

        $product['wishlist_is_saved'] = true;

        $product['wishlist_is_available'] =
            (bool) $product['wishlist_is_available'];

        if (!$product['wishlist_is_available']) {

            /*
             * Do not expose private or unpublished
             * listing details to customers.
             */

            $isSold =
                ($product['status'] ?? '') === 'sold';

            $product = [
                'id' => (int) $product['id'],

                'wishlist_id' =>
                $product['wishlist_id'],

                'wishlist_added_at' =>
                $product['wishlist_added_at'],

                'wishlist_is_saved' => true,

                'wishlist_is_available' => false,

                'name' => $isSold
                    ? 'Sold Product'
                    : 'Unavailable Product',

                'status' => $isSold
                    ? 'sold'
                    : 'unavailable',

                'primary_image' => null,

                'wishlist_availability_label' =>
                $isSold ? 'Sold' : 'Unavailable'
            ];

            continue;
        }

        $product['wishlist_availability_label'] =
            'Available';
    }

    unset($product);

    $displayedProducts = count($products);

    return [
        'products' => $products,

        'total_products' => $totalProducts,

        'total_pages' => $totalPages,

        'current_page' => $page,

        'per_page' => $perPage,

        'offset' => $offset,

        'from' => $displayedProducts > 0
            ? $offset + 1
            : 0,

        'to' => $displayedProducts > 0
            ? $offset + $displayedProducts
            : 0,

        'has_previous' => $page > 1,

        'has_next' => $page < $totalPages,

        'sort' => $sort
    ];
}


/* ==========================================================
   GET WISHLIST STATISTICS

   Useful for wishlist page and customer dashboard.
========================================================== */

function wishlistGetStatistics(int $userId): array
{
    wishlistRequireOwner($userId);

    $availabilityCondition =
        wishlistAvailabilityCondition();

    $sql = "
        SELECT

            COUNT(*) AS total_products,

            COALESCE(
                SUM(
                    CASE
                        WHEN $availabilityCondition
                            THEN 1
                        ELSE 0
                    END
                ),
                0
            ) AS available_products,

            COALESCE(
                SUM(
                    CASE
                        WHEN ($availabilityCondition)
                         AND p.listing_type IN ('sell', 'both')
                         AND p.selling_price > 0
                            THEN 1
                        ELSE 0
                    END
                ),
                0
            ) AS purchase_products,

            COALESCE(
                SUM(
                    CASE
                        WHEN ($availabilityCondition)
                         AND p.listing_type IN ('rent', 'both')
                         AND p.rent_per_day > 0
                            THEN 1
                        ELSE 0
                    END
                ),
                0
            ) AS rental_products

        FROM customer_wishlist cw

        INNER JOIN products p
            ON cw.product_id = p.id

        LEFT JOIN seller_profiles sp
            ON p.seller_id = sp.id

        LEFT JOIN users u
            ON sp.user_id = u.id

        LEFT JOIN categories c
            ON p.category_id = c.id

        LEFT JOIN subcategories sc
            ON p.subcategory_id = sc.id
           AND p.category_id = sc.category_id

        WHERE cw.user_id = :user_id
    ";

    $stmt = wishlistQuery($sql, [
        'user_id' => $userId
    ]);

    $statistics = $stmt->fetch(PDO::FETCH_ASSOC);

    $total = (int) (
        $statistics['total_products'] ?? 0
    );

    $available = (int) (
        $statistics['available_products'] ?? 0
    );

    return [
        'total_products' => $total,

        'available_products' => $available,

        'unavailable_products' =>
        max(0, $total - $available),

        'purchase_products' => (int) (
            $statistics['purchase_products'] ?? 0
        ),

        'rental_products' => (int) (
            $statistics['rental_products'] ?? 0
        )
    ];
}


/* ==========================================================
   REMOVE ALL UNAVAILABLE PRODUCTS
========================================================== */

function wishlistRemoveUnavailable(int $userId): array
{
    wishlistRequireOwner($userId);

    $availabilityCondition =
        wishlistAvailabilityCondition();

    $sql = "
        DELETE cw

        FROM customer_wishlist cw

        INNER JOIN products p
            ON cw.product_id = p.id

        LEFT JOIN seller_profiles sp
            ON p.seller_id = sp.id

        LEFT JOIN users u
            ON sp.user_id = u.id

        LEFT JOIN categories c
            ON p.category_id = c.id

        LEFT JOIN subcategories sc
            ON p.subcategory_id = sc.id
           AND p.category_id = sc.category_id

        WHERE cw.user_id = :user_id

          AND CASE
                WHEN $availabilityCondition
                    THEN 0
                ELSE 1
              END = 1
    ";

    $stmt = wishlistQuery($sql, [
        'user_id' => $userId
    ]);

    $removedCount = $stmt->rowCount();

    wishlistInvalidateCache($userId);

    return [
        'success' => true,

        'removed_count' => $removedCount,

        'message' => $removedCount > 0
            ? 'Unavailable products removed from your wishlist.'
            : 'There are no unavailable products to remove.',

        'wishlist_count' => wishlistGetCount($userId)
    ];
}


/* ==========================================================
   WISHLIST PAGINATION URL
========================================================== */

function wishlistPageUrl(
    int $page = 1,
    string $sort = 'newest'
): string {
    $params = [];

    $page = max(1, $page);

    $sort = wishlistNormalizeSort($sort);

    if ($page > 1) {
        $params['page'] = $page;
    }

    if ($sort !== 'newest') {
        $params['sort'] = $sort;
    }

    return wishlistUrl($params);
}


/* ==========================================================
   GET PAGINATION PAGE NUMBERS
========================================================== */

function wishlistPaginationPages(
    int $currentPage,
    int $totalPages
): array {
    return productPaginationPages(
        $currentPage,
        $totalPages
    );
}


/* ==========================================================
   FORMAT WISHLIST ADDED DATE
========================================================== */

function wishlistFormatAddedDate(
    ?string $date
): string {
    if (empty($date)) {
        return '';
    }

    $timestamp = strtotime($date);

    if ($timestamp === false) {
        return '';
    }

    return date('d M Y', $timestamp);
}


/* ==========================================================
   SAFE RETURN URL

   Only approved public pages are accepted.
   Prevents external URL redirection attacks.
========================================================== */

function wishlistSafeReturnUrl(
    ?string $returnUrl
): string {
    $fallback = wishlistUrl();

    if (
        empty($returnUrl) ||
        strlen($returnUrl) > 4096
    ) {
        return $fallback;
    }

    if (
        preg_match('/[\x00-\x20\x7F]/', $returnUrl) ||
        str_contains($returnUrl, '\\') ||
        str_starts_with($returnUrl, '//')
    ) {
        return $fallback;
    }

    $base = parse_url(productUrl());

    $target = parse_url($returnUrl);

    if ($base === false || $target === false) {
        return $fallback;
    }

    if (
        isset($target['user']) ||
        isset($target['pass'])
    ) {
        return $fallback;
    }

    if (isset($target['scheme'])) {

        if (
            strtolower($target['scheme']) !==
            strtolower($base['scheme'] ?? '')
        ) {
            return $fallback;
        }
    }

    if (isset($target['host'])) {

        if (
            strtolower($target['host']) !==
            strtolower($base['host'] ?? '')
        ) {
            return $fallback;
        }

        $basePort = $base['port'] ??
            (($base['scheme'] ?? '') === 'https'
                ? 443 : 80);

        $targetPort = $target['port'] ??
            (($target['scheme'] ?? '') === 'https'
                ? 443 : 80);

        if ($basePort !== $targetPort) {
            return $fallback;
        }
    }

    $basePath = rtrim(
        $base['path'] ?? '/',
        '/'
    ) . '/';

    $path = $target['path'] ?? '';

    if (str_starts_with($path, '/')) {

        if (!str_starts_with($path, $basePath)) {
            return $fallback;
        }

        $path = substr(
            $path,
            strlen($basePath)
        );
    }

    $allowedPages = [
        '',
        'index.php',
        'products.php',
        'product-details.php',
        'wishlist.php',
        'customer/dashboard.php'
    ];

    if (!in_array($path, $allowedPages, true)) {
        return $fallback;
    }

    $safeUrl = productUrl($path);

    if (!empty($target['query'])) {
        $safeUrl .= '?' . $target['query'];
    }

    return $safeUrl;
}


/* ==========================================================
   GET CURRENT PAGE RETURN URL
========================================================== */

function wishlistCurrentReturnUrl(): string
{
    return wishlistSafeReturnUrl(
        $_SERVER['REQUEST_URI'] ?? null
    );
}


/* ==========================================================
   GET CUSTOMER LOGIN URL

   The return parameter will be handled when we
   update customer/login.php.
========================================================== */

function wishlistLoginUrl(
    ?string $returnUrl = null
): string {
    $returnUrl = wishlistSafeReturnUrl(
        $returnUrl ?? wishlistCurrentReturnUrl()
    );

    return customerUrl('login.php') .
        '?' .
        http_build_query([
            'return' => $returnUrl
        ]);
}


/* ==========================================================
   WISHLIST CSRF TOKEN
========================================================== */

function wishlistCsrfToken(): string
{
    return customerCsrfToken();
}


/* ==========================================================
   WISHLIST CSRF HIDDEN FIELD
========================================================== */

function wishlistCsrfField(): string
{
    return '<input type="hidden" name="csrf" value="' .
        wishlistEscape(wishlistCsrfToken()) .
        '">';
}
