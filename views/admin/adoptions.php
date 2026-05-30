<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
Auth::requireAdmin();
require_once __DIR__ . '/../../models/AdoptionRequest.php';

$reqM   = new AdoptionRequest();
$page   = (int)($_GET['page'] ?? 1);
$status = sanitize($_GET['status'] ?? '');
$reqs   = $reqM->getAll(['status' => $status], $page);
$total  = $reqM->getCount(['status' => $status]);
$paging = paginate($total, $page);
$stats  = $reqM->getStats();
$pageTitle = 'Adoption Requests';
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Adoption Requests — PawsHome Admin</title>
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

      <!-- Stats Row -->
      <div class="row g-3 mb-4">
        <?php
        $statItems = [
          ['label'=>'Total','value'=>$stats['total'],'color'=>'blue','icon'=>'file-earmark-text-fill'],
          ['label'=>'Pending','value'=>$stats['pending'],'color'=>'orange','icon'=>'clock-fill'],
          ['label'=>'Approved','value'=>$stats['approved'],'color'=>'green','icon'=>'check-circle-fill'],
          ['label'=>'Completed','value'=>$stats['completed'],'color'=>'purple','icon'=>'trophy-fill'],
        ];
        foreach ($statItems as $s):
        ?>
        <div class="col-6 col-lg-3">
          <div class="stat-card <?= $s['color'] ?>">
            <div class="stat-icon"><i class="bi bi-<?= $s['icon'] ?>"></i></div>
            <div class="stat-info">
              <div class="stat-value"><?= $s['value'] ?></div>
              <div class="stat-label"><?= $s['label'] ?></div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Filter Bar -->
      <div class="card mb-4">
        <div class="card-body">
          <div class="d-flex gap-2 flex-wrap">
            <?php
            $filters = ['' => 'All', 'Pending' => 'Pending', 'Approved' => 'Approved', 'Rejected' => 'Rejected', 'Completed' => 'Completed'];
            foreach ($filters as $val => $label):
            ?>
            <a href="?status=<?= urlencode($val) ?>"
               class="btn btn-sm <?= $status === $val ? 'btn-primary-custom' : 'btn-outline-custom' ?>">
              <?= $label ?>
            </a>
            <?php endforeach; ?>
            <span class="ms-auto text-muted align-self-center" style="font-size:.85rem"><?= $total ?> requests</span>
          </div>
        </div>
      </div>

      <!-- Requests Table -->
      <div class="card">
        <div class="table-responsive">
          <table class="custom-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Applicant</th>
                <th>Pet</th>
                <th>Message</th>
                <th>Status</th>
                <th>Submitted</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($reqs)): ?>
              <tr><td colspan="7">
                <div class="empty-state">
                  <i class="bi bi-inbox"></i>
                  <h5>No requests found</h5>
                  <p>No adoption requests match this filter.</p>
                </div>
              </td></tr>
              <?php endif; ?>
              <?php foreach ($reqs as $i => $r): ?>
              <tr>
                <td style="color:var(--text-muted);font-size:.8rem"><?= $r['id'] ?></td>
                <td>
                  <div class="fw-800"><?= htmlspecialchars($r['user_name']) ?></div>
                  <div class="text-muted" style="font-size:.75rem"><?= htmlspecialchars($r['user_email']) ?></div>
                </td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <img src="<?= APP_URL ?>/uploads/pets/<?= htmlspecialchars($r['pet_image']) ?>"
                         onerror="this.onerror=null;this.src='<?= APP_URL ?>/assets/images/default-pet.jpg'"
                         class="pet-thumb" alt="">
                    <div>
                      <div class="fw-800"><?= htmlspecialchars($r['pet_name']) ?></div>
                      <div class="text-muted" style="font-size:.75rem"><?= $r['category'] ?></div>
                    </div>
                  </div>
                </td>
                <td style="max-width:200px">
                  <div class="truncate" style="font-size:.82rem;color:var(--text-muted)">
                    <?= $r['message'] ? htmlspecialchars($r['message']) : '<em>No message</em>' ?>
                  </div>
                </td>
                <td>
                  <span class="badge-custom badge-<?= strtolower($r['status']) ?>">
                    <?= $r['status'] ?>
                  </span>
                </td>
                <td style="font-size:.78rem;color:var(--text-muted)">
                  <?= date('M j, Y', strtotime($r['created_at'])) ?>
                </td>
                <td>
                  <div class="action-btns">
                    <button class="btn btn-sm btn-outline-custom" onclick="viewRequest(<?= $r['id'] ?>)">
                      <i class="bi bi-eye"></i>
                    </button>
                    <?php if ($r['status'] === 'Pending'): ?>
                    <button class="btn btn-sm" style="background:#dcfce7;color:#16a34a;border:none"
                            onclick="updateStatus(<?= $r['id'] ?>, 'Approved')">
                      <i class="bi bi-check-lg"></i>
                    </button>
                    <button class="btn btn-sm" style="background:#fee2e2;color:#dc2626;border:none"
                            onclick="updateStatus(<?= $r['id'] ?>, 'Rejected')">
                      <i class="bi bi-x-lg"></i>
                    </button>
                    <?php endif; ?>
                    <?php if ($r['status'] === 'Approved'): ?>
                    <button class="btn btn-sm" style="background:#e0f2fe;color:#0284c7;border:none"
                            onclick="updateStatus(<?= $r['id'] ?>, 'Completed')">
                      <i class="bi bi-trophy"></i>
                    </button>
                    <?php endif; ?>
                    <button class="btn btn-sm btn-danger-custom" onclick="deleteRequest(<?= $r['id'] ?>)">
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
          <a href="?page=<?= $page-1 ?>&status=<?= urlencode($status) ?>" class="page-btn">
            <i class="bi bi-chevron-left"></i></a>
        <?php endif; ?>
        <?php for ($i=1; $i<=$paging['total_pages']; $i++): ?>
          <a href="?page=<?= $i ?>&status=<?= urlencode($status) ?>"
             class="page-btn <?= $i===$page?'active':'' ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($paging['has_next']): ?>
          <a href="?page=<?= $page+1 ?>&status=<?= urlencode($status) ?>" class="page-btn">
            <i class="bi bi-chevron-right"></i></a>
        <?php endif; ?>
      </div>
      <?php endif; ?>

    </div>
  </div>
