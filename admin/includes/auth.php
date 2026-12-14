<?php
require_once __DIR__ . '/common.php';
if (empty($_SESSION['admin_id']) || time() - (int)($_SESSION['admin_activity'] ?? 0) > 1800) {
    unset($_SESSION['admin_id']);
    ar('login.php');
}
$admin = aq("SELECT u.id,u.name FROM users u JOIN user_roles ur ON ur.user_id=u.id JOIN roles r ON r.id=ur.role_id WHERE u.id=? AND u.status='active' AND r.role_name='ADMIN'", [$_SESSION['admin_id']])->fetch(PDO::FETCH_ASSOC);
if (!$admin) {
    unset($_SESSION['admin_id']);
    ar('login.php');
}
$_SESSION['admin_activity'] = time();
