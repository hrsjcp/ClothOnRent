<?php

require_once __DIR__ . '/_common.php';

$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';
$listingType = $_GET['listing_type'] ?? '';

$page = max(1, (int) ($_GET['page'] ?? 1));
$limit = 10;


// ==========================================
// FILTERS
// ==========================================

$where = ['p.seller_id = ?'];
$params = [$sellerId];

if ($search !== '') {

    $where[] = '(p.name LIKE ? OR p.product_code LIKE ?)';

    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}

if (in_array($status, [
    'draft',
    'pending',
    'active',
    'inactive',
    'rejected',
    'sold'
], true)) {

    $where[] = 'p.status = ?';
    $params[] = $status;
}

if (in_array($listingType, ['sell', 'rent', 'both'], true)) {

    $where[] = 'p.listing_type = ?';
    $params[] = $listingType;
}

$whereSql = implode(' AND ', $where);


// ==========================================
// TOTAL RECORDS
// ==========================================

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM products p
    WHERE $whereSql
");

$stmt->execute($params);

$totalRecords = (int) $stmt->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $limit));

$page = min($page, $totalPages);

$offset = ($page - 1) * $limit;


// ==========================================
// FETCH PRODUCTS
// ==========================================

$stmt = $pdo->prepare("
    SELECT p.*,
           c.name AS category_name,
           (
               SELECT pi.image_path
               FROM product_images pi
               WHERE pi.product_id = p.id
               ORDER BY pi.is_primary DESC, pi.id
               LIMIT 1
           ) AS primary_image

    FROM products p
    JOIN categories c ON c.id = p.category_id

    WHERE $whereSql

    ORDER BY p.created_at DESC, p.id DESC

    LIMIT $limit OFFSET $offset
");

$stmt->execute($params);

$products = $stmt->fetchAll();


// ==========================================
// PRODUCT STATISTICS
// ==========================================

$stmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total,
        COALESCE(SUM(status = 'active'), 0) AS active,
        COALESCE(SUM(status = 'pending'), 0) AS pending,
        COALESCE(SUM(status = 'inactive'), 0) AS inactive
    FROM products
    WHERE seller_id = ?
");

$stmt->execute([$sellerId]);

$stats = $stmt->fetch();

productPageStart('My Products', 'products');

?>

<div class="product-page-heading">

    <div>
        <h3>My Products</h3>
        <p>Manage all your selling and rental products.</p>
    </div>

    <a href="add.php" class="btn product-btn-primary">
        <i class="bi bi-plus-circle me-2"></i>
        Add New Product
    </a>

</div>


<!-- STATISTICS -->

<div class="row g-3 mb-4">

    <?php foreach (
        [
            ['Total Products', 'total', 'bi-box-seam'],
            ['Active Products', 'active', 'bi-check-circle'],
            ['Pending Approval', 'pending', 'bi-clock-history'],
            ['Inactive Products', 'inactive', 'bi-pause-circle']
        ] as $item
    ): ?>

        <div class="col-6 col-xl-3">

            <div class="product-stat-card">

                <i class="bi <?= e($item[2]) ?>"></i>

                <span><?= e($item[0]) ?></span>

                <h3><?= (int) $stats[$item[1]] ?></h3>

            </div>

        </div>

    <?php endforeach; ?>

</div>


<div class="product-panel">

    <!-- SEARCH AND FILTER -->

    <form method="GET" class="row g-3 mb-4">

        <div class="col-lg-5">

            <input type="search"
                name="search"
                class="form-control"
                placeholder="Search product name or code..."
                value="<?= e($search) ?>">

        </div>

        <div class="col-lg-3">

            <select name="status" class="form-select">

                <option value="">All Status</option>

                <?php foreach (
                    [
                        'draft',
                        'pending',
                        'active',
                        'inactive',
                        'rejected',
                        'sold'
                    ] as $value
                ): ?>

                    <option value="<?= e($value) ?>"
                        <?= $status === $value ? 'selected' : '' ?>>

                        <?= e(ucfirst($value)) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="col-lg-2">

            <select name="listing_type" class="form-select">

                <option value="">All Types</option>

                <?php foreach (['sell', 'rent', 'both'] as $type): ?>

                    <option value="<?= e($type) ?>"
                        <?= $listingType === $type ? 'selected' : '' ?>>

                        <?= e(productListingLabel($type)) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="col-lg-2 d-flex gap-2">

            <button class="btn product-btn-primary flex-fill">
                <i class="bi bi-search"></i>
            </button>

            <a href="list.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-clockwise"></i>
            </a>

        </div>

    </form>


    <!-- PRODUCTS TABLE -->

    <?php if (empty($products)): ?>

        <div class="product-empty-state">

            <i class="bi bi-box-seam"></i>

            <h5>No products found</h5>

            <p>Add a product or change your search filters.</p>

            <a href="add.php" class="btn product-btn-primary">
                Add Product
            </a>

        </div>

    <?php else: ?>

        <div class="table-responsive">

            <table class="table product-table align-middle">

                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Listing Type</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Created On</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($products as $product): ?>

                        <tr>

                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    <?php if ($product['primary_image']): ?>

                                        <img class="product-table-image"
                                            src="<?= e(productImageUrl(
                                                        $product['primary_image']
                                                    )) ?>"
                                            alt="Product">

                                    <?php else: ?>

                                        <div class="product-image-placeholder">
                                            <i class="bi bi-image"></i>
                                        </div>

                                    <?php endif; ?>

                                    <div>

                                        <strong><?= e($product['name']) ?></strong>

                                        <div class="small text-muted">
                                            <?= e($product['product_code']) ?>
                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td><?= e($product['category_name']) ?></td>

                            <td>
                                <?= e(productListingLabel(
                                    $product['listing_type']
                                )) ?>
                            </td>

                            <td>

                                <?php if ($product['selling_price'] !== null): ?>

                                    <div>
                                        <?= productMoney($product['selling_price']) ?>
                                    </div>

                                <?php endif; ?>

                                <?php if ($product['rent_per_day'] !== null): ?>

                                    <div class="text-muted small">

                                        <?= productMoney($product['rent_per_day']) ?>
                                        / day

                                    </div>

                                <?php endif; ?>

                            </td>

                            <td>

                                <span class="badge text-bg-<?= e(
                                                                productStatusClass($product['status'])
                                                            ) ?>">

                                    <?= e(ucfirst($product['status'])) ?>

                                </span>

                            </td>

                            <td>
                                <?= e(date(
                                    'd M Y',
                                    strtotime($product['created_at'])
                                )) ?>
                            </td>

                            <td>

                                <div class="d-flex gap-2">

                                    <a href="details.php?id=<?= (int) $product['id'] ?>"
                                        class="btn btn-sm btn-outline-secondary"
                                        title="View Product">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                    <a href="edit.php?id=<?= (int) $product['id'] ?>"
                                        class="btn btn-sm btn-outline-success"
                                        title="Edit Product">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    <?php if ($product['listing_type'] !== 'sell'): ?>

                                        <a href="availability.php?id=<?= (int) $product['id'] ?>"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Manage Availability">

                                            <i class="bi bi-calendar3"></i>

                                        </a>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>


        <!-- PAGINATION -->

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3 mt-4">

            <span class="text-muted">

                Showing <?= $offset + 1 ?>
                to <?= min($offset + $limit, $totalRecords) ?>
                of <?= $totalRecords ?> products

            </span>

            <nav aria-label="Product pagination">

                <ul class="pagination pagination-sm mb-0">

                    <?php for (
                        $i = max(1, $page - 3);
                        $i <= min($totalPages, $page + 3);
                        $i++
                    ): ?>

                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">

                            <a class="page-link"
                                href="?<?= e(http_build_query([
                                            'page' => $i,
                                            'search' => $search,
                                            'status' => $status,
                                            'listing_type' => $listingType
                                        ])) ?>">

                                <?= $i ?>

                            </a>

                        </li>

                    <?php endfor; ?>

                </ul>

            </nav>

        </div>

    <?php endif; ?>

</div>

<?php productPageEnd(); ?>