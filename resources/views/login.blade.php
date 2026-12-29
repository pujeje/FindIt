<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FindIT · Log In</title>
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
      background: linear-gradient(180deg, #EFF6FF 0%, #F8FAFC 100%);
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
    .auth-card {
      max-width: 440px;
      width: 100%;
      border: 1px solid #E2E8F0;
      border-radius: 1rem;
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.06);
    }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm py-3">
    <div class="container">
      <a class="navbar-brand fw-bold text-primary-custom d-flex align-items-center gap-2" href="/">
        <i class="bi bi-search"></i> FindIT
      </a>
      <div class="ms-auto">
        <a href="/" class="btn btn-outline-secondary btn-sm px-3">
          <i class="bi bi-arrow-left me-1"></i> Back to Home
        </a>
      </div>
    </div>
  </nav>

  <!-- LOGIN CARD -->
  <main class="flex-grow-1 d-flex align-items-center justify-content-center py-5 px-3">
    <div class="card auth-card bg-white p-4 p-md-5">
      <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary-custom rounded-circle mb-3" style="width: 52px; height: 52px;">
          <i class="bi bi-box-arrow-in-right fs-4"></i>
        </div>
        <h3 class="fw-bold mb-1">Welcome Back</h3>
        <p class="text-muted small mb-0">Log in to your FindIT account</p>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger py-2 small rounded-3">
          <i class="bi bi-exclamation-circle-fill me-1"></i>{{ $errors->first() }}
        </div>
      @endif

      <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label for="email" class="form-label small fw-semibold">Email Address</label>
          <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            class="form-control @error('email') is-invalid @enderror"
            placeholder="name@binus.ac.id"
            required
            autofocus>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label small fw-semibold">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            class="form-control @error('password') is-invalid @enderror"
            placeholder="Enter your password"
            required>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-4">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small text-secondary" for="remember">Remember me</label>
          </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3">
          Log In
        </button>
      </form>

      <p class="text-center text-muted small mt-4 mb-0">
        Don't have an account?
        <a href="{{ route('signup') }}" class="text-primary-custom fw-semibold text-decoration-none">Sign Up</a>
      </p>
    </div>
  </main>

  <footer class="bg-white border-top py-3 mt-auto">
    <div class="container text-center text-muted small">
      &copy; 2026 FindIT · Campus Lost &amp; Found Platform. All rights reserved.
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>