<?php
// ============================================================
// PawsHome - User Controller
// ============================================================
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/User.php';

header('Content-Type: application/json');
$userM  = new User();
$action = $_POST['action'] ?? '';

switch ($action) {

    case 'update':
        // Users can update their own profile; admins can update anyone
        $id = (int)($_POST['id'] ?? 0);
        $isOwn   = Auth::isUser()  && Auth::user()['id'] === $id;
        $isAdmin = Auth::isAdmin();
        if (!$isOwn && !$isAdmin) jsonResponse(false, 'Unauthorised.');

        $data = [];
        foreach (['name','phone','address','is_active'] as $f) {
            if (isset($_POST[$f]) && $_POST[$f] !== '') $data[$f] = sanitize($_POST[$f]);
        }
        if (!empty($_POST['password'])) {
            if (strlen($_POST['password']) < 6) jsonResponse(false, 'Password must be at least 6 characters.');
            $data['password'] = $_POST['password'];
        }
        if (empty($data)) jsonResponse(false, 'Nothing to update.');
        $userM->update($id, $data);
        jsonResponse(true, 'Profile updated successfully!');

    case 'toggle_status':
        Auth::requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        if (!$id) jsonResponse(false, 'Invalid user ID.');
        $userM->toggleStatus($id);
        jsonResponse(true, 'User status updated.');

    case 'delete':
        Auth::requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        if (!$id) jsonResponse(false, 'Invalid user ID.');
        $userM->delete($id);
        jsonResponse(true, 'User deleted successfully.');

    default:
        jsonResponse(false, 'Unknown action.');
}
