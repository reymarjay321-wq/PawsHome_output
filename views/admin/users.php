<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
Auth::requireAdmin();
require_once __DIR__ . '/../../models/User.php';

$userM  = new User();
$page   = (int)($_GET['page'] ?? 1);
$search = sanitize($_GET['search'] ?? '');
$users  = $userM->getAll($page, $search);
$total  = $userM->getCount($search);
$paging = paginate($total, $page);
$pageTitle = 'Manage Users';
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Users — PawsHome Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<div class="admin-wrapper">
  <?php include __DIR__ . '/../partials/sidebar.php'; ?>

  <div class="main-content" id="mainContent">
    <?php include __DIR__ . '/../partials/topnav.php'; ?>

    <div class="content-area">

      <!-- Search -->
      <div class="card mb-4">
        <div class="card-body">
          <form method="GET" class="d-flex gap-3 align-items-center">
            <div class="search-box" style="max-width:400px;flex:1">
              <i class="bi bi-search"></i>
              <input type="text" name="search" class="form-control" placeholder="Search by name or email..."
                     value="<?= htmlspecialchars($search) ?>">
            </div>
            <button type="submit" class="btn btn-primary-custom">Search</button>
            <?php if ($search): ?>
              <a href="users.php" class="btn btn-outline-custom">Clear</a>
            <?php endif; ?>
            <span class="text-muted ms-auto" style="font-size:.85rem"><?= $total ?> users found</span>
          </form>
        </div>
      </div>

      <!-- Users Table -->
      <div class="card">
        <div class="table-responsive">
          <table class="custom-table">
            <thead>
              <tr>
                <th>#</th>
                <th>User</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Joined</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($users)): ?>
              <tr><td colspan="7">
                <div class="empty-state">
                  <i class="bi bi-people"></i>
                  <h5>No users found</h5>
                  <p>No users match your search criteria.</p>
                </div>
              </td></tr>
              <?php endif; ?>
              <?php foreach ($users as $i => $u): ?>
              <tr>
                <td style="color:var(--text-muted);font-size:.8rem"><?= ($page - 1) * ITEMS_PER_PAGE + $i + 1 ?></td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--accent));
                                display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;flex-shrink:0">
                      <?= strtoupper(substr($u['name'], 0, 1)) ?>
                    </div>
                    <div>
                      <div class="fw-800"><?= htmlspecialchars($u['name']) ?></div>
                    </div>
                  </div>
                </td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= $u['phone'] ? htmlspecialchars($u['phone']) : '<span class="text-muted">—</span>' ?></td>
                <td>
                  <span class="badge-custom <?= $u['is_active'] ? 'badge-available' : 'badge-rejected' ?>">
                    <?= $u['is_active'] ? 'Active' : 'Inactive' ?>
                  </span>
                </td>
                <td style="font-size:.78rem;color:var(--text-muted)">
                  <?= date('M j, Y', strtotime($u['created_at'])) ?>
                </td>
                <td>
                  <div class="action-btns">
                    <button class="btn btn-sm btn-outline-custom" onclick="toggleUser(<?= $u['id'] ?>, this)"
                            title="<?= $u['is_active'] ? 'Deactivate' : 'Activate' ?>">
                      <i class="bi bi-<?= $u['is_active'] ? 'toggle-on' : 'toggle-off' ?>"></i>
                    </button>
                    <button class="btn btn-sm btn-danger-custom" onclick="deleteUser(<?= $u['id'] ?>, '<?= htmlspecialchars($u['name']) ?>')"
                            title="Delete">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Pagination -->
      <?php if ($paging['total_pages'] > 1): ?>
      <div class="pagination-wrapper mt-3">
        <?php if ($paging['has_prev']): ?>
          <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>" class="page-btn">
            <i class="bi bi-chevron-left"></i>
          </a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $paging['total_pages']; $i++): ?>
          <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"
             class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($paging['has_next']): ?>
          <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>" class="page-btn">
            <i class="bi bi-chevron-right"></i>
          </a>
        <?php endif; ?>
      </div>
      <?php endif; ?>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const APP_URL = '<?= APP_URL ?>';

async function toggleUser(id, btn) {
  const fd = new FormData();
  fd.append('action', 'toggle_status');
  fd.append('id', id);
  const res = await fetch(APP_URL + '/controllers/UserController.php', { method:'POST', body:fd }).then(r=>r.json());
  if (res.success) { toast(res.message, 'success'); setTimeout(()=>location.reload(), 800); }
  else toast(res.message, 'error');
}

async function deleteUser(id, name) {
  const ok = await confirmDialog(`Delete user "${name}"? This cannot be undone.`, 'Delete User?');
  if (!ok) return;
  const fd = new FormData();
  fd.append('action', 'delete');
  fd.append('id', id);
  const res = await fetch(APP_URL + '/controllers/UserController.php', { method:'POST', body:fd }).then(r=>r.json());
  toast(res.message, res.success ? 'success' : 'error');
  if (res.success) setTimeout(()=>location.reload(), 800);
}
</script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
