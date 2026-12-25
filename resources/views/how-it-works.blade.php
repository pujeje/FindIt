<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FindIT · How It Works</title>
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
    .step-card {
      border: 1px solid #E5E7EB;
      transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .step-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 0.75rem 1.75rem rgba(15, 23, 42, 0.07);
    }
    .icon-circle {
      width: 64px;
      height: 64px;
    }
    .info-panel {
      background-color: #FFFFFF;
      border: 1px solid #E5E7EB;
      border-radius: 1rem;
    }
    .cta-section {
      background: linear-gradient(135deg, #EFF6FF 0%, #FFFFFF 100%);
      border: 1px solid #DBEAFE;
      border-radius: 1rem;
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
          <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="/catalog">Lost & Found</a></li>
          <li class="nav-item"><a class="nav-link active fw-semibold text-primary-custom" href="/how-it-works">How It Works</a></li>
          <li class="nav-item"><a class="nav-link" href="/#about">About</a></li>
        </ul>
        <div class="d-flex align-items-center gap-2">
          <a href="#" class="btn btn-outline-secondary btn-sm px-3">Log In</a>
          <a href="#" class="btn btn-primary btn-sm px-4 rounded-pill">Sign Up</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- MAIN CONTENT -->
  <main class="flex-grow-1 py-5">
    <div class="container">

      <!-- Page Header -->
      <div class="text-center mx-auto mb-5" style="max-width: 660px;">
        <h1 class="display-6 fw-bold text-dark mb-2">How FindIT Works</h1>
        <p class="text-secondary fs-6 mb-0">
          Three simple steps to report, verify, and safely reunite lost belongings with their rightful owners across campus.
        </p>
      </div>

      <!-- 3-Step Cards (dari report.blade.php) -->
      <div class="row g-4 mb-5">
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-3 step-card">
            <div class="card-body">
              <div class="rounded-circle bg-primary bg-opacity-10 text-primary-custom d-inline-flex align-items-center justify-content-center mb-3 icon-circle">
                <i class="bi bi-pencil-square fs-3"></i>
              </div>
              <h5 class="fw-bold mb-2">Step 1: Submit Details</h5>
              <p class="text-muted small mb-0">
                Report the item details accurately, including its category, campus region, specific location, photo, and time.
              </p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-3 step-card">
            <div class="card-body">
              <div class="rounded-circle bg-primary bg-opacity-10 text-primary-custom d-inline-flex align-items-center justify-content-center mb-3 icon-circle">
                <i class="bi bi-shield-check fs-3"></i>
              </div>
              <h5 class="fw-bold mb-2">Step 2: Verify Claim</h5>
              <p class="text-muted small mb-0">
                Ownership is verified with specific proof—such as unique stickers or the last digits of an ID—to prevent fraudulent claims.
              </p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-3 step-card">
            <div class="card-body">
              <div class="rounded-circle bg-primary bg-opacity-10 text-primary-custom d-inline-flex align-items-center justify-content-center mb-3 icon-circle">
                <i class="bi bi-box2-heart fs-3"></i>
              </div>
              <h5 class="fw-bold mb-2">Step 3: Safe Handover</h5>
              <p class="text-muted small mb-0">
                The item is handed over safely at the campus security post, reception desk, or an agreed public campus area.
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Lost vs Found Guide & Drop-Off Points -->
      <div class="row g-4 mb-5">

        <!-- Left: Lost vs Found Guide -->
        <div class="col-lg-6">
          <div class="info-panel p-4 h-100">
            <h4 class="fw-bold text-dark mb-3">Which Report Should I Submit?</h4>

            <div class="p-3 bg-light rounded-3 border mb-3">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="fw-bold text-dark">I Lost Something</span>
                <span class="badge badge-lost rounded-pill px-3 py-1">LOST</span>
              </div>
              <p class="text-secondary small mb-0">
                Search the directory first. If your item isn't listed yet, submit a Lost Item report so peers and campus staff can notify you when they spot it.
              </p>
            </div>

            <div class="p-3 bg-light rounded-3 border">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="fw-bold text-dark">I Found Something</span>
                <span class="badge badge-found rounded-pill px-3 py-1">FOUND</span>
              </div>
              <p class="text-secondary small mb-0">
                Post a Found Item report with a clear photo and campus location. For valuable items or IDs, please hide sensitive numbers and deposit the item at Campus Security.
              </p>
            </div>
          </div>
        </div>

        <!-- Right: Official Drop-Off & Safety Tips -->
        <div class="col-lg-6">
          <div class="info-panel p-4 h-100">
            <h4 class="fw-bold text-dark mb-3">Official Drop-Off &amp; Safety Tips</h4>
            <ul class="list-unstyled text-secondary small mb-0 d-flex flex-column gap-3">
              <li class="d-flex align-items-start gap-2">
                <i class="bi bi-building text-primary-custom fs-5"></i>
                <div>
                  <strong class="text-dark d-block">Security &amp; Reception Desks</strong>
                  Available across Anggrek, Syahdan &amp; Kijang, Alam Sutera, Bandung, Malang, Bekasi, Senayan, Semarang, and Medan campuses.
                </div>
              </li>
              <li class="d-flex align-items-start gap-2">
                <i class="bi bi-eye-slash text-primary-custom fs-5"></i>
                <div>
                  <strong class="text-dark d-block">Protect Private Details</strong>
                  Avoid showing full Student ID numbers, addresses, or bank card digits in public report photos.
                </div>
              </li>
              <li class="d-flex align-items-start gap-2">
                <i class="bi bi-people text-primary-custom fs-5"></i>
                <div>
                  <strong class="text-dark d-block">Verify Before Handover</strong>
                  Confirm unique details—like contents, scratches, or keychains—before releasing the item to a claimant.
                </div>
              </li>
            </ul>
          </div>
        </div>

      </div>

      <!-- Call to Action -->
      <div class="cta-section p-4 p-md-5 text-center">
        <h4 class="fw-bold text-dark mb-2">Ready to Report or Search an Item?</h4>
        <p class="text-secondary small mb-4">
          Browse the latest campus listings or submit a report in less than a minute.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
          <a href="/catalog" class="btn btn-primary px-4 py-2 rounded-3 fw-medium">
            <i class="bi bi-search me-1"></i> Browse Lost &amp; Found
          </a>
          <a href="/report" class="btn btn-outline-primary px-4 py-2 rounded-3 fw-medium bg-white">
            <i class="bi bi-plus-circle me-1"></i> Report an Item
          </a>
        </div>
      </div>

    </div>
  </main>

  <!-- FOOTER -->
  <footer class="bg-white border-top py-4 mt-auto">
    <div class="container text-center text-muted small">
      <p class="mb-1">&copy; 2026 FindIT · Campus Lost & Found Platform. All rights reserved.</p>
      <p class="mb-0">Connecting students and helping lost belongings find their way back home.</p>
    </div>
  </footer>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>