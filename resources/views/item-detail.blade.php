<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FindIT · Item Details</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary-color: #2563EB;
            --primary-hover: #1D4ED8;
        }

        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto,
                "Helvetica Neue", Arial, sans-serif;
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

        .nav-link.active {
            color: var(--primary-color) !important;
            font-weight: 600;
        }

        .custom-card {
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            background-color: #ffffff;
            overflow: hidden;
        }

        .breadcrumb-item + .breadcrumb-item::before {
            content: "›";
            font-size: 1.1rem;
        }

        .breadcrumb-item a {
            color: #6c757d;
            text-decoration: none;
        }

        .breadcrumb-item a:hover {
            color: var(--primary-color);
        }

        .item-image-wrapper {
            position: relative;
            width: 100%;
            height: 320px;
            background-color: #f8f9fa;
            border-radius: 0.75rem;
            overflow: hidden;
        }

        .item-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-placeholder {
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: #adb5bd;
        }

        .claim-notice {
            background-color: #eff6ff;
            border-left: 4px solid var(--primary-color);
            border-radius: 0.5rem;
        }
    </style>
</head>

<body class="bg-light d-flex flex-column min-vh-100">

    <!-- HEADER / NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm py-3">
        <div class="container">

            <a class="navbar-brand fw-bold d-flex align-items-center gap-2"
               href="/"
               style="color: #2563EB;">
                <i class="bi bi-search"></i> FindIT
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navmenu"
                    aria-controls="navmenu"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navmenu">

                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="/catalog">Lost & Found</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/how-it-works">How It Works</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">

                    @auth
                        <span class="text-secondary small">
                            Hello, {{ auth()->user()->name }}
                        </span>

                        <form action="/logout" method="POST">
                            @csrf
                            <button type="submit"
                                    class="btn btn-outline-secondary btn-sm px-3">
                                Log Out
                            </button>
                        </form>
                    @else
                        <a href="/login"
                           class="btn btn-outline-secondary btn-sm px-3">
                            Log In
                        </a>

                        <a href="/signup"
                           class="btn btn-primary btn-sm px-4 rounded-pill">
                            Sign Up
                        </a>
                    @endauth

                </div>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="flex-grow-1 py-4">
        <div class="container">

            <!-- BREADCRUMB -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="/">
                            <i class="bi bi-house-door me-1"></i>Home
                        </a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="/catalog">Lost & Found</a>
                    </li>

                    <li class="breadcrumb-item active" aria-current="page">
                        Item Details
                    </li>
                </ol>
            </nav>

            <!-- FLASH MESSAGES -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close">
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    {{ session('error') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close">
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Please check the following information:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- ITEM DETAILS -->
            <div class="row g-4">

                <!-- LEFT COLUMN -->
                <div class="col-lg-5">
                    <div class="custom-card p-4 text-center">

                        <!-- LOST / FOUND BADGE -->
                        <div class="d-flex justify-content-between align-items-center mb-3">

                            @if ($item->type === 'found')
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fw-semibold">
                                    <i class="bi bi-check-circle-fill me-1"></i>
                                    Found
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2 rounded-pill fw-semibold">
                                    <i class="bi bi-search me-1"></i>
                                    Lost
                                </span>
                            @endif

                            @if ($item->status === 'resolved')
                                <span class="badge bg-secondary-subtle text-secondary border px-3 py-2 rounded-pill">
                                    Resolved
                                </span>
                            @endif

                        </div>

                        <div class="text-muted small text-start mb-3">
                            <i class="bi bi-calendar3 me-1"></i>
                            Reported on
                            {{ \Carbon\Carbon::parse($item->reported_at)->format('M j, Y') }}
                        </div>

                        <!-- ITEM PHOTO -->
                        <div class="item-image-wrapper mb-3 shadow-sm">

                            @if ($item->photo_path)
                                <img
                                    src="{{ asset('storage/' . $item->photo_path) }}"
                                    alt="{{ $item->name }}"
                                    class="img-fluid">
                            @else
                                <div class="photo-placeholder">
                                    <i class="bi bi-image fs-1 mb-2"></i>
                                    <span class="small">No photo available</span>
                                </div>
                            @endif

                        </div>

                        <!-- DEPOSIT INFORMATION -->
                        <div class="p-3 bg-light rounded-3 text-start border">

                            <div class="d-flex align-items-start gap-2">

                                @if ($item->type === 'found' && $item->is_deposited)
                                    <i class="bi bi-shield-lock-fill text-primary fs-5 mt-1"></i>

                                    <div>
                                        <h6 class="mb-1 fw-bold text-dark small">
                                            Safely Deposited
                                        </h6>

                                        <p class="mb-0 text-muted small">
                                            This item is currently secured at the
                                            <strong>Security Desk</strong>.
                                            Please complete the claim verification
                                            process before pickup.
                                        </p>
                                    </div>

                                @elseif ($item->type === 'found')
                                    <i class="bi bi-person-check-fill text-success fs-5 mt-1"></i>

                                    <div>
                                        <h6 class="mb-1 fw-bold text-dark small">
                                            Held by Finder
                                        </h6>

                                        <p class="mb-0 text-muted small">
                                            This item has been reported as found
                                            but has not been deposited at the
                                            Security Desk. Submit a claim to
                                            verify ownership.
                                        </p>
                                    </div>

                                @else
                                    <i class="bi bi-info-circle-fill text-primary fs-5 mt-1"></i>

                                    <div>
                                        <h6 class="mb-1 fw-bold text-dark small">
                                            Lost Item Report
                                        </h6>

                                        <p class="mb-0 text-muted small">
                                            This item has been reported missing.
                                            If you have found it, please provide
                                            information through the form below.
                                        </p>
                                    </div>
                                @endif

                            </div>
                        </div>

                    </div>
                </div>

                <!-- RIGHT COLUMN -->
                <div class="col-lg-7">

                    <div class="custom-card p-4 h-100 d-flex flex-column justify-content-between">

                        <div>

                            <!-- ITEM NAME -->
                            <h2 class="fw-bold text-dark mb-3">
                                {{ $item->name }}
                            </h2>

                            <!-- ITEM METADATA -->
                            <div class="d-flex flex-wrap gap-3 mb-4 text-secondary small">

                                <div class="d-flex align-items-center gap-1">
                                    <i class="bi bi-tag-fill text-primary"></i>
                                    <span class="fw-semibold">Category:</span>
                                    {{ $item->category }}
                                </div>

                                <div class="d-flex align-items-center gap-1">
                                    <i class="bi bi-geo-alt-fill text-danger"></i>

                                    <span class="fw-semibold">Location:</span>
                                    {{ $item->campus_region }}
                                    ·
                                    {{ $item->campus_location }}
                                </div>

                            </div>

                            <hr class="text-black-50 my-3">

                            <!-- ITEM DESCRIPTION -->
                            <h5 class="fw-bold text-dark mb-3">
                                Item Description
                            </h5>

                            <p class="text-secondary mb-4">
                                {{ $item->description }}
                            </p>

                            <!-- ITEM SPECIFICATIONS -->
                            <div class="row g-3 bg-light p-3 rounded-3 border mb-4">

                                <div class="col-sm-6">
                                    <div class="text-muted small">
                                        Date & Time Reported
                                    </div>

                                    <div class="fw-semibold text-dark small">
                                        {{ \Carbon\Carbon::parse($item->reported_at)->format('F j, Y · H:i') }}
                                        WIB
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="text-muted small">
                                        Item Status
                                    </div>

                                    <div class="fw-semibold text-dark small">
                                        {{ ucfirst($item->status) }}
                                    </div>
                                </div>

                            </div>

                        </div>

                        <div class="text-muted small">
                            <i class="bi bi-info-circle me-1"></i>
                            Please review the item information carefully
                            before submitting your claim.
                        </div>

                    </div>
                </div>

            </div>

            <!-- CLAIM VERIFICATION FORM -->
            <div class="row mt-4">
                <div class="col-12">

                    <div class="custom-card p-4 p-md-5">

                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-patch-check-fill text-primary fs-3"></i>

                            <h3 class="fw-bold mb-0 text-dark">
                                @if ($item->type === 'found')
                                    Claim This Item
                                @else
                                    I Found This Item
                                @endif
                            </h3>
                        </div>

                        <p class="text-muted mb-4">
                            @if ($item->type === 'found')
                                If you believe this item belongs to you,
                                please complete the ownership verification
                                steps below.
                            @else
                                If you have found this missing item,
                                please provide your contact information
                                and details to help its owner.
                            @endif
                        </p>

                        @if ($item->status === 'resolved')

                            <div class="alert alert-secondary mb-0">
                                <i class="bi bi-lock-fill me-2"></i>
                                <strong>Claims Closed.</strong>
                                This item has already been resolved.
                                New submissions are no longer accepted.
                            </div>

                        @else

                            <!-- VERIFICATION NOTICE -->
                            <div class="claim-notice p-3 mb-4">
                                <div class="d-flex gap-2">

                                    <i class="bi bi-exclamation-triangle-fill text-primary fs-5"></i>

                                    <div>
                                        <strong class="text-dark d-block mb-1">
                                            @if ($item->type === 'found')
                                                Ownership Verification Notice
                                            @else
                                                Finder Information Notice
                                            @endif
                                        </strong>

                                        <span class="text-secondary small">
                                            @if ($item->type === 'found')
                                                To prevent fraudulent claims,
                                                provide details that can help
                                                verify that you are the rightful
                                                owner of this item.
                                            @else
                                                Please provide accurate
                                                information about the item
                                                and where you found it.
                                            @endif
                                        </span>
                                    </div>

                                </div>
                            </div>

                            <!-- CLAIM FORM -->
                            <form
                                action="{{ route('claims.store', $item) }}"
                                method="POST"
                                class="mt-3">

                                @csrf

                                <!-- CLAIMER NAME -->
                                <div class="mb-3">

                                    <label for="claimer_name"
                                           class="form-label fw-bold text-dark">
                                        Full Name
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="claimer_name"
                                        id="claimer_name"
                                        class="form-control @error('claimer_name') is-invalid @enderror"
                                        placeholder="Enter your full name"
                                        value="{{ old('claimer_name', auth()->user()->name ?? '') }}"
                                        maxlength="255"
                                        required>

                                    @error('claimer_name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                <!-- CLAIMER CONTACT -->
                                <div class="mb-3">

                                    <label for="claimer_contact"
                                           class="form-label fw-bold text-dark">
                                        Contact Information
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="claimer_contact"
                                        id="claimer_contact"
                                        class="form-control @error('claimer_contact') is-invalid @enderror"
                                        placeholder="Enter your email or phone number"
                                        value="{{ old('claimer_contact') }}"
                                        maxlength="255"
                                        required>

                                    @error('claimer_contact')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                <!-- PROOF OF OWNERSHIP / FINDER INFORMATION -->
                                <div class="mb-3">

                                    <label for="proof_of_ownership"
                                           class="form-label fw-bold text-dark">

                                        @if ($item->type === 'found')
                                            Proof of Ownership
                                        @else
                                            Finding Information
                                        @endif

                                        <span class="text-danger">*</span>

                                    </label>

                                    <div class="p-3 bg-light rounded-3 border mb-3">

                                        <i class="bi bi-question-circle-fill text-primary me-2"></i>

                                        <span class="fw-medium text-dark">
                                            @if ($item->type === 'found')
                                                Describe specific details about
                                                the item that can verify your
                                                ownership.
                                            @else
                                                Describe where and how you found
                                                this item, including any
                                                additional useful information.
                                            @endif
                                        </span>

                                    </div>

                                    <textarea
                                        name="proof_of_ownership"
                                        id="proof_of_ownership"
                                        class="form-control @error('proof_of_ownership') is-invalid @enderror"
                                        rows="4"
                                        minlength="10"
                                        maxlength="2000"
                                        placeholder="Enter your information here..."
                                        required>{{ old('proof_of_ownership') }}</textarea>

                                    @error('proof_of_ownership')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    <div class="form-text mt-2 text-muted">
                                        <i class="bi bi-shield-check text-success me-1"></i>
                                        Your information will be reviewed
                                        before further action is taken.
                                    </div>

                                </div>

                                <!-- ACTION BUTTONS -->
                                <div class="d-flex flex-column flex-sm-row gap-3 pt-2">

                                    <button type="submit"
                                            class="btn btn-primary px-4 py-2 rounded-3 fw-semibold">

                                        <i class="bi bi-send-fill me-2"></i>

                                        @if ($item->type === 'found')
                                            Submit Claim
                                        @else
                                            Submit Information
                                        @endif

                                    </button>

                                    <a href="/catalog"
                                       class="btn btn-outline-secondary px-4 py-2 rounded-3">
                                        <i class="bi bi-arrow-left me-2"></i>
                                        Back to Directory
                                    </a>

                                </div>

                            </form>

                        @endif

                    </div>
                </div>
            </div>

            <!-- BACK TO DIRECTORY -->
            <div class="mt-4 pt-2">
                <a href="/catalog"
                   class="text-decoration-none text-secondary fw-semibold d-inline-flex align-items-center gap-2">

                    <i class="bi bi-arrow-left"></i>
                    Back to Directory

                </a>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-top py-4 mt-auto">

        <div class="container text-center text-muted small">

            <p class="mb-1">
                &copy; 2026 FindIT · Campus Lost & Found Platform.
                All rights reserved.
            </p>

            <p class="mb-0">
                Connecting students and helping lost belongings
                find their way back home.
            </p>

        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
```