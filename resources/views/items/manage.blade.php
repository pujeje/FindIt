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

  @include('partials.navbar')

  <main class="flex-grow-1 py-4 py-md-5">
    <div class="container">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
          <h1 class="h3 fw-bold mb-1">My Reports</h1>
          <p class="text-muted small mb-0">Manage, edit, delete, or mark reports as resolved.</p>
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
                <tr>
                  <td>
                    <div class="d-flex align-items-center gap-3">
                      @if ($photoUrl)
                        <img src="{{ $photoUrl }}" alt="{{ $item->name }}" class="rounded-3 object-fit-cover" style="width:48px;height:48px;">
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

                      <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this report?');">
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
                    No reports yet. <a href="{{ route('items.create') }}">Create your first report now.</a>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="mt-4 d-flex justify-content-center">
        {{ $items->links('pagination::bootstrap-5') }}
      </div>
    </div>
  </main>

  @include('partials.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>