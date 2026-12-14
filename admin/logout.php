<?php require __DIR__ . '/includes/auth.php';
postOnly();
foreach (['admin_id', 'admin_activity', 'admin_csrf'] as $k) unset($_SESSION[$k]);
session_regenerate_id(true);
ar('login.php');
