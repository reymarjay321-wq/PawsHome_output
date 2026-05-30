/* ============================================================
   PawsHome - Main JavaScript
   ============================================================ */

'use strict';

/* ── Dark Mode ── */
// Theme is already set server-side via cookie (no flash).
// JS toggle updates both the cookie and localStorage for consistency.

function getThemeCookie() {
  const match = document.cookie.match(/(?:^|;\s*)paws_theme=([^;]+)/);
  return match ? match[1] : null;
}

function setThemeCookie(theme) {
  const maxAge = 60 * 60 * 24 * 365; // 1 year
  document.cookie = `paws_theme=${theme};path=/;max-age=${maxAge};SameSite=Lax`;
}

const darkToggle = document.getElementById('darkToggle');

// On first load, sync from cookie → localStorage (keep both in sync)
const cookieTheme = getThemeCookie();
const savedTheme  = cookieTheme || localStorage.getItem('theme') || 'light';

// Apply theme immediately (server already wrote it into data-theme, but handle
// cases where the cookie didn't reach PHP yet — e.g. first visit)
document.documentElement.setAttribute('data-theme', savedTheme);
if (!cookieTheme) setThemeCookie(savedTheme);

updateDarkIcon();

function updateDarkIcon() {
  if (!darkToggle) return;
  const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
  darkToggle.innerHTML = isDark
    ? '<i class="bi bi-sun-fill"></i>'
    : '<i class="bi bi-moon-fill"></i>';
  darkToggle.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');
}

if (darkToggle) {
  darkToggle.addEventListener('click', () => {
    const current = document.documentElement.getAttribute('data-theme');
    const next = current === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('theme', next);
    setThemeCookie(next);
    updateDarkIcon();
  });
}

/* ── Sidebar Toggle ── */
const sidebar = document.getElementById('sidebar');
const mainContent = document.getElementById('mainContent');
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebarOverlay = document.getElementById('sidebarOverlay');

if (sidebarToggle) {
  sidebarToggle.addEventListener('click', () => {
    if (window.innerWidth <= 992) {
      sidebar?.classList.toggle('mobile-open');
      sidebarOverlay?.classList.toggle('show');
    } else {
      sidebar?.classList.toggle('collapsed');
      mainContent?.classList.toggle('expanded');
    }
  });
}

if (sidebarOverlay) {
  sidebarOverlay.addEventListener('click', () => {
    sidebar?.classList.remove('mobile-open');
    sidebarOverlay.classList.remove('show');
  });
}

/* ── AJAX Helper ── */
function ajax(url, data = {}, method = 'POST') {
  const formData = new FormData();
  for (const [k, v] of Object.entries(data)) formData.append(k, v);
  return fetch(url, { method, body: method === 'GET' ? null : formData })
    .then(r => r.json())
    .catch(() => ({ success: false, message: 'Network error. Please try again.' }));
}

function ajaxGet(url, params = {}) {
  const qs = new URLSearchParams(params).toString();
  return fetch(`${url}?${qs}`).then(r => r.json())
    .catch(() => ({ success: false, message: 'Network error.' }));
}

/* ── Toast Notification ── */
function toast(message, type = 'success', duration = 3500) {
  const icons = { success: '✅', error: '❌', warning: '⚠️', info: 'ℹ️' };
  const colors = {
    success: '#22c55e', error: '#ef4444',
    warning: '#f59e0b', info: '#0ea5e9'
  };

  const el = document.createElement('div');
  el.className = 'pw-toast';
  el.innerHTML = `<span class="pw-toast-icon">${icons[type]}</span><span>${message}</span>`;
  el.style.cssText = `
    position: fixed; bottom: 24px; right: 24px; z-index: 99999;
    background: #fff; color: #1e293b;
    border-left: 4px solid ${colors[type]};
    padding: 14px 20px; border-radius: 10px;
    box-shadow: 0 8px 30px rgba(0,0,0,.15);
    display: flex; align-items: center; gap: 10px;
    font-family: 'Nunito', sans-serif; font-weight: 600;
    font-size: .9rem; max-width: 360px;
    animation: slideInToast .3s ease;
    cursor: pointer;
  `;

  const style = document.createElement('style');
  style.textContent = `
    @keyframes slideInToast { from { opacity:0; transform: translateX(30px); } to { opacity:1; transform:translateX(0); } }
    @keyframes slideOutToast { from { opacity:1; transform:translateX(0); } to { opacity:0; transform:translateX(30px); } }
    [data-theme="dark"] .pw-toast { background: #1e293b; color: #e2e8f0; }
  `;
  document.head.appendChild(style);
  document.body.appendChild(el);

  el.addEventListener('click', () => dismissToast(el));

  setTimeout(() => dismissToast(el), duration);

  function dismissToast(el) {
    el.style.animation = 'slideOutToast .3s ease forwards';
    setTimeout(() => el.remove(), 300);
  }
}

