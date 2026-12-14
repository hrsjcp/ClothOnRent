<?php require __DIR__ . '/includes/auth.php';
adminStart('Dashboard'); ?><div class="row g-3"><?php foreach (['Total Sellers' => 'SELECT COUNT(*) FROM seller_profiles', 'Total Customers' => "SELECT COUNT(DISTINCT ur.user_id) FROM user_roles ur JOIN roles r ON r.id=ur.role_id WHERE r.role_name='CUSTOMER'", 'Total Products' => 'SELECT COUNT(*) FROM products', 'Pending Products' => "SELECT COUNT(*) FROM products WHERE status='pending'", 'Verified Sellers' => "SELECT COUNT(*) FROM seller_profiles WHERE verification_status='verified'", 'Active Products' => "SELECT COUNT(*) FROM products WHERE status='active'"] as $label => $sql): ?><div class="col-md-4">
            <div class="stat"><?= ae($label) ?><strong><?= ae(aq($sql)->fetchColumn()) ?></strong></div>
        </div><?php endforeach; ?></div>
<div class="panel">
    <h4>Pending products</h4><?php tableRows(aq("SELECT id,name,product_code,status FROM products WHERE status='pending' ORDER BY id DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC), ['name' => 'Product', 'product_code' => 'Code', 'status' => 'Status'], 'products/details.php'); ?>
</div><?php adminEnd(); ?>