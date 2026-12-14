<?php

declare(strict_types=1);

/* ==========================================================
   CLOTHONRENT - PUBLIC PRODUCT COMMON FUNCTIONS
   File: includes/product-common.php
========================================================== */

require_once __DIR__ . '/../config/config.php';

require_once ROOT_PATH . '/includes/session.php';

require_once ROOT_PATH . '/config/database.php';


/* ==========================================================
   1. CONFIGURATION
========================================================== */

const PRODUCT_PER_PAGE = 24;

const PRODUCT_MAX_PER_PAGE = 100;

const PRODUCT_DEFAULT_SORT = 'newest';


/* ==========================================================
   2. DATABASE CONNECTION
========================================================== */

function productDb(): PDO
{
    global $pdo;

    if (!isset($pdo) || !($pdo instanceof PDO)) {

        throw new RuntimeException(
            'Database connection is not available.'
        );
    }

    return $pdo;
}


/* ==========================================================
   3. EXECUTE DATABASE QUERY
========================================================== */

function productQuery(
    string $sql,
    array $params = []
): PDOStatement {

    $statement = productDb()->prepare($sql);

    foreach ($params as $key => $value) {

        $parameter = is_int($key)
            ? $key + 1
            : $key;

        if (is_int($value)) {

            $type = PDO::PARAM_INT;
        } elseif (is_bool($value)) {

            $type = PDO::PARAM_BOOL;
        } elseif ($value === null) {

            $type = PDO::PARAM_NULL;
        } else {

            $type = PDO::PARAM_STR;
        }

        $statement->bindValue(
            $parameter,
            $value,
            $type
        );
    }

    $statement->execute();

    return $statement;
}


/* ==========================================================
   4. HTML ESCAPING
========================================================== */

function productEscape($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}


/* ==========================================================
   5. URL HELPERS
========================================================== */

function productUrl(string $path = ''): string
{
    return rtrim(BASE_URL, '/') .
        '/' .
        ltrim($path, '/');
}


function productDetailsUrl(int $productId): string
{
    return productUrl(
        'product-details.php?id=' . $productId
    );
}


function productCatalogueUrl(
    array $params = []
): string {

    $params = array_filter(
        $params,
        static function ($value) {

            return $value !== null &&
                $value !== '' &&
                $value !== [];
        }
    );

    $url = productUrl('products.php');

    if (!empty($params)) {

        $url .= '?' . http_build_query($params);
    }

    return $url;
}


/* ==========================================================
   6. PRICE FORMATTING
========================================================== */

function productMoney($amount): string
{
    if ($amount === null || !is_numeric($amount)) {

        return 'N/A';
    }

    return '₹' . number_format(
        (float) $amount,
        2
    );
}


/* ==========================================================
   7. PRODUCT IMAGE URL
========================================================== */

function productImageUrl(?string $imagePath): string
{
    $placeholder = productUrl(
        'assets/images/product-placeholder.svg'
    );

    if (empty($imagePath)) {

        return $placeholder;
    }

    $imagePath = str_replace(
        '\\',
        '/',
        trim($imagePath)
    );

    $imagePath = ltrim($imagePath, '/');

    /*
     * Support filenames and relative upload paths.
     */

    if (strpos($imagePath, '/') === false) {

        $imagePath =
            'uploads/products/' . $imagePath;
    }

    /*
     * Allow only supported local product images.
     */

    if (!preg_match(
        '~^uploads/products/(?:[a-zA-Z0-9_-]+/)*'
            . '[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$~iD',
        $imagePath
    )) {

        return $placeholder;
    }

    $uploadDirectory = realpath(
        ROOT_PATH . '/uploads/products'
    );

    $actualPath = realpath(
        ROOT_PATH . '/' . $imagePath
    );

    if (
        $uploadDirectory === false ||
        $actualPath === false ||
        !is_file($actualPath)
    ) {

        return $placeholder;
    }

    if (!str_starts_with(
        $actualPath,
        $uploadDirectory . DIRECTORY_SEPARATOR
    )) {

        return $placeholder;
    }

    return productUrl($imagePath);
}


/* ==========================================================
   8. GET REQUEST PARAMETERS
========================================================== */

function productGet(
    string $key,
    string $default = ''
): string {

    $value = $_GET[$key] ?? $default;

    return is_string($value)
        ? trim($value)
        : $default;
}


function productGetInt(
    string $key,
    int $default = 0
): int {

    $value = $_GET[$key] ?? $default;

    if (!is_scalar($value)) {

        return $default;
    }

    $validated = filter_var(
        $value,
        FILTER_VALIDATE_INT
    );

    if ($validated === false) {

        return $default;
    }

    return (int) $validated;
}


/* ==========================================================
   9. PRODUCT VISIBILITY RULES
========================================================== */

function productVisibilityCondition(): string
{
    return "
        p.status = 'active'

        AND sp.verification_status = 'verified'

        AND sp.status = 'active'

        AND u.status = 'active'

        AND c.status = 'active'

        AND sc.status = 'active'
    ";
}


/* ==========================================================
   10. COMMON PRODUCT TABLE JOINS
========================================================== */

