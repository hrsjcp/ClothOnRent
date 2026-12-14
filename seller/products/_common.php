<?php

require_once __DIR__ . '/../../config/config.php';
require_once ROOT_PATH . '/includes/seller-auth.php';
require_once ROOT_PATH . '/config/database.php';

$sellerId = (int) ($_SESSION['seller_id'] ?? 0);

if ($sellerId <= 0) {
    http_response_code(403);
    exit('Unauthorized seller.');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function verifyProductCsrf(): void
{
    if (!hash_equals(
        $_SESSION['csrf_token'],
        (string) ($_POST['csrf_token'] ?? '')
    )) {
        http_response_code(403);
        exit('Invalid security token.');
    }
}

function productRedirect(string $page): void
{
    header('Location: ' . BASE_URL . 'seller/products/' . $page);
    exit;
}

function productFlash(string $message): void
{
    $_SESSION['product_flash'] = $message;
}

function showProductFlash(): void
{
    if (!empty($_SESSION['product_flash'])) {

        echo '<div class="alert alert-success alert-dismissible fade show">'
            . e($_SESSION['product_flash'])
            . '<button type="button" class="btn-close" '
            . 'data-bs-dismiss="alert"></button></div>';

        unset($_SESSION['product_flash']);
    }
}

function getSellerProduct(
    PDO $pdo,
    int $sellerId,
    int $productId
): array {

    $stmt = $pdo->prepare("
        SELECT p.*,
               c.name AS category_name,
               sc.name AS subcategory_name
        FROM products p
        JOIN categories c ON c.id = p.category_id
        JOIN subcategories sc ON sc.id = p.subcategory_id
        WHERE p.id = ?
          AND p.seller_id = ?
    ");

    $stmt->execute([$productId, $sellerId]);

    $product = $stmt->fetch();

    if (!$product) {
        http_response_code(404);
        exit('Product not found.');
    }

    return $product;
}

function getProductImages(PDO $pdo, int $productId): array
{
    $stmt = $pdo->prepare("
        SELECT *
        FROM product_images
        WHERE product_id = ?
        ORDER BY is_primary DESC, display_order, id
    ");

    $stmt->execute([$productId]);

    return $stmt->fetchAll();
}

function getCategories(PDO $pdo): array
{
    return $pdo->query("
        SELECT *
        FROM categories
        WHERE status = 'active'
        ORDER BY name
    ")->fetchAll();
}

function getSubcategories(PDO $pdo): array
{
    return $pdo->query("
        SELECT *
        FROM subcategories
        WHERE status = 'active'
        ORDER BY name
    ")->fetchAll();
}

function generateProductCode(): string
{
    return 'PRD' . strtoupper(bin2hex(random_bytes(8)));
}

function productImageUrl(string $path): string
{
    return BASE_URL . 'uploads/products/' . rawurlencode($path);
}

function productMoney($amount): string
{
    return '₹' . number_format((float) $amount, 2);
}

function productStatusClass(string $status): string
{
    return match ($status) {
        'active'   => 'success',
        'pending'  => 'warning',
        'rejected' => 'danger',
        'sold'     => 'primary',
        'inactive' => 'secondary',
        default    => 'secondary'
    };
}

function productListingLabel(string $type): string
{
    return match ($type) {
        'sell' => 'Sell Only',
        'rent' => 'Rent Only',
        'both' => 'Sell & Rent',
        default => 'Unknown'
    };
}


// ==========================================
// PRODUCT VALIDATION
// ==========================================

function validateProduct(PDO $pdo, array $input): array
{
    $errors = [];

    $data = [
        'name' => trim($input['name'] ?? ''),
        'description' => trim($input['description'] ?? ''),
        'category_id' => (int) ($input['category_id'] ?? 0),
        'subcategory_id' => (int) ($input['subcategory_id'] ?? 0),
        'gender' => $input['gender'] ?? '',
        'brand' => trim($input['brand'] ?? ''),
        'size' => trim($input['size'] ?? ''),
        'color' => trim($input['color'] ?? ''),
        'fabric' => trim($input['fabric'] ?? ''),
        'clothing_condition' => $input['clothing_condition'] ?? '',
        'listing_type' => $input['listing_type'] ?? '',
        'original_price' => $input['original_price'] ?? null,
        'selling_price' => $input['selling_price'] ?? null,
        'rent_per_day' => $input['rent_per_day'] ?? null,
        'security_deposit' => $input['security_deposit'] ?? null,
        'min_rental_days' => (int) ($input['min_rental_days'] ?? 1),
        'max_rental_days' => (int) ($input['max_rental_days'] ?? 30),
        'delivery_type' => $input['delivery_type'] ?? 'both'
    ];

    if ($data['name'] === '' || strlen($data['name']) > 200) {
        $errors[] = 'Enter a valid product name.';
    }

    if ($data['description'] === '') {
        $errors[] = 'Product description is required.';
    }

    if ($data['size'] === '' || $data['color'] === '') {
        $errors[] = 'Size and colour are required.';
    }

    foreach (
        [
            'brand' => 100,
            'size' => 30,
            'color' => 50,
            'fabric' => 100
        ] as $field => $maxLength
    ) {

        if (strlen($data[$field]) > $maxLength) {
            $errors[] = ucfirst($field) . ' is too long.';
        }
    }

    $stmt = $pdo->prepare("
        SELECT sc.id
        FROM subcategories sc
        JOIN categories c ON c.id = sc.category_id
        WHERE sc.id = ?
          AND sc.category_id = ?
          AND sc.status = 'active'
          AND c.status = 'active'
    ");

    $stmt->execute([
        $data['subcategory_id'],
        $data['category_id']
    ]);

    if (!$stmt->fetch()) {
        $errors[] = 'Select a valid category and subcategory.';
    }

    if (!in_array($data['gender'], [
        'men',
        'women',
        'kids',
        'unisex'
    ], true)) {
        $errors[] = 'Invalid gender.';
    }

    if (!in_array($data['clothing_condition'], [
        'new',
        'like_new',
        'good',
        'fair'
    ], true)) {
        $errors[] = 'Invalid clothing condition.';
    }

    if (!in_array($data['listing_type'], [
        'sell',
        'rent',
        'both'
    ], true)) {
        $errors[] = 'Invalid listing type.';
    }

    if (!in_array($data['delivery_type'], [
        'pickup',
        'delivery',
        'both'
    ], true)) {
        $errors[] = 'Invalid delivery type.';
    }

    foreach (
        [
            'original_price',
            'selling_price',
            'rent_per_day',
            'security_deposit'
        ] as $field
    ) {

        if ($data[$field] === '' || $data[$field] === null) {

            $data[$field] = null;
        } elseif (
            !is_numeric($data[$field]) ||
            $data[$field] < 0 ||
            $data[$field] > 9999999999.99
        ) {

            $errors[] = 'Invalid ' . str_replace('_', ' ', $field);
            $data[$field] = null;
        } else {

            $data[$field] = number_format(
                (float) $data[$field],
                2,
                '.',
                ''
            );
        }
    }

    if (in_array($data['listing_type'], ['sell', 'both'])) {

        if ($data['selling_price'] <= 0) {
            $errors[] = 'Selling price must be greater than zero.';
        }
    } else {

        $data['selling_price'] = null;
    }

    if (in_array($data['listing_type'], ['rent', 'both'])) {

        if ($data['rent_per_day'] <= 0) {
            $errors[] = 'Rent per day must be greater than zero.';
        }

        if (
            $data['min_rental_days'] < 1 ||
            $data['max_rental_days'] < $data['min_rental_days'] ||
            $data['max_rental_days'] > 365
        ) {
            $errors[] = 'Invalid rental duration.';
        }

        $data['security_deposit'] =
            $data['security_deposit'] ?? '0.00';
    } else {

        $data['rent_per_day'] = null;
        $data['security_deposit'] = null;
        $data['min_rental_days'] = 1;
        $data['max_rental_days'] = 30;
    }

    return [$data, $errors];
}


// ==========================================
// PRODUCT IMAGE UPLOAD
// ==========================================

function uploadProductImages(
    array $files,
    int $existingCount,
    array &$uploaded
): void {

    if (empty($files['name'])) {
        return;
    }

    $directory = ROOT_PATH . '/uploads/products/';

    if (!is_dir($directory)) {
        if (!mkdir($directory, 0755, true)) {
            throw new RuntimeException('Upload directory unavailable.');
        }
    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);

    foreach ($files['name'] as $index => $name) {

        if ($files['error'][$index] === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        if ($existingCount + count($uploaded) >= 8) {
            throw new RuntimeException(
                'Maximum 8 images are allowed per product.'
            );
        }

        if ($files['error'][$index] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Image upload failed.');
        }

        if ($files['size'][$index] > 5 * 1024 * 1024) {
            throw new RuntimeException(
                'Each image must be smaller than 5 MB.'
            );
        }

        $tmp = $files['tmp_name'][$index];

        $mime = $finfo->file($tmp);

        if (
            !isset($allowedTypes[$mime]) ||
            !getimagesize($tmp)
        ) {
            throw new RuntimeException(
                'Only valid JPG, PNG and WEBP images are allowed.'
            );
        }

        $filename = bin2hex(random_bytes(20))
            . '.' . $allowedTypes[$mime];

        if (!move_uploaded_file($tmp, $directory . $filename)) {
            throw new RuntimeException('Unable to save image.');
        }

        $uploaded[] = $filename;
    }
}

function saveProductImages(
    PDO $pdo,
    int $productId,
    array $images,
    int $existingCount = 0
): void {

    $stmt = $pdo->prepare("
        INSERT INTO product_images
        (product_id, image_path, is_primary, display_order)
        VALUES (?, ?, ?, ?)
    ");

    foreach ($images as $index => $filename) {

        $stmt->execute([
            $productId,
            $filename,
            ($existingCount === 0 && $index === 0) ? 1 : 0,
            $existingCount + $index
        ]);
    }
}

function cleanupProductImages(array $images): void
{
    foreach ($images as $filename) {

        $path = ROOT_PATH . '/uploads/products/'
            . basename($filename);

        if (is_file($path)) {
            unlink($path);
        }
    }
}


// ==========================================
// COMMON SELLER PAGE LAYOUT
// ==========================================

function productPageStart(string $title, string $menu): void
{
    // Make shared page variables available to the includes.
    $pageTitle = $title;
    $activeMenu = $menu;

    require __DIR__ . '/../includes/header.php';
    require __DIR__ . '/../includes/navbar.php';
    require __DIR__ . '/../includes/sidebar.php';

    echo '<main class="seller-main-content">';

    showProductFlash();
}

function productPageEnd(): void
{
    echo '</main>';

    require __DIR__ . '/../includes/footer.php';
}
