<?php
// ============================================================
// PawsHome - Auth Helper
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Auth {
    // Check if admin is logged in
    public static function isAdmin(): bool {
        return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
    }

    // Check if user is logged in
    public static function isUser(): bool {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    // Require admin - redirect if not
    public static function requireAdmin(): void {
        if (!self::isAdmin()) {
            header('Location: ' . APP_URL . '/views/admin/login.php');
            exit;
        }
    }

    // Require user - redirect if not
    public static function requireUser(): void {
        if (!self::isUser()) {
            header('Location: ' . APP_URL . '/views/public/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
            exit;
        }
    }

    // Get current admin
    public static function admin(): array {
        return [
            'id'   => $_SESSION['admin_id'] ?? null,
            'name' => $_SESSION['admin_name'] ?? '',
            'email'=> $_SESSION['admin_email'] ?? '',
        ];
    }

    // Get current user
    public static function user(): array {
        return [
            'id'    => $_SESSION['user_id'] ?? null,
            'name'  => $_SESSION['user_name'] ?? '',
            'email' => $_SESSION['user_email'] ?? '',
            'avatar'=> $_SESSION['user_avatar'] ?? null,
        ];
    }

    // Login admin
    public static function loginAdmin(array $admin): void {
        $_SESSION['admin_id']    = $admin['id'];
        $_SESSION['admin_name']  = $admin['name'];
        $_SESSION['admin_email'] = $admin['email'];
        $_SESSION['admin_login_time'] = time();
    }

    // Login user
    public static function loginUser(array $user): void {
        $_SESSION['user_id']     = $user['id'];
        $_SESSION['user_name']   = $user['name'];
        $_SESSION['user_email']  = $user['email'];
        $_SESSION['user_avatar'] = $user['avatar'] ?? null;
        $_SESSION['user_login_time'] = time();
    }

    // Logout
    public static function logout(): void {
        session_destroy();
    }
}

// ============================================================
// Image Upload Helper
// ============================================================
function uploadImage(array $file, string $prefix = 'pet'): array {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload error.'];
    }
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File too large. Max 5MB.'];
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, ALLOWED_TYPES)) {
        return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF, WebP allowed.'];
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = $prefix . '_' . uniqid() . '.' . strtolower($ext);
    $dest = UPLOAD_PATH . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['success' => false, 'message' => 'Failed to save image.'];
    }

    return ['success' => true, 'filename' => $filename];
}

// ============================================================
// Response Helper
// ============================================================
function jsonResponse(bool $success, string $message, array $data = []): never {
    header('Content-Type: application/json');
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $data));
    exit;
}

// ============================================================
// Sanitize Input
// ============================================================
function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

// ============================================================
// Pagination Helper
// ============================================================
function paginate(int $total, int $page, int $perPage = ITEMS_PER_PAGE): array {
    $totalPages = (int)ceil($total / $perPage);
    return [
        'total'       => $total,
        'per_page'    => $perPage,
        'current'     => $page,
        'total_pages' => $totalPages,
        'has_prev'    => $page > 1,
        'has_next'    => $page < $totalPages,
    ];
}

// ============================================================
// Badge color helper
// ============================================================
function statusBadge(string $status): string {
    return match($status) {
        'Available'  => 'success',
        'Pending'    => 'warning',
        'Adopted'    => 'secondary',
        'Approved'   => 'success',
        'Rejected'   => 'danger',
        'Completed'  => 'info',
        default      => 'primary',
    };
}

function vaccineBadge(string $status): string {
    return match($status) {
        'Vaccinated'            => 'success',
        'Partially Vaccinated'  => 'warning',
        'Not Vaccinated'        => 'danger',
        default                 => 'secondary',
    };
}