function productBaseJoins(): string
{
    return "
        FROM products p

        INNER JOIN seller_profiles sp
            ON sp.id = p.seller_id

        INNER JOIN users u
            ON u.id = sp.user_id

        INNER JOIN categories c
            ON c.id = p.category_id

        INNER JOIN subcategories sc
            ON sc.id = p.subcategory_id
            AND sc.category_id = p.category_id
    ";
}


/* ==========================================================
   11. COMMON PRODUCT SELECT COLUMNS
========================================================== */

function productSelectColumns(): string
{
    return "
        p.*,

        c.name AS category_name,

        sc.name AS subcategory_name,

        sp.seller_code,

        sp.seller_type,

        sp.business_name,

        sp.city AS seller_city,

        sp.state AS seller_state,

        sp.verification_status
            AS seller_verification_status,

        u.name AS seller_name,

        (
            SELECT pi.image_path

            FROM product_images pi

            WHERE pi.product_id = p.id

            ORDER BY
                pi.is_primary DESC,
                pi.display_order ASC,
                pi.id ASC

            LIMIT 1

        ) AS primary_image
    ";
}


/* ==========================================================
   12. NORMALIZE PRODUCT FILTERS
========================================================== */

function productNormalizeFilters(
    array $filters
): array {

    $normalized = [];

    $stringValue = static function ($value): string {

        return is_string($value)
            ? trim($value)
            : '';
    };

    $integerValue = static function ($value): int {

        if (!is_scalar($value)) {

            return 0;
        }

        $result = filter_var(
            $value,
            FILTER_VALIDATE_INT
        );

        return $result === false
            ? 0
            : max(0, (int) $result);
    };


    /* Search */

    $normalized['search'] = mb_substr(
        $stringValue($filters['search'] ?? ''),
        0,
        150,
        'UTF-8'
    );


    /* Listing Type */

    $listingType = $stringValue(
        $filters['listing_type'] ?? ''
    );

    $allowedListingTypes = [
        'sell',
        'rent',
        'both'
    ];

    $normalized['listing_type'] = in_array(
        $listingType,
        $allowedListingTypes,
        true
    ) ? $listingType : '';


    /* Gender */

    $gender = $stringValue(
        $filters['gender'] ?? ''
    );

    $allowedGenders = [
        'men',
        'women',
        'kids',
        'unisex'
    ];

    $normalized['gender'] = in_array(
        $gender,
        $allowedGenders,
        true
    ) ? $gender : '';


    /* Category */

    $normalized['category_id'] = $integerValue(
        $filters['category_id'] ?? 0
    );


    /* Subcategory */

    $normalized['subcategory_id'] = $integerValue(
        $filters['subcategory_id'] ?? 0
    );


    /* Size */

    $normalized['size'] = mb_substr(
        $stringValue($filters['size'] ?? ''),
        0,
        30,
        'UTF-8'
    );


    /* Brand */

    $normalized['brand'] = mb_substr(
        $stringValue($filters['brand'] ?? ''),
        0,
        100,
        'UTF-8'
    );


    /* Color */

    $normalized['color'] = mb_substr(
        $stringValue($filters['color'] ?? ''),
        0,
        50,
        'UTF-8'
    );


    /* Clothing Condition */

    $condition = $stringValue(
        $filters['condition'] ?? ''
    );

    $allowedConditions = [
        'new',
        'like_new',
        'good',
        'fair'
    ];

    $normalized['condition'] = in_array(
        $condition,
        $allowedConditions,
        true
    ) ? $condition : '';


    /* Seller Location */

    $normalized['city'] = mb_substr(
        $stringValue($filters['city'] ?? ''),
        0,
        100,
        'UTF-8'
    );

    $normalized['state'] = mb_substr(
        $stringValue($filters['state'] ?? ''),
        0,
        100,
        'UTF-8'
    );


    /* Delivery Type */

    $deliveryType = $stringValue(
        $filters['delivery_type'] ?? ''
    );

    $allowedDeliveryTypes = [
        'pickup',
        'delivery',
        'both'
    ];

    $normalized['delivery_type'] = in_array(
        $deliveryType,
        $allowedDeliveryTypes,
        true
    ) ? $deliveryType : '';


    /* Price Range */

    foreach (['min_price', 'max_price'] as $key) {

        $value = $filters[$key] ?? '';

        $normalized[$key] = '';

        if (
            is_scalar($value) &&
            $value !== '' &&
            is_numeric($value)
        ) {

            $price = (float) $value;

            if (
                is_finite($price) &&
                $price >= 0 &&
                $price <= 9999999999.99
            ) {

                $normalized[$key] = number_format(
                    $price,
                    2,
                    '.',
                    ''
                );
            }
        }
    }


    /* Correct Reversed Price Range */

    if (
        $normalized['min_price'] !== '' &&
        $normalized['max_price'] !== '' &&
        (float) $normalized['min_price'] >
        (float) $normalized['max_price']
    ) {

        [
            $normalized['min_price'],
            $normalized['max_price']

        ] = [

            $normalized['max_price'],
            $normalized['min_price']
        ];
    }


    /* Sorting */

    $sort = $stringValue(
        $filters['sort'] ?? PRODUCT_DEFAULT_SORT
    );

    $allowedSortOptions = [
        'newest',
        'oldest',
        'price_low_high',
        'price_high_low',
        'name_asc',
        'name_desc'
    ];

    $normalized['sort'] = in_array(
        $sort,
        $allowedSortOptions,
        true
    ) ? $sort : PRODUCT_DEFAULT_SORT;


    /* Pagination */

    $normalized['page'] = max(
        1,
        $integerValue($filters['page'] ?? 1)
    );

    return $normalized;
}


