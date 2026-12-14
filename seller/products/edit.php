<?php

require_once __DIR__ . '/_common.php';

$productId = (int) ($_GET['id'] ?? 0);

$product = getSellerProduct($pdo, $sellerId, $productId);

$formData = $product;

$existingImages = getProductImages($pdo, $productId);

$errors = [];
$isEdit = true;

if ($product['status'] === 'sold') {
    http_response_code(409);
    exit('Sold products cannot be edited.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifyProductCsrf();

    [$formData, $errors] = validateProduct($pdo, $_POST);

    $removeIds = array_map(
        'intval',
        (array) ($_POST['remove_images'] ?? [])
    );

    $primaryImageId = (int) ($_POST['primary_image'] ?? 0);

    $uploadedImages = [];
    $removedFiles = [];

    $status = ($_POST['action'] ?? '') === 'inactive'
        ? 'inactive'
        : 'pending';

    if (empty($errors)) {

        try {

            $pdo->beginTransaction();

            // Lock the product to prevent concurrent updates.

            $lock = $pdo->prepare("
                SELECT status
                FROM products
                WHERE id = ? AND seller_id = ?
                FOR UPDATE
            ");

            $lock->execute([$productId, $sellerId]);

            $lockedProduct = $lock->fetch();

            if (!$lockedProduct || $lockedProduct['status'] === 'sold') {
                throw new RuntimeException(
                    'This product can no longer be edited.'
                );
            }

            $existingImages = getProductImages($pdo, $productId);

            $remainingImages = array_filter(
                $existingImages,
                fn($image) => !in_array(
                    (int) $image['id'],
                    $removeIds,
                    true
                )
            );

            uploadProductImages(
                $_FILES['images'] ?? [],
                count($remainingImages),
                $uploadedImages
            );

            if (
                count($remainingImages) + count($uploadedImages) === 0
                && $status !== 'inactive'
            ) {
                throw new RuntimeException(
                    'At least one product image is required.'
                );
            }


            // UPDATE PRODUCT

            $data = array_merge($formData, [
                'status' => $status
            ]);

            $assignments = [];

            foreach (array_keys($data) as $column) {

                $assignments[] = "$column = :$column";
            }

            $data['id'] = $productId;
            $data['seller_id'] = $sellerId;

            $stmt = $pdo->prepare("
                UPDATE products
                SET " . implode(', ', $assignments) . "
                WHERE id = :id
                  AND seller_id = :seller_id
            ");

            $stmt->execute($data);


            // REMOVE SELECTED IMAGES

            $deleteStmt = $pdo->prepare("
                DELETE FROM product_images
                WHERE id = ? AND product_id = ?
            ");

            foreach ($existingImages as $image) {

                if (in_array((int) $image['id'], $removeIds, true)) {

                    $deleteStmt->execute([
                        $image['id'],
                        $productId
                    ]);

                    $removedFiles[] = $image['image_path'];
                }
            }


            // SAVE NEW IMAGES

            saveProductImages(
                $pdo,
                $productId,
                $uploadedImages,
                count($remainingImages)
            );


            // UPDATE PRIMARY IMAGE

            $images = getProductImages($pdo, $productId);

            $validImageIds = array_map(
                fn($image) => (int) $image['id'],
                $images
            );

            if (!in_array($primaryImageId, $validImageIds, true)) {

                $primaryImageId = $validImageIds[0] ?? 0;
            }

            $stmt = $pdo->prepare("
                UPDATE product_images
                SET is_primary = CASE
                    WHEN id = ? THEN 1
                    ELSE 0
                END
                WHERE product_id = ?
            ");

            $stmt->execute([
                $primaryImageId,
                $productId
            ]);

            $pdo->commit();
        } catch (Throwable $exception) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            cleanupProductImages($uploadedImages);

            if (
                $exception instanceof RuntimeException &&
                !($exception instanceof PDOException)
            ) {

                $errors[] = $exception->getMessage();
            } else {

                error_log($exception->getMessage());

                $errors[] = 'Unable to update product.';
            }
        }

        if (empty($errors)) {

            // Remove physical files only after database commit.

            cleanupProductImages($removedFiles);

            productFlash('Product updated successfully.');

            productRedirect('details.php?id=' . $productId);
        }

        $existingImages = getProductImages($pdo, $productId);
    }
}

productPageStart('Edit Product', 'products');

?>

<div class="product-page-heading">

    <div>

        <h3>Edit Product</h3>

        <p>
            Update <?= e($product['name']) ?>
            — <?= e($product['product_code']) ?>
        </p>

    </div>

    <a href="list.php" class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-2"></i>

        Back to Products

    </a>

</div>

<div class="alert alert-info">

    <i class="bi bi-info-circle me-2"></i>

    Updated products will be submitted for approval again
    unless saved as inactive.

</div>

<?php require __DIR__ . '/_form.php'; ?>

<?php productPageEnd(); ?>