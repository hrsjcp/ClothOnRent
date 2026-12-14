<?php

$categories = getCategories($pdo);
$subcategories = getSubcategories($pdo);

$formData = $formData ?? [];
$existingImages = $existingImages ?? [];
$isEdit = $isEdit ?? false;

function fieldValue(string $field, $default = ''): string
{
    global $formData;

    return e($formData[$field] ?? $default);
}

function fieldSelected(string $field, $value): string
{
    global $formData;

    return (string) ($formData[$field] ?? '') === (string) $value
        ? 'selected'
        : '';
}

?>

<?php if (!empty($errors)): ?>

    <div class="alert alert-danger">

        <strong>Please correct the following errors:</strong>

        <ul class="mb-0 mt-2">

            <?php foreach ($errors as $error): ?>

                <li><?= e($error) ?></li>

            <?php endforeach; ?>

        </ul>

    </div>

<?php endif; ?>


<form method="POST"
    enctype="multipart/form-data"
    id="productForm">

    <input type="hidden"
        name="csrf_token"
        value="<?= e($_SESSION['csrf_token']) ?>">


    <!-- BASIC INFORMATION -->

    <div class="product-panel mb-4">

        <h5 class="product-section-title">
            <i class="bi bi-info-circle"></i>
            Basic Information
        </h5>

        <div class="row g-3">

            <div class="col-md-12">

                <label class="form-label">Product Name *</label>

                <input type="text"
                    name="name"
                    maxlength="200"
                    class="form-control"
                    value="<?= fieldValue('name') ?>"
                    required>

            </div>

            <div class="col-md-6">

                <label class="form-label">Category *</label>

                <select name="category_id"
                    id="categoryId"
                    class="form-select"
                    required>

                    <option value="">Select Category</option>

                    <?php foreach ($categories as $category): ?>

                        <option value="<?= (int) $category['id'] ?>"
                            <?= fieldSelected(
                                'category_id',
                                $category['id']
                            ) ?>>

                            <?= e($category['name']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="col-md-6">

                <label class="form-label">Subcategory *</label>

                <select name="subcategory_id"
                    id="subcategoryId"
                    class="form-select"
                    required>
                </select>

            </div>

            <div class="col-md-6">

                <label class="form-label">Gender *</label>

                <select name="gender" class="form-select" required>

                    <option value="">Select Gender</option>

                    <?php foreach (
                        [
                            'men',
                            'women',
                            'kids',
                            'unisex'
                        ] as $gender
                    ): ?>

                        <option value="<?= e($gender) ?>"
                            <?= fieldSelected('gender', $gender) ?>>

                            <?= e(ucfirst($gender)) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="col-md-6">

                <label class="form-label">Brand</label>

                <input type="text"
                    name="brand"
                    maxlength="100"
                    class="form-control"
                    value="<?= fieldValue('brand') ?>">

            </div>

            <div class="col-12">

                <label class="form-label">Description *</label>

                <textarea name="description"
                    class="form-control"
                    rows="5"
                    required><?= fieldValue('description') ?></textarea>

            </div>

        </div>

    </div>


    <!-- CLOTHING DETAILS -->

    <div class="product-panel mb-4">

        <h5 class="product-section-title">
            <i class="bi bi-tags"></i>
            Clothing Details
        </h5>

        <div class="row g-3">

            <div class="col-md-3">

                <label class="form-label">Size *</label>

                <input type="text"
                    name="size"
                    class="form-control"
                    maxlength="30"
                    placeholder="M, XL, 42, Free Size"
                    value="<?= fieldValue('size') ?>"
                    required>

            </div>

            <div class="col-md-3">

                <label class="form-label">Colour *</label>

                <input type="text"
                    name="color"
                    maxlength="50"
                    class="form-control"
                    value="<?= fieldValue('color') ?>"
                    required>

            </div>

            <div class="col-md-3">

                <label class="form-label">Fabric</label>

                <input type="text"
                    name="fabric"
                    maxlength="100"
                    class="form-control"
                    placeholder="Cotton, Silk, Velvet"
                    value="<?= fieldValue('fabric') ?>">

            </div>

            <div class="col-md-3">

                <label class="form-label">Condition *</label>

                <select name="clothing_condition"
                    class="form-select"
                    required>

                    <option value="">Select Condition</option>

                    <?php foreach (
                        [
                            'new' => 'Brand New',
                            'like_new' => 'Like New',
                            'good' => 'Good',
                            'fair' => 'Fair'
                        ] as $value => $label
                    ): ?>

                        <option value="<?= e($value) ?>"
                            <?= fieldSelected(
                                'clothing_condition',
                                $value
                            ) ?>>

                            <?= e($label) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

        </div>

    </div>


    <!-- LISTING TYPE -->

    <div class="product-panel mb-4">

        <h5 class="product-section-title">
            <i class="bi bi-shop"></i>
            Listing Type
        </h5>

        <div class="row g-3">

            <?php foreach (
                [
                    'sell' => ['Sell Only', 'bi-bag-check'],
                    'rent' => ['Rent Only', 'bi-calendar-check'],
                    'both' => ['Sell & Rent Both', 'bi-arrow-left-right']
                ] as $value => $item
            ): ?>

                <div class="col-md-4">

                    <label class="product-listing-option">

                        <input type="radio"
                            name="listing_type"
                            value="<?= e($value) ?>"
                            <?= ($formData['listing_type'] ?? 'both')
                                === $value ? 'checked' : '' ?>
                            required>

                        <i class="bi <?= e($item[1]) ?>"></i>

                        <span><?= e($item[0]) ?></span>

                    </label>

                </div>

            <?php endforeach; ?>

        </div>

    </div>


    <!-- PRICING -->

    <div class="product-panel mb-4">

        <h5 class="product-section-title">
            <i class="bi bi-currency-rupee"></i>
            Pricing Details
        </h5>

        <div class="row g-3 mb-3">

            <div class="col-md-6">

                <label class="form-label">Original Price (₹)</label>

                <input type="number"
                    name="original_price"
                    class="form-control"
                    min="0"
                    step="0.01"
                    value="<?= fieldValue('original_price') ?>">

            </div>

        </div>

        <div id="sellingFields">

            <h6 class="mb-3">Selling Details</h6>

            <div class="row g-3">

                <div class="col-md-6">

                    <label class="form-label">Selling Price (₹) *</label>

                    <input type="number"
                        name="selling_price"
                        id="sellingPrice"
                        class="form-control"
                        min="0.01"
                        step="0.01"
                        value="<?= fieldValue('selling_price') ?>">

                </div>

            </div>

        </div>

        <div id="rentalFields" class="mt-4">

            <h6 class="mb-3">Rental Details</h6>

            <div class="row g-3">

                <div class="col-md-6">

                    <label class="form-label">Rent Per Day (₹) *</label>

                    <input type="number"
                        name="rent_per_day"
                        id="rentPerDay"
                        class="form-control"
                        min="0.01"
                        step="0.01"
                        value="<?= fieldValue('rent_per_day') ?>">

                </div>

                <div class="col-md-6">

                    <label class="form-label">Security Deposit (₹)</label>

                    <input type="number"
                        name="security_deposit"
                        class="form-control"
                        min="0"
                        step="0.01"
                        value="<?= fieldValue('security_deposit', 0) ?>">

                </div>

                <div class="col-md-6">

                    <label class="form-label">Minimum Rental Days</label>

                    <input type="number"
                        name="min_rental_days"
                        class="form-control"
                        min="1"
                        max="365"
                        value="<?= fieldValue('min_rental_days', 1) ?>">

                </div>

                <div class="col-md-6">

                    <label class="form-label">Maximum Rental Days</label>

                    <input type="number"
                        name="max_rental_days"
                        class="form-control"
                        min="1"
                        max="365"
                        value="<?= fieldValue('max_rental_days', 30) ?>">

                </div>

            </div>

        </div>

    </div>


    <!-- PRODUCT IMAGES -->

    <div class="product-panel mb-4">

        <h5 class="product-section-title">
            <i class="bi bi-images"></i>
            Product Images
        </h5>

        <?php if (!empty($existingImages)): ?>

            <div class="product-image-grid mb-4">

                <?php foreach ($existingImages as $image): ?>

                    <div class="product-existing-image">

                        <img src="<?= e(productImageUrl(
                                        $image['image_path']
                                    )) ?>" alt="Product image">

                        <div class="p-2">

                            <label class="small d-block">

                                <input type="radio"
                                    name="primary_image"
                                    value="<?= (int) $image['id'] ?>"
                                    <?= $image['is_primary']
                                        ? 'checked' : '' ?>>

                                Primary Image

                            </label>

                            <label class="small text-danger d-block mt-2">

                                <input type="checkbox"
                                    name="remove_images[]"
                                    value="<?= (int) $image['id'] ?>">

                                Remove Image

                            </label>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <label class="product-upload-area" for="productImages">

            <i class="bi bi-cloud-arrow-up"></i>

            <h6>Click to upload product images</h6>

            <p>JPG, PNG, WEBP — Maximum 8 images, 5 MB each.</p>

        </label>

        <input type="file"
            id="productImages"
            name="images[]"
            accept="image/jpeg,image/png,image/webp"
            multiple
            class="form-control mt-3">

        <div id="imagePreview"
            class="product-image-grid mt-3">
        </div>

    </div>


    <!-- DELIVERY -->

    <div class="product-panel mb-4">

        <h5 class="product-section-title">
            <i class="bi bi-truck"></i>
            Delivery Options
        </h5>

        <select name="delivery_type" class="form-select">

            <?php foreach (
                [
                    'pickup' => 'Customer Pickup',
                    'delivery' => 'Home Delivery',
                    'both' => 'Pickup & Delivery Both'
                ] as $value => $label
            ): ?>

                <option value="<?= e($value) ?>"
                    <?= ($formData['delivery_type'] ?? 'both')
                        === $value ? 'selected' : '' ?>>

                    <?= e($label) ?>

                </option>

            <?php endforeach; ?>

        </select>

    </div>


    <!-- FORM ACTIONS -->

    <div class="product-panel d-flex justify-content-end
                flex-wrap gap-3">

        <a href="list.php" class="btn btn-outline-secondary">
            Cancel
        </a>

        <?php if ($isEdit): ?>

            <button type="submit"
                name="action"
                value="inactive"
                class="btn btn-outline-danger">

                Save as Inactive

            </button>

        <?php else: ?>

            <button type="submit"
                name="action"
                value="draft"
                class="btn btn-outline-secondary">

                Save as Draft

            </button>

        <?php endif; ?>

        <button type="submit"
            name="action"
            value="publish"
            class="btn product-btn-primary">

            <i class="bi bi-check-circle me-2"></i>

            <?= $isEdit ? 'Update Product' : 'Submit Product' ?>

        </button>

    </div>