/* ==========================================================
   13. GET FILTERS FROM URL
========================================================== */

function productGetFilters(): array
{
    return productNormalizeFilters($_GET);
}


/* ==========================================================
   14. PRICE EXPRESSION
========================================================== */

function productPriceExpression(
    string $listingType = ''
): string {

    /*
     * Rental mode uses daily rental price.
     */

    if ($listingType === 'rent') {

        return 'p.rent_per_day';
    }

    /*
     * Purchase mode uses selling price.
     */

    if (
        $listingType === 'sell' ||
        $listingType === 'both'
    ) {

        return 'p.selling_price';
    }

    /*
     * Default catalogue price:
     * Rent-only products use daily rent.
     * Sell and Both products use selling price.
     */

    return "
        CASE

            WHEN p.listing_type = 'rent'
                THEN p.rent_per_day

            ELSE p.selling_price

        END
    ";
}


/* ==========================================================
   15. BUILD PRODUCT FILTER CONDITIONS
========================================================== */

function productBuildFilters(
    array $filters
): array {

    $filters = productNormalizeFilters($filters);

    $conditions = [
        productVisibilityCondition()
    ];

    $params = [];


    /* Search Filter */

    if ($filters['search'] !== '') {

        $search = '%' . strtr(
            $filters['search'],
            [
                '!' => '!!',
                '%' => '!%',
                '_' => '!_'
            ]
        ) . '%';

        $conditions[] = "
            (
                p.name LIKE :search_name ESCAPE '!'

                OR p.description LIKE :search_description
                    ESCAPE '!'

                OR p.brand LIKE :search_brand ESCAPE '!'

                OR p.product_code LIKE :search_code
                    ESCAPE '!'

                OR c.name LIKE :search_category ESCAPE '!'

                OR sc.name LIKE :search_subcategory
                    ESCAPE '!'
            )
        ";

        $params[':search_name'] = $search;

        $params[':search_description'] = $search;

        $params[':search_brand'] = $search;

        $params[':search_code'] = $search;

        $params[':search_category'] = $search;

        $params[':search_subcategory'] = $search;
    }


    /* Listing Type */

    if ($filters['listing_type'] === 'sell') {

        $conditions[] = "
            p.listing_type IN ('sell', 'both')
        ";
    } elseif ($filters['listing_type'] === 'rent') {

        $conditions[] = "
            p.listing_type IN ('rent', 'both')
        ";
    } elseif ($filters['listing_type'] === 'both') {

        $conditions[] = "
            p.listing_type = 'both'
        ";
    }


    /* Gender */

    if ($filters['gender'] !== '') {

        $conditions[] = 'p.gender = :gender';

        $params[':gender'] = $filters['gender'];
    }


    /* Category */

    if ($filters['category_id'] > 0) {

        $conditions[] =
            'p.category_id = :category_id';

        $params[':category_id'] =
            $filters['category_id'];
    }


    /* Subcategory */

    if ($filters['subcategory_id'] > 0) {

        $conditions[] =
            'p.subcategory_id = :subcategory_id';

        $params[':subcategory_id'] =
            $filters['subcategory_id'];
    }


    /* Size */

    if ($filters['size'] !== '') {

        $conditions[] = 'p.size = :size';

        $params[':size'] = $filters['size'];
    }


    /* Brand */

    if ($filters['brand'] !== '') {

        $conditions[] = 'p.brand = :brand';

        $params[':brand'] = $filters['brand'];
    }


    /* Color */

    if ($filters['color'] !== '') {

        $conditions[] = 'p.color = :color';

        $params[':color'] = $filters['color'];
    }


    /* Clothing Condition */

    if ($filters['condition'] !== '') {

        $conditions[] =
            'p.clothing_condition = :condition';

        $params[':condition'] =
            $filters['condition'];
    }


    /* Seller City */

    if ($filters['city'] !== '') {

        $conditions[] = 'sp.city = :city';

        $params[':city'] = $filters['city'];
    }


    /* Seller State */

    if ($filters['state'] !== '') {

        $conditions[] = 'sp.state = :state';

        $params[':state'] = $filters['state'];
    }


    /* Delivery Type */

    if ($filters['delivery_type'] === 'pickup') {

        $conditions[] = "
            p.delivery_type IN ('pickup', 'both')
        ";
    } elseif (
        $filters['delivery_type'] === 'delivery'
    ) {

        $conditions[] = "
            p.delivery_type IN ('delivery', 'both')
        ";
    } elseif (
        $filters['delivery_type'] === 'both'
    ) {

        $conditions[] = "
            p.delivery_type = 'both'
        ";
    }


    /* Price Filter */

    $priceExpression = productPriceExpression(
        $filters['listing_type']
    );

    if ($filters['min_price'] !== '') {

        $conditions[] =
            "($priceExpression) >= :min_price";

        $params[':min_price'] =
            $filters['min_price'];
    }

    if ($filters['max_price'] !== '') {

        $conditions[] =
            "($priceExpression) <= :max_price";

        $params[':max_price'] =
            $filters['max_price'];
    }


    return [

        'where' => implode(
            ' AND ',
            $conditions
        ),

        'params' => $params
    ];
}