</div>

<!-- View Request Modal -->
<div class="modal-overlay" id="viewModal">
  <div class="modal-box" style="max-width:550px">
    <div class="modal-header">
      <span class="modal-title">Adoption Request Details</span>
      <button class="modal-close" onclick="closeModal('viewModal')"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="modal-body" id="requestDetails">
      <div class="spinner-wrap"><div class="spinner-ring"></div></div>
    </div>
    <div class="modal-footer" id="requestActions"></div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const APP_URL = '<?= APP_URL ?>';

function viewRequest(id) {
  openModal('viewModal');
  document.getElementById('requestDetails').innerHTML = '<div class="spinner-wrap"><div class="spinner-ring"></div></div>';
  document.getElementById('requestActions').innerHTML = '';

  ajaxGet(APP_URL + '/controllers/AdoptionController.php', { action: 'get_one', id })
    .then(res => {
      if (!res.success) { toast(res.message,'error'); return; }
      const r = res.data;
      document.getElementById('requestDetails').innerHTML = `
        <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded" style="background:var(--body-bg)">
          <img src="${APP_URL}/uploads/pets/${r.pet_image}"
               onerror="this.onerror=null;this.src='${APP_URL}/assets/images/default-pet.jpg'"
               style="width:70px;height:70px;border-radius:12px;object-fit:cover">
          <div>
            <div class="fw-800" style="font-size:1.1rem">${r.pet_name}</div>
            <div class="text-muted">${r.category} · ${r.breed}</div>
          </div>
        </div>
        <div class="row g-3 mb-3">
          <div class="col-6">
            <div class="text-muted" style="font-size:.75rem;font-weight:700">APPLICANT</div>
            <div class="fw-800">${r.user_name}</div>
            <div class="text-muted" style="font-size:.82rem">${r.user_email}</div>
            ${r.user_phone ? `<div style="font-size:.82rem">${r.user_phone}</div>` : ''}
          </div>
          <div class="col-6">
            <div class="text-muted" style="font-size:.75rem;font-weight:700">STATUS</div>
            <span class="badge-custom badge-${r.status.toLowerCase()}">${r.status}</span>
            <div class="text-muted mt-1" style="font-size:.78rem">
              Submitted: ${new Date(r.created_at).toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'})}
            </div>
          </div>
          <div class="col-6">
            <div class="text-muted" style="font-size:.75rem;font-weight:700">LIVING SITUATION</div>
            <div>${r.living_situation || '—'}</div>
          </div>
          <div class="col-3">
            <div class="text-muted" style="font-size:.75rem;font-weight:700">OTHER PETS</div>
            <div>${r.has_other_pets ? '✅ Yes' : '❌ No'}</div>
          </div>
          <div class="col-3">
            <div class="text-muted" style="font-size:.75rem;font-weight:700">CHILDREN</div>
            <div>${r.has_children ? '✅ Yes' : '❌ No'}</div>
          </div>
        </div>
        ${r.message ? `<div class="p-3 rounded mb-3" style="background:var(--body-bg)">
          <div class="text-muted" style="font-size:.75rem;font-weight:700;margin-bottom:6px">MESSAGE</div>
          <p style="margin:0;font-size:.9rem">${r.message}</p>
        </div>` : ''}
        ${r.admin_notes ? `<div class="p-3 rounded" style="background:#fef9c3">
          <div class="text-muted" style="font-size:.75rem;font-weight:700;margin-bottom:6px">ADMIN NOTES</div>
          <p style="margin:0;font-size:.9rem">${r.admin_notes}</p>
        </div>` : ''}
      `;

      let actions = `<button class="btn btn-outline-custom" onclick="closeModal('viewModal')">Close</button>`;
      if (r.status === 'Pending') {
        actions += `<button class="btn btn-danger-custom btn-sm" onclick="updateStatus(${r.id},'Rejected');closeModal('viewModal')">Reject</button>`;
        actions += `<button class="btn btn-primary-custom" onclick="updateStatus(${r.id},'Approved');closeModal('viewModal')">Approve</button>`;
      }
      if (r.status === 'Approved') {
        actions += `<button class="btn btn-primary-custom" onclick="updateStatus(${r.id},'Completed');closeModal('viewModal')">Mark Completed</button>`;
      }
      document.getElementById('requestActions').innerHTML = actions;
    });
}

function updateStatus(id, status) {
  const fd = new FormData();
  fd.append('action', 'update_status');
  fd.append('id', id);
  fd.append('status', status);
  fetch(APP_URL + '/controllers/AdoptionController.php', { method:'POST', body:fd })
    .then(r => r.json())
    .then(res => {
      toast(res.message, res.success ? 'success' : 'error');
      if (res.success) setTimeout(() => location.reload(), 900);
    });
}

async function deleteRequest(id) {
  const ok = await confirmDialog('Delete this adoption request?', 'Delete Request?');
  if (!ok) return;
  const fd = new FormData();
  fd.append('action', 'delete');
  fd.append('id', id);
  fetch(APP_URL + '/controllers/AdoptionController.php', { method:'POST', body:fd })
    .then(r => r.json())
    .then(res => {
      toast(res.message, res.success ? 'success' : 'error');
      if (res.success) setTimeout(() => location.reload(), 900);
    });
}
</script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
