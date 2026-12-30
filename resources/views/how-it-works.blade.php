<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FindIT · How It Works</title>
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

  @include('partials.navbar')

  <main class="flex-grow-1 py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h1 class="fw-bold mb-2">How FindIT Works</h1>
        <p class="text-muted fs-5 mb-0">Three simple steps to reunite belongings with their owners</p>
      </div>

      <div class="row g-4 mb-5">
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4">
            <div class="card-body">
              <div class="rounded-circle bg-primary bg-opacity-10 text-primary-custom d-inline-flex align-items-center justify-content-center mb-3" style="width:64px;height:64px;">
                <i class="bi bi-pencil-square fs-3"></i>
              </div>
              <h5 class="fw-bold">Step 1: Submit Details</h5>
              <p class="text-muted small mb-0">Report the item details accurately, including its description, campus location, date, time, and a clear photo.</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4">
            <div class="card-body">
              <div class="rounded-circle bg-primary bg-opacity-10 text-primary-custom d-inline-flex align-items-center justify-content-center mb-3" style="width:64px;height:64px;">
                <i class="bi bi-shield-check fs-3"></i>
              </div>
              <h5 class="fw-bold">Step 2: Verify Claim</h5>
              <p class="text-muted small mb-0">Ownership is verified with specific details or proof to prevent fraudulent claims.</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4">
            <div class="card-body">
              <div class="rounded-circle bg-primary bg-opacity-10 text-primary-custom d-inline-flex align-items-center justify-content-center mb-3" style="width:64px;height:64px;">
                <i class="bi bi-box2-heart fs-3"></i>
              </div>
              <h5 class="fw-bold">Step 3: Safe Handover</h5>
              <p class="text-muted small mb-0">The item is handed over safely at the campus security post or reception desk, then marked as resolved.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 text-center bg-white">
        <h4 class="fw-bold mb-2">Safe Handover Tips</h4>
        <p class="text-muted mx-auto mb-4" style="max-width: 640px;">
          Always meet at an official campus security desk or reception area when returning an item.
          Avoid sharing sensitive personal numbers publicly—use the verification form instead.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
          <a href="{{ route('items.create') }}" class="btn btn-primary px-4 py-2 rounded-pill fw-semibold">
            <i class="bi bi-plus-circle me-1"></i> Report an Item
          </a>
          <a href="/catalog" class="btn btn-outline-secondary px-4 py-2 rounded-pill fw-semibold">
            <i class="bi bi-grid me-1"></i> Browse Lost &amp; Found
          </a>
        </div>
      </div>
    </div>
  </main>

  @include('partials.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>