/* ── Confirm Dialog (using SweetAlert2 if available, else native) ── */
function confirmDialog(message, title = 'Are you sure?') {
  if (window.Swal) {
    return Swal.fire({
      title, text: message,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#ef4444',
      cancelButtonColor: '#64748b',
      confirmButtonText: 'Yes, proceed!',
      cancelButtonText: 'Cancel',
      borderRadius: '14px',
    }).then(r => r.isConfirmed);
  }
  return Promise.resolve(confirm(`${title}\n${message}`));
}

/* ── Modal Helper ── */
function openModal(id) {
  document.getElementById(id)?.classList.add('show');
  document.body.style.overflow = 'hidden';
}

function closeModal(id) {
  const el = id ? document.getElementById(id) : document.querySelector('.modal-overlay.show');
  el?.classList.remove('show');
  document.body.style.overflow = '';
}

// Close modal on overlay click
document.querySelectorAll('.modal-overlay').forEach(overlay => {
  overlay.addEventListener('click', e => {
    if (e.target === overlay) closeModal();
  });
});

// Close on ESC
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') closeModal();
});

/* ── Image Upload Preview ── */
function initImageUpload(inputId, previewId, areaId) {
  const input = document.getElementById(inputId);
  const preview = document.getElementById(previewId);
  const area = document.getElementById(areaId);

  if (!input) return;

  area?.addEventListener('click', () => input.click());
  area?.addEventListener('dragover', e => { e.preventDefault(); area.classList.add('dragover'); });
  area?.addEventListener('dragleave', () => area.classList.remove('dragover'));
  area?.addEventListener('drop', e => {
    e.preventDefault();
    area.classList.remove('dragover');
    if (e.dataTransfer.files[0]) {
      input.files = e.dataTransfer.files;
      showPreview(e.dataTransfer.files[0]);
    }
  });

  input.addEventListener('change', () => {
    if (input.files[0]) showPreview(input.files[0]);
  });

  function showPreview(file) {
    if (!file.type.startsWith('image/')) return;
    const reader = new FileReader();
    reader.onload = e => {
      if (preview) {
        preview.src = e.target.result;
        preview.style.display = 'block';
      }
      if (area) area.querySelector('.upload-placeholder').style.display = 'none';
    };
    reader.readAsDataURL(file);
  }
}

/* ── Select All Checkboxes ── */
function initSelectAll(selectAllId, checkboxClass, countId) {
  const selectAll = document.getElementById(selectAllId);
  if (!selectAll) return;

  selectAll.addEventListener('change', () => {
    document.querySelectorAll(`.${checkboxClass}`).forEach(cb => cb.checked = selectAll.checked);
    updateCount();
  });

  document.querySelectorAll(`.${checkboxClass}`).forEach(cb => {
    cb.addEventListener('change', updateCount);
  });

  function updateCount() {
    const count = document.querySelectorAll(`.${checkboxClass}:checked`).length;
    if (countId) {
      const el = document.getElementById(countId);
      if (el) el.textContent = count;
    }
    if (selectAll) {
      const all = document.querySelectorAll(`.${checkboxClass}`).length;
      selectAll.indeterminate = count > 0 && count < all;
      selectAll.checked = count === all && all > 0;
    }
  }
}

function getCheckedIds(checkboxClass) {
  return [...document.querySelectorAll(`.${checkboxClass}:checked`)].map(cb => cb.value);
}

