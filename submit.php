<?php
require_once __DIR__ . "/config/db.php";
require_once __DIR__ . "/includes/helpers.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ./index.php");
    exit;
}

if (!isset($_POST["consent"])) {
    http_response_code(400);
    echo "<h3>Submission Error:</h3><p>Please confirm consent before submitting.</p><a href='./index.php'>Go back</a>";
    exit;
}

$report_type   = clean_input($_POST["report_type"] ?? "");
$item_title    = clean_input($_POST["item_title"] ?? "");
$category      = clean_input($_POST["category"] ?? "");
$item_date     = clean_input($_POST["item_date"] ?? "");
$location      = clean_input($_POST["location"] ?? "");
$other_feature = clean_input($_POST["other_feature"] ?? "");
$description   = clean_input($_POST["description"] ?? "");
$reporter_name = clean_input($_POST["reporter_name"] ?? "");
$reporter_id   = clean_input($_POST["reporter_id"] ?? "");
$email         = clean_input($_POST["email"] ?? "");
$phone         = preg_replace('/\D/', '', $_POST["phone"] ?? "");
$featuresArr   = $_POST["features"] ?? [];

$errors = [];
if (!in_array($report_type, ["Lost", "Found"], true)) $errors[] = "Report type must be Lost or Found.";
if ($item_title === "") $errors[] = "Item name is required.";
if ($category === "") $errors[] = "Category is required.";
if ($item_date === "") $errors[] = "Date is required.";
if ($location === "") $errors[] = "Location is required.";
if (!is_array($featuresArr) || count($featuresArr) === 0) $errors[] = "Select at least one identifying feature.";
if ($reporter_name === "") $errors[] = "Your name is required.";
if ($reporter_id === "") $errors[] = "Your USN / Staff ID is required.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email address is required.";
if (strlen($phone) !== 10) $errors[] = "Valid 10-digit phone number is required.";

$upload = handle_item_upload("item_photo", __DIR__ . "/uploads");
if (!$upload["ok"]) {
    $errors[] = $upload["error"];
}

if (!empty($errors)) {
    http_response_code(400);
    $pageTitle = "Submission Errors | FindBack";
    $activePage = "form";
    require_once __DIR__ . "/includes/header.php";
    echo '<main class="container py-5" style="max-width: 720px;"><div class="card-shell p-4 p-md-5">';
    echo '<h2 class="h4 text-danger mb-3">Please fix the following errors:</h2><ul class="mb-4">';
    foreach ($errors as $err) {
        echo '<li>' . e($err) . '</li>';
    }
    echo '</ul><a href="./index.php" class="btn btn-accent">← Back to form</a></div></main>';
    require_once __DIR__ . "/includes/footer.php";
    exit;
}

$features = implode(", ", array_map("clean_input", $featuresArr));
$ref_id = generate_ref_id();
$photo_path = $upload["path"];
$photo_original_name = $upload["original_name"];

$stmt = $conn->prepare("
    INSERT INTO items
    (ref_id, report_type, item_title, category, item_date, location, features, other_feature, description, reporter_name, reporter_id, email, phone, photo_path, photo_original_name)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "sssssssssssssss",
    $ref_id, $report_type, $item_title, $category, $item_date, $location,
    $features, $other_feature, $description, $reporter_name, $reporter_id,
    $email, $phone, $photo_path, $photo_original_name
);

if (!$stmt->execute()) {
    die("Error saving item report: " . $stmt->error);
}

$stmt->close();
$conn->close();

$pageTitle = "Report Logged | FindBack";
$activePage = "form";
require_once __DIR__ . "/includes/header.php";
?>

<main class="container py-5" style="max-width: 800px;">
  <div class="card-shell p-4 p-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 pb-4 border-bottom">
      <div>
        <span class="badge rounded-pill <?php echo $report_type === 'Lost' ? 'badge-lost' : 'badge-found'; ?> px-3 py-2 mb-2">
          <?php echo e($report_type); ?> Report Logged
        </span>
        <h1 class="h2 fw-semibold mb-1"><?php echo e($item_title); ?></h1>
        <p class="text-muted mb-0">Keep this reference ID to check or update the status at the Lost &amp; Found desk.</p>
      </div>
      <div class="text-md-end">
        <div class="small text-muted">REFERENCE ID</div>
        <div class="fs-4 fw-bold" style="color: var(--accent);"><?php echo e($ref_id); ?></div>
      </div>
    </div>

    <div class="row g-3 py-4 border-bottom">
      <div class="col-sm-6">
        <div class="small text-muted">Category</div>
        <div class="fw-medium"><?php echo e($category); ?></div>
      </div>
      <div class="col-sm-6">
        <div class="small text-muted">Date <?php echo e($report_type); ?></div>
        <div class="fw-medium"><?php echo e(date("d M Y", strtotime($item_date))); ?></div>
      </div>
      <div class="col-12">
        <div class="small text-muted">Location</div>
        <div class="fw-medium"><?php echo e($location); ?></div>
      </div>
      <div class="col-12">
        <div class="small text-muted">Identifying Features</div>
        <div class="mt-1 d-flex flex-wrap gap-2">
          <?php foreach ($featuresArr as $f): ?>
            <span class="badge rounded-pill border text-dark bg-light px-3 py-2 fw-medium"><?php echo e($f); ?></span>
          <?php endforeach; ?>
        </div>
      </div>
      <?php if ($other_feature !== ""): ?>
        <div class="col-12">
          <div class="small text-muted">Other Feature</div>
          <div class="fw-medium"><?php echo e($other_feature); ?></div>
        </div>
      <?php endif; ?>
      <?php if ($description !== ""): ?>
        <div class="col-12">
          <div class="small text-muted">Description</div>
          <div class="fw-medium"><?php echo nl2br(e($description)); ?></div>
        </div>
      <?php endif; ?>
      <div class="col-sm-6">
        <div class="small text-muted">Reported By</div>
        <div class="fw-medium"><?php echo e($reporter_name); ?> (<?php echo e($reporter_id); ?>)</div>
      </div>
      <div class="col-sm-6">
        <div class="small text-muted">Contact</div>
        <div class="fw-medium"><?php echo e($phone); ?> · <?php echo e($email); ?></div>
      </div>
      <div class="col-12">
        <div class="small text-muted">Attachment</div>
        <?php if ($photo_path !== ""): ?>
          <a href="./<?php echo e($photo_path); ?>" target="_blank" class="fw-medium" style="color: var(--accent);">
            View <?php echo e($photo_original_name); ?> ↗
          </a>
        <?php else: ?>
          <div class="text-muted">None uploaded</div>
        <?php endif; ?>
      </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center pt-4 gap-2 no-print">
      <a href="./index.php" class="btn btn-outline-secondary rounded-pill px-4">Report another item</a>
      <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-dark rounded-pill px-4">Print Receipt</button>
        <a href="./records.php" class="btn btn-accent">View All Items →</a>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
