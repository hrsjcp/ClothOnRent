<?php

require_once __DIR__ . '/_common.php';

$errors = [];
$formData = [];
$isEdit = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifyProductCsrf();

    [$formData, $errors] = validateProduct($pdo, $_POST);

    $status = ($_POST['action'] ?? '') === 'draft'
        ? 'draft'
        : 'pending';

    $uploadedImages = [];

    if (empty($errors)) {

        try {

            uploadProductImages(
                $_FILES['images'] ?? [],
                0,
                $uploadedImages
            );

            if (empty($uploadedImages) && $status !== 'draft') {
                throw new RuntimeException(
                    'Upload at least one product image.'
                );
            }

            $pdo->beginTransaction();

            $data = array_merge($formData, [
                'product_code' => generateProductCode(),
                'seller_id' => $sellerId,
                'status' => $status
            ]);

            $columns = array_keys($data);

            $placeholders = array_map(
                fn($column) => ':' . $column,
                $columns
            );

            $sql = 'INSERT INTO products ('
                . implode(', ', $columns)
                . ') VALUES ('
                . implode(', ', $placeholders)
                . ')';

            $stmt = $pdo->prepare($sql);

            $stmt->execute($data);

            $productId = (int) $pdo->lastInsertId();

            saveProductImages(
                $pdo,
                $productId,
                $uploadedImages
            );

            $pdo->commit();

            productFlash(
                $status === 'draft'
                    ? 'Product saved as draft successfully.'
                    : 'Product submitted for approval successfully.'
            );

            productRedirect('list.php');
        } catch (Throwable $exception) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            cleanupProductImages($uploadedImages);

            if ($exception instanceof PDOException) {

                error_log($exception->getMessage());

                $errors[] = 'Unable to save product. Please try again.';
            } elseif ($exception instanceof RuntimeException) {

                $errors[] = $exception->getMessage();
            } else {

                error_log($exception->getMessage());

                $errors[] = 'An unexpected error occurred.';
            }
        }
    }
}

productPageStart('Add New Product', 'add-product');

?>

<div class="product-page-heading">

    <div>

        <h3>Add New Product</h3>

        <p>
            List your clothing for selling, renting or both.
        </p>

    </div>

    <a href="list.php" class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-2"></i>

        Back to Products

    </a>

</div>

<?php require __DIR__ . '/_form.php'; ?>

<?php productPageEnd(); ?>