/* ==========================================================
   16. PRODUCT SORTING
========================================================== */

function productOrderBy(
    string $sort,
    string $listingType = ''
): string {

    $priceExpression = productPriceExpression(
        $listingType
    );

    switch ($sort) {

        case 'oldest':

            return 'p.created_at ASC, p.id ASC';


        case 'price_low_high':

            return "
                ($priceExpression) IS NULL ASC,
                ($priceExpression) ASC,
                p.id DESC
            ";


        case 'price_high_low':

            return "
                ($priceExpression) IS NULL ASC,
                ($priceExpression) DESC,
                p.id DESC
            ";


        case 'name_asc':

            return 'p.name ASC, p.id ASC';


        case 'name_desc':

            return 'p.name DESC, p.id DESC';


        case 'newest':

        default:

            return 'p.created_at DESC, p.id DESC';
    }
}


/* ==========================================================
   17. COUNT AVAILABLE PRODUCTS
========================================================== */

function productCount(
    array $filters = []
): int {

    $filterData = productBuildFilters($filters);

    $joins = productBaseJoins();

    $sql = "
        SELECT COUNT(*)

        $joins

        WHERE {$filterData['where']}
    ";

    return (int) productQuery(
        $sql,
        $filterData['params']
    )->fetchColumn();
}


/* ==========================================================
   18. GET PAGINATED PRODUCTS
========================================================== */

function productGetAll(
    array $filters = [],
    int $perPage = PRODUCT_PER_PAGE
): array {

    $filters = productNormalizeFilters($filters);

    $perPage = max(
        1,
        min($perPage, PRODUCT_MAX_PER_PAGE)
    );

    $totalProducts = productCount($filters);

    $totalPages = (int) ceil(
        $totalProducts / $perPage
    );

    $page = min(
        $filters['page'],
        max(1, $totalPages)
    );

    $offset = ($page - 1) * $perPage;

    $filterData = productBuildFilters($filters);

    $columns = productSelectColumns();

    $joins = productBaseJoins();

    $orderBy = productOrderBy(
        $filters['sort'],
        $filters['listing_type']
    );

    $sql = "
        SELECT $columns

        $joins

        WHERE {$filterData['where']}

        ORDER BY $orderBy

        LIMIT :limit

        OFFSET :offset
    ";

    $params = $filterData['params'];

    $params[':limit'] = $perPage;

    $params[':offset'] = $offset;

    $products = productQuery(
        $sql,
        $params
    )->fetchAll(PDO::FETCH_ASSOC);

    return [

        'products' => $products,

        'total_products' => $totalProducts,

        'total_pages' => $totalPages,

        'current_page' => $page,

        'per_page' => $perPage,

        'offset' => $offset,

        'from' => empty($products)
            ? 0
            : $offset + 1,

        'to' => empty($products)
            ? 0
            : $offset + count($products),

        'has_previous' => $page > 1,

        'has_next' => $page < $totalPages
    ];
}


/* ==========================================================
   19. GET PRODUCT BY ID
========================================================== */

function productGetById(int $productId): ?array
{
    if ($productId <= 0) {

        return null;
    }

    $columns = productSelectColumns();

    $joins = productBaseJoins();

    $visibility = productVisibilityCondition();

    $sql = "
        SELECT $columns

        $joins

        WHERE p.id = :product_id

        AND $visibility

        LIMIT 1
    ";

    $product = productQuery(

        $sql,

        [
            ':product_id' => $productId
        ]

    )->fetch(PDO::FETCH_ASSOC);

    return $product ?: null;
}


/* ==========================================================
   20. GET PRODUCT BY PRODUCT CODE
========================================================== */

function productGetByCode(
    string $productCode
): ?array {

    $productCode = trim($productCode);

    if ($productCode === '') {

        return null;
    }

    $columns = productSelectColumns();

    $joins = productBaseJoins();

    $visibility = productVisibilityCondition();

    $sql = "
        SELECT $columns

        $joins

        WHERE p.product_code = :product_code

        AND $visibility

        LIMIT 1
    ";

    $product = productQuery(

        $sql,

        [
            ':product_code' => $productCode
        ]

    )->fetch(PDO::FETCH_ASSOC);

    return $product ?: null;
}


/* ==========================================================
   21. GET ALL PRODUCT IMAGES
========================================================== */

