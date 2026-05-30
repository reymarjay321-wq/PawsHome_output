/* ============================================================
   PawsHome - Admin Pets Page JavaScript
   ============================================================ */
'use strict';

let currentPage = 1;
let editingId = null;

const filters = { search: '', category: '', status: '', gender: '' };

/* ── On Load ── */
document.addEventListener('DOMContentLoaded', () => {
  loadPets();
  initImageUpload('petImage', 'imagePreview', 'uploadArea');
  initSelectAll('selectAll', 'row-checkbox', 'selectedCount');

  // Search
  const searchInput = document.getElementById('searchInput');
  if (searchInput) {
    searchInput.addEventListener('input', debounce(e => {
      filters.search = e.target.value;
      currentPage = 1;
      loadPets();
    }));
  }

  // Filters
  ['filterCategory','filterStatus','filterGender'].forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    el.addEventListener('change', e => {
      const key = id.replace('filter','').toLowerCase();
      filters[key] = e.target.value;
      currentPage = 1;
      loadPets();
    });
  });
});

/* ── Load Pets Table ── */
function loadPets(page = currentPage) {
  currentPage = page;
  const tbody = document.getElementById('petsTableBody');
  if (!tbody) return;

  tbody.innerHTML = `<tr><td colspan="9" class="text-center py-5">
    <div class="spinner-ring mx-auto"></div></td></tr>`;

  ajaxGet(APP_URL + '/controllers/PetController.php', {
    action: 'get_all', page, ...filters
  }).then(res => {
    if (!res.success) { toast(res.message, 'error'); return; }

    if (!res.data.length) {
      tbody.innerHTML = `<tr><td colspan="9">
        <div class="empty-state">
          <i class="bi bi-search"></i>
          <h5>No pets found</h5>
          <p>Try adjusting your search or filters.</p>
        </div></td></tr>`;
      document.getElementById('pagination').innerHTML = '';
      updateResultCount(0, 0);
      return;
    }

    tbody.innerHTML = res.data.map((p, i) => `
      <tr class="fade-up stagger-${Math.min(i+1,4)}">
        <td><input type="checkbox" class="row-checkbox" value="${p.id}"></td>
        <td>
          <img src="${APP_URL}/uploads/pets/${p.image}" 
               onerror="this.src='${APP_URL}/assets/images/default-pet.jpg'"
               class="pet-thumb" alt="${p.name}">
        </td>
        <td>
          <div class="fw-800">${p.name}</div>
          <div class="text-muted" style="font-size:.78rem">${p.breed}</div>
        </td>
        <td><span class="badge bg-light text-dark">${p.category}</span></td>
        <td>${p.age} yr${p.age != 1 ? 's' : ''} · ${p.gender}</td>
        <td>${vaccineBadge(p.vaccination_status)}</td>
        <td>${statusBadge(p.adoption_status)}</td>
        <td>
          <button class="btn btn-sm ${p.is_featured ? 'btn-warning' : 'btn-outline-secondary'}" 
                  onclick="toggleFeaturedPet(${p.id}, this)" title="Toggle featured">
            <i class="bi bi-star${p.is_featured ? '-fill' : ''}"></i>
          </button>
        </td>
        <td>
          <div class="action-btns">
            <button class="btn btn-sm btn-primary-custom" onclick="editPet(${p.id})" title="Edit">
              <i class="bi bi-pencil"></i>
            </button>
            <button class="btn btn-sm btn-danger-custom" onclick="deletePet(${p.id}, '${p.name}')" title="Delete">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </td>
      </tr>
    `).join('');

    renderPagination('pagination', res.pagination, page => loadPets(page));
    updateResultCount(res.pagination.total, res.data.length);
    initSelectAll('selectAll', 'row-checkbox', 'selectedCount');
  });
}

function updateResultCount(total, shown) {
  const el = document.getElementById('resultCount');
  if (el) el.textContent = `Showing ${shown} of ${total} pets`;
}

