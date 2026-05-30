<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
Auth::requireAdmin();
$pageTitle = 'Manage Pets';
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Pets — PawsHome Admin</title>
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

      <!-- Toolbar -->
      <div class="card mb-4">
        <div class="card-body">
          <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between">

            <div class="d-flex gap-2 flex-wrap align-items-center">
              <button class="btn btn-primary-custom" onclick="openAddPet()">
                <i class="bi bi-plus-lg me-1"></i>Add New Pet
              </button>
              <button class="btn btn-danger-custom" onclick="deleteSelected()">
                <i class="bi bi-trash me-1"></i>Delete Selected
                <span id="selectedCount" class="badge bg-white text-danger ms-1">0</span>
              </button>
            </div>

            <div class="filter-bar">
              <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="searchInput" class="form-control" placeholder="Search pets...">
              </div>

              <select id="filterCategory" class="form-select" style="width:auto">
                <option value="">All Categories</option>
                <option>Dog</option><option>Cat</option><option>Bird</option>
                <option>Rabbit</option><option>Fish</option><option>Hamster</option><option>Other</option>
              </select>

              <select id="filterStatus" class="form-select" style="width:auto">
                <option value="">All Status</option>
                <option>Available</option><option>Pending</option><option>Adopted</option>
              </select>

              <select id="filterGender" class="form-select" style="width:auto">
                <option value="">All Genders</option>
                <option>Male</option><option>Female</option>
              </select>
            </div>
          </div>

          <div class="mt-2">
            <span id="resultCount" class="text-muted" style="font-size:.82rem"></span>
          </div>
        </div>
      </div>

      <!-- Pets Table -->
      <div class="card">
        <div class="table-responsive">
          <table class="custom-table">
            <thead>
              <tr>
                <th><input type="checkbox" id="selectAll" class="row-checkbox" style="width:18px;height:18px;accent-color:var(--primary)"></th>
                <th>Photo</th>
                <th>Pet</th>
                <th>Category</th>
                <th>Age / Gender</th>
                <th>Vaccination</th>
                <th>Status</th>
                <th>Featured</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="petsTableBody">
              <tr><td colspan="9" class="text-center py-5">
                <div class="spinner-ring mx-auto"></div>
              </td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Pagination -->
      <div id="pagination" class="mt-3"></div>

    </div>
  </div>
</div>

<!-- ========== PET MODAL ========== -->
<div class="modal-overlay" id="petModal">
  <div class="modal-box" style="max-width:700px">
    <div class="modal-header">
      <span class="modal-title" id="modalTitle">Add New Pet</span>
      <button class="modal-close" onclick="closeModal('petModal')">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>
    <div class="modal-body">
      <form id="petForm" enctype="multipart/form-data">
        <div class="row g-3">

          <!-- Image Upload -->
          <div class="col-12">
            <label class="form-label">Pet Photo</label>
            <div class="image-upload-area" id="uploadArea">
              <div class="upload-placeholder">
                <div style="font-size:2.5rem;margin-bottom:8px">📷</div>
                <div style="font-weight:700;color:var(--text)">Click or drag to upload</div>
                <div style="font-size:.8rem;color:var(--text-muted)">JPG, PNG, GIF, WebP · Max 5MB</div>
              </div>
              <input type="file" id="petImage" name="image" accept="image/*">
              <img id="imagePreview" class="image-preview-img" style="display:none" alt="Preview">
            </div>
            <div id="currentImageWrapper" style="display:none;margin-top:10px">
              <label class="form-label">Current Image</label><br>
              <img id="currentImage" style="height:80px;border-radius:8px;border:2px solid var(--border)" alt="Current">
            </div>
          </div>

          <div class="col-md-6">
            <label class="form-label">Pet Name *</label>
            <input type="text" name="name" class="form-control" placeholder="e.g. Buddy" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Breed *</label>
            <input type="text" name="breed" class="form-control" placeholder="e.g. Golden Retriever" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Age (years) *</label>
            <input type="number" name="age" class="form-control" placeholder="2" min="0" max="30" step="0.5" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Gender *</label>
            <select name="gender" class="form-select" required>
              <option value="">Select...</option>
              <option>Male</option>
              <option>Female</option>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label">Category *</label>
            <select name="category" class="form-select" required>
              <option value="">Select...</option>
              <option>Dog</option><option>Cat</option><option>Bird</option>
              <option>Rabbit</option><option>Fish</option><option>Hamster</option><option>Other</option>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Vaccination Status</label>
            <select name="vaccination_status" class="form-select">
              <option>Not Vaccinated</option>
              <option>Vaccinated</option>
              <option>Partially Vaccinated</option>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Adoption Status</label>
            <select name="adoption_status" class="form-select">
              <option>Available</option>
              <option>Pending</option>
              <option>Adopted</option>
            </select>
          </div>

          <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4"
                      placeholder="Tell people about this pet's personality, history, and needs..."></textarea>
          </div>

          <div class="col-12">
            <div class="form-check">
              <input type="checkbox" name="is_featured" id="isFeatured" class="form-check-input">
              <label for="isFeatured" class="form-check-label fw-bold">
                ⭐ Feature this pet on the homepage
              </label>
            </div>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline-custom" onclick="closeModal('petModal')">Cancel</button>
      <button class="btn btn-primary-custom" id="savePetBtn" onclick="savePet()">
        <i class="bi bi-save me-1"></i>Save Pet
      </button>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const APP_URL = '<?= APP_URL ?>';
</script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
<script src="<?= APP_URL ?>/assets/js/admin-pets.js"></script>
</body>
</html>
