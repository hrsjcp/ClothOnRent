<?php

require_once __DIR__ . '/_common.php';

$productId = (int) ($_GET['id'] ?? 0);

$product = getSellerProduct(
    $pdo,
    $sellerId,
    $productId
);

$images = getProductImages($pdo, $productId);

productPageStart('Product Details', 'products');

?>

<div class="product-page-heading">

    <div>

        <h3>Product Details</h3>

        <p><?= e($product['product_code']) ?></p>

    </div>

    <div class="d-flex gap-2 flex-wrap">

        <a href="list.php" class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-2"></i>
            Back

        </a>

        <?php if ($product['status'] !== 'sold'): ?>

            <a href="edit.php?id=<?= $productId ?>"
                class="btn product-btn-primary">

                <i class="bi bi-pencil-square me-2"></i>
                Edit Product

            </a>

        <?php endif; ?>

    </div>

</div>


<div class="row g-4">

    <!-- PRODUCT IMAGES -->

    <div class="col-xl-5">

        <div class="product-panel">

            <?php if (!empty($images)): ?>

                <img id="mainProductImage"
                    class="product-main-image"
                    src="<?= e(productImageUrl(
                                $images[0]['image_path']
                            )) ?>"
                    alt="<?= e($product['name']) ?>">

                <div class="product-thumbnail-list mt-3">

                    <?php foreach ($images as $image): ?>

                        <button type="button"
                            class="product-thumbnail-button"
                            data-image="<?= e(productImageUrl(
                                            $image['image_path']
                                        )) ?>">

                            <img src="<?= e(productImageUrl(
                                            $image['image_path']
                                        )) ?>" alt="Product thumbnail">

                        </button>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="product-empty-state">

                    <i class="bi bi-image"></i>

                    <p>No images uploaded.</p>

                </div>

            <?php endif; ?>

        </div>

    </div>


    <!-- PRODUCT INFORMATION -->

    <div class="col-xl-7">

        <div class="product-panel">

            <div class="d-flex align-items-center
                        justify-content-between mb-3">

                <span class="text-muted">

                    <?= e($product['product_code']) ?>

                </span>

                <span class="badge text-bg-<?= e(
                                                productStatusClass($product['status'])
                                            ) ?>">

                    <?= e(ucfirst($product['status'])) ?>

                </span>

            </div>

            <h3 class="mb-2"><?= e($product['name']) ?></h3>

            <p class="text-muted">

                <?= e($product['category_name']) ?>
                /
                <?= e($product['subcategory_name']) ?>

            </p>

            <span class="badge text-bg-light border mb-3">

                <?= e(productListingLabel(
                    $product['listing_type']
                )) ?>

            </span>

            <hr>

            <div class="row g-3">

                <?php if ($product['selling_price'] !== null): ?>

                    <div class="col-md-6">

                        <div class="product-price-card">

                            <span>Selling Price</span>

                            <h3>
                                <?= productMoney($product['selling_price']) ?>
                            </h3>

                            <?php if ($product['original_price'] !== null): ?>

                                <del class="text-muted">

                                    <?= productMoney(
                                        $product['original_price']
                                    ) ?>

                                </del>

                            <?php endif; ?>

                        </div>

                    </div>

                <?php endif; ?>

                <?php if ($product['rent_per_day'] !== null): ?>

                    <div class="col-md-6">

                        <div class="product-price-card">

                            <span>Rental Price</span>

                            <h3>

                                <?= productMoney($product['rent_per_day']) ?>

                                <small>/ day</small>

                            </h3>

                            <span>

                                Deposit:
                                <?= productMoney($product['security_deposit']) ?>

                            </span>

                        </div>

                    </div>

                <?php endif; ?>

            </div>

            <hr>

            <h5 class="mb-3">Clothing Information</h5>

            <div class="row g-3">

                <?php foreach (
                    [
                        'Gender' => ucfirst($product['gender']),
                        'Brand' => $product['brand'],
                        'Size' => $product['size'],
                        'Colour' => $product['color'],
                        'Fabric' => $product['fabric'],
                        'Condition' => ucwords(str_replace(
                            '_',
                            ' ',
                            $product['clothing_condition']
                        )),
                        'Delivery Type' => ucfirst($product['delivery_type']),
                        'Created On' => date(
                            'd M Y',
                            strtotime($product['created_at'])
                        )
                    ] as $label => $value
                ): ?>

                    <div class="col-6">

                        <div class="product-detail-field">

                            <span><?= e($label) ?></span>

                            <strong><?= e($value ?: 'Not specified') ?></strong>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <?php if ($product['listing_type'] !== 'sell'): ?>

                <hr>

                <h5>Rental Information</h5>

                <p class="text-muted">

                    Minimum <?= (int) $product['min_rental_days'] ?> day(s)
                    —
                    Maximum <?= (int) $product['max_rental_days'] ?> day(s)

                </p>

                <?php if ($product['status'] !== 'sold'): ?>

                    <a href="availability.php?id=<?= $productId ?>"
                        class="btn btn-outline-success">

                        <i class="bi bi-calendar3 me-2"></i>

                        Manage Availability

                    </a>

                <?php endif; ?>

            <?php endif; ?>

        </div>

    </div>

</div>


<!-- DESCRIPTION -->

<div class="product-panel mt-4">

    <h5 class="product-section-title">

        <i class="bi bi-card-text"></i>

        Product Description

    </h5>

    <div class="product-description">

        <?= nl2br(e($product['description'])) ?>

    </div>

</div>


<script>
    document.querySelectorAll('.product-thumbnail-button')
        .forEach(button => {

            button.addEventListener('click', function() {

                document.getElementById('mainProductImage').src =
                    this.dataset.image;

            });

        });
</script>

<?php productPageEnd(); ?>