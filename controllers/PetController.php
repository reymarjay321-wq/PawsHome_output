<?php
// ============================================================
// PawsHome - Pet Controller (AJAX)
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/Pet.php';

header('Content-Type: application/json');
Auth::requireAdmin();

$pet = new Pet();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    // ----------------------------------------
    case 'get_all':
        $page    = (int)($_GET['page'] ?? 1);
        $filters = [
            'search'   => $_GET['search'] ?? '',
            'category' => $_GET['category'] ?? '',
            'status'   => $_GET['status'] ?? '',
            'gender'   => $_GET['gender'] ?? '',
        ];
        $pets   = $pet->getAll($filters, $page);
        $total  = $pet->getCount($filters);
        $paging = paginate($total, $page);
        echo json_encode(['success' => true, 'data' => $pets, 'pagination' => $paging]);
        break;

    // ----------------------------------------
    case 'get_one':
        $id = (int)($_GET['id'] ?? 0);
        $data = $pet->getById($id);
        if ($data) {
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Pet not found.']);
        }
        break;

    // ----------------------------------------
    case 'create':
        $name    = sanitize($_POST['name'] ?? '');
        $breed   = sanitize($_POST['breed'] ?? '');
        $age     = (float)($_POST['age'] ?? 0);
        $gender  = $_POST['gender'] ?? '';
        $cat     = $_POST['category'] ?? '';
        $desc    = sanitize($_POST['description'] ?? '');
        $vacc    = $_POST['vaccination_status'] ?? 'Not Vaccinated';
        $status  = $_POST['adoption_status'] ?? 'Available';
        $featured= (int)($_POST['is_featured'] ?? 0);

        if (!$name || !$breed || !$age || !$gender || !$cat) {
            jsonResponse(false, 'Please fill in all required fields.');
        }

        $image = 'default.jpg';
        if (!empty($_FILES['image']['name'])) {
            $upload = uploadImage($_FILES['image'], 'pet');
            if (!$upload['success']) jsonResponse(false, $upload['message']);
            $image = $upload['filename'];
        }

        $id = $pet->create([
            'name' => $name, 'breed' => $breed, 'age' => $age, 'gender' => $gender,
            'category' => $cat, 'description' => $desc, 'image' => $image,
            'vaccination_status' => $vacc, 'adoption_status' => $status,
            'is_featured' => $featured, 'created_by' => Auth::admin()['id']
        ]);

        jsonResponse(true, 'Pet added successfully!', ['id' => $id]);

    // ----------------------------------------
    case 'update':
        $id = (int)($_POST['id'] ?? 0);
        if (!$id) jsonResponse(false, 'Invalid pet ID.');

        $existing = $pet->getById($id);
        if (!$existing) jsonResponse(false, 'Pet not found.');

        $data = [
            'name'               => sanitize($_POST['name'] ?? $existing['name']),
            'breed'              => sanitize($_POST['breed'] ?? $existing['breed']),
            'age'                => (float)($_POST['age'] ?? $existing['age']),
            'gender'             => $_POST['gender'] ?? $existing['gender'],
            'category'           => $_POST['category'] ?? $existing['category'],
            'description'        => sanitize($_POST['description'] ?? $existing['description']),
            'vaccination_status' => $_POST['vaccination_status'] ?? $existing['vaccination_status'],
            'adoption_status'    => $_POST['adoption_status'] ?? $existing['adoption_status'],
            'is_featured'        => (int)($_POST['is_featured'] ?? $existing['is_featured']),
        ];

        if (!empty($_FILES['image']['name'])) {
            $upload = uploadImage($_FILES['image'], 'pet');
            if (!$upload['success']) jsonResponse(false, $upload['message']);
            $data['image'] = $upload['filename'];
            // Delete old image
            if ($existing['image'] !== 'default.jpg') {
                @unlink(UPLOAD_PATH . $existing['image']);
            }
        }

        $pet->update($id, $data);
        jsonResponse(true, 'Pet updated successfully!');

    // ----------------------------------------
    case 'delete':
        $id = (int)($_POST['id'] ?? 0);
        if (!$id) jsonResponse(false, 'Invalid pet ID.');
        $pet->delete($id);
        jsonResponse(true, 'Pet deleted successfully!');

    // ----------------------------------------
    case 'delete_multiple':
        $ids = json_decode($_POST['ids'] ?? '[]', true);
        if (empty($ids)) jsonResponse(false, 'No pets selected.');
        $count = $pet->deleteMultiple(array_map('intval', $ids));
        jsonResponse(true, "$count pet(s) deleted successfully!");

    // ----------------------------------------
    case 'toggle_featured':
        $id = (int)($_POST['id'] ?? 0);
        $p = $pet->getById($id);
        if (!$p) jsonResponse(false, 'Pet not found.');
        $pet->update($id, ['is_featured' => $p['is_featured'] ? 0 : 1]);
        jsonResponse(true, 'Featured status updated.');

    // ----------------------------------------
    default:
        jsonResponse(false, 'Unknown action.');
}
