<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FindIT · Campus Lost &amp; Found Directory</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
    @media (max-width: 575.98px) {
      .page-heading { font-size: 2rem; }
      .item-image { height: 165px; }
    }
  </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

  @include('partials.navbar')

  <main class="flex-grow-1 py-4 py-lg-5">
    <div class="container">
      <!-- Page heading -->
      <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4 mb-lg-5">
        <div>
          <h1 class="page-heading display-5 fw-bold mb-2">Campus Lost &amp; Found Directory</h1>
          <p class="text-secondary mb-0" style="max-width: 650px;">Browse reported lost and found belongings across campus. Search by item, filter by location, and help reunite belongings with their owners.</p>
        </div>
        <a href="/report" class="btn btn-primary rounded-pill px-4 py-2 flex-shrink-0">
          <i class="bi bi-plus-lg me-2"></i>Report an Item
        </a>
      </div>

      <!-- Filters -->
      <form method="GET" action="{{ route('catalog') }}">
        @if (request('type'))
          <input type="hidden" name="type" value="{{ request('type') }}">
        @endif
        <section class="filter-card shadow-sm p-3 p-lg-4 mb-4" aria-label="Directory filters">
          <div class="row g-3">
            <div class="col-12 col-lg-4">
              <label for="itemSearch" class="form-label fw-semibold small">Search Items</label>
              <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-secondary"></i></span>
                <input type="search"
                       class="form-control"
                       id="itemSearch"
                       name="keyword"
                       value="{{ request('keyword') }}"
                       placeholder="Search item name..."
                       aria-label="Search item name">
              </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
              <label for="categoryFilter" class="form-label fw-semibold small">Category</label>
              <select class="form-select" id="categoryFilter" name="category">
                <option value="">All Categories</option>
                @foreach (['Accessories', 'Clothing', 'Documents', 'Electronics', 'Others'] as $category)
                  <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
              <label for="regionFilter" class="form-label fw-semibold small">Campus Region</label>
              <select class="form-select" id="regionFilter" name="region">
                <option value="">All Campuses</option>
                @foreach (['Anggrek', 'Syahdan & Kijang', 'Alam Sutera', 'Bandung', 'Malang', 'Bekasi', 'Senayan', 'Semarang', 'Alam Sutera ASO/BASE', 'Medan'] as $region)
                  <option value="{{ $region }}" @selected(request('region') === $region)>{{ $region }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-12 col-lg-2">
              <label for="locationFilter" class="form-label fw-semibold small">Campus Location</label>
              <select class="form-select" id="locationFilter" name="location">
                <option value="">All Locations</option>
                @foreach (['LKC', 'Library', 'Classroom', 'Student Lounge', 'Main Lobby', 'Cafeteria', 'Atrium', 'Student Corner Lt 4', 'Parking Area', 'Others'] as $location)
                  <option value="{{ $location }}" @selected(request('location') === $location)>{{ $location }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 pt-3 border-top">
            <span class="small text-secondary"><i class="bi bi-funnel me-1"></i> Refine the directory to find an item faster.</span>
            <div class="d-flex gap-2">
              <a href="{{ route('catalog') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-counterclockwise me-1"></i>Clear Filters
              </a>
              <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">
                Apply Filters
              </button>
            </div>
          </div>
        </section>
      </form>

      <!-- Tabs and results count -->
      <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-3">
        <ul class="nav nav-pills gap-1" id="itemTabs" role="tablist" aria-label="Item status filter">
          <li class="nav-item" role="presentation">
            <a class="nav-link {{ !request('type') ? 'active' : '' }}"
               href="{{ route('catalog', request()->except('type', 'page')) }}">
              All Items <span class="badge text-bg-light ms-1">{{ $allCount }}</span>
            </a>
          </li>
          <li class="nav-item" role="presentation">
            <a class="nav-link {{ request('type') === 'lost' ? 'active' : '' }}"
               href="{{ route('catalog', array_merge(request()->except('page', 'type'), ['type' => 'lost'])) }}">
              Lost Items <span class="badge text-bg-light ms-1">{{ $lostCount }}</span>
            </a>
          </li>
          <li class="nav-item" role="presentation">
            <a class="nav-link {{ request('type') === 'found' ? 'active' : '' }}"
               href="{{ route('catalog', array_merge(request()->except('page', 'type'), ['type' => 'found'])) }}">
              Found Items <span class="badge text-bg-light ms-1">{{ $foundCount }}</span>
            </a>
          </li>
        </ul>
        <div class="small text-secondary">
          Showing {{ $items->total() }} {{ \Illuminate\Support\Str::plural('item', $items->total()) }}
          <span class="mx-1">·</span> Latest reports first
        </div>
      </div>

      <!-- Item cards -->
      <div class="row g-4" id="itemGrid">
        @forelse ($items as $item)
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
          <div class="col-12 col-sm-6 col-lg-4">
            <article class="card item-card h-100 bg-white">
              <div class="item-image">
                @if ($photoUrl)
                  <img src="{{ $photoUrl }}" alt="{{ $item->name }}" loading="lazy">
                @else
                  <div class="placeholder-icon">
                    <i class="bi bi-image"></i>
                  </div>
                @endif
              </div>

              <div class="card-body p-4 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                  <span class="badge {{ $item->type === 'lost' ? 'badge-lost' : 'badge-found' }} rounded-pill px-3 py-2">
                    {{ strtoupper($item->type) }}
                  </span>
                  <span class="small text-secondary">{{ $item->category }}</span>
                </div>

                <h2 class="h5 fw-bold mb-2">{{ $item->name }}</h2>

                <div class="item-meta d-flex flex-column gap-2 mb-4">
                  <span><i class="bi bi-geo-alt me-2"></i>{{ $item->campus_region }}</span>
                  <span><i class="bi bi-building me-2"></i>{{ $item->campus_location }}</span>
                  <span><i class="bi bi-calendar3 me-2"></i>{{ $item->reported_at ? \Carbon\Carbon::parse($item->reported_at)->format('F j, Y') : '-' }}</span>
                </div>

                <a href="{{ route('items.show', $item) }}" class="btn btn-primary w-100 mt-auto">
                  View Details <i class="bi bi-arrow-right ms-1"></i>
                </a>
              </div>
            </article>
          </div>
        @empty
          <div class="col-12 text-center py-5">
            <div class="placeholder-icon mx-auto mb-3">
              <i class="bi bi-search"></i>
            </div>
            <h2 class="h5 fw-bold">No items found</h2>
            <p class="text-secondary mb-0">Try adjusting your search or filters to find what you are looking for.</p>
          </div>
        @endforelse
      </div>

      <div class="d-flex justify-content-center mt-5">
        {{ $items->links('pagination::bootstrap-5') }}
      </div>

      <p class="text-center text-secondary small mt-3 mb-0">Can't find your belongings? Submit a report so the campus community can help.</p>
    </div>
  </main>

  @include('partials.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>