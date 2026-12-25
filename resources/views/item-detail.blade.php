<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FindIT · Item Details</title>

  <!-- Bootstrap 5.3.3 CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

  <!-- Bootstrap Icons 1.11.3 -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <!-- Custom Styles for FindIT -->
  <style>
    /* Color Palette & Custom Variable Definitions */
    :root {
      --primary-color: #2563EB;
      --primary-hover: #1D4ED8;
    }

    body {
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    /* Custom Primary Buttons */
    .btn-primary {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
    }

    .btn-primary:hover,
    .btn-primary:focus {
      background-color: var(--primary-hover);
      border-color: var(--primary-hover);
    }

    /* Active link in Navbar */
    .nav-link.active {
      color: var(--primary-color) !important;
      font-weight: 600;
    }

    /* Card Styling */
    .custom-card {
      border: 1px solid rgba(0, 0, 0, 0.08);
      border-radius: 1rem; /* Rounded corners */
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03); /* Subtle shadow */
      background-color: #ffffff;
      overflow: hidden;
    }

    /* Breadcrumb Customization */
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

    /* Item Image Aspect Ratio & Frame */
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

    /* Claim Card Alert Callout Styling */
    .claim-notice {
      background-color: #eff6ff;
      border-left: 4px solid var(--primary-color);
      border-radius: 0.5rem;
    }
  </style>
</head>

<body class="bg-light d-flex flex-column min-vh-100">

  <!-- ================= HEADER / NAVBAR ================= -->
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
          <li class="nav-item">
            <a class="nav-link" href="/about">About</a>
          </li>
        </ul>

        <div class="d-flex align-items-center gap-2">
          <a href="/login" class="btn btn-outline-secondary btn-sm px-3">Log In</a>
          <a href="/signup" class="btn btn-primary btn-sm px-4 rounded-pill">Sign Up</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- ================= MAIN CONTENT ================= -->
  <main class="flex-grow-1 py-4">
    <div class="container">

      <!-- SECTION: Breadcrumb Navigation -->
      <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="/"><i class="bi bi-house-door me-1"></i>Home</a></li>
          <li class="breadcrumb-item"><a href="/catalog">Lost & Found</a></li>
          <li class="breadcrumb-item active" aria-current="page">Item Details</li>
        </ol>
      </nav>

      <!-- SECTION: Two-Column Item Details Layout -->
      <div class="row g-4">

        <!-- COLUMN 1: Left Side - Image, Badge & Custody Status -->
        <div class="col-lg-5">
          <div class="custom-card p-4 text-center">
            
            <!-- Found Badge & Deposited Info -->
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fw-semibold">
                <i class="bi bi-check-circle-fill me-1"></i> Found
              </span>
              <span class="text-muted small">
                <i class="bi bi-calendar3 me-1"></i> Found on Oct 8, 2026
              </span>
            </div>

            <!-- Item Photo Container -->
            <div class="item-image-wrapper mb-3 shadow-sm">
              <img src="https://images.unsplash.com/photo-1578632767115-351597cf2477?auto=format&fit=crop&q=80&w=800" 
                   alt="Student ID Card with Navy Lanyard" 
                   class="img-fluid">
            </div>

            <!-- Custody & Security Information Banner -->
            <div class="p-3 bg-light rounded-3 text-start border">
              <div class="d-flex align-items-start gap-2">
                <i class="bi bi-shield-lock-fill text-primary fs-5 mt-1"></i>
                <div>
                  <h6 class="mb-1 fw-bold text-dark small">Safely Deposited</h6>
                  <p class="mb-0 text-muted small">
                    This item is currently secured at the <strong>Security Desk</strong>. Please present your claim verification upon pickup.
                  </p>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- COLUMN 2: Right Side - Item Specifications & Description -->
        <div class="col-lg-7">
          <div class="custom-card p-4 h-100 d-flex flex-column justify-between">
            <div>
              <!-- Item Title -->
              <h2 class="fw-bold text-dark mb-3">Student ID Card with Navy Lanyard</h2>
              
              <!-- Quick Metadata Badges -->
              <div class="d-flex flex-wrap gap-3 mb-4 text-secondary small">
                <div class="d-flex align-items-center gap-1">
                  <i class="bi bi-tag-fill text-primary"></i>
                  <span class="fw-medium">Category:</span> ID Cards & Documents
                </div>
                <div class="d-flex align-items-center gap-1">
                  <i class="bi bi-geo-alt-fill text-danger"></i>
                  <span class="fw-medium">Location:</span> Anggrek Campus · LKC Desk
                </div>
              </div>

              <hr class="text-black-50 my-3">

              <!-- Physical Description Section -->
              <h5 class="fw-bold text-dark mb-3">Item Description</h5>
              <p class="text-secondary leading-relaxed mb-4">
                A standard university student ID card attached to a dark navy blue lanyard. The card is enclosed in a clear plastic protective holder. There are a couple of small laptop-style decorative stickers attached to the back of the holder. The item was discovered on one of the individual study desks near the silent reading zone.
              </p>

              <!-- Specification List Grid -->
              <div class="row g-3 bg-light p-3 rounded-3 border mb-4">
                <div class="col-sm-6">
                  <div class="text-muted small">Date & Time Reported</div>
                  <div class="fw-semibold text-dark small">October 8, 2026 · 14:15 WIB</div>
                </div>
                <div class="col-sm-6">
                  <div class="text-muted small">Finder / Reporter</div>
                  <div class="fw-semibold text-dark small">Security Staff (Verified)</div>
                </div>
              </div>
            </div>

            <!-- Helpful Notice -->
            <div class="text-muted small">
              <i class="bi bi-info-circle me-1"></i> Please check the verification form below to claim ownership of this item.
            </div>
          </div>
        </div>

      </div>

      <!-- SECTION: Claim & Verification Form Card -->
      <div class="row mt-4">
        <div class="col-12">
          <div class="custom-card p-4 p-md-5">
            <div class="d-flex align-items-center gap-2 mb-2">
              <i class="bi bi-patch-check-fill text-primary fs-3"></i>
              <h3 class="fw-bold mb-0 text-dark">Claim This Item</h3>
            </div>
            <p class="text-muted mb-4">
              If you believe this item belongs to you, please complete the ownership verification steps below.
            </p>

            <!-- Verification Notice Box -->
            <div class="claim-notice p-3 mb-4">
              <div class="d-flex gap-2">
                <i class="bi bi-exclamation-triangle-fill text-primary fs-5"></i>
                <div>
                  <strong class="text-dark d-block mb-1">Ownership Verification Notice</strong>
                  <span class="text-secondary small">
                    To prevent fraudulent claims, please provide proof of ownership. You must specify details that only the true owner would know.
                  </span>
                </div>
              </div>
            </div>

            <!-- Claim Form -->
            <form onsubmit="event.preventDefault();" class="mt-3">
              <!-- Question Label & Hint -->
              <div class="mb-3">
                <label for="proofOfOwnership" class="form-label fw-bold text-dark">
                  Verification Question
                </label>
                <div class="p-3 bg-light rounded-3 border mb-3">
                  <i class="bi bi-question-circle-fill text-primary me-2"></i>
                  <span class="fw-medium text-dark">
                    Specify the last 3 digits of the Student ID number or describe the sticker details on the card holder.
                  </span>
                </div>

                <label for="proofOfOwnershipInput" class="form-label fw-semibold text-dark small">
                  Proof of Ownership <span class="text-danger">*</span>
                </label>
                <textarea 
                  class="form-control" 
                  id="proofOfOwnershipInput" 
                  rows="3" 
                  placeholder="Enter your answer here... (e.g., Last 3 digits are 482, stickers feature a blue cat and a space shuttle)"
                  required></textarea>
                <div class="form-text mt-2 text-muted">
                  <i class="bi bi-shield-check text-success me-1"></i> Your information will be reviewed by the desk administrator before the item is released to you.
                </div>
              </div>

              <!-- Action Buttons -->
              <div class="d-flex flex-column flex-sm-row gap-3 pt-2">
                <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 font-semibold">
                  <i class="bi bi-send-fill me-2"></i>Submit Claim & Contact Finder
                </button>
                <button type="button" class="btn btn-outline-secondary px-4 py-2 rounded-3">
                  <i class="bi bi-headset me-2"></i>Ask Helpdesk
                </button>
              </div>
            </form>

          </div>
        </div>
      </div>

      <!-- SECTION: Back to Directory Navigation Link -->
      <div class="mt-4 pt-2">
        <a href="/catalog" class="text-decoration-none text-secondary fw-semibold d-inline-flex align-items-center gap-2 hover-primary">
          <i class="bi bi-arrow-left"></i> Back to Directory
        </a>
      </div>

    </div>
  </main>

  <!-- ================= FOOTER ================= -->
  <footer class="bg-white border-top py-4 mt-auto">
    <div class="container text-center text-muted small">
      <p class="mb-1">
        &copy; 2026 FindIT · Campus Lost & Found Platform. All rights reserved.
      </p>
      <p class="mb-0">
        Connecting students and helping lost belongings find their way back home.
      </p>
    </div>
  </footer>

  <!-- Bootstrap 5.3.3 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>