/* ── Open Add Modal ── */
function openAddPet() {
  editingId = null;
  document.getElementById('petForm').reset();
  document.getElementById('imagePreview').style.display = 'none';
  document.querySelector('#uploadArea .upload-placeholder').style.display = '';
  document.getElementById('currentImageWrapper').style.display = 'none';
  document.getElementById('modalTitle').textContent = 'Add New Pet';
  openModal('petModal');
}

/* ── Edit Pet ── */
function editPet(id) {
  editingId = id;
  document.getElementById('modalTitle').textContent = 'Edit Pet';
  openModal('petModal');

  ajaxGet(APP_URL + '/controllers/PetController.php', { action: 'get_one', id }).then(res => {
    if (!res.success) { toast(res.message, 'error'); return; }
    const p = res.data;
    const f = document.getElementById('petForm');
    f.querySelector('[name="name"]').value          = p.name;
    f.querySelector('[name="breed"]').value         = p.breed;
    f.querySelector('[name="age"]').value           = p.age;
    f.querySelector('[name="gender"]').value        = p.gender;
    f.querySelector('[name="category"]').value      = p.category;
    f.querySelector('[name="description"]').value   = p.description || '';
    f.querySelector('[name="vaccination_status"]').value = p.vaccination_status;
    f.querySelector('[name="adoption_status"]').value    = p.adoption_status;
    f.querySelector('[name="is_featured"]').checked = p.is_featured == 1;

    // Show current image
    const wrapper = document.getElementById('currentImageWrapper');
    const img = document.getElementById('currentImage');
    wrapper.style.display = 'block';
    img.src = APP_URL + '/uploads/pets/' + p.image;
  });
}

/* ── Save Pet (Create / Update) ── */
function savePet() {
  const form   = document.getElementById('petForm');
  const btn    = document.getElementById('savePetBtn');
  const data   = new FormData(form);

  // Validate
  if (!data.get('name') || !data.get('breed') || !data.get('age') || !data.get('gender') || !data.get('category')) {
    toast('Please fill in all required fields.', 'warning');
    return;
  }

  data.append('action', editingId ? 'update' : 'create');
  if (editingId) data.append('id', editingId);
  data.append('is_featured', form.querySelector('[name="is_featured"]').checked ? 1 : 0);

  // Attach image file if selected
  const imageInput = document.getElementById('petImage');
  if (imageInput.files[0]) data.set('image', imageInput.files[0]);

  setLoading(btn, true);

  fetch(APP_URL + '/controllers/PetController.php', { method: 'POST', body: data })
    .then(r => r.json())
    .then(res => {
      setLoading(btn, false);
      if (res.success) {
        toast(res.message, 'success');
        closeModal('petModal');
        loadPets();
      } else {
        toast(res.message, 'error');
      }
    })
    .catch(() => { setLoading(btn, false); toast('Network error.', 'error'); });
}

/* ── Delete Single Pet ── */
async function deletePet(id, name) {
  const ok = await confirmDialog(`This will permanently delete "${name}".`, 'Delete Pet?');
  if (!ok) return;

  ajax(APP_URL + '/controllers/PetController.php', { action: 'delete', id })
    .then(res => {
      toast(res.message, res.success ? 'success' : 'error');
      if (res.success) loadPets();
    });
}

/* ── Delete Multiple ── */
async function deleteSelected() {
  const ids = getCheckedIds('row-checkbox');
  if (!ids.length) { toast('Please select pets to delete.', 'warning'); return; }

  const ok = await confirmDialog(`Delete ${ids.length} selected pet(s)? This cannot be undone.`, 'Delete Pets?');
  if (!ok) return;

  ajax(APP_URL + '/controllers/PetController.php', { action: 'delete_multiple', ids: JSON.stringify(ids) })
    .then(res => {
      toast(res.message, res.success ? 'success' : 'error');
      if (res.success) loadPets();
    });
}

/* ── Toggle Featured ── */
function toggleFeaturedPet(id, btn) {
  ajax(APP_URL + '/controllers/PetController.php', { action: 'toggle_featured', id })
    .then(res => {
      if (res.success) { loadPets(); toast('Featured status updated.', 'info'); }
    });
}
