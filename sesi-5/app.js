/* =============================================
   KLONTONGPEDIA — App Logic
   ============================================= */

// ── State ──────────────────────────────────────
const state = {
  query:    '',
  category: 'all',
  sort:     'default',
  page:     1,
  perPage:  12,
};

// ── DOM refs ───────────────────────────────────
const grid         = document.getElementById('productGrid');
const pagination   = document.getElementById('pagination');
const pageInfo     = document.getElementById('pageInfo');
const resultCount  = document.getElementById('resultCount');
const emptyState   = document.getElementById('emptyState');
const searchInput  = document.getElementById('searchInput');
const categoryFilter = document.getElementById('categoryFilter');
const sortSelect   = document.getElementById('sortSelect');
const categoryPills = document.querySelectorAll('#categoryPills .kp-pill');

// ── Helpers ────────────────────────────────────
const formatRupiah = n =>
  'Rp ' + n.toLocaleString('id-ID');

// ── Filter + Sort ──────────────────────────────
function getFiltered() {
  let list = [...products];

  // search
  if (state.query) {
    const q = state.query.toLowerCase();
    list = list.filter(p =>
      p.name.toLowerCase().includes(q) ||
      p.description.toLowerCase().includes(q) ||
      p.category.toLowerCase().includes(q)
    );
  }

  // category
  if (state.category !== 'all') {
    list = list.filter(p => p.category === state.category);
  }

  // sort
  if (state.sort === 'price-asc')  list.sort((a,b) => a.price - b.price);
  if (state.sort === 'price-desc') list.sort((a,b) => b.price - a.price);
  if (state.sort === 'name-asc')   list.sort((a,b) => a.name.localeCompare(b.name));

  return list;
}

// ── Render cards ───────────────────────────────
function renderGrid(list) {
  const start = (state.page - 1) * state.perPage;
  const page  = list.slice(start, start + state.perPage);

  if (list.length === 0) {
    grid.innerHTML = '';
    emptyState.classList.remove('d-none');
    pagination.innerHTML = '';
    pageInfo.textContent = '';
    resultCount.textContent = '0 produk';
    return;
  }

  emptyState.classList.add('d-none');
  resultCount.textContent = `${list.length} produk`;

  grid.innerHTML = page.map(p => `
    <div class="col-6 col-md-4 col-lg-3">
      <div class="kp-card" onclick="openModal(${p.id})">
        <div class="kp-card-img-wrap">
          <img src="${p.image}" alt="${p.name}" loading="lazy">
        </div>
        <div class="kp-card-body">
          <span class="kp-badge mb-1">${p.category}</span>
          <div class="kp-card-name">${p.name}</div>
          <div class="kp-card-desc">${p.description}</div>
          <div class="d-flex align-items-center justify-content-between mt-auto pt-1">
            <span class="kp-price">${formatRupiah(p.price)}</span>
            <button class="kp-btn-cart" onclick="event.stopPropagation();addToCart('${p.name}')">
              🛒
            </button>
          </div>
        </div>
      </div>
    </div>
  `).join('');
}

// ── Render pagination ──────────────────────────
function renderPagination(total) {
  const totalPages = Math.ceil(total / state.perPage);
  if (totalPages <= 1) {
    pagination.innerHTML = '';
    pageInfo.textContent = total > 0 ? `Menampilkan semua ${total} produk` : '';
    return;
  }

  const start = (state.page - 1) * state.perPage + 1;
  const end   = Math.min(state.page * state.perPage, total);
  pageInfo.textContent = `Menampilkan ${start}–${end} dari ${total} produk`;

  let html = '';

  // Prev
  html += `
    <li class="page-item ${state.page === 1 ? 'disabled' : ''}">
      <button class="page-link" onclick="goPage(${state.page - 1})" ${state.page===1?'disabled':''}>‹ Prev</button>
    </li>`;

  // Page numbers with ellipsis
  const delta = 2;
  const range = [];
  for (let i = Math.max(2, state.page - delta); i <= Math.min(totalPages - 1, state.page + delta); i++) {
    range.push(i);
  }
  const pages = [1, ...range, totalPages].filter((v,i,a) => a.indexOf(v) === i).sort((a,b) => a-b);

  let prev = 0;
  pages.forEach(p => {
    if (p - prev > 1) {
      html += `<li class="page-item disabled"><span class="page-link">…</span></li>`;
    }
    html += `
      <li class="page-item ${p === state.page ? 'active' : ''}">
        <button class="page-link" onclick="goPage(${p})">${p}</button>
      </li>`;
    prev = p;
  });

  // Next
  html += `
    <li class="page-item ${state.page === totalPages ? 'disabled' : ''}">
      <button class="page-link" onclick="goPage(${state.page + 1})" ${state.page===totalPages?'disabled':''}>Next ›</button>
    </li>`;

  pagination.innerHTML = html;
}

// ── Render all ────────────────────────────────
function render() {
  const filtered = getFiltered();
  renderGrid(filtered);
  renderPagination(filtered.length);
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ── Go to page ────────────────────────────────
function goPage(p) {
  const filtered = getFiltered();
  const max = Math.ceil(filtered.length / state.perPage);
  if (p < 1 || p > max) return;
  state.page = p;
  render();
}

// ── Open modal ────────────────────────────────
function openModal(id) {
  const p = products.find(x => x.id === id);
  if (!p) return;
  document.getElementById('modalName').textContent     = p.name;
  document.getElementById('modalImg').src              = p.image;
  document.getElementById('modalImg').alt              = p.name;
  document.getElementById('modalCategory').textContent = p.category;
  document.getElementById('modalDesc').textContent     = p.description;
  document.getElementById('modalPrice').textContent    = formatRupiah(p.price);
  new bootstrap.Modal(document.getElementById('productModal')).show();
}

// ── Cart toast (placeholder) ──────────────────
function addToCart(name) {
  const toast = document.createElement('div');
  toast.className = 'position-fixed bottom-0 end-0 m-3 alert alert-success alert-dismissible shadow-sm';
  toast.style.cssText = 'z-index:9999;min-width:220px;font-size:13px;border-radius:12px';
  toast.innerHTML = `✅ <strong>${name}</strong> ditambahkan ke keranjang!
    <button type="button" class="btn-close btn-sm" onclick="this.parentElement.remove()"></button>`;
  document.body.appendChild(toast);
  setTimeout(() => toast.remove(), 2500);
}

// ── Event listeners ───────────────────────────

// Search (debounce 300ms)
let searchTimer;
searchInput.addEventListener('input', () => {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => {
    state.query = searchInput.value.trim();
    state.page  = 1;
    render();
  }, 300);
});

// Category select
categoryFilter.addEventListener('change', () => {
  state.category = categoryFilter.value;
  state.page = 1;
  syncPills();
  render();
});

// Sort
sortSelect.addEventListener('change', () => {
  state.sort = sortSelect.value;
  state.page = 1;
  render();
});

// Category pills
categoryPills.forEach(btn => {
  btn.addEventListener('click', () => {
    state.category = btn.dataset.cat;
    state.page = 1;
    categoryFilter.value = state.category;
    syncPills();
    render();
  });
});

// Sync pills active state with select
function syncPills() {
  categoryPills.forEach(btn => {
    btn.classList.toggle('active', btn.dataset.cat === state.category);
  });
}

// ── Init ──────────────────────────────────────
render();