/* ── Pagination Renderer ── */
function renderPagination(containerId, pagination, onPage) {
  const container = document.getElementById(containerId);
  if (!container) return;

  const { current, total_pages, has_prev, has_next } = pagination;
  if (total_pages <= 1) { container.innerHTML = ''; return; }

  let html = '<div class="pagination-wrapper">';

  html += `<button class="page-btn" ${!has_prev ? 'disabled' : ''} onclick="(${onPage})(${current - 1})">
    <i class="bi bi-chevron-left"></i></button>`;

  for (let i = 1; i <= total_pages; i++) {
    if (i === 1 || i === total_pages || (i >= current - 1 && i <= current + 1)) {
      html += `<button class="page-btn ${i === current ? 'active' : ''}" onclick="(${onPage})(${i})">${i}</button>`;
    } else if (i === current - 2 || i === current + 2) {
      html += `<span class="page-btn" style="pointer-events:none">…</span>`;
    }
  }

  html += `<button class="page-btn" ${!has_next ? 'disabled' : ''} onclick="(${onPage})(${current + 1})">
    <i class="bi bi-chevron-right"></i></button>`;

  html += '</div>';
  container.innerHTML = html;
}

/* ── Search Debounce ── */
function debounce(fn, delay = 350) {
  let timer;
  return (...args) => { clearTimeout(timer); timer = setTimeout(() => fn(...args), delay); };
}

/* ── Form Serialize ── */
function formData(formId) {
  const form = document.getElementById(formId);
  if (!form) return {};
  return Object.fromEntries(new FormData(form).entries());
}

/* ── Loading State ── */
function setLoading(btn, loading = true) {
  if (!btn) return;
  if (loading) {
    btn.dataset.originalText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Loading...';
    btn.disabled = true;
  } else {
    btn.innerHTML = btn.dataset.originalText || btn.innerHTML;
    btn.disabled = false;
  }
}

/* ── Format Date ── */
function formatDate(dateStr) {
  return new Date(dateStr).toLocaleDateString('en-US', {
    year: 'numeric', month: 'short', day: 'numeric'
  });
}

/* ── Status Badge HTML ── */
function statusBadge(status) {
  const map = {
    'Available': 'badge-available', 'Pending': 'badge-pending',
    'Adopted': 'badge-adopted', 'Approved': 'badge-approved',
    'Rejected': 'badge-rejected', 'Completed': 'badge-completed',
  };
  return `<span class="badge-custom ${map[status] || 'badge-adopted'}">${status}</span>`;
}

function vaccineBadge(status) {
  const classes = {
    'Vaccinated': 'badge-vaccinated',
    'Not Vaccinated': 'badge-not-vaccinated',
    'Partially Vaccinated': 'badge-partially-vaccinated'
  };
  return `<span class="badge-custom ${classes[status] || ''}">${status}</span>`;
}

/* ── Favorite Toggle ── */
function toggleFavorite(petId, btn) {
  ajax(APP_URL + '/controllers/AdoptionController.php', { action: 'toggle_favorite', pet_id: petId })
    .then(res => {
      if (!res.success && res.message?.includes('login')) {
        window.location.href = APP_URL + '/views/public/login.php';
        return;
      }
      if (res.success) {
        btn.classList.toggle('active');
        toast(res.message, 'success');
      } else {
        toast(res.message || 'Please login first.', 'error');
      }
    });
}

// Expose APP_URL globally (set in each page's inline script)
window.APP_URL = window.APP_URL || '';

/* ── Intersection Observer: Scroll-triggered fade-up ── */
(function () {
  const els = document.querySelectorAll('.fade-up');
  if (!els.length) return;

  if (!('IntersectionObserver' in window)) {
    // Fallback: reveal everything immediately
    els.forEach(el => el.classList.add('visible'));
    return;
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.08, rootMargin: '0px 0px -20px 0px' });

  els.forEach(el => observer.observe(el));
})();

/* ── Smooth navbar shadow on scroll ── */
(function () {
  const nav = document.querySelector('.public-navbar');
  if (!nav) return;
  window.addEventListener('scroll', () => {
    nav.style.boxShadow = window.scrollY > 10
      ? '0 2px 20px rgba(0,0,0,.1)'
      : 'none';
  }, { passive: true });
})();
