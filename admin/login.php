<?php
require_once __DIR__ . '/includes/common.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    postOnly();
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if (time() < (int)($_SESSION['admin_lock'] ?? 0)) {
        $error = 'Try again in five minutes.';
    } else {
        $u = aq("SELECT u.id,u.password_hash FROM users u JOIN user_roles ur ON ur.user_id=u.id JOIN roles r ON r.id=ur.role_id WHERE u.email=? AND u.status='active' AND r.role_name='ADMIN' LIMIT 1", [$email])->fetch(PDO::FETCH_ASSOC);
        if ($u && strlen($password) <= 72 && password_verify($password, $u['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $u['id'];
            $_SESSION['admin_activity'] = time();
            $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
            unset($_SESSION['admin_fail'], $_SESSION['admin_lock']);
            ar('dashboard.php');
        }
        $error = 'Invalid credentials.';
        $_SESSION['admin_fail'] = ($_SESSION['admin_fail'] ?? 0) + 1;
        if ($_SESSION['admin_fail'] >= 5) {
            $_SESSION['admin_lock'] = time() + 300;
            $_SESSION['admin_fail'] = 0;
        }
    }
}
$title = 'Admin Login';
require __DIR__ . '/includes/header.php'; ?>
<div class="login-card">
    <h2>ClothOnRent Admin</h2><?php if ($error): ?><div class="alert alert-danger"><?= ae($error) ?></div><?php endif; ?><form method="post"><?php token(); ?><label>Email</label><input class="form-control mb-3" type="email" name="email" required autocomplete="username"><label>Password</label><input class="form-control mb-3" type="password" name="password" required autocomplete="current-password"><button class="btn btn-success w-100">Sign in</button></form>
</div><?php require __DIR__ . '/includes/footer.php'; ?>