function productGetImages(int $productId): array
{
    $joins = productBaseJoins();

    $visibility = productVisibilityCondition();

    $sql = "
        SELECT

            pi.id,

            pi.product_id,

            pi.image_path,

            pi.is_primary,

            pi.display_order

        $joins

        INNER JOIN product_images pi
            ON pi.product_id = p.id

        WHERE p.id = :product_id

        AND $visibility

        ORDER BY

            pi.is_primary DESC,

            pi.display_order ASC,

            pi.id ASC
    ";

    return productQuery(

        $sql,

        [
            ':product_id' => $productId
        ]

    )->fetchAll(PDO::FETCH_ASSOC);
}


/* ==========================================================
   22. GET ACTIVE CATEGORIES
========================================================== */

function productGetCategories(): array
{
    $sql = "
        SELECT

            id,

            name,

            status

        FROM categories

        WHERE status = 'active'

        ORDER BY name ASC
    ";

    return productQuery(
        $sql
    )->fetchAll(PDO::FETCH_ASSOC);
}


/* ==========================================================
   23. GET ACTIVE SUBCATEGORIES
========================================================== */

function productGetSubcategories(
    int $categoryId = 0
): array {

    $sql = "
        SELECT

            sc.id,

            sc.category_id,

            sc.name,

            c.name AS category_name

        FROM subcategories sc

        INNER JOIN categories c
            ON c.id = sc.category_id

        WHERE sc.status = 'active'

        AND c.status = 'active'
    ";

    $params = [];

    if ($categoryId > 0) {

        $sql .= "
            AND sc.category_id = :category_id
        ";

        $params[':category_id'] = $categoryId;
    }

    $sql .= "
        ORDER BY c.name ASC, sc.name ASC
    ";

    return productQuery(
        $sql,
        $params
    )->fetchAll(PDO::FETCH_ASSOC);
}


/* ==========================================================
   24. GET CATEGORY PRODUCT COUNTS
========================================================== */

function productGetCategoryCounts(): array
{
    $joins = productBaseJoins();

    $visibility = productVisibilityCondition();

    $sql = "
        SELECT

            c.id,

            c.name,

            COUNT(p.id) AS total_products

        $joins

        WHERE $visibility

        GROUP BY c.id, c.name

        ORDER BY c.name ASC
    ";

    return productQuery(
        $sql
    )->fetchAll(PDO::FETCH_ASSOC);
}


/* ==========================================================
   25. GET DISTINCT PRODUCT FILTER VALUES
========================================================== */

function productGetDistinctValues(
    string $field,
    array $filters = []
): array {

    /*
     * Only allow predefined database columns.
     */

    $allowedFields = [

        'size' => 'p.size',

        'brand' => 'p.brand',

        'color' => 'p.color',

        'city' => 'sp.city',

        'state' => 'sp.state'
    ];

    if (!isset($allowedFields[$field])) {

        return [];
    }

    $column = $allowedFields[$field];

    /*
     * Remove the current field filter so that
     * alternative values remain available.
     */

    unset($filters[$field]);

    $filterData = productBuildFilters($filters);

    $joins = productBaseJoins();

    $sql = "
        SELECT DISTINCT

            $column AS filter_value

        $joins

        WHERE {$filterData['where']}

        AND $column IS NOT NULL

        AND TRIM($column) <> ''

        ORDER BY filter_value ASC
    ";

    return productQuery(

        $sql,

        $filterData['params']

    )->fetchAll(PDO::FETCH_COLUMN);
}


/* ==========================================================
   26. GET AVAILABLE PRODUCT SIZES
========================================================== */

function productGetSizes(
    array $filters = []
): array {

    return productGetDistinctValues(
        'size',
        $filters
    );
}


/* ==========================================================
   27. GET AVAILABLE PRODUCT BRANDS
========================================================== */

function productGetBrands(
    array $filters = []
): array {

    return productGetDistinctValues(
        'brand',
        $filters
    );
}


/* ==========================================================
   28. GET AVAILABLE PRODUCT COLORS
========================================================== */

function productGetColors(
    array $filters = []
): array {

    return productGetDistinctValues(
        'color',
        $filters
    );
}


/* ==========================================================
   29. GET SELLER CITIES
========================================================== */

function productGetCities(
    array $filters = []
): array {

    return productGetDistinctValues(
        'city',
        $filters
    );
}


/* ==========================================================
   30. GET SELLER STATES
========================================================== */

function productGetStates(
    array $filters = []
): array {

    return productGetDistinctValues(
        'state',
        $filters
    );
}


/* ==========================================================
   31. GET PRODUCT PRICE RANGE
========================================================== */

function productGetPriceRange(
    array $filters = []
): array {

    unset(
        $filters['min_price'],
        $filters['max_price']
    );

    $filters = productNormalizeFilters($filters);

    $filterData = productBuildFilters($filters);

    $priceExpression = productPriceExpression(
        $filters['listing_type']
    );

    $joins = productBaseJoins();

    $sql = "
        SELECT

            MIN($priceExpression) AS min_price,

            MAX($priceExpression) AS max_price

        $joins

        WHERE {$filterData['where']}
    ";

    $result = productQuery(

        $sql,

        $filterData['params']

    )->fetch(PDO::FETCH_ASSOC);

    return [

        'min_price' => (float) (
            $result['min_price'] ?? 0
        ),

        'max_price' => (float) (
            $result['max_price'] ?? 0
        )
    ];
}


