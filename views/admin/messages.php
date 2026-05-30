<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
Auth::requireAdmin();
require_once __DIR__ . '/../../database/Database.php';

$db     = Database::getInstance();
$page   = (int)($_GET['page'] ?? 1);
$offset = ($page - 1) * ITEMS_PER_PAGE;
$msgs   = $db->fetchAll("SELECT * FROM contacts ORDER BY created_at DESC LIMIT " . ITEMS_PER_PAGE . " OFFSET $offset");
$total  = $db->count("SELECT COUNT(*) FROM contacts");
$paging = paginate($total, $page);
$pageTitle = 'Messages';
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Messages — PawsHome Admin</title>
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

      <div class="card">
        <div class="card-header justify-content-between">
          <span><i class="bi bi-envelope-fill me-2" style="color:var(--primary)"></i>Contact Messages (<?= $total ?>)</span>
        </div>
        <div class="table-responsive">
          <table class="custom-table">
            <thead>
              <tr>
                <th>From</th><th>Subject</th><th>Message</th><th>Date</th><th>Status</th><th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($msgs)): ?>
              <tr><td colspan="6">
                <div class="empty-state">
                  <i class="bi bi-envelope"></i>
                  <h5>No messages</h5>
                  <p>No contact messages received yet.</p>
                </div>
              </td></tr>
              <?php endif; ?>
              <?php foreach ($msgs as $m): ?>
              <tr id="msg_<?= $m['id'] ?>">
                <td>
                  <div class="fw-800"><?= htmlspecialchars($m['name']) ?></div>
                  <div class="text-muted" style="font-size:.75rem"><?= htmlspecialchars($m['email']) ?></div>
                </td>
                <td style="max-width:160px"><div class="truncate"><?= htmlspecialchars($m['subject'] ?: '—') ?></div></td>
                <td style="max-width:260px">
                  <div class="truncate" style="font-size:.82rem;color:var(--text-muted)">
                    <?= htmlspecialchars($m['message']) ?>
                  </div>
                </td>
                <td style="font-size:.78rem;white-space:nowrap;color:var(--text-muted)">
                  <?= date('M j, Y', strtotime($m['created_at'])) ?>
                </td>
                <td>
                  <span class="badge-custom <?= $m['is_read'] ? 'badge-adopted' : 'badge-pending' ?>">
                    <?= $m['is_read'] ? 'Read' : 'Unread' ?>
                  </span>
                </td>
                <td>
                  <div class="action-btns">
                    <button class="btn btn-sm btn-outline-custom" onclick="viewMsg(<?= $m['id'] ?>, this)"
                            title="View full message">
                      <i class="bi bi-eye"></i>
                    </button>
                    <?php if (!$m['is_read']): ?>
                    <button class="btn btn-sm" style="background:#dcfce7;color:#16a34a;border:none"
                            onclick="markRead(<?= $m['id'] ?>, this)" title="Mark as read">
                      <i class="bi bi-check-lg"></i>
                    </button>
                    <?php endif; ?>
                    <button class="btn btn-sm btn-danger-custom" onclick="deleteMsg(<?= $m['id'] ?>)" title="Delete">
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
        <?php if ($paging['has_prev']): ?><a href="?page=<?= $page-1 ?>" class="page-btn"><i class="bi bi-chevron-left"></i></a><?php endif; ?>
        <?php for ($i=1;$i<=$paging['total_pages'];$i++): ?>
          <a href="?page=<?= $i ?>" class="page-btn <?= $i===$page?'active':'' ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($paging['has_next']): ?><a href="?page=<?= $page+1 ?>" class="page-btn"><i class="bi bi-chevron-right"></i></a><?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- View Modal -->
<div class="modal-overlay" id="viewMsgModal">
  <div class="modal-box" style="max-width:540px">
    <div class="modal-header">
      <span class="modal-title">Message Details</span>
      <button class="modal-close" onclick="closeModal('viewMsgModal')"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="modal-body" id="msgDetails"></div>
    <div class="modal-footer">
      <button class="btn btn-outline-custom" onclick="closeModal('viewMsgModal')">Close</button>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const APP_URL = '<?= APP_URL ?>';
const msgs = <?= json_encode(array_column($msgs, null, 'id')) ?>;

function viewMsg(id, btn) {
  const m = msgs[id];
  if (!m) return;
  document.getElementById('msgDetails').innerHTML = `
    <div class="mb-3 p-3 rounded" style="background:var(--body-bg)">
      <div class="fw-800" style="font-size:1.05rem">${m.name}</div>
      <a href="mailto:${m.email}" style="color:var(--primary);font-size:.88rem">${m.email}</a>
    </div>
    ${m.subject ? `<div class="mb-3"><strong>Subject:</strong> ${m.subject}</div>` : ''}
    <div class="mb-3">
      <strong>Message:</strong>
      <div class="mt-2 p-3 rounded" style="background:var(--body-bg);line-height:1.8">${m.message.replace(/\n/g,'<br>')}</div>
    </div>
    <div class="text-muted" style="font-size:.78rem">Received: ${new Date(m.created_at).toLocaleString()}</div>
  `;
  openModal('viewMsgModal');
  if (!m.is_read) markRead(id);
}

function markRead(id, btn) {
  const fd = new FormData();
  fd.append('action','mark_read'); fd.append('id',id);
  fetch(APP_URL + '/controllers/ContactController.php', { method:'POST', body:fd })
    .then(r => r.json()).then(res => {
      if (res.success) {
        const row = document.getElementById('msg_' + id);
        if (row) {
          const badge = row.querySelector('.badge-custom');
          if (badge) { badge.className = 'badge-custom badge-adopted'; badge.textContent = 'Read'; }
          const readBtn = row.querySelector('button[onclick*="markRead"]');
          if (readBtn) readBtn.remove();
        }
      }
    });
}

async function deleteMsg(id) {
  const ok = await confirmDialog('Delete this message permanently?', 'Delete Message?');
  if (!ok) return;
  const fd = new FormData();
  fd.append('action','delete'); fd.append('id',id);
  fetch(APP_URL + '/controllers/ContactController.php', { method:'POST', body:fd })
    .then(r => r.json()).then(res => {
      toast(res.message, res.success ? 'success' : 'error');
      if (res.success) {
        const row = document.getElementById('msg_' + id);
        if (row) { row.style.opacity='0'; row.style.transition='opacity .3s'; setTimeout(()=>row.remove(), 300); }
      }
    });
}
</script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
