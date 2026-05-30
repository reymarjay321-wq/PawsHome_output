<?php
// ============================================================
// PawsHome - Admin Account Controller
// ============================================================
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/Admin.php';

header('Content-Type: application/json');
Auth::requireAdmin();

$adminM = new Admin();
$action = $_POST['action'] ?? '';
$me     = Auth::admin();

switch ($action) {

    case 'update_admin':
        $id = (int)($_POST['id'] ?? 0);
        // Only allow admin to update their own record
        if ($id !== $me['id']) jsonResponse(false, 'Unauthorised.');

        $data = [];
        if (!empty($_POST['name']))  $data['name']  = sanitize($_POST['name']);
        if (!empty($_POST['email'])) {
            if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL))
                jsonResponse(false, 'Invalid email address.');
            $data['email'] = sanitize($_POST['email']);
        }
        if (!empty($_POST['password'])) {
            if (strlen($_POST['password']) < 6)
                jsonResponse(false, 'Password must be at least 6 characters.');
            $data['password'] = $_POST['password'];
        }
        if (empty($data)) jsonResponse(false, 'Nothing to update.');

        $adminM->update($id, $data);

        // Refresh session name if changed
        if (!empty($data['name'])) $_SESSION['admin_name'] = $data['name'];
        if (!empty($data['email'])) $_SESSION['admin_email'] = $data['email'];

        jsonResponse(true, 'Profile updated successfully!');

    default:
        jsonResponse(false, 'Unknown action.');
}