/* ==========================================================
   32. GET LATEST PRODUCTS
========================================================== */

function productGetLatest(
    int $limit = 8,
    string $listingType = ''
): array {

    $result = productGetAll(

        [
            'listing_type' => $listingType,

            'sort' => 'newest',

            'page' => 1
        ],

        $limit
    );

    return $result['products'];
}


/* ==========================================================
   33. GET RELATED PRODUCTS
========================================================== */

function productGetRelated(
    int $productId,
    int $categoryId,
    int $limit = 4
): array {

    $limit = max(
        1,
        min($limit, 24)
    );

    $columns = productSelectColumns();

    $joins = productBaseJoins();

    $visibility = productVisibilityCondition();

    $sql = "
        SELECT $columns

        $joins

        WHERE $visibility

        AND p.id <> :product_id

        AND p.category_id = :category_id

        ORDER BY p.created_at DESC, p.id DESC

        LIMIT :limit
    ";

    return productQuery(

        $sql,

        [
            ':product_id' => $productId,

            ':category_id' => $categoryId,

            ':limit' => $limit
        ]

    )->fetchAll(PDO::FETCH_ASSOC);
}


/* ==========================================================
   34. GET OTHER PRODUCTS FROM SAME SELLER
========================================================== */

function productGetSellerProducts(
    int $sellerId,
    int $excludeProductId = 0,
    int $limit = 4
): array {

    $limit = max(
        1,
        min($limit, 24)
    );

    $columns = productSelectColumns();

    $joins = productBaseJoins();

    $visibility = productVisibilityCondition();

    $sql = "
        SELECT $columns

        $joins

        WHERE $visibility

        AND p.seller_id = :seller_id

        AND p.id <> :exclude_product_id

        ORDER BY p.created_at DESC, p.id DESC

        LIMIT :limit
    ";

    return productQuery(

        $sql,

        [
            ':seller_id' => $sellerId,

            ':exclude_product_id' =>
            $excludeProductId,

            ':limit' => $limit
        ]

    )->fetchAll(PDO::FETCH_ASSOC);
}


/* ==========================================================
   35. CHECK WHETHER PRODUCT CAN BE PURCHASED
========================================================== */

function productCanBuy(array $product): bool
{
    return ($product['status'] ?? '') === 'active'

        && in_array(

            $product['listing_type'] ?? '',

            ['sell', 'both'],

            true
        )

        && isset($product['selling_price'])

        && (float) $product['selling_price'] > 0;
}


/* ==========================================================
   36. CHECK WHETHER PRODUCT CAN BE RENTED
========================================================== */

function productCanRent(array $product): bool
{
    return ($product['status'] ?? '') === 'active'

        && in_array(

            $product['listing_type'] ?? '',

            ['rent', 'both'],

            true
        )

        && isset($product['rent_per_day'])

        && (float) $product['rent_per_day'] > 0;
}


/* ==========================================================
   37. PRODUCT LISTING TYPE LABEL
========================================================== */

function productListingLabel(
    string $listingType
): string {

    $labels = [

        'sell' => 'For Sale',

        'rent' => 'For Rent',

        'both' => 'Buy or Rent'
    ];

    return $labels[$listingType]
        ?? 'Unavailable';
}


/* ==========================================================
   38. PRODUCT LISTING BADGE CLASS
========================================================== */

function productListingBadgeClass(
    string $listingType
): string {

    $classes = [

        'sell' => 'product-badge-sale',

        'rent' => 'product-badge-rent',

        'both' => 'product-badge-both'
    ];

    return $classes[$listingType]
        ?? 'product-badge-default';
}


/* ==========================================================
   39. CLOTHING CONDITION LABEL
========================================================== */

function productConditionLabel(
    string $condition
): string {

    $labels = [

        'new' => 'Brand New',

        'like_new' => 'Like New',

        'good' => 'Good Condition',

        'fair' => 'Fair Condition'
    ];

    return $labels[$condition]
        ?? 'Not Specified';
}


/* ==========================================================
   40. GENDER LABEL
========================================================== */

function productGenderLabel(
    string $gender
): string {

    $labels = [

        'men' => 'Men',

        'women' => 'Women',

        'kids' => 'Kids',

        'unisex' => 'Unisex'
    ];

    return $labels[$gender]
        ?? 'Not Specified';
}


/* ==========================================================
   41. DELIVERY TYPE LABEL
========================================================== */

function productDeliveryLabel(
    string $deliveryType
): string {

    $labels = [

        'pickup' => 'Self Pickup',

        'delivery' => 'Delivery Available',

        'both' => 'Delivery & Pickup'
    ];

    return $labels[$deliveryType]
        ?? 'Not Specified';
}


/* ==========================================================
   42. GET SELLER DISPLAY NAME
========================================================== */

function productSellerName(
    array $product
): string {

    if (
        ($product['seller_type'] ?? '') === 'business'

        && !empty($product['business_name'])
    ) {

        return (string) $product['business_name'];
    }

    return (string) (
        $product['seller_name'] ?? 'Seller'
    );
}


