<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FindIT · Campus Lost & Found Directory</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    :root {
      --primary-color: #2563EB;
      --primary-hover: #1D4ED8;
    }
    body { font-family: system-ui, -apple-system, sans-serif; color: #1F2937; }
    .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
    .btn-primary:hover { background-color: var(--primary-hover); border-color: var(--primary-hover); }
    .text-primary-custom { color: var(--primary-color) !important; }
    .badge-lost { background-color: #FEF3C7; color: #D97706; border: 1px solid #FDE68A; }
    .badge-found { background-color: #D1FAE5; color: #059669; border: 1px solid #A7F3D0; }
    .page-heading { letter-spacing: -0.035em; }
    .filter-card, .item-card { border: 1px solid #E5E7EB; border-radius: 1rem; }
    .filter-card { background: #fff; }
    .item-card { overflow: hidden; transition: transform .18s ease, box-shadow .18s ease; }
    .item-card:hover { transform: translateY(-3px); box-shadow: 0 0.75rem 1.75rem rgba(15, 23, 42, .08); }
    .item-image { height: 185px; background: #F3F6FB; display: flex; align-items: center; justify-content: center; overflow: hidden; }
    .item-image img { width: 100%; height: 100%; object-fit: cover; }
    .placeholder-icon { width: 76px; height: 76px; border-radius: 1.25rem; background: #E5EDFF; color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 2.3rem; }
    .item-meta { color: #6B7280; font-size: .875rem; }
    .nav-pills .nav-link { color: #4B5563; border: 1px solid transparent; border-radius: .65rem; padding: .6rem 1rem; font-weight: 500; }
    .nav-pills .nav-link.active { background: #2563EB; color: #fff; }
    .nav-pills .nav-link:not(.active):hover { background: #EFF6FF; color: #2563EB; }
    .form-control:focus, .form-select:focus { border-color: #93B4FF; box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .12); }
    .section-label { font-size: .75rem; letter-spacing: .08em; text-transform: uppercase; font-weight: 700; color: #6B7280; }
    .empty-state { display: none; }
    @media (max-width: 575.98px) {
      .page-heading { font-size: 2rem; }
      .item-image { height: 165px; }
    }
  </style>
</head>
<body class="bg-light">
  <!-- This is the page content only; the group's shared navbar and footer can be added by the integrator. -->
  <main class="py-4 py-lg-5">
    <div class="container">
      <!-- Page heading -->
      <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4 mb-lg-5">
        <div>
          <div class="d-inline-flex align-items-center gap-2 rounded-pill bg-white border px-3 py-2 mb-3 small text-primary-custom fw-semibold">
            <i class="bi bi-search"></i> FindIT Campus Community
          </div>
          <h1 class="page-heading display-5 fw-bold mb-2">Campus Lost &amp; Found Directory</h1>
          <p class="text-secondary mb-0" style="max-width: 650px;">Browse reported lost and found belongings across campus. Search by item, filter by location, and help reunite belongings with their owners.</p>
        </div>
        <a href="/report" class="btn btn-primary rounded-pill px-4 py-2 flex-shrink-0">
          <i class="bi bi-plus-lg me-2"></i>Report an Item
        </a>
      </div>

      <!-- Filters -->
      <section class="filter-card shadow-sm p-3 p-lg-4 mb-4" aria-label="Directory filters">
        <div class="row g-3">
          <div class="col-12 col-lg-4">
            <label for="itemSearch" class="form-label fw-semibold small">Search Items</label>
            <div class="input-group">
              <span class="input-group-text bg-white"><i class="bi bi-search text-secondary"></i></span>
              <input type="search" class="form-control" id="itemSearch" placeholder="Search item name..." aria-label="Search item name">
            </div>
          </div>
          <div class="col-12 col-sm-6 col-lg-3">
            <label for="categoryFilter" class="form-label fw-semibold small">Category</label>
            <select class="form-select" id="categoryFilter">
              <option value="">All Categories</option>
              <option>Electronics</option>
              <option>Accessories</option>
              <option>Personal Belongings</option>
              <option>Stationery</option>
            </select>
          </div>
          <div class="col-12 col-sm-6 col-lg-3">
            <label for="regionFilter" class="form-label fw-semibold small">Campus Region</label>
            <select class="form-select" id="regionFilter">
              <option selected>All Campuses</option>
            <option>Anggrek</option>
            <option>Syahdan & Kijang</option>
            <option>Alam Sutera</option>
            <option>Bandung</option>
            <option>Malang</option>
            <option>Bekasi</option>
            <option>Senayan</option>
            <option>Semarang</option>
            <option>Alam Sutera ASO/BASE</option>
            <option>Medan</option>
            </select>
          </div>
          <div class="col-12 col-lg-2">
            <label for="locationFilter" class="form-label fw-semibold small">Campus Location</label>
            <select class="form-select" id="locationFilter">
              <option value="">All Locations</option>
              <option>Classroom</option>
              <option>Library</option>
              <option>Cafeteria</option>
              <option>Parking Area</option>
              <option>Lobby</option>
            </select>
          </div>
        </div>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 pt-3 border-top">
          <span class="small text-secondary"><i class="bi bi-funnel me-1"></i> Refine the directory to find an item faster.</span>
          <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" id="clearFilters"><i class="bi bi-arrow-counterclockwise me-1"></i>Clear Filters</button>
        </div>
      </section>

      <!-- Tabs and results count -->
      <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-3">
        <ul class="nav nav-pills gap-1" id="itemTabs" role="tablist" aria-label="Item status filter">
          <li class="nav-item" role="presentation"><button class="nav-link active" type="button" data-status="all" aria-pressed="true">All Items <span class="badge text-bg-light ms-1" id="countAll">6</span></button></li>
          <li class="nav-item" role="presentation"><button class="nav-link" type="button" data-status="lost" aria-pressed="false">Lost Items</button></li>
          <li class="nav-item" role="presentation"><button class="nav-link" type="button" data-status="found" aria-pressed="false">Found Items</button></li>
        </ul>
        <div class="small text-secondary"><span id="resultCount">Showing 6 items</span> <span class="mx-1">·</span> Latest reports first</div>
      </div>

      <!-- Item cards -->
      <div class="row g-4" id="itemGrid">
        <div class="col-12 col-sm-6 col-lg-4 item-wrapper" data-name="laptop" data-category="Electronics" data-region="Anggrek" data-location="Classroom" data-status="lost" data-date="October 8, 2026" data-description="A silver laptop that may have been left behind after a class session.">
          <article class="card item-card h-100 bg-white">
            <div class="item-image">
              <img src="https://placehold.co/600x400/E3EAFF/334A8A?text=Silver+Laptop" alt="Placeholder image of silver laptop" loading="lazy">
            </div>
            <div class="card-body p-4 d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center gap-2 mb-3"><span class="badge badge-lost rounded-pill px-3 py-2">LOST</span><span class="small text-secondary"><i class="bi bi-laptop me-1"></i>Electronics</span></div>
              <h2 class="h5 fw-bold mb-2">Silver Laptop</h2>
              <div class="item-meta d-flex flex-column gap-2 mb-4">
                <span><i class="bi bi-geo-alt me-2"></i>Anggrek Campus</span>
                <span><i class="bi bi-building me-2"></i>Classroom</span>
                <span><i class="bi bi-calendar3 me-2"></i>October 8, 2026</span>
              </div>
              <button class="btn btn-primary w-100 mt-auto" type="button" data-item="Silver Laptop">View Details <i class="bi bi-arrow-right ms-1"></i></button>
            </div>
          </article>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 item-wrapper" data-name="black wallet" data-category="Accessories" data-region="Syahdan" data-location="Cafeteria" data-status="lost" data-date="October 7, 2026" data-description="A black wallet possibly containing cards. Please contact the owner if found.">
          <article class="card item-card h-100 bg-white">
            <div class="item-image">
              <img src="https://placehold.co/600x400/F8E8D8/8A5B32?text=Black+Wallet" alt="Placeholder image of black wallet" loading="lazy">
            </div>
            <div class="card-body p-4 d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center gap-2 mb-3"><span class="badge badge-lost rounded-pill px-3 py-2">LOST</span><span class="small text-secondary"><i class="bi bi-wallet2 me-1"></i>Accessories</span></div>
              <h2 class="h5 fw-bold mb-2">Black Wallet</h2>
              <div class="item-meta d-flex flex-column gap-2 mb-4">
                <span><i class="bi bi-geo-alt me-2"></i>Syahdan Campus</span>
                <span><i class="bi bi-building me-2"></i>Cafeteria</span>
                <span><i class="bi bi-calendar3 me-2"></i>October 7, 2026</span>
              </div>
              <button class="btn btn-primary w-100 mt-auto" type="button" data-item="Black Wallet">View Details <i class="bi bi-arrow-right ms-1"></i></button>
            </div>
          </article>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 item-wrapper" data-name="water bottle" data-category="Personal Belongings" data-region="Anggrek" data-location="Library" data-status="found" data-date="October 9, 2026" data-description="A reusable green water bottle found near the library study area.">
          <article class="card item-card h-100 bg-white">
            <div class="item-image">
              <img src="https://placehold.co/600x400/D8F2E7/26745C?text=Green+Water+Bottle" alt="Placeholder image of green water bottle" loading="lazy">
            </div>
            <div class="card-body p-4 d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center gap-2 mb-3"><span class="badge badge-found rounded-pill px-3 py-2">FOUND</span><span class="small text-secondary"><i class="bi bi-cup-straw me-1"></i>Personal Belongings</span></div>
              <h2 class="h5 fw-bold mb-2">Green Water Bottle</h2>
              <div class="item-meta d-flex flex-column gap-2 mb-4">
                <span><i class="bi bi-geo-alt me-2"></i>Anggrek Campus</span>
                <span><i class="bi bi-building me-2"></i>Library</span>
                <span><i class="bi bi-calendar3 me-2"></i>October 9, 2026</span>
              </div>
              <button class="btn btn-primary w-100 mt-auto" type="button" data-item="Green Water Bottle">View Details <i class="bi bi-arrow-right ms-1"></i></button>
            </div>
          </article>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 item-wrapper" data-name="keys keychain" data-category="Accessories" data-region="Kijang" data-location="Parking Area" data-status="found" data-date="October 6, 2026" data-description="A set of keys with a small keychain found near the campus parking area.">
          <article class="card item-card h-100 bg-white">
            <div class="item-image">
              <img src="https://placehold.co/600x400/F9EDC9/8A6C22?text=Keys+with+Keychain" alt="Placeholder image of keys with keychain" loading="lazy">
            </div>
            <div class="card-body p-4 d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center gap-2 mb-3"><span class="badge badge-found rounded-pill px-3 py-2">FOUND</span><span class="small text-secondary"><i class="bi bi-key me-1"></i>Accessories</span></div>
              <h2 class="h5 fw-bold mb-2">Keys with Keychain</h2>
              <div class="item-meta d-flex flex-column gap-2 mb-4">
                <span><i class="bi bi-geo-alt me-2"></i>Kijang Campus</span>
                <span><i class="bi bi-building me-2"></i>Parking Area</span>
                <span><i class="bi bi-calendar3 me-2"></i>October 6, 2026</span>
              </div>
              <button class="btn btn-primary w-100 mt-auto" type="button" data-item="Keys with Keychain">View Details <i class="bi bi-arrow-right ms-1"></i></button>
            </div>
          </article>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 item-wrapper" data-name="wireless headphones" data-category="Electronics" data-region="Syahdan" data-location="Lobby" data-status="lost" data-date="October 5, 2026" data-description="A pair of wireless headphones last seen around the main lobby.">
          <article class="card item-card h-100 bg-white">
            <div class="item-image">
              <img src="https://placehold.co/600x400/E9DFFC/6A4C9C?text=Wireless+Headphones" alt="Placeholder image of wireless headphones" loading="lazy">
            </div>
            <div class="card-body p-4 d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center gap-2 mb-3"><span class="badge badge-lost rounded-pill px-3 py-2">LOST</span><span class="small text-secondary"><i class="bi bi-headphones me-1"></i>Electronics</span></div>
              <h2 class="h5 fw-bold mb-2">Wireless Headphones</h2>
              <div class="item-meta d-flex flex-column gap-2 mb-4">
                <span><i class="bi bi-geo-alt me-2"></i>Syahdan Campus</span>
                <span><i class="bi bi-building me-2"></i>Lobby</span>
                <span><i class="bi bi-calendar3 me-2"></i>October 5, 2026</span>
              </div>
              <button class="btn btn-primary w-100 mt-auto" type="button" data-item="Wireless Headphones">View Details <i class="bi bi-arrow-right ms-1"></i></button>
            </div>
          </article>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 item-wrapper" data-name="notebook" data-category="Stationery" data-region="Anggrek" data-location="Classroom" data-status="found" data-date="October 10, 2026" data-description="A pink notebook found in a classroom. The owner can identify it by its contents.">
          <article class="card item-card h-100 bg-white">
            <div class="item-image">
              <img src="https://placehold.co/600x400/F9DFE7/9B4F6A?text=Pink+Notebook" alt="Placeholder image of pink notebook" loading="lazy">
            </div>
            <div class="card-body p-4 d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center gap-2 mb-3"><span class="badge badge-found rounded-pill px-3 py-2">FOUND</span><span class="small text-secondary"><i class="bi bi-journal-bookmark me-1"></i>Stationery</span></div>
              <h2 class="h5 fw-bold mb-2">Pink Notebook</h2>
              <div class="item-meta d-flex flex-column gap-2 mb-4">
                <span><i class="bi bi-geo-alt me-2"></i>Anggrek Campus</span>
                <span><i class="bi bi-building me-2"></i>Classroom</span>
                <span><i class="bi bi-calendar3 me-2"></i>October 10, 2026</span>
              </div>
              <button class="btn btn-primary w-100 mt-auto" type="button" data-item="Pink Notebook">View Details <i class="bi bi-arrow-right ms-1"></i></button>
            </div>
          </article>
        </div>
      </div>

      <div class="empty-state text-center bg-white border rounded-4 py-5 px-3 mt-4" id="emptyState">
        <div class="placeholder-icon mx-auto mb-3"><i class="bi bi-search"></i></div>
        <h2 class="h5 fw-bold">No items found</h2>
        <p class="text-secondary mb-3">Try adjusting your search or filters to find what you are looking for.</p>
        <button class="btn btn-outline-primary rounded-pill px-4" id="emptyClear">Clear Filters</button>
      </div>

      <!-- Pagination -->
      <nav class="d-flex justify-content-center mt-5" aria-label="Directory pagination">
        <ul class="pagination pagination-sm gap-1">
          <li class="nav-item"><a class="nav-link active fw-semibold text-primary-custom" href="/">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="/catalog">Lost & Found</a></li>
          <li class="nav-item"><a class="nav-link" href="/how-it-works">How It Works</a></li>
          <li class="nav-item"><a class="nav-link" href="/about">About</a></li>
        </ul>
      </nav>
      <p class="text-center text-secondary small mt-3 mb-0">Can't find your belongings? Submit a report so the campus community can help.</p>
    </div>
  </main>

  <!-- Details modal -->
  <div class="modal fade" id="itemDetailsModal" tabindex="-1" aria-labelledby="itemDetailsTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 rounded-4 shadow">
        <div class="modal-header border-0 pb-0">
          <h2 class="modal-title fs-5 fw-bold" id="itemDetailsTitle">Item Details</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body pt-3" id="itemDetailsBody"></div>
        <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-primary rounded-pill px-4" data-bs-dismiss="modal">Close</button></div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (() => {
      const cards = [...document.querySelectorAll('.item-wrapper')];
      const search = document.getElementById('itemSearch');
      const category = document.getElementById('categoryFilter');
      const region = document.getElementById('regionFilter');
      const location = document.getElementById('locationFilter');
      const tabs = [...document.querySelectorAll('#itemTabs [data-status]')];
      const resultCount = document.getElementById('resultCount');
      const emptyState = document.getElementById('emptyState');
      let activeStatus = 'all';

      function filterItems() {
        const term = search.value.trim().toLowerCase();
        let visible = 0;
        cards.forEach(card => {
          const matches = card.dataset.name.includes(term)
            && (!category.value || card.dataset.category === category.value)
            && (!region.value || card.dataset.region === region.value)
            && (!location.value || card.dataset.location === location.value)
            && (activeStatus === 'all' || card.dataset.status === activeStatus);
          card.classList.toggle('d-none', !matches);
          if (matches) visible++;
        });
        resultCount.textContent = `Showing ${visible} ${visible === 1 ? 'item' : 'items'}`;
        document.getElementById('countAll').textContent = cards.length;
        emptyState.style.display = visible ? 'none' : 'block';
      }

      [search, category, region, location].forEach(control => {
        control.addEventListener(control === search ? 'input' : 'change', filterItems);
      });

      tabs.forEach(tab => tab.addEventListener('click', () => {
        activeStatus = tab.dataset.status;
        tabs.forEach(button => {
          const active = button === tab;
          button.classList.toggle('active', active);
          button.setAttribute('aria-pressed', String(active));
        });
        filterItems();
      }));

      function clearFilters() {
        search.value = '';
        category.value = '';
        region.value = '';
        location.value = '';
        activeStatus = 'all';
        tabs.forEach(tab => {
          const active = tab.dataset.status === 'all';
          tab.classList.toggle('active', active);
          tab.setAttribute('aria-pressed', String(active));
        });
        filterItems();
      }
      document.getElementById('clearFilters').addEventListener('click', clearFilters);
      document.getElementById('emptyClear').addEventListener('click', clearFilters);

      const detailsModal = new bootstrap.Modal(document.getElementById('itemDetailsModal'));
      document.querySelectorAll('[data-item]').forEach(button => {
        button.addEventListener('click', () => {
          const card = button.closest('.item-wrapper');
          const title = card.querySelector('h2').textContent;
          const status = card.dataset.status;
          const badgeClass = status === 'lost' ? 'badge-lost' : 'badge-found';
          document.getElementById('itemDetailsTitle').textContent = title;
          document.getElementById('itemDetailsBody').innerHTML = `
            <div class="d-flex align-items-center justify-content-between mb-3">
              <span class="badge ${badgeClass} rounded-pill px-3 py-2">${status.toUpperCase()}</span>
              <span class="small text-secondary">${card.dataset.category}</span>
            </div>
            <p class="mb-2"><i class="bi bi-geo-alt text-primary-custom me-2"></i>${card.dataset.location}, ${card.dataset.region} Campus</p>
            <p class="mb-2"><i class="bi bi-calendar3 text-primary-custom me-2"></i>${card.dataset.date}</p>
            <p class="mb-0 text-secondary small">${card.dataset.description}</p>`;
          detailsModal.show();
        });
      });

      document.querySelectorAll('.pagination [data-page], .pagination #prevPage a').forEach(link => {
        link.addEventListener('click', event => {
          event.preventDefault();
          document.querySelectorAll('.pagination .page-item').forEach(item => item.classList.remove('active'));
          const page = link.dataset.page || '1';
          const activeLink = document.querySelector(`.pagination [data-page="${page}"]`);
          if (activeLink) activeLink.closest('.page-item').classList.add('active');
          document.getElementById('prevPage').classList.toggle('disabled', page === '1');
          document.getElementById('nextPage').dataset.page = String(Math.min(3, Number(page) + 1));
        });
      });
    })();
  </script>
</body>
</html>