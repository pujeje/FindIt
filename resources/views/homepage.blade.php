<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FindIT · Campus Lost & Found Platform</title>
  <!-- Bootstrap 5.3.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons 1.11.3 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    :root {
      --primary-color: #2563EB;
      --primary-hover: #1D4ED8;
    }
    html {
      scroll-behavior: smooth;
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
    .btn-primary:hover,
    .btn-primary:focus {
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
      padding: 4.5rem 0 4rem;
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
    .listing-thumb {
      height: 180px;
      overflow: hidden;
      background-color: #f8f9fa;
    }
    .listing-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    #about {
      scroll-margin-top: 80px;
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
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu" aria-controls="navmenu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navmenu">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link active fw-semibold text-primary-custom" href="/">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="/catalog">Lost &amp; Found</a></li>
          <li class="nav-item"><a class="nav-link" href="/how-it-works">How It Works</a></li>
          <li class="nav-item"><a class="nav-link" href="/#about">About</a></li>
        </ul>
        <div class="d-flex align-items-center gap-2">
          @auth
            <span class="small text-secondary fw-medium me-1">
              <i class="bi bi-person-circle text-primary-custom me-1"></i>{{ auth()->user()->name }}
            </span>
            <form action="{{ \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout') }}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="btn btn-outline-danger btn-sm px-3 rounded-pill">Log Out</button>
            </form>
          @else
            <a href="/login" class="btn btn-outline-secondary btn-sm px-3">Log In</a>
            <a href="/signup" class="btn btn-primary btn-sm px-4 rounded-pill">Sign Up</a>
          @endauth
        </div>
      </div>
    </div>
  </nav>

  <!-- FLASH ALERT (muncul abis login / logout / signup) -->
  @if (session('success'))
    <div class="container mt-3">
      <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-0" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    </div>
  @endif

  <!-- HERO SECTION -->
  <section class="hero-section">
    <div class="container">
      <div class="row align-items-center gy-5">
        <!-- Hero Text -->
        <div class="col-lg-6">
          <div class="d-inline-flex align-items-center gap-2 px-3 py-1 bg-white border border-primary-subtle text-primary-custom rounded-pill small fw-medium mb-3 shadow-sm">
            <span class="spinner-grow spinner-grow-sm text-primary" style="width: 0.5rem; height: 0.5rem;"></span>
            Official Campus Lost &amp; Found
          </div>
          <h1 class="display-4 fw-bold text-dark lh-sm mb-3">
            Lost Something?<br>
            <span class="text-primary-custom">Find It Here.</span>
          </h1>
          <p class="lead text-secondary mb-4 fs-6">
            FindIT helps students report, search, and reconnect with lost belongings around campus quickly, securely, and seamlessly.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="/report?type=lost" class="btn btn-primary px-4 py-2 fw-medium rounded-3 d-flex align-items-center gap-2 shadow-sm">
              <i class="bi bi-plus-circle"></i> Report Lost Item
            </a>
            <a href="/report?type=found" class="btn btn-white bg-white border px-4 py-2 fw-medium rounded-3 text-secondary d-flex align-items-center gap-2 shadow-sm">
              <i class="bi bi-hand-thumbs-up"></i> Report Found Item
            </a>
          </div>
        </div>

        <!-- Hero Preview Card -->
        <div class="col-lg-6">
          <div class="position-relative mx-auto" style="max-width: 480px;">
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

              <div class="bg-light rounded-3 p-4 text-center my-2 border">
                <i class="bi bi-person-badge text-secondary display-4 d-block mb-2"></i>
                <h6 class="fw-bold mb-1">Student ID Card &amp; Navy Lanyard</h6>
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
            <div class="card border-0 shadow position-absolute p-2 bg-white rounded-3 d-none d-sm-flex flex-row align-items-center gap-2" style="z-index: 2; left: -1rem; bottom: -1.25rem;">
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
  <section class="container position-relative" style="z-index: 10; margin-top: -1.75rem;">
    <form action="/catalog" method="GET" class="search-container p-4">
      <!-- Search Input & Button -->
      <div class="input-group input-group-lg mb-3">
        <span class="input-group-text bg-white border-end-0 text-muted">
          <i class="bi bi-search"></i>
        </span>
        <input
          type="text"
          name="keyword"
          class="form-control border-start-0 border-end-0 fs-6"
          placeholder="Search for lost or found items (e.g. Student ID, Hydro Flask, Charger, Jacket)...">
        <button class="btn btn-primary px-4 fw-medium" type="submit">
          <i class="bi bi-search me-1"></i> Search
        </button>
      </div>

      <!-- Multi-Campus & Filter Row -->
      <div class="row g-2">
        <!-- Campus Region Dropdown (10 Binus Campuses) -->
        <div class="col-md-3 col-6">
          <label class="form-label small text-muted mb-1 fw-medium">Campus Region</label>
          <select name="region" class="form-select form-select-sm">
            <option value="" selected>All Campuses</option>
            <option value="Anggrek">Anggrek</option>
            <option value="Syahdan & Kijang">Syahdan &amp; Kijang</option>
            <option value="Alam Sutera">Alam Sutera</option>
            <option value="Bandung">Bandung</option>
            <option value="Malang">Malang</option>
            <option value="Bekasi">Bekasi</option>
            <option value="Senayan">Senayan</option>
            <option value="Semarang">Semarang</option>
            <option value="Alam Sutera ASO/BASE">Alam Sutera ASO/BASE</option>
            <option value="Medan">Medan</option>
          </select>
        </div>

        <!-- Category Dropdown -->
        <div class="col-md-3 col-6">
          <label class="form-label small text-muted mb-1 fw-medium">Category</label>
          <select name="category" class="form-select form-select-sm">
            <option value="" selected>All Categories</option>
            <option value="Student ID / Cards">Student ID / Cards</option>
            <option value="Electronics & Chargers">Electronics &amp; Chargers</option>
            <option value="Tumblers & Water Bottles">Tumblers &amp; Water Bottles</option>
            <option value="Keys & Keychains">Keys &amp; Keychains</option>
            <option value="Bags & Wallets">Bags &amp; Wallets</option>
            <option value="Books & Stationery">Books &amp; Stationery</option>
          </select>
        </div>

        <!-- Date Reported -->
        <div class="col-md-3 col-6">
          <label class="form-label small text-muted mb-1 fw-medium">Date Reported</label>
          <select name="date" class="form-select form-select-sm">
            <option value="" selected>Anytime</option>
            <option value="today">Today</option>
            <option value="3days">Past 3 Days</option>
            <option value="week">This Week</option>
            <option value="month">This Month</option>
          </select>
        </div>

        <!-- Type / Status -->
        <div class="col-md-3 col-6">
          <label class="form-label small text-muted mb-1 fw-medium">Status</label>
          <select name="type" class="form-select form-select-sm">
            <option value="" selected>All Statuses</option>
            <option value="lost">Lost (Still Looking)</option>
            <option value="found">Found (Pending Claim)</option>
            <option value="resolved">Resolved (Reunited)</option>
          </select>
        </div>
      </div>
    </form>
  </section>

  <!-- EXPLORE BY CATEGORY -->
  <section class="container py-5 my-3">
    <div class="text-center mb-4">
      <h3 class="fw-bold mb-1">Explore by Category</h3>
      <p class="text-muted small">Quickly filter items based on common campus essentials</p>
    </div>

    @php
      $categories = [
        ['label' => 'Student ID', 'value' => 'Student ID / Cards', 'icon' => 'bi-person-vcard'],
        ['label' => 'Electronics', 'value' => 'Electronics & Chargers', 'icon' => 'bi-laptop'],
        ['label' => 'Tumblers', 'value' => 'Tumblers & Water Bottles', 'icon' => 'bi-cup-straw'],
        ['label' => 'Keys', 'value' => 'Keys & Keychains', 'icon' => 'bi-key'],
        ['label' => 'Bags & Wallets', 'value' => 'Bags & Wallets', 'icon' => 'bi-backpack'],
        ['label' => 'Books', 'value' => 'Books & Stationery', 'icon' => 'bi-book'],
      ];
    @endphp

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3 text-center">
      @foreach ($categories as $cat)
        @php $count = $categoryCounts[$cat['value']] ?? 0; @endphp
        <div class="col">
          <a href="{{ url('/catalog') . '?category=' . urlencode($cat['value']) }}" class="card category-card p-3 rounded-3 text-decoration-none text-dark h-100">
            <i class="bi {{ $cat['icon'] }} text-primary display-6 mb-2"></i>
            <h6 class="small fw-bold mb-0">{{ $cat['label'] }}</h6>
            <span class="text-muted" style="font-size: 0.75rem;">
              {{ $count }} {{ \Illuminate\Support\Str::plural('item', $count) }}
            </span>
          </a>
        </div>
      @endforeach
    </div>
  </section>

  <!-- RECENT LISTINGS (DYNAMIC FROM DB) -->
  <section class="container pb-5">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
      <div>
        <h4 class="fw-bold mb-1">Recent Campus Listings</h4>
        <p class="text-muted small mb-0">Latest items reported lost or found across campuses</p>
      </div>
      <a href="/catalog" class="btn btn-outline-primary btn-sm rounded-pill px-3">
        View All Listings <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
      @forelse ($recentItems as $item)
        <div class="col">
          <div class="card h-100 border shadow-sm rounded-3 overflow-hidden bg-white">
            <div class="listing-thumb border-bottom d-flex align-items-center justify-content-center">
              @if ($item->photo_path)
                <img src="{{ asset('storage/' . $item->photo_path) }}" alt="{{ $item->name }}">
              @else
                <i class="bi bi-box-seam text-secondary display-3"></i>
              @endif
            </div>
            <div class="card-body p-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                @if ($item->type === 'found')
                  <span class="badge badge-found rounded-pill px-2 py-1 small">FOUND</span>
                @else
                  <span class="badge badge-lost rounded-pill px-2 py-1 small">LOST</span>
                @endif
                <small class="text-muted">{{ \Carbon\Carbon::parse($item->reported_at)->diffForHumans() }}</small>
              </div>
              <h6 class="card-title fw-bold mb-1">{{ $item->name }}</h6>
              <p class="text-muted small mb-2">
                <i class="bi bi-geo-alt"></i> {{ $item->campus_region }} · {{ $item->campus_location }}
              </p>
              <p class="card-text small text-secondary mb-0">
                {{ \Illuminate\Support\Str::limit($item->description, 90) }}
              </p>
            </div>
            <div class="card-footer bg-white border-0 pt-0 pb-3">
              <a href="{{ \Illuminate\Support\Facades\Route::has('items.show') ? route('items.show', $item) : url('/items/' . $item->id) }}" class="btn btn-primary btn-sm w-100 rounded-2">
                View Details
              </a>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12">
          <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
            <i class="bi bi-inbox text-secondary display-4 mb-3"></i>
            <h5 class="fw-bold mb-1">No campus listings yet</h5>
            <p class="text-muted small mb-3">Be the first to report a lost or found item across Binus campuses.</p>
            <div>
              <a href="/report" class="btn btn-primary btn-sm px-4 rounded-pill">
                <i class="bi bi-plus-circle me-1"></i> Report an Item
              </a>
            </div>
          </div>
        </div>
      @endforelse
    </div>
  </section>

  <!-- ABOUT SECTION -->
  <section id="about" class="bg-white border-top py-5">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-5">
          <span class="badge bg-primary-subtle text-primary-custom rounded-pill px-3 py-1 mb-2 fw-semibold">About FindIT</span>
          <h3 class="fw-bold text-dark mb-3">Helping Every Belonging Find Its Way Back</h3>
          <p class="text-secondary mb-0">
            FindIT is a centralized campus Lost &amp; Found platform built for Binus students across all 10 campus regions. Instead of scattered chat messages, students can report, search, and claim belongings safely in one place.
          </p>
        </div>
        <div class="col-lg-7">
          <div class="row g-3">
            <div class="col-md-4">
              <div class="p-3 bg-light rounded-3 border h-100">
                <i class="bi bi-buildings text-primary-custom fs-4 mb-2 d-block"></i>
                <h6 class="fw-bold mb-1">10 Campus Regions</h6>
                <p class="text-muted small mb-0">Filter easily by Anggrek, Alam Sutera, Bandung, Malang, and more.</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="p-3 bg-light rounded-3 border h-100">
                <i class="bi bi-shield-check text-primary-custom fs-4 mb-2 d-block"></i>
                <h6 class="fw-bold mb-1">Verified Claims</h6>
                <p class="text-muted small mb-0">Ownership proof keeps every handover safe and prevents false claims.</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="p-3 bg-light rounded-3 border h-100">
                <i class="bi bi-lightning-charge text-primary-custom fs-4 mb-2 d-block"></i>
                <h6 class="fw-bold mb-1">Fast Reporting</h6>
                <p class="text-muted small mb-0">Post a lost or found item with photos and details in under a minute.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="bg-white border-top py-4 mt-auto">
    <div class="container text-center text-muted small">
      <p class="mb-1">&copy; 2026 FindIT · Campus Lost &amp; Found Platform. All rights reserved.</p>
      <p class="mb-0">Connecting students and helping lost belongings find their way back home.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>