/* ==========================================================
   43. GET SELLER LOCATION
========================================================== */

function productSellerLocation(
    array $product
): string {

    $location = array_filter(

        [
            trim(
                (string) ($product['seller_city'] ?? '')
            ),

            trim(
                (string) ($product['seller_state'] ?? '')
            )
        ],

        static function ($value) {

            return $value !== '';
        }
    );

    return !empty($location)
        ? implode(', ', $location)
        : 'Location not specified';
}


/* ==========================================================
   44. CALCULATE PURCHASE DISCOUNT
========================================================== */

function productDiscountPercentage(
    array $product
): int {

    $originalPrice = (float) (
        $product['original_price'] ?? 0
    );

    $sellingPrice = (float) (
        $product['selling_price'] ?? 0
    );

    if (
        $originalPrice <= 0 ||

        $sellingPrice <= 0 ||

        $sellingPrice >= $originalPrice
    ) {

        return 0;
    }

    return (int) round(

        (
            ($originalPrice - $sellingPrice)

            / $originalPrice
        )

            * 100
    );
}


/* ==========================================================
   45. SHORT PRODUCT DESCRIPTION
========================================================== */

function productShortDescription(
    ?string $description,
    int $length = 120
): string {

    $length = max(1, $length);

    $description = trim(
        strip_tags($description ?? '')
    );

    $description = preg_replace(
        '/\s+/u',
        ' ',
        $description
    ) ?? '';

    if (
        mb_strlen($description, 'UTF-8') <= $length
    ) {

        return $description;
    }

    return rtrim(

        mb_substr(
            $description,
            0,
            $length,
            'UTF-8'
        )

    ) . '...';
}


/* ==========================================================
   46. CHECK WHETHER PRODUCT IS NEWLY ADDED
========================================================== */

function productIsNew(
    array $product,
    int $days = 7
): bool {

    if (
        empty($product['created_at']) ||
        $days < 1
    ) {

        return false;
    }

    $createdAt = strtotime(
        $product['created_at']
    );

    if ($createdAt === false) {

        return false;
    }

    $now = time();

    return $createdAt <= $now

        && $createdAt >= strtotime(
            '-' . $days . ' days',
            $now
        );
}


/* ==========================================================
   47. VALIDATE RENTAL DATE
========================================================== */

function productValidDate(string $date): bool
{
    $dateObject = DateTimeImmutable::createFromFormat(
        '!Y-m-d',
        $date
    );

    return $dateObject !== false

        && $dateObject->format('Y-m-d') === $date;
}


/* ==========================================================
   48. CALCULATE RENTAL DAYS
========================================================== */

function productRentalDays(
    string $startDate,
    string $endDate
): int {

    if (
        !productValidDate($startDate) ||

        !productValidDate($endDate)
    ) {

        return 0;
    }

    $start = new DateTimeImmutable($startDate);

    $end = new DateTimeImmutable($endDate);

    if ($end < $start) {

        return 0;
    }

    /*
     * Both start and end dates are included.
     */

    return (int) $start->diff($end)->days + 1;
}


/* ==========================================================
   49. GET SELLER-BLOCKED RENTAL DATES
========================================================== */

function productGetUnavailableDates(
    int $productId
): array {

    $joins = productBaseJoins();

    $visibility = productVisibilityCondition();

    $sql = "
        SELECT

            pud.start_date,

            pud.end_date

        $joins

        INNER JOIN product_unavailable_dates pud
            ON pud.product_id = p.id

        WHERE p.id = :product_id

        AND $visibility

        AND pud.end_date >= :today

        ORDER BY pud.start_date ASC
    ";

    return productQuery(

        $sql,

        [
            ':product_id' => $productId,

            ':today' => date('Y-m-d')
        ]

    )->fetchAll(PDO::FETCH_ASSOC);
}


/* ==========================================================
   50. CHECK SELLER-BLOCKED DATE OVERLAP
========================================================== */

function productHasBlockedDates(
    int $productId,
    string $startDate,
    string $endDate
): bool {

    if (
        $productId <= 0 ||

        productRentalDays(
            $startDate,
            $endDate
        ) === 0
    ) {

        return true;
    }

    $sql = "
        SELECT 1

        FROM product_unavailable_dates

        WHERE product_id = :product_id

        AND start_date <= :requested_end_date

        AND end_date >= :requested_start_date

        LIMIT 1
    ";

    $result = productQuery(

        $sql,

        [
            ':product_id' => $productId,

            ':requested_start_date' => $startDate,

            ':requested_end_date' => $endDate
        ]

    )->fetchColumn();

    return $result !== false;
}


/* ==========================================================
   51. PRELIMINARY RENTAL DATE VALIDATION
========================================================== */