</form>


<script>
    const subcategories = <?= json_encode(
                                $subcategories,
                                JSON_HEX_TAG | JSON_HEX_AMP |
                                    JSON_HEX_APOS | JSON_HEX_QUOT
                            ) ?>;

    const categoryInput = document.getElementById('categoryId');
    const subcategoryInput = document.getElementById('subcategoryId');

    function loadSubcategories(selectedId = '') {

        subcategoryInput.replaceChildren(
            new Option('Select Subcategory', '')
        );

        subcategories
            .filter(item =>
                String(item.category_id) === categoryInput.value
            )
            .forEach(item => {

                const option = new Option(item.name, item.id);

                option.selected =
                    String(item.id) === String(selectedId);

                subcategoryInput.add(option);
            });
    }

    categoryInput.addEventListener('change', () => {
        loadSubcategories();
    });

    loadSubcategories(
        <?= (int) ($formData['subcategory_id'] ?? 0) ?>
    );


    // LISTING TYPE

    function updatePricingFields() {

        const type = document.querySelector(
            'input[name="listing_type"]:checked'
        ).value;

        const selling = document.getElementById('sellingFields');
        const rental = document.getElementById('rentalFields');

        selling.hidden = type === 'rent';
        rental.hidden = type === 'sell';

        selling.querySelectorAll('input').forEach(input => {
            input.disabled = selling.hidden;
        });

        rental.querySelectorAll('input').forEach(input => {
            input.disabled = rental.hidden;
        });

        document.getElementById('sellingPrice').required = !selling.hidden;

        document.getElementById('rentPerDay').required = !rental.hidden;
    }

    document.querySelectorAll('input[name="listing_type"]')
        .forEach(input => {

            input.addEventListener('change', updatePricingFields);

        });

    updatePricingFields();


    // IMAGE PREVIEW

    let previewUrls = [];

    document.getElementById('productImages')
        .addEventListener('change', function() {

            const preview = document.getElementById('imagePreview');

            previewUrls.forEach(url => URL.revokeObjectURL(url));

            previewUrls = [];

            preview.replaceChildren();

            Array.from(this.files).forEach(file => {

                if (!file.type.startsWith('image/')) {
                    return;
                }

                const url = URL.createObjectURL(file);

                previewUrls.push(url);

                const image = document.createElement('img');

                image.src = url;
                image.className = 'product-preview-image';

                preview.appendChild(image);
            });

        });
</script>