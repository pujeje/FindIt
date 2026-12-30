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
            <div class="dropdown">
                <button class="btn border rounded-pill d-flex align-items-center gap-2 px-3 py-2 dropdown-toggle bg-white"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        style="font-size: 0.92rem; font-weight: 500;">
                    <i class="bi bi-person-circle text-primary fs-6"></i>
                    <span>{{ Auth::user()->name }}</span>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm border rounded-3 p-2 mt-2" style="min-width: 200px;">
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2 {{ request()->is('my-reports*') ? 'active' : '' }}"
                        href="{{ url('/my-reports') }}">
                            <i class="bi bi-folder2-open"></i>
                            <span>My Reports</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2 {{ request()->is('report*') ? 'active' : '' }}"
                        href="{{ url('/report') }}">
                            <i class="bi bi-plus-circle"></i>
                            <span>New Report</span>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-2"></li>
                    <li>
                        <form method="POST" action="{{ url('/logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2 text-danger">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Log Out</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        @else
        <a href="/login" class="btn btn-outline-secondary btn-sm px-3">Log In</a>
        <a href="/signup" class="btn btn-primary btn-sm px-4 rounded-pill">Sign Up</a>
        @endauth
      </div>
    </div>
  </div>
</nav>