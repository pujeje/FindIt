<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FindIT · Edit Report</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

  @include('partials.navbar')

  <main class="flex-grow-1 py-4">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="text-center my-4">
            <h1 class="fw-bold mb-1">Edit Report</h1>
            <p class="text-muted mb-0">Update your report details</p>
          </div>

          @if ($errors->any())
            <div class="alert alert-danger rounded-3 shadow-sm">
              <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          @php
            $selectedType = old('type', $item->type);
            $categories = ['Accessories', 'Clothing', 'Documents', 'Electronics', 'Others'];
            $regions = ['Anggrek', 'Syahdan & Kijang', 'Alam Sutera', 'Bandung', 'Malang', 'Bekasi', 'Senayan', 'Semarang', 'Alam Sutera ASO/BASE', 'Medan'];
            $locations = ['LKC', 'Library', 'Classroom', 'Student Lounge', 'Main Lobby', 'Cafeteria', 'Atrium', 'Student Corner Lt 4', 'Parking Area', 'Others'];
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

          <div class="card border-0 shadow-sm rounded-4 mb-5">
            <div class="card-body p-4 p-md-5">
              <form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="btn-group w-100 mb-4" role="group">
                  <input type="radio" class="btn-check" name="type" id="typeLost" value="lost" @checked($selectedType === 'lost')>
                  <label class="btn btn-outline-primary py-2" for="typeLost">Lost Item</label>

                  <input type="radio" class="btn-check" name="type" id="typeFound" value="found" @checked($selectedType === 'found')>
                  <label class="btn btn-outline-primary py-2" for="typeFound">Found Item</label>
                </div>

                <div class="mb-3">
                  <label for="name" class="form-label fw-semibold">Item Name</label>
                  <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $item->name) }}" required>
                </div>

                <div class="mb-3">
                  <label for="category" class="form-label fw-semibold">Category</label>
                  <select class="form-select" id="category" name="category" required>
                    @foreach ($categories as $category)
                      <option value="{{ $category }}" @selected(old('category', $item->category) === $category)>{{ $category }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="campus_region" class="form-label fw-semibold">Campus Region</label>
                    <select class="form-select" id="campus_region" name="campus_region" required>
                      @foreach ($regions as $region)
                        <option value="{{ $region }}" @selected(old('campus_region', $item->campus_region) === $region)>{{ $region }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="campus_location" class="form-label fw-semibold">Campus Location</label>
                    <select class="form-select" id="campus_location" name="campus_location" required>
                      @foreach ($locations as $location)
                        <option value="{{ $location }}" @selected(old('campus_location', $item->campus_location) === $location)>{{ $location }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>

                <div class="mb-3">
                  <label for="reported_at" class="form-label fw-semibold">Date &amp; Approximate Time</label>
                  <input type="datetime-local" class="form-control" id="reported_at" name="reported_at"
                         value="{{ old('reported_at', optional($item->reported_at)->format('Y-m-d\TH:i')) }}" required>
                </div>

                <div class="mb-3">
                  <label for="photo" class="form-label fw-semibold">Replace Photo (optional)</label>
                  @if ($photoUrl)
                    <div class="mb-2">
                      <img src="{{ $photoUrl }}" alt="{{ $item->name }}" class="rounded-3 border object-fit-cover" style="height:120px;">
                    </div>
                  @endif
                  <input class="form-control" type="file" id="photo" name="photo" accept="image/png,image/jpeg,image/webp">
                </div>

                <div class="mb-3">
                  <label for="description" class="form-label fw-semibold">Item Description</label>
                  <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $item->description) }}</textarea>
                </div>

                <div class="form-check mb-4">
                  <input class="form-check-input" type="checkbox" id="is_deposited" name="is_deposited" value="1"
                         @checked(old('is_deposited', $item->is_deposited))>
                  <label class="form-check-label" for="is_deposited">
                    I have deposited this item at Campus Security / Reception Desk
                  </label>
                </div>

                <div class="d-flex gap-2">
                  <a href="{{ route('items.manage') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                  <button type="submit" class="btn btn-primary flex-grow-1 fw-semibold">Save Changes</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  @include('partials.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>