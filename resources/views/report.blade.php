<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FindIT · Report an Item</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    :root {
      --primary-color: #2563EB;
      --primary-hover: #1D4ED8;
    }
    body {
      font-family: system-ui, -apple-system, sans-serif;
      color: #1F2937;
    }
    .btn-primary {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
    }
    .btn-primary:hover {
      background-color: var(--primary-hover);
      border-color: var(--primary-hover);
    }
    .text-primary-custom { color: var(--primary-color) !important; }
  </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm py-3">
    <div class="container">
      <a class="navbar-brand fw-bold text-primary-custom d-flex align-items-center gap-2" href="/">
        <i class="bi bi-search"></i> FindIT
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navmenu">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="/catalog">Lost & Found</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('how-it-works') }}">How It Works</a></li>
          <li class="nav-item"><a class="nav-link" href="/about">About</a></li>
        </ul>
        <div class="d-flex align-items-center gap-2">
          @auth
            <a href="{{ route('items.manage') }}" class="btn btn-outline-secondary btn-sm px-3">My Reports</a>
          @else
            <a href="/login" class="btn btn-outline-secondary btn-sm px-3">Log In</a>
            <a href="/signup" class="btn btn-primary btn-sm px-4 rounded-pill">Sign Up</a>
          @endauth
        </div>
      </div>
    </div>
  </nav>

  <!-- MAIN CONTENT -->
  <main class="flex-grow-1 py-4">
    <div class="container">

      <div class="text-center my-4">
        <h1 class="fw-bold mb-2">Report an Item</h1>
        <p class="text-muted fs-5 mb-0">Help fellow campus peers find what matters most</p>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-8">

          @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
              <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
              <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Periksa kembali data laporan kamu:</div>
              <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          @php
            $selectedType = old('type', request('type') === 'found' ? 'found' : 'lost');
            $categories = ['Student ID', 'Electronics', 'Tumbler/Bottles', 'Keys', 'Books', 'Bags'];
            $regions = ['Anggrek', 'Syahdan & Kijang', 'Alam Sutera', 'Bandung', 'Malang', 'Bekasi', 'Senayan', 'Semarang', 'Alam Sutera ASO/BASE', 'Medan'];
            $locations = ['LKC', 'Student Corner Lt 4', 'Atrium'];
          @endphp

          <div class="card border-0 shadow-sm rounded-4 mb-5">
            <div class="card-body p-4 p-md-5">

              <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Report Type Toggle -->
                <div class="btn-group w-100 mb-4" role="group" aria-label="Report type">
                  <input type="radio" class="btn-check" name="type" id="typeLost" value="lost" autocomplete="off" @checked($selectedType === 'lost')>
                  <label class="btn btn-outline-primary py-2" for="typeLost">
                    <i class="bi bi-exclamation-circle me-1"></i> Report Lost Item
                  </label>

                  <input type="radio" class="btn-check" name="type" id="typeFound" value="found" autocomplete="off" @checked($selectedType === 'found')>
                  <label class="btn btn-outline-primary py-2" for="typeFound">
                    <i class="bi bi-check-circle me-1"></i> Report Found Item
                  </label>
                </div>

                <!-- Item Name -->
                <div class="mb-3">
                  <label for="name" class="form-label fw-semibold">Item Name</label>
                  <input type="text"
                         class="form-control @error('name') is-invalid @enderror"
                         id="name"
                         name="name"
                         value="{{ old('name') }}"
                         placeholder="e.g. Black Wallet, Student ID Card"
                         required>
                  @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Category -->
                <div class="mb-3">
                  <label for="category" class="form-label fw-semibold">Category</label>
                  <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                    <option value="" disabled @selected(!old('category'))>Select a category</option>
                    @foreach ($categories as $category)
                      <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                    @endforeach
                  </select>
                  @error('category')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Campus Region & Campus Location -->
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="campus_region" class="form-label fw-semibold">Campus Region</label>
                    <select class="form-select @error('campus_region') is-invalid @enderror" id="campus_region" name="campus_region" required>
                      <option value="" disabled @selected(!old('campus_region'))>Select a campus region</option>
                      @foreach ($regions as $region)
                        <option value="{{ $region }}" @selected(old('campus_region') === $region)>{{ $region }}</option>
                      @endforeach
                    </select>
                    @error('campus_region')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="campus_location" class="form-label fw-semibold">Campus Location</label>
                    <select class="form-select @error('campus_location') is-invalid @enderror" id="campus_location" name="campus_location" required>
                      <option value="" disabled @selected(!old('campus_location'))>Select a location</option>
                      @foreach ($locations as $location)
                        <option value="{{ $location }}" @selected(old('campus_location') === $location)>{{ $location }}</option>
                      @endforeach
                    </select>
                    @error('campus_location')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <!-- Date & Approximate Time -->
                <div class="mb-3">
                  <label for="reported_at" class="form-label fw-semibold">Date &amp; Approximate Time</label>
                  <input type="datetime-local"
                         class="form-control @error('reported_at') is-invalid @enderror"
                         id="reported_at"
                         name="reported_at"
                         value="{{ old('reported_at') }}"
                         required>
                  @error('reported_at')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Upload Photo -->
                <div class="mb-3">
                  <label for="photo" class="form-label fw-semibold">Upload Photo</label>
                  <input class="form-control @error('photo') is-invalid @enderror"
                         type="file"
                         id="photo"
                         name="photo"
                         accept="image/png,image/jpeg,image/webp">
                  <div class="form-text">Format JPG, PNG, atau WEBP (maks. 2 MB).</div>
                  @error('photo')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Item Description -->
                <div class="mb-3">
                  <label for="description" class="form-label fw-semibold">Item Description</label>
                  <textarea class="form-control @error('description') is-invalid @enderror"
                            id="description"
                            name="description"
                            rows="4"
                            placeholder="Describe the physical features: color, brand, size, stickers, scratches, etc."
                            required>{{ old('description') }}</textarea>
                  @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Security Checkbox -->
                <div class="form-check mb-4">
                  <input class="form-check-input"
                         type="checkbox"
                         id="is_deposited"
                         name="is_deposited"
                         value="1"
                         @checked(old('is_deposited'))>
                  <label class="form-check-label" for="is_deposited">
                    I have deposited this item at Campus Security / Reception Desk
                  </label>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                  <i class="bi bi-send me-1"></i> Submit Report
                </button>
              </form>

            </div>
          </div>

          <p class="text-center text-muted small mb-0">
            Ingin tahu alur pengembalian barang? <a href="{{ route('how-it-works') }}" class="text-decoration-none fw-semibold">Lihat How It Works</a>
          </p>

        </div>
      </div>

    </div>
  </main>

  <footer class="bg-white border-top py-4 mt-auto">
    <div class="container text-center text-muted small">
      <p class="mb-1">&copy; 2026 FindIT · Campus Lost & Found Platform. All rights reserved.</p>
      <p class="mb-0">Connecting students and helping lost belongings find their way back home.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>