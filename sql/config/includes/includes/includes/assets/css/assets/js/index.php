<?php
require_once __DIR__ . "/includes/helpers.php";
$pageTitle = "FindBack | Lost & Found Item Registration";
$activePage = "form";
require_once __DIR__ . "/includes/header.php";
?>

<header class="container py-5 text-center" style="max-width: 780px;">
  <p class="hero-eyebrow mb-3">Campus Lost &amp; Found Desk</p>
  <h1 class="hero-title mb-3">Reuniting people with <em>what matters.</em></h1>
  <p class="text-muted fs-5 mb-4">
    Report a lost belonging or log a found item in seconds. Add identifying tags, upload a photo, and receive a trackable reference receipt.
  </p>
  <div class="d-flex justify-content-center gap-4 text-muted small">
    <span>✦ Fast Searchable Registry</span>
    <span>↗ Instant Reference Receipt</span>
  </div>
</header>

<main class="container pb-4" style="max-width: 900px;">
  <div class="card-shell p-4 p-md-5">
    <div class="pb-4 border-bottom">
      <p class="hero-eyebrow mb-1">Item Report</p>
      <h2 class="h3 fw-semibold mb-1">Lost &amp; found registration</h2>
      <p class="text-muted small mb-0">Complete all required fields to log your item. * Required fields</p>
    </div>

    <form id="lostFoundForm" action="./submit.php" method="POST" enctype="multipart/form-data" novalidate>
      <!-- Section 01 -->
      <div class="section-block">
        <div class="d-flex align-items-baseline gap-3 mb-3">
          <span class="step-num">01</span>
          <div>
            <h3 class="h5 fw-semibold mb-0">Report type &amp; item details</h3>
            <p class="text-muted small mb-0">Let us know whether you lost or found this item.</p>
          </div>
        </div>

        <div class="type-toggle mb-3">
          <div>
            <input type="radio" id="type_lost" name="report_type" value="Lost" />
            <label for="type_lost" class="w-100">
              <div class="fw-semibold">I Lost an Item</div>
              <div class="small text-muted">Post a missing belonging report</div>
            </label>
          </div>
          <div>
            <input type="radio" id="type_found" name="report_type" value="Found" />
            <label for="type_found" class="w-100">
              <div class="fw-semibold">I Found an Item</div>
              <div class="small text-muted">Log an item turned in or found</div>
            </label>
          </div>
        </div>
        <div class="error-msg mb-3" id="err_report_type">Please choose whether this item is Lost or Found.</div>

        <div class="row g-3">
          <div class="col-md-6">
            <label for="item_title" class="form-label fw-medium">Item name / title *</label>
            <input type="text" class="form-control" id="item_title" name="item_title" placeholder="e.g. Black Leather Wallet, AirPods Pro" required />
            <div class="error-msg" id="err_item_title">Please enter the item name.</div>
          </div>
          <div class="col-md-6">
            <label for="category" class="form-label fw-medium">Category *</label>
            <select class="form-select" id="category" name="category" required>
              <option value="">Choose category</option>
              <option value="Electronics">Electronics (Phone, Laptop, Earbuds)</option>
              <option value="ID & Documents">ID Cards &amp; Documents</option>
              <option value="Wallets & Keys">Wallets, Purses &amp; Keys</option>
              <option value="Bags & Apparel">Bags, Jackets &amp; Apparel</option>
              <option value="Books & Stationery">Books, Notes &amp; Stationery</option>
              <option value="Bottles & Accessories">Bottles, Glasses &amp; Accessories</option>
              <option value="Other">Other</option>
            </select>
            <div class="error-msg" id="err_category">Please select a category.</div>
          </div>
          <div class="col-md-4">
            <label for="item_date" class="form-label fw-medium">Date lost / found *</label>
            <input type="date" class="form-control" id="item_date" name="item_date" required />
            <div class="error-msg" id="err_item_date">Please select the date.</div>
          </div>
          <div class="col-md-8">
            <label for="location" class="form-label fw-medium">Exact location *</label>
            <input type="text" class="form-control" id="location" name="location" placeholder="e.g. Library 2nd Floor, Canteen Table 4, Main Block" required />
            <div class="error-msg" id="err_location">Please enter where the item was lost or found.</div>
          </div>
        </div>
      </div>

      <!-- Section 02 -->
      <div class="section-block">
        <div class="d-flex align-items-baseline gap-3 mb-3">
          <span class="step-num">02</span>
          <div>
            <h3 class="h5 fw-semibold mb-0">Identifying features</h3>
            <p class="text-muted small mb-0">Select at least one tag that helps verify ownership. *</p>
          </div>
        </div>

        <div class="pill-grid mb-2">
          <div class="pill-option">
            <input type="checkbox" id="chk_brand" name="features[]" value="Brand Logo Visible" />
            <label for="chk_brand">Brand Logo Visible</label>
          </div>
          <div class="pill-option">
            <input type="checkbox" id="chk_sticker" name="features[]" value="Sticker / Decal" />
            <label for="chk_sticker">Sticker / Decal</label>
          </div>
          <div class="pill-option">
            <input type="checkbox" id="chk_scratch" name="features[]" value="Scratches / Wear" />
            <label for="chk_scratch">Scratches / Wear</label>
          </div>
          <div class="pill-option">
            <input type="checkbox" id="chk_case" name="features[]" value="Protective Case / Cover" />
            <label for="chk_case">Protective Case / Cover</label>
          </div>
          <div class="pill-option">
            <input type="checkbox" id="chk_nametag" name="features[]" value="Name Tag / Label" />
            <label for="chk_nametag">Name Tag / Label</label>
          </div>
          <div class="pill-option">
            <input type="checkbox" id="chk_other" name="features[]" value="Other" />
            <label for="chk_other">Other</label>
          </div>
        </div>
        <div class="error-msg" id="err_features">Please select at least one identifying feature.</div>

        <div id="otherFeatureWrap" class="mt-3" style="display:none;">
          <label for="other_feature" class="form-label fw-medium">Describe other identifying mark *</label>
          <input type="text" class="form-control" id="other_feature" name="other_feature" placeholder="e.g. Keychain charm, engraved initials" />
          <div class="error-msg" id="err_other_feature">Please specify the identifying mark.</div>
        </div>

        <div class="mt-3">
          <div class="d-flex justify-content-between">
            <label for="description" class="form-label fw-medium">Additional description (optional)</label>
            <span class="text-muted small"><span id="charCount">0</span> / 500</span>
          </div>
          <textarea class="form-control" id="description" name="description" rows="3" maxlength="500" placeholder="Color, contents inside, serial hints, or best time to contact..."></textarea>
        </div>
      </div>

      <!-- Section 03 -->
      <div class="section-block">
        <div class="d-flex align-items-baseline gap-3 mb-3">
          <span class="step-num">03</span>
          <div>
            <h3 class="h5 fw-semibold mb-0">Your contact information</h3>
            <p class="text-muted small mb-0">So the owner or desk coordinator can reach you securely.</p>
          </div>
        </div>

        <div class="row g-3">
          <div class="col-md-6">
            <label for="reporter_name" class="form-label fw-medium">Full name *</label>
            <input type="text" class="form-control" id="reporter_name" name="reporter_name" placeholder="Your full name" required />
            <div class="error-msg" id="err_reporter_name">Please enter your full name.</div>
          </div>
          <div class="col-md-6">
            <label for="reporter_id" class="form-label fw-medium">USN / Staff ID *</label>
            <input type="text" class="form-control" id="reporter_id" name="reporter_id" placeholder="e.g. 1CR23CS001" required />
            <div class="error-msg" id="err_reporter_id">Please enter your ID number.</div>
          </div>
          <div class="col-md-6">
            <label for="email" class="form-label fw-medium">Email address *</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required />
            <div class="error-msg" id="err_email">Enter a valid email address.</div>
          </div>
          <div class="col-md-6">
            <label for="phone" class="form-label fw-medium">Phone number *</label>
            <input type="tel" class="form-control" id="phone" name="phone" placeholder="10-digit mobile number" required />
            <div class="error-msg" id="err_phone">Enter a valid 10-digit phone number.</div>
          </div>
        </div>
      </div>

      <!-- Section 04 -->
      <div class="section-block">
        <div class="d-flex align-items-baseline gap-3 mb-3">
          <span class="step-num">04</span>
          <div>
            <h3 class="h5 fw-semibold mb-0">Attach item photo or proof</h3>
            <p class="text-muted small mb-0">Optional — JPG, PNG, WEBP, or PDF, maximum size 2 MB.</p>
          </div>
        </div>

        <div class="dropzone" id="dropzone">
          <div class="fw-semibold mb-1">↑ Choose a photo or drag it here</div>
          <div class="text-muted small mb-2" id="fileStatus">JPG, PNG, WEBP, or PDF (max 2 MB)</div>
          <input type="file" id="item_photo" name="item_photo" accept=".jpg,.jpeg,.png,.webp,.pdf" class="d-none" />
          <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" id="browseBtn">Browse files</button>
          <div id="photoPreviewWrap"></div>
        </div>
        <div class="error-msg" id="err_photo">Please upload a valid JPG, PNG, WEBP, or PDF under 2 MB.</div>

        <div class="form-check mt-4">
          <input class="form-check-input" type="checkbox" id="consent" name="consent" value="1" required />
          <label class="form-check-label small" for="consent">
            I confirm these details are accurate and agree to list this report on the Lost &amp; Found registry. *
          </label>
          <div class="error-msg" id="err_consent">Please confirm before submitting.</div>
        </div>
      </div>

      <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 gap-3">
        <span class="text-muted small">A trackable reference ID will be generated immediately.</span>
        <button type="submit" class="btn btn-accent">Submit report ↗</button>
      </div>
    </form>
  </div>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
