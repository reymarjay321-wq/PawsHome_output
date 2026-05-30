<?php
// Root redirect to public homepage
require_once __DIR__ . '/config/config.php';
header('Location: ' . APP_URL . '/views/public/index.php');
exit;
