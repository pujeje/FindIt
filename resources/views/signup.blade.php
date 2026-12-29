<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FindIT · Sign Up</title>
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
      max-width: 460px;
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

  <!-- SIGN UP CARD -->
  <main class="flex-grow-1 d-flex align-items-center justify-content-center py-5 px-3">
    <div class="card auth-card bg-white p-4 p-md-5">
      <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary-custom rounded-circle mb-3" style="width: 52px; height: 52px;">
          <i class="bi bi-person-plus-fill fs-4"></i>
        </div>
        <h3 class="fw-bold mb-1">Create Account</h3>
        <p class="text-muted small mb-0">Join FindIT to report and recover campus items</p>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger py-2 small rounded-3">
          <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('signup') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label for="name" class="form-label small fw-semibold">Full Name</label>
          <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            class="form-control @error('name') is-invalid @enderror"
            placeholder="e.g. Nabila Tazkia"
            required
            autofocus>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label small fw-semibold">Email Address</label>
          <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            class="form-control @error('email') is-invalid @enderror"
            placeholder="name@binus.ac.id"
            required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label small fw-semibold">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            class="form-control @error('password') is-invalid @enderror"
            placeholder="Minimum 8 characters"
            required>
        </div>

        <div class="mb-4">
          <label for="password_confirmation" class="form-label small fw-semibold">Confirm Password</label>
          <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            class="form-control"
            placeholder="Re-enter your password"
            required>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3">
          Sign Up
        </button>
      </form>

      <p class="text-center text-muted small mt-4 mb-0">
        Already have an account?
        <a href="{{ route('login') }}" class="text-primary-custom fw-semibold text-decoration-none">Log In</a>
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