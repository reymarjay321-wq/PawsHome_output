<?php
// ============================================================
// PawsHome - Contact Controller
// ============================================================
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../database/Database.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$db     = Database::getInstance();

switch ($action) {
    case 'contact':
        $name    = sanitize($_POST['name'] ?? '');
        $email   = sanitize($_POST['email'] ?? '');
        $subject = sanitize($_POST['subject'] ?? '');
        $message = sanitize($_POST['message'] ?? '');

        if (!$name || !$email || !$message) {
            jsonResponse(false, 'Name, email and message are required.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            jsonResponse(false, 'Please enter a valid email address.');
        }

        $db->insert(
            "INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)",
            [$name, $email, $subject, $message]
        );
        jsonResponse(true, "Thank you, $name! We'll get back to you within 1–2 business days.");

    case 'get_all':
        Auth::requireAdmin();
        $page   = (int)($_GET['page'] ?? 1);
        $offset = ($page - 1) * ITEMS_PER_PAGE;
        $msgs   = $db->fetchAll("SELECT * FROM contacts ORDER BY created_at DESC LIMIT " . ITEMS_PER_PAGE . " OFFSET $offset");
        $total  = $db->count("SELECT COUNT(*) FROM contacts");
        echo json_encode(['success' => true, 'data' => $msgs, 'pagination' => paginate($total, $page)]);
        break;

    case 'mark_read':
        Auth::requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        $db->execute("UPDATE contacts SET is_read = 1 WHERE id = ?", [$id]);
        jsonResponse(true, 'Marked as read.');

    case 'delete':
        Auth::requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        $db->execute("DELETE FROM contacts WHERE id = ?", [$id]);
        jsonResponse(true, 'Message deleted.');

    default:
        jsonResponse(false, 'Unknown action.');
}
