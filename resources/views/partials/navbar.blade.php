<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm py-3 sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="/" style="color: #2563EB;">
      <i class="bi bi-search"></i> FindIT
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu" aria-controls="navmenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navmenu">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}"
             style="{{ request()->routeIs('home') ? 'color: #2563EB;' : '' }}"
             href="/">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('catalog', 'items.show') ? 'active fw-semibold' : '' }}"
             style="{{ request()->routeIs('catalog', 'items.show') ? 'color: #2563EB;' : '' }}"
             href="/catalog">Lost &amp; Found</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('how-it-works') ? 'active fw-semibold' : '' }}"
             style="{{ request()->routeIs('how-it-works') ? 'color: #2563EB;' : '' }}"
             href="/how-it-works">How It Works</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/#about">About</a>
        </li>
      </ul>
      <div class="d-flex flex-wrap align-items-center gap-2">
        @auth
        <span class="small text-secondary fw-medium mx-1 d-none d-lg-inline">
            <i class="bi bi-person-circle me-1" style="color: #2563EB;"></i>{{ auth()->user()->name }}
        </span>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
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