<?php
require_once __DIR__ . "/config/db.php";
require_once __DIR__ . "/includes/helpers.php";

// Summary counts
$counts = ["total" => 0, "lost" => 0, "found" => 0, "open" => 0];
$statRes = $conn->query("
    SELECT
        COUNT(*) AS total,
        SUM(report_type = 'Lost') AS lost,
        SUM(report_type = 'Found') AS found,
        SUM(status = 'Open') AS open_cnt
    FROM items
");
if ($statRes && $row = $statRes->fetch_assoc()) {
    $counts["total"] = (int)$row["total"];
    $counts["lost"]  = (int)$row["lost"];
    $counts["found"] = (int)$row["found"];
    $counts["open"]  = (int)$row["open_cnt"];
}

// Filters
$search = clean_input($_GET["q"] ?? "");
$typeFilter = clean_input($_GET["type"] ?? "");
$statusFilter = clean_input($_GET["status"] ?? "");

$where = [];
$params = [];
$types = "";

if ($search !== "") {
    $where[] = "(item_title LIKE ? OR ref_id LIKE ? OR location LIKE ? OR reporter_name LIKE ?)";
    $like = "%" . $search . "%";
    array_push($params, $like, $like, $like, $like);
    $types .= "ssss";
}

if (in_array($typeFilter, ["Lost", "Found"], true)) {
    $where[] = "report_type = ?";
    $params[] = $typeFilter;
    $types .= "s";
}

if (in_array($statusFilter, ["Open", "Claimed", "Resolved"], true)) {
    $where[] = "status = ?";
    $params[] = $statusFilter;
    $types .= "s";
}

$sql = "SELECT * FROM items";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$pageTitle = "Registry | FindBack Lost & Found";
$activePage = "records";
require_once __DIR__ . "/includes/header.php";
?>

<main class="container py-5" style="max-width: 1140px;">
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
      <p class="hero-eyebrow mb-1">Database Records</p>
      <h1 class="h3 fw-semibold mb-0">Lost &amp; Found Registry</h1>
    </div>
    <a href="./index.php" class="btn btn-accent">+ New Report</a>
  </div>

  <!-- Summary KPI Row -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="small text-muted">Total Reports</div>
        <div class="fs-3 fw-bold"><?php echo $counts["total"]; ?></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="small text-muted">Lost Items</div>
        <div class="fs-3 fw-bold text-danger"><?php echo $counts["lost"]; ?></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="small text-muted">Found Items</div>
        <div class="fs-3 fw-bold text-success"><?php echo $counts["found"]; ?></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="small text-muted">Open Cases</div>
        <div class="fs-3 fw-bold" style="color: var(--accent);"><?php echo $counts["open"]; ?></div>
      </div>
    </div>
  </div>

  <!-- Filter Bar -->
  <form method="GET" action="./records.php" class="card-shell p-3 mb-4">
    <div class="row g-2 align-items-center">
      <div class="col-md-5">
        <input type="text" name="q" class="form-control form-control-sm" placeholder="Search item, ref ID, location, or reporter..." value="<?php echo e($search); ?>" />
      </div>
      <div class="col-6 col-md-2">
        <select name="type" class="form-select form-select-sm">
          <option value="">All Types</option>
          <option value="Lost" <?php echo $typeFilter === "Lost" ? "selected" : ""; ?>>Lost</option>
          <option value="Found" <?php echo $typeFilter === "Found" ? "selected" : ""; ?>>Found</option>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <select name="status" class="form-select form-select-sm">
          <option value="">All Status</option>
          <option value="Open" <?php echo $statusFilter === "Open" ? "selected" : ""; ?>>Open</option>
          <option value="Claimed" <?php echo $statusFilter === "Claimed" ? "selected" : ""; ?>>Claimed</option>
          <option value="Resolved" <?php echo $statusFilter === "Resolved" ? "selected" : ""; ?>>Resolved</option>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-accent btn-sm w-100 py-2">Filter</button>
        <a href="./records.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-2">Clear</a>
      </div>
    </div>
  </form>

  <!-- Records Table -->
  <div class="card-shell p-3 p-md-4">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr class="text-muted small text-uppercase">
            <th>Ref ID</th>
            <th>Type</th>
            <th>Item &amp; Location</th>
            <th>Features</th>
            <th>Reported By</th>
            <th>File</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td>
                  <div class="fw-semibold" style="color: var(--accent);"><?php echo e($row["ref_id"]); ?></div>
                  <div class="small text-muted"><?php echo e(date("d M Y", strtotime($row["item_date"]))); ?></div>
                </td>
                <td>
                  <span class="badge rounded-pill <?php echo $row["report_type"] === "Lost" ? "badge-lost" : "badge-found"; ?> px-3 py-2">
                    <?php echo e($row["report_type"]); ?>
                  </span>
                </td>
                <td>
                  <div class="fw-medium"><?php echo e($row["item_title"]); ?></div>
                  <div class="small text-muted"><?php echo e($row["category"]); ?> · <?php echo e($row["location"]); ?></div>
                </td>
                <td class="small" style="max-width: 210px;"><?php echo e($row["features"]); ?></td>
                <td class="small">
                  <div class="fw-medium"><?php echo e($row["reporter_name"]); ?></div>
                  <div class="text-muted"><?php echo e($row["phone"]); ?></div>
                </td>
                <td class="small">
                  <?php if (!empty($row["photo_path"])): ?>
                    <a href="./<?php echo e($row["photo_path"]); ?>" target="_blank" style="color: var(--accent);">View ↗</a>
                  <?php else: ?>
                    <span class="text-muted">—</span>
                  <?php endif; ?>
                </td>
                <td>
                  <form method="POST" action="./update_status.php" class="d-flex gap-1">
                    <input type="hidden" name="id" value="<?php echo (int)$row["id"]; ?>" />
                    <select name="status" class="form-select form-select-sm py-1 px-2" style="min-width: 105px;" onchange="this.form.submit()">
                      <option value="Open" <?php echo $row["status"] === "Open" ? "selected" : ""; ?>>Open</option>
                      <option value="Claimed" <?php echo $row["status"] === "Claimed" ? "selected" : ""; ?>>Claimed</option>
                      <option value="Resolved" <?php echo $row["status"] === "Resolved" ? "selected" : ""; ?>>Resolved</option>
                    </select>
                  </form>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center text-muted py-4">No lost or found reports match your search.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<?php
$stmt->close();
$conn->close();
require_once __DIR__ . "/includes/footer.php";
?>
