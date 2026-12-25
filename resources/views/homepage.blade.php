<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FindIT · Campus Lost & Found Platform</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    :root {
      --primary-color: #2563EB;
      --primary-hover: #1D4ED8;
    }
    body {
      font-family: system-ui, -apple-system, sans-serif;
      color: #1F2937;
      background-color: #F8FAFC;
    }
    .btn-primary {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
    }
    .btn-primary:hover {
      background-color: var(--primary-hover);
      border-color: var(--primary-hover);
    }
    .text-primary-custom {
      color: var(--primary-color) !important;
    }
    .badge-lost {
      background-color: #FEF3C7;
      color: #D97706;
      border: 1px solid #FDE68A;
    }
    .badge-found {
      background-color: #D1FAE5;
      color: #059669;
      border: 1px solid #A7F3D0;
    }
    .hero-section {
      background: linear-gradient(180deg, #EFF6FF 0%, #FFFFFF 100%);
      padding: 4.5rem 0 3.5rem;
    }
    .category-card {
      transition: all 0.2s ease-in-out;
      border: 1px solid #E2E8F0;
    }
    .category-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
      border-color: var(--primary-color);
    }
    .search-container {
      background: #FFFFFF;
      border: 1px solid #E2E8F0;
      border-radius: 1rem;
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
    }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm py-3 sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold text-primary-custom d-flex align-items-center gap-2" href="/">
        <i class="bi bi-search"></i> FindIT
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navmenu">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link active fw-semibold text-primary-custom" href="/">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="/catalog">Lost & Found</a></li>
          <li class="nav-item"><a class="nav-link" href="/how-it-works">How It Works</a></li>
          <li class="nav-item"><a class="nav-link" href="/about">About</a></li>
        </ul>
        <div class="d-flex align-items-center gap-2">
          <a href="/login" class="btn btn-outline-secondary btn-sm px-3">Log In</a>
          <a href="/signup" class="btn btn-primary btn-sm px-4 rounded-pill">Sign Up</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- HERO SECTION -->
  <section class="hero-section">
    <div class="container">
      <div class="row align-items-center gy-5">
        <!-- Hero Text -->
        <div class="col-lg-6">
          <div class="d-inline-flex align-items-center gap-2 px-3 py-1 bg-white border border-primary-subtle text-primary-custom rounded-pill small fw-medium mb-3 shadow-sm">
            <span class="spinner-grow spinner-grow-sm text-primary" style="width: 0.5rem; height: 0.5rem;"></span>
            Official Campus Lost & Found
          </div>
          <h1 class="display-4 fw-bold text-dark lh-tight mb-3">
            Lost Something?<br>
            <span class="text-primary-custom">Find It Here.</span>
          </h1>
          <p class="lead text-secondary mb-4 fs-6">
            FindIT helps students report, search, and reconnect with lost belongings around campus quickly, securely, and seamlessly.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="/report" class="btn btn-primary px-4 py-2 fw-medium rounded-3 d-flex align-items-center gap-2 shadow-sm">
              <i class="bi bi-plus-circle"></i> Report Lost Item
            </a>
            <a href="/report" class="btn btn-white bg-white border px-4 py-2 fw-medium rounded-3 text-secondary d-flex align-items-center gap-2 shadow-sm">
              <i class="bi bi-hand-thumbs-up"></i> Report Found Item
            </a>
          </div>
        </div>

        <!-- Hero Preview Card (Floating Match Preview) -->
        <div class="col-lg-6">
          <div class="position-relative mx-auto" style="max-width: 480px;">
            <!-- Main Card -->
            <div class="card border-0 shadow-lg rounded-4 p-4 bg-white">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="d-flex align-items-center gap-2">
                  <div class="bg-success-subtle text-success rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-check-lg fw-bold"></i>
                  </div>
                  <div>
                    <h6 class="mb-0 fw-bold small">Recently Matched!</h6>
                    <small class="text-muted" style="font-size: 0.75rem;">2 minutes ago at Anggrek LKC</small>
                  </div>
                </div>
                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">Reunited</span>
              </div>

              <!-- Item Preview Placeholder/Image -->
              <div class="bg-light rounded-3 p-4 text-center my-2 border">
                <i class="bi bi-person-badge text-secondary display-4 d-block mb-2"></i>
                <h6 class="fw-bold mb-1">Student ID Card & Navy Lanyard</h6>
                <p class="text-muted small mb-0">Anggrek Campus · LKC</p>
              </div>

              <div class="d-flex align-items-center justify-content-between pt-2">
                <span class="text-success small fw-medium d-flex align-items-center gap-1">
                  <i class="bi bi-shield-check"></i> Verified Owner Handover
                </span>
                <span class="text-muted small">ID: #FIT-8921</span>
              </div>
            </div>

            <!-- Floating Sub-Card -->
            <div class="card border-0 shadow position-absolute start-0 bottom-0 translate-middle-y ms-n3 p-2 bg-white rounded-3 d-none d-sm-flex flex-row align-items-center gap-2" style="z-index: 2; margin-bottom: -2rem;">
              <div class="bg-warning-subtle text-warning-emphasis rounded p-2">
                <i class="bi bi-key-fill"></i>
              </div>
              <div class="pe-2">
                <p class="mb-0 fw-bold" style="font-size: 0.8rem;">Dorm Keys Found</p>
                <small class="text-muted" style="font-size: 0.7rem;">Building B Lobby · Just now</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SEARCH & MULTI-CAMPUS FILTER BAR -->
  <section class="container my-n4 position-relative" style="z-index: 10;">
    <div class="search-container p-4">
      <!-- Search Input & Button -->
      <div class="input-group input-group-lg mb-3">
        <span class="input-group-text bg-white border-end-0 text-muted">
          <i class="bi bi-search"></i>
        </span>
        <input type="text" class="form-control border-start-0 border-end-0 fs-6" placeholder="Search for lost or found items (e.g. Student ID, Hydro Flask, Charger, Jacket)...">
        <button class="btn btn-primary px-4 fw-medium" type="button">
          <a href="/catalog" class="btn btn-primary px-4 fw-medium d-flex align-items-center">
            <i class="bi bi-search me-1"></i> Search
          </a>
          <i class="bi bi-search me-1"></i> Search
        </button>
      </div>

      <!-- Multi-Campus & Filter Row -->
      <div class="row g-2">
        <!-- Campus Region Dropdown (Binus Campuses) -->
        <div class="col-md-3 col-6">
          <label class="form-label small text-muted mb-1 fw-medium">Campus Region</label>
          <select class="form-select form-select-sm">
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

        <!-- Category Dropdown -->
        <div class="col-md-3 col-6">
          <label class="form-label small text-muted mb-1 fw-medium">Category</label>
          <select class="form-select form-select-sm">
            <option selected>All Categories</option>
            <option>Student ID / Cards</option>
            <option>Electronics & Chargers</option>
            <option>Tumblers & Water Bottles</option>
            <option>Keys & Keychains</option>
            <option>Bags & Wallets</option>
            <option>Books & Stationery</option>
          </select>
        </div>

        <!-- Date Reported -->
        <div class="col-md-3 col-6">
          <label class="form-label small text-muted mb-1 fw-medium">Date Reported</label>
          <select class="form-select form-select-sm">
            <option selected>Anytime</option>
            <option>Today</option>
            <option>Past 3 Days</option>
            <option>This Week</option>
            <option>This Month</option>
          </select>
        </div>

        <!-- Status -->
        <div class="col-md-3 col-6">
          <label class="form-label small text-muted mb-1 fw-medium">Status</label>
          <select class="form-select form-select-sm">
            <option selected>All Statuses</option>
            <option>Lost (Still Looking)</option>
            <option>Found (Pending Claim)</option>
            <option>Resolved (Reunited)</option>
          </select>
        </div>
      </div>
    </div>
  </section>

  <!-- EXPLORE BY CATEGORY -->
  <section class="container py-5 my-3">
    <div class="text-center mb-4">
      <h3 class="fw-bold mb-1">Explore by Category</h3>
      <p class="text-muted small">Quickly filter items based on common campus essentials</p>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3 text-center">
      <div class="col">
        <a href="/catalog" class="card category-card p-3 rounded-3 text-decoration-none text-dark h-100">
          <i class="bi bi-person-vcard text-primary display-6 mb-2"></i>
          <h6 class="small fw-bold mb-0">Student ID</h6>
          <span class="text-muted" style="font-size: 0.75rem;">12 items</span>
        </a>
      </div>
      <div class="col">
        <a href="/catalog" class="card category-card p-3 rounded-3 text-decoration-none text-dark h-100">
          <i class="bi bi-laptop text-primary display-6 mb-2"></i>
          <h6 class="small fw-bold mb-0">Electronics</h6>
          <span class="text-muted" style="font-size: 0.75rem;">8 items</span>
        </a>
      </div>
      <div class="col">
        <a href="catalog.html?category=bottles" class="card category-card p-3 rounded-3 text-decoration-none text-dark h-100">
          <i class="bi bi-cup-straw text-primary display-6 mb-2"></i>
          <h6 class="small fw-bold mb-0">Tumblers</h6>
          <span class="text-muted" style="font-size: 0.75rem;">15 items</span>
        </a>
      </div>
      <div class="col">
        <a href="/catalog" class="card category-card p-3 rounded-3 text-decoration-none text-dark h-100">
          <i class="bi bi-key text-primary display-6 mb-2"></i>
          <h6 class="small fw-bold mb-0">Keys</h6>
          <span class="text-muted" style="font-size: 0.75rem;">6 items</span>
        </a>
      </div>
      <div class="col">
        <a href="/catalog" class="card category-card p-3 rounded-3 text-decoration-none text-dark h-100">
          <i class="bi bi-backpack text-primary display-6 mb-2"></i>
          <h6 class="small fw-bold mb-0">Bags & Wallets</h6>
          <span class="text-muted" style="font-size: 0.75rem;">9 items</span>
        </a>
      </div>
      <div class="col">
        <a href="/catalog" class="card category-card p-3 rounded-3 text-decoration-none text-dark h-100">
          <i class="bi bi-book text-primary display-6 mb-2"></i>
          <h6 class="small fw-bold mb-0">Books</h6>
          <span class="text-muted" style="font-size: 0.75rem;">11 items</span>
        </a>
      </div>
    </div>
  </section>

  <!-- RECENT LISTINGS (PREVIEW) -->
  <section class="container pb-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
      <div>
        <h4 class="fw-bold mb-1">Recent Campus Listings</h4>
        <p class="text-muted small mb-0">Items reported lost or found across campuses today</p>
      </div>
      <a href="/catalog" class="btn btn-outline-primary btn-sm rounded-pill px-3">
        View All Listings <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
      <!-- Card 1: FOUND -->
      <div class="col">
        <div class="card h-100 border shadow-sm rounded-3 overflow-hidden">
          <div class="p-4 bg-light text-center border-bottom">
            <i class="bi bi-person-badge text-secondary display-3"></i>
          </div>
          <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="badge badge-found rounded-pill px-2 py-1 small">FOUND</span>
              <small class="text-muted">30 mins ago</small>
            </div>
            <h6 class="card-title fw-bold mb-1">Binus Student ID Card & Lanyard</h6>
            <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> Anggrek Campus · LKC</p>
            <p class="card-text small text-secondary">Found on table 14 near the computer corner. Blue lanyard with student RFID tag.</p>
          </div>
          <div class="card-footer bg-white border-0 pt-0 pb-3">
            <a href="/item-detail" class="btn btn-primary btn-sm w-100 rounded-2">View Details</a>
          </div>
        </div>
      </div>

      <!-- Card 2: LOST -->
      <div class="col">
        <div class="card h-100 border shadow-sm rounded-3 overflow-hidden">
          <div class="p-4 bg-light text-center border-bottom">
            <i class="bi bi-cup-straw text-secondary display-3"></i>
          </div>
          <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="badge badge-lost rounded-pill px-2 py-1 small">LOST</span>
              <small class="text-muted">2 hours ago</small>
            </div>
            <h6 class="card-title fw-bold mb-1">Sage Green Hydro Flask Tumbler</h6>
            <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> Alam Sutera Campus · Indomaret</p>
            <p class="card-text small text-secondary">Left on the table near the ramen stall. Has club stickers on the side.</p>
          </div>
          <div class="card-footer bg-white border-0 pt-0 pb-3">
            <a href="/item-detail" class="btn btn-primary btn-sm w-100 rounded-2">View Details</a>
          </div>
        </div>
      </div>

      <!-- Card 3: FOUND -->
      <div class="col">
        <div class="card h-100 border shadow-sm rounded-3 overflow-hidden">
          <div class="p-4 bg-light text-center border-bottom">
            <i class="bi bi-plug text-secondary display-3"></i>
          </div>
          <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="badge badge-found rounded-pill px-2 py-1 small">FOUND</span>
              <small class="text-muted">4 hours ago</small>
            </div>
            <h6 class="card-title fw-bold mb-1">Lenovo White 65W USB-C Charger</h6>
            <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> Syahdan Campus · Lab 621</p>
            <p class="card-text small text-secondary">Left plugged in under table 04 after Data Structure lecture.</p>
          </div>
          <div class="card-footer bg-white border-0 pt-0 pb-3">
            <a href="/item-detail" class="btn btn-primary btn-sm w-100 rounded-2">View Details</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="bg-white border-top py-4 mt-auto">
    <div class="container text-center text-muted small">
      <p class="mb-1">&copy; 2026 FindIT · Campus Lost & Found Platform. All rights reserved.</p>
      <p class="mb-0">Connecting students and helping lost belongings find their way back home.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>