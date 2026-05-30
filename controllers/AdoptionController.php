<?php
// ============================================================
// PawsHome - Adoption + Favorites Controller (AJAX)
// ============================================================
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/AdoptionRequest.php';
require_once __DIR__ . '/../models/Favorite.php';

header('Content-Type: application/json');

$reqModel = new AdoptionRequest();
$action   = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {

    case 'submit':
        Auth::requireUser();
        $petId  = (int)($_POST['pet_id'] ?? 0);
        $userId = Auth::user()['id'];
        if (!$petId) jsonResponse(false, 'Invalid pet.');
        $id = $reqModel->create([
            'user_id'          => $userId,
            'pet_id'           => $petId,
            'message'          => sanitize($_POST['message'] ?? ''),
            'living_situation' => sanitize($_POST['living_situation'] ?? ''),
            'has_other_pets'   => (int)($_POST['has_other_pets'] ?? 0),
            'has_children'     => (int)($_POST['has_children'] ?? 0),
        ]);
        if ($id === false) jsonResponse(false, 'You already have an active request for this pet.');
        jsonResponse(true, 'Adoption request submitted! We will review it shortly.', ['id' => $id]);

    case 'update_status':
        Auth::requireAdmin();
        $id      = (int)($_POST['id'] ?? 0);
        $status  = $_POST['status'] ?? '';
        $notes   = sanitize($_POST['notes'] ?? '');
        $adminId = Auth::admin()['id'];
        if (!$id || !$status) jsonResponse(false, 'Invalid request.');
        $reqModel->updateStatus($id, $status, $adminId, $notes);
        jsonResponse(true, "Request marked as $status.");

    case 'delete':
        Auth::requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        $reqModel->delete($id);
        jsonResponse(true, 'Request deleted.');

    case 'toggle_favorite':
        Auth::requireUser();
        $petId  = (int)($_POST['pet_id'] ?? 0);
        $userId = Auth::user()['id'];
        $fav    = new Favorite();
        $result = $fav->toggle($userId, $petId);
        jsonResponse(true, $result['action'] === 'added' ? 'Added to favourites!' : 'Removed from favourites.', $result);

    case 'get_all':
        Auth::requireAdmin();
        $page    = (int)($_GET['page'] ?? 1);
        $filters = ['status' => $_GET['status'] ?? ''];
        $items   = $reqModel->getAll($filters, $page);
        $total   = $reqModel->getCount($filters);
        echo json_encode(['success' => true, 'data' => $items, 'pagination' => paginate($total, $page)]);
        break;

    case 'get_one':
        Auth::requireAdmin();
        $id   = (int)($_GET['id'] ?? 0);
        $data = $reqModel->getById($id);
        if ($data) echo json_encode(['success' => true, 'data' => $data]);
        else jsonResponse(false, 'Request not found.');
        break;

    default:
        jsonResponse(false, 'Unknown action.');
}