function productValidateRentalDates(
    int $productId,
    string $startDate,
    string $endDate
): array {

    $product = productGetById($productId);

    if (!$product || !productCanRent($product)) {

        return [

            'valid' => false,

            'message' =>
            'This product is not available for rent.'
        ];
    }

    if (
        !productValidDate($startDate) ||

        !productValidDate($endDate)
    ) {

        return [

            'valid' => false,

            'message' =>
            'Please select valid rental dates.'
        ];
    }

    if ($startDate < date('Y-m-d')) {

        return [

            'valid' => false,

            'message' =>
            'Rental start date cannot be in the past.'
        ];
    }

    $rentalDays = productRentalDays(
        $startDate,
        $endDate
    );

    if ($rentalDays <= 0) {

        return [

            'valid' => false,

            'message' =>
            'End date cannot be before start date.'
        ];
    }

    $minimumDays = max(

        1,

        (int) ($product['min_rental_days'] ?? 1)
    );

    $maximumDays = max(

        $minimumDays,

        (int) ($product['max_rental_days'] ?? 30)
    );

    if ($rentalDays < $minimumDays) {

        return [

            'valid' => false,

            'message' =>
            "Minimum rental duration is "
                . "$minimumDays day(s)."
        ];
    }

    if ($rentalDays > $maximumDays) {

        return [

            'valid' => false,

            'message' =>
            "Maximum rental duration is "
                . "$maximumDays day(s)."
        ];
    }

    if (productHasBlockedDates(

        $productId,

        $startDate,

        $endDate
    )) {

        return [

            'valid' => false,

            'message' =>
            'The selected dates are unavailable.'
        ];
    }

    return [

        'valid' => true,

        'message' =>
        'Selected dates pass preliminary validation.',

        'rental_days' => $rentalDays,

        'product' => $product
    ];
}


/* ==========================================================
   52. CALCULATE ESTIMATED RENTAL PRICE
========================================================== */

function productCalculateRentalPrice(
    array $product,
    int $rentalDays
): array {

    if (
        !productCanRent($product) ||

        $rentalDays <= 0
    ) {

        throw new InvalidArgumentException(
            'Invalid product or rental duration.'
        );
    }

    $minimumDays = max(
        1,
        (int) ($product['min_rental_days'] ?? 1)
    );

    $maximumDays = max(
        $minimumDays,
        (int) ($product['max_rental_days'] ?? 30)
    );

    if (
        $rentalDays < $minimumDays ||

        $rentalDays > $maximumDays
    ) {

        throw new InvalidArgumentException(
            'Rental duration is outside allowed limits.'
        );
    }

    /*
     * Calculate in paise to avoid floating-point
     * accumulation during multiplication.
     */

    $rentPerDayPaise = (int) round(

        (float) $product['rent_per_day'] * 100
    );

    $depositPaise = (int) round(

        max(

            0,

            (float) (
                $product['security_deposit'] ?? 0
            )

        ) * 100
    );

    $rentalAmountPaise =
        $rentPerDayPaise * $rentalDays;

    $totalPaise =
        $rentalAmountPaise + $depositPaise;

    return [

        'rental_days' => $rentalDays,

        'rent_per_day' => $rentPerDayPaise / 100,

        'rental_amount' => $rentalAmountPaise / 100,

        'security_deposit' => $depositPaise / 100,

        'total_amount' => $totalPaise / 100
    ];
}


/* ==========================================================
   53. GENERATE PAGINATION NUMBERS
========================================================== */

function productPaginationPages(
    int $currentPage,
    int $totalPages,
    int $range = 2
): array {

    if ($totalPages <= 0) {

        return [];
    }

    $currentPage = max(
        1,
        min($currentPage, $totalPages)
    );

    $range = max(
        0,
        min($range, 10)
    );

    $pages = [];

    $start = max(
        1,
        $currentPage - $range
    );

    $end = min(
        $totalPages,
        $currentPage + $range
    );

    if ($start > 1) {

        $pages[] = 1;

        if ($start > 2) {

            $pages[] = '...';
        }
    }

    for ($page = $start; $page <= $end; $page++) {

        $pages[] = $page;
    }

    if ($end < $totalPages) {

        if ($end < $totalPages - 1) {

            $pages[] = '...';
        }

        $pages[] = $totalPages;
    }

    return $pages;
}


/* ==========================================================
   54. GENERATE PAGINATION URL
========================================================== */

function productPageUrl(
    int $page,
    array $filters = []
): string {

    $filters = productNormalizeFilters($filters);

    $filters['page'] = max(1, $page);

    foreach ($filters as $key => $value) {

        if (
            $value === '' ||

            $value === null ||

            $value === 0
        ) {

            unset($filters[$key]);
        }
    }

    if (
        ($filters['sort'] ?? '') ===
        PRODUCT_DEFAULT_SORT
    ) {

        unset($filters['sort']);
    }

    if (($filters['page'] ?? 1) === 1) {

        unset($filters['page']);
    }

    return productCatalogueUrl($filters);
}


/* ==========================================================
   55. COUNT ACTIVE FILTERS
========================================================== */

function productActiveFilterCount(
    array $filters
): int {

    $filters = productNormalizeFilters($filters);

    unset(

        $filters['page'],

        $filters['sort']
    );

    $count = 0;

    foreach ($filters as $value) {

        if (
            $value !== '' &&

            $value !== null &&

            $value !== 0
        ) {

            $count++;
        }
    }

    return $count;
}
