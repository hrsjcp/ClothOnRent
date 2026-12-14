<?php

require_once __DIR__ . '/_common.php';

$errors = [];

$productId = (int) ($_GET['id'] ?? $_POST['product_id'] ?? 0);


// ==========================================
// GET SELLER RENTAL PRODUCTS
// ==========================================

$stmt = $pdo->prepare("
    SELECT id, name, product_code
    FROM products
    WHERE seller_id = ?
      AND listing_type IN ('rent', 'both')
      AND status <> 'sold'
    ORDER BY name
");

$stmt->execute([$sellerId]);

$rentalProducts = $stmt->fetchAll();

$product = null;
$blockedDates = [];

if ($productId > 0) {

    $product = getSellerProduct(
        $pdo,
        $sellerId,
        $productId
    );

    if (
        $product['listing_type'] === 'sell' ||
        $product['status'] === 'sold'
    ) {
        http_response_code(400);
        exit('This product is not available for rental management.');
    }
}


// ==========================================
// VALIDATE DATE
// ==========================================

function validProductDate(string $date): bool
{
    $parsed = DateTimeImmutable::createFromFormat(
        '!Y-m-d',
        $date
    );

    return $parsed !== false
        && $parsed->format('Y-m-d') === $date;
}


// ==========================================
// HANDLE FORM SUBMISSION
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifyProductCsrf();

    if (!$product) {
        http_response_code(400);
        exit('Select a valid rental product.');
    }

    $action = $_POST['action'] ?? '';

    try {

        $pdo->beginTransaction();

        // Serialize availability changes for this product.

        $lock = $pdo->prepare("
            SELECT id
            FROM products
            WHERE id = ?
              AND seller_id = ?
              AND listing_type IN ('rent', 'both')
              AND status <> 'sold'
            FOR UPDATE
        ");

        $lock->execute([$productId, $sellerId]);

        if (!$lock->fetch()) {
            throw new RuntimeException('Invalid rental product.');
        }


        // BLOCK DATE RANGE

        if ($action === 'block') {

            $startDate = $_POST['start_date'] ?? '';
            $endDate = $_POST['end_date'] ?? '';
            $reason = trim($_POST['reason'] ?? '');

            if (
                !validProductDate($startDate) ||
                !validProductDate($endDate)
            ) {
                throw new RuntimeException(
                    'Enter valid start and end dates.'
                );
            }

            if ($startDate < date('Y-m-d')) {
                throw new RuntimeException(
                    'Start date cannot be in the past.'
                );
            }

            if ($endDate < $startDate) {
                throw new RuntimeException(
                    'End date cannot be before start date.'
                );
            }

            if (strlen($reason) > 255) {
                throw new RuntimeException('Reason is too long.');
            }


            // CHECK OVERLAPPING DATES

            $stmt = $pdo->prepare("
                SELECT COUNT(*)
                FROM product_unavailable_dates
                WHERE product_id = ?
                  AND start_date <= ?
                  AND end_date >= ?
            ");

            $stmt->execute([
                $productId,
                $endDate,
                $startDate
            ]);

            if ((int) $stmt->fetchColumn() > 0) {
                throw new RuntimeException(
                    'Selected dates overlap an existing blocked period.'
                );
            }

            $stmt = $pdo->prepare("
                INSERT INTO product_unavailable_dates
                (product_id, start_date, end_date, reason)
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $productId,
                $startDate,
                $endDate,
                $reason
            ]);

            $message = 'Rental dates blocked successfully.';


            // REMOVE BLOCKED DATE RANGE

        } elseif ($action === 'remove') {

            $blockId = (int) ($_POST['block_id'] ?? 0);

            $stmt = $pdo->prepare("
                DELETE FROM product_unavailable_dates
                WHERE id = ?
                  AND product_id = ?
            ");

            $stmt->execute([
                $blockId,
                $productId
            ]);

            if ($stmt->rowCount() === 0) {
                throw new RuntimeException(
                    'Blocked date range not found.'
                );
            }

            $message = 'Blocked dates removed successfully.';
        } else {

            throw new RuntimeException('Invalid action.');
        }

        $pdo->commit();

        productFlash($message);

        productRedirect('availability.php?id=' . $productId);
    } catch (Throwable $exception) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        if (
            $exception instanceof RuntimeException &&
            !($exception instanceof PDOException)
        ) {

            $errors[] = $exception->getMessage();
        } else {

            error_log($exception->getMessage());

            $errors[] = 'Unable to update availability.';
        }
    }
}


// ==========================================
// FETCH BLOCKED DATES
// ==========================================

if ($product) {

    $stmt = $pdo->prepare("
        SELECT *
        FROM product_unavailable_dates
        WHERE product_id = ?
        ORDER BY start_date DESC
    ");

    $stmt->execute([$productId]);

    $blockedDates = $stmt->fetchAll();
}

productPageStart(
    'Product Availability',
    'availability'
);

?>

<div class="product-page-heading">

    <div>

        <h3>Product Availability</h3>

        <p>Manage unavailable dates for your rental products.</p>

    </div>

    <a href="list.php" class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-2"></i>

        Back to Products

    </a>

</div>


<?php foreach ($errors as $error): ?>

    <div class="alert alert-danger">

        <?= e($error) ?>

    </div>

<?php endforeach; ?>


<!-- PRODUCT SELECTION -->

<div class="product-panel mb-4">

    <h5 class="product-section-title">

        <i class="bi bi-box-seam"></i>

        Select Rental Product

    </h5>

    <?php if (empty($rentalProducts)): ?>

        <div class="product-empty-state">

            <i class="bi bi-calendar-x"></i>

            <h5>No rental products found</h5>

            <p>Add a product with rental functionality first.</p>

            <a href="add.php" class="btn product-btn-primary">
                Add Product
            </a>

        </div>

    <?php else: ?>

        <form method="GET">

            <select name="id"
                class="form-select"
                onchange="this.form.submit()">

                <option value="">Select Product</option>

                <?php foreach ($rentalProducts as $item): ?>

                    <option value="<?= (int) $item['id'] ?>"
                        <?= $productId === (int) $item['id']
                            ? 'selected' : '' ?>>

                        <?= e($item['name']) ?>
                        —
                        <?= e($item['product_code']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </form>

    <?php endif; ?>

</div>


<?php if ($product): ?>

    <div class="row g-4">

        <!-- BLOCK DATES FORM -->

        <div class="col-xl-4">

            <div class="product-panel">

                <h5 class="product-section-title">

                    <i class="bi bi-calendar-x"></i>

                    Block Rental Dates

                </h5>

                <form method="POST">

                    <input type="hidden"
                        name="csrf_token"
                        value="<?= e($_SESSION['csrf_token']) ?>">

                    <input type="hidden"
                        name="product_id"
                        value="<?= $productId ?>">

                    <input type="hidden"
                        name="action"
                        value="block">

                    <div class="mb-3">

                        <label class="form-label">Start Date *</label>

                        <input type="date"
                            name="start_date"
                            id="startDate"
                            min="<?= date('Y-m-d') ?>"
                            class="form-control"
                            value="<?= e($_POST['start_date'] ?? '') ?>"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">End Date *</label>

                        <input type="date"
                            name="end_date"
                            id="endDate"
                            min="<?= date('Y-m-d') ?>"
                            class="form-control"
                            value="<?= e($_POST['end_date'] ?? '') ?>"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Reason</label>

                        <textarea name="reason"
                            maxlength="255"
                            class="form-control"
                            rows="3"
                            placeholder="Personal use, cleaning, maintenance..."><?= e($_POST['reason'] ?? '') ?></textarea>

                    </div>

                    <button class="btn product-btn-primary w-100">

                        <i class="bi bi-calendar-x me-2"></i>

                        Block Dates

                    </button>

                </form>

            </div>

        </div>


        <!-- BLOCKED DATES LIST -->

        <div class="col-xl-8">

            <div class="product-panel">

                <h5 class="product-section-title">

                    <i class="bi bi-calendar-week"></i>

                    Blocked Date Ranges

                </h5>

                <?php if (empty($blockedDates)): ?>

                    <div class="product-empty-state">

                        <i class="bi bi-calendar-check"></i>

                        <h5>No blocked dates</h5>

                        <p>No seller-defined unavailable dates.</p>

                    </div>

                <?php else: ?>

                    <div class="table-responsive">

                        <table class="table product-table align-middle">

                            <thead>

                                <tr>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php foreach ($blockedDates as $block): ?>

                                    <?php

                                    $expired = $block['end_date'] < date('Y-m-d');

                                    ?>

                                    <tr>

                                        <td>

                                            <?= e(date(
                                                'd M Y',
                                                strtotime($block['start_date'])
                                            )) ?>

                                        </td>

                                        <td>

                                            <?= e(date(
                                                'd M Y',
                                                strtotime($block['end_date'])
                                            )) ?>

                                        </td>

                                        <td><?= e($block['reason'] ?: '—') ?></td>

                                        <td>

                                            <span class="badge text-bg-<?= $expired
                                                                            ? 'secondary'
                                                                            : 'danger' ?>">

                                                <?= $expired ? 'Expired' : 'Blocked' ?>

                                            </span>

                                        </td>

                                        <td>

                                            <form method="POST"
                                                onsubmit="return confirm(
                                                  'Remove this blocked period?'
                                              )">

                                                <input type="hidden"
                                                    name="csrf_token"
                                                    value="<?= e($_SESSION['csrf_token']) ?>">

                                                <input type="hidden"
                                                    name="product_id"
                                                    value="<?= $productId ?>">

                                                <input type="hidden"
                                                    name="action"
                                                    value="remove">

                                                <input type="hidden"
                                                    name="block_id"
                                                    value="<?= (int) $block['id'] ?>">

                                                <button class="btn btn-sm btn-outline-danger"
                                                    title="Remove Block">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

<?php endif; ?>


<script>
    const startDate = document.getElementById('startDate');
    const endDate = document.getElementById('endDate');

    if (startDate && endDate) {

        startDate.addEventListener('change', function() {

            endDate.min = this.value;

            if (endDate.value && endDate.value < this.value) {

                endDate.value = this.value;

            }

        });

    }
</script>

<?php productPageEnd(); ?>