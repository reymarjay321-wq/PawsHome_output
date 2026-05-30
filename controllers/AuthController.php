<?php
// ============================================================
// PawsHome - Auth Controller
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../database/Database.php';
require_once __DIR__ . '/../models/User.php';

header('Content-Type: application/json');

$db     = Database::getInstance();
$userM  = new User();
$action = $_POST['action'] ?? '';

switch ($action) {

    // ----------------------------------------
    case 'admin_login':
        $email    = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) jsonResponse(false, 'Email and password required.');

        $admin = $db->fetch("SELECT * FROM admins WHERE email = ?", [$email]);
        if (!$admin || !password_verify($password, $admin['password'])) {
            jsonResponse(false, 'Invalid email or password.');
        }

        Auth::loginAdmin($admin);
        jsonResponse(true, 'Login successful!', ['redirect' => APP_URL . '/views/admin/dashboard.php']);

    // ----------------------------------------
    case 'user_login':
        $email    = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) jsonResponse(false, 'Email and password required.');

        $user = $userM->findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            jsonResponse(false, 'Invalid email or password.');
        }
        if (!$user['is_active']) {
            jsonResponse(false, 'Your account has been deactivated. Contact admin.');
        }

        Auth::loginUser($user);
        $redirect = $_POST['redirect'] ?? APP_URL . '/views/user/dashboard.php';
        jsonResponse(true, 'Login successful!', ['redirect' => $redirect]);

    // ----------------------------------------
    case 'register':
        $name     = sanitize($_POST['name'] ?? '');
        $email    = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';
        $phone    = sanitize($_POST['phone'] ?? '');

        if (!$name || !$email || !$password) jsonResponse(false, 'All fields are required.');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) jsonResponse(false, 'Invalid email address.');
        if (strlen($password) < 6) jsonResponse(false, 'Password must be at least 6 characters.');
        if ($password !== $confirm) jsonResponse(false, 'Passwords do not match.');
        if ($userM->findByEmail($email)) jsonResponse(false, 'Email is already registered.');

        $id = $userM->create(['name' => $name, 'email' => $email, 'password' => $password, 'phone' => $phone]);
        $user = $userM->getById($id);
        Auth::loginUser($user);
        jsonResponse(true, 'Account created successfully!', ['redirect' => APP_URL . '/views/user/dashboard.php']);

    // ----------------------------------------
    case 'logout':
        Auth::logout();
        $type = $_POST['type'] ?? 'user';
        $redir = $type === 'admin' ? APP_URL . '/views/admin/login.php' : APP_URL . '/views/public/login.php';
        jsonResponse(true, 'Logged out.', ['redirect' => $redir]);

    // ----------------------------------------
    default:
        jsonResponse(false, 'Unknown action.');
}
