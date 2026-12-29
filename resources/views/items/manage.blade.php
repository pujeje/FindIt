<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FindIT · My Reports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

  <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm py-3">
    <div class="container">
      <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" href="/">
        <i class="bi bi-search"></i> FindIT
      </a>
      <div class="d-flex align-items-center gap-2 ms-auto">
        <a href="{{ route('how-it-works') }}" class="btn btn-link text-decoration-none text-secondary btn-sm">How It Works</a>
        <a href="{{ route('items.create') }}" class="btn btn-primary btn-sm px-3 rounded-pill">
          <i class="bi bi-plus-lg me-1"></i> Report Item
        </a>
      </div>
    </div>
  </nav>

  <main class="flex-grow-1 py-4 py-md-5">
    <div class="container">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
          <h1 class="h3 fw-bold mb-1">My Reports</h1>
          <p class="text-muted small mb-0">Kelola, edit, hapus, atau tandai laporan sebagai selesai (resolved).</p>
        </div>
        <a href="{{ route('items.create') }}" class="btn btn-primary rounded-pill px-4">
          <i class="bi bi-plus-circle me-1"></i> New Report
        </a>
      </div>

      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
          <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Item</th>
                <th>Type</th>
                <th>Location</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($items as $item)
                <tr>
                  <td>
                    <div class="d-flex align-items-center gap-3">
                      @if ($item->photo_path)
                        <img src="{{ asset('storage/' . $item->photo_path) }}" alt="{{ $item->name }}" class="rounded-3 object-fit-cover" style="width:48px;height:48px;">
                      @else
                        <div class="rounded-3 bg-light border d-flex align-items-center justify-content-center text-muted" style="width:48px;height:48px;">
                          <i class="bi bi-image"></i>
                        </div>
                      @endif
                      <div>
                        <div class="fw-semibold">{{ $item->name }}</div>
                        <div class="text-muted small">{{ $item->category }}</div>
                      </div>
                    </div>
                  </td>
                  <td>
                    @if ($item->type === 'lost')
                      <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3">Lost</span>
                    @else
                      <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">Found</span>
                    @endif
                  </td>
                  <td class="small text-secondary">{{ $item->campus_region }} · {{ $item->campus_location }}</td>
                  <td>
                    @if ($item->status === 'resolved')
                      <span class="badge bg-secondary-subtle text-secondary border rounded-pill px-3">Resolved</span>
                    @else
                      <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3">Active</span>
                    @endif
                  </td>
                  <td class="text-end">
                    <div class="d-inline-flex gap-2">
                      <a href="{{ route('items.edit', $item) }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-pencil"></i> Edit
                      </a>

                      @if ($item->status === 'active')
                        <form action="{{ route('items.resolve', $item) }}" method="POST">
                          @csrf
                          @method('PATCH')
                          <button type="submit" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-check2-circle"></i> Mark Resolved
                          </button>
                        </form>
                      @endif

                      <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                          <i class="bi bi-trash"></i> Delete
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center py-5 text-muted">
                    Belum ada laporan. <a href="{{ route('items.create') }}">Buat laporan pertamamu sekarang.</a>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="mt-4">
        {{ $items->links() }}
      </div>
    </div>
  </main>

  <footer class="bg-white border-top py-4 mt-auto">
    <div class="container text-center text-muted small">&copy; 2026 FindIT · Campus Lost & Found Platform.</div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>