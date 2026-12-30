<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FindIT · Campus Lost &amp; Found Platform</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    :root {
      --primary-color: #2563EB;
      --primary-hover: #1D4ED8;
    }
    html { scroll-behavior: smooth; }
    body {
      font-family: system-ui, -apple-system, sans-serif;
      color: #1F2937;
      background-color: #F8FAFC;
    }
    .btn-primary {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
    }
    .btn-primary:hover, .btn-primary:focus {
      background-color: var(--primary-hover);
      border-color: var(--primary-hover);
    }
    .text-primary-custom { color: var(--primary-color) !important; }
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
      height: 185px;
      overflow: hidden;
      background-color: #F3F6FB;
    }
    .listing-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .placeholder-icon {
      width: 72px;
      height: 72px;
      border-radius: 1.25rem;
      background: #E5EDFF;
      color: #2563EB;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2rem;
    }
    #about { scroll-margin-top: 80px; }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">

  @include('partials.navbar')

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
      <div class="input-group input-group-lg mb-3">
        <span class="input-group-text bg-white border-end-0 text-muted">
          <i class="bi bi-search"></i>
        </span>
        <input
          type="text"
          name="keyword"
          class="form-control border-start-0 border-end-0 fs-6"
          placeholder="Search for lost or found items (e.g. AirPods, Water Bottle, Student ID)...">
        <button class="btn btn-primary px-4 fw-medium" type="submit">
          <i class="bi bi-search me-1"></i> Search
        </button>
      </div>

      <div class="row g-2">
        <div class="col-md-4 col-6">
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

        <div class="col-md-4 col-6">
          <label class="form-label small text-muted mb-1 fw-medium">Category</label>
          <select name="category" class="form-select form-select-sm">
            <option value="" selected>All Categories</option>
            <option value="Accessories">Accessories</option>
            <option value="Clothing">Clothing</option>
            <option value="Documents">Documents</option>
            <option value="Electronics">Electronics</option>
            <option value="Others">Others</option>
          </select>
        </div>

        <div class="col-md-4 col-12">
          <label class="form-label small text-muted mb-1 fw-medium">Type</label>
          <select name="type" class="form-select form-select-sm">
            <option value="" selected>All Items</option>
            <option value="lost">Lost Items</option>
            <option value="found">Found Items</option>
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
        ['label' => 'Accessories', 'value' => 'Accessories', 'icon' => 'bi-bag'],
        ['label' => 'Clothing', 'value' => 'Clothing', 'icon' => 'bi-person-standing-dress'],
        ['label' => 'Documents', 'value' => 'Documents', 'icon' => 'bi-file-earmark-text'],
        ['label' => 'Electronics', 'value' => 'Electronics', 'icon' => 'bi-laptop'],
        ['label' => 'Others', 'value' => 'Others', 'icon' => 'bi-grid'],
      ];
    @endphp

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3 text-center">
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

  <!-- RECENT LISTINGS -->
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
        @php
          $photoUrl = null;
          if ($item->photo_path) {
            $cleanPath = ltrim($item->photo_path, '/');
            if (\Illuminate\Support\Str::startsWith($item->photo_path, ['http://', 'https://'])) {
              $photoUrl = $item->photo_path;
            } elseif (file_exists(public_path('storage/' . $cleanPath))) {
              $photoUrl = asset('storage/' . $cleanPath);
            } elseif (file_exists(public_path('assets/' . $cleanPath))) {
              $photoUrl = asset('assets/' . $cleanPath);
            }
          }
        @endphp
        <div class="col">
          <div class="card h-100 border shadow-sm rounded-3 overflow-hidden bg-white">
            <div class="listing-thumb border-bottom d-flex align-items-center justify-content-center">
              @if ($photoUrl)
                <img src="{{ $photoUrl }}" alt="{{ $item->name }}">
              @else
                <div class="placeholder-icon">
                  <i class="bi bi-image"></i>
                </div>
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
              <a href="{{ route('items.show', $item) }}" class="btn btn-primary btn-sm w-100 rounded-2">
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

  @include('partials.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>