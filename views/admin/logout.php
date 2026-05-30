<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
Auth::logout();
header('Location: ' . APP_URL . '/views/admin/login.php');
exit;
