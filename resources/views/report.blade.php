<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FindIT · Report an Item</title>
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
    .nav-link {
      font-weight: 500;
      color: #4B5563;
    }
    .nav-link.active, .nav-link:hover {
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
  </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

  <!-- NAVBAR UTAMA -->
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
          <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="/catalog">Lost & Found</a></li>
          <li class="nav-item"><a class="nav-link" href="/how-it-works">How It Works</a></li>
          <li class="nav-item"><a class="nav-link" href="/#about">About</a></li>
        </ul>
        <div class="d-flex align-items-center gap-2">
          <a href="/login" class="btn btn-outline-secondary btn-sm px-3">Log In</a>
          <a href="/signup" class="btn btn-primary btn-sm px-4 rounded-pill">Sign Up</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- ============================================================ -->
  <!-- KONTEN HALAMAN 4: REPORT ITEM FORM                           -->
  <!-- ============================================================ -->
  <main class="flex-grow-1 py-4">
    <div class="container">

      <!-- Page Header -->
      <div class="text-center my-4">
        <h1 class="fw-bold mb-2">Report an Item</h1>
        <p class="text-muted fs-5 mb-0">Help fellow campus peers find what matters most</p>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-8">

          <!-- Report Form Card -->
          <div class="card border-0 shadow-sm rounded-4 mb-5">
            <div class="card-body p-4 p-md-5">

              <!-- Report Type Toggle -->
              <div class="btn-group w-100 mb-4" role="group" aria-label="Report type">
                <input type="radio" class="btn-check" name="reportType" id="typeLost" autocomplete="off" checked>
                <label class="btn btn-outline-primary py-2" for="typeLost">
                  <i class="bi bi-exclamation-circle me-1"></i> Report Lost Item
                </label>

                <input type="radio" class="btn-check" name="reportType" id="typeFound" autocomplete="off">
                <label class="btn btn-outline-primary py-2" for="typeFound">
                  <i class="bi bi-check-circle me-1"></i> Report Found Item
                </label>
              </div>

              <form id="reportForm">

                <!-- Item Name -->
                <div class="mb-3">
                  <label for="itemName" class="form-label fw-semibold">Item Name</label>
                  <input type="text" class="form-control" id="itemName" placeholder="e.g. Black Wallet, Student ID Card" required>
                </div>

                <!-- Category -->
                <div class="mb-3">
                  <label for="category" class="form-label fw-semibold">Category</label>
                  <select class="form-select" id="category" required>
                    <option value="" selected disabled>Select a category</option>
                    <option>Student ID</option>
                    <option>Electronics</option>
                    <option>Tumbler/Bottles</option>
                    <option>Keys</option>
                    <option>Books</option>
                    <option>Bags</option>
                  </select>
                </div>

                <!-- Campus Region & Campus Location -->
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="campusRegion" class="form-label fw-semibold">Campus Region</label>
                    <select class="form-select" id="campusRegion" required>
                      <option value="" selected disabled>Select a campus region</option>
                      <option>Anggrek</option>
                      <option>Syahdan &amp; Kijang</option>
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
                  <div class="col-md-6 mb-3">
                    <label for="campusLocation" class="form-label fw-semibold">Campus Location</label>
                    <select class="form-select" id="campusLocation" required>
                      <option value="" selected disabled>Select a location</option>
                      <option>LKC</option>
                      <option>Student Corner Lt 4</option>
                      <option>Atrium</option>
                    </select>
                  </div>
                </div>

                <!-- Date & Approximate Time -->
                <div class="mb-3">
                  <label for="dateTime" class="form-label fw-semibold">Date &amp; Approximate Time</label>
                  <input type="datetime-local" class="form-control" id="dateTime" required>
                </div>

                <!-- Upload Photo -->
                <div class="mb-3">
                  <label for="photo" class="form-label fw-semibold">Upload Photo</label>
                  <input class="form-control" type="file" id="photo" accept="image/*">
                  <div class="form-text">A clear photo helps others identify the item faster.</div>
                </div>

                <!-- Item Description -->
                <div class="mb-3">
                  <label for="description" class="form-label fw-semibold">Item Description</label>
                  <textarea class="form-control" id="description" rows="4"
                    placeholder="Describe the physical features: color, brand, size, stickers, scratches, etc." required></textarea>
                </div>

                <!-- Security Checkbox -->
                <div class="form-check mb-4">
                  <input class="form-check-input" type="checkbox" id="securityCheck">
                  <label class="form-check-label" for="securityCheck">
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

          <p class="text-center text-muted small mb-5">
            Not sure what happens next? Read our <a href="/how-it-works" class="text-primary-custom text-decoration-none fw-medium">How It Works</a> guide.
          </p>

        </div>
      </div>

    </div>
  </main>

  <!-- FOOTER UTAMA -->
  <footer class="bg-white border-top py-4 mt-auto">
    <div class="container text-center text-muted small">
      <p class="mb-1">&copy; 2026 FindIT · Campus Lost & Found Platform. All rights reserved.</p>
      <p class="mb-0">Connecting students and helping lost belongings find their way back home.</p>
    </div>
  </footer>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('reportForm').addEventListener('submit', function (e) {
      e.preventDefault();
      alert('Thank you! Your report has been submitted.');
      this.reset();
    });
  </script>
</body>
</html>