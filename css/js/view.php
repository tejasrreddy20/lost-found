<?php
require_once "db.php";

$filter = $_GET["type"] ?? "All";
if ($filter === "Lost" || $filter === "Found") {
    $stmt = $conn->prepare("SELECT * FROM items WHERE report_type = ? ORDER BY reported_at DESC");
    $stmt->bind_param("s", $filter);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $filter = "All";
    $result = $conn->query("SELECT * FROM items ORDER BY reported_at DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reported Items | FindBack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-slate shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.html">Find<span class="text-brand">Back</span></a>
        <div class="ms-auto">
            <a href="index.html" class="btn btn-warning btn-sm fw-semibold">+ Report New Item</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-0">Community Lost & Found Board</h3>
            <small class="text-muted">Showing <?php echo $result ? $result->num_rows : 0; ?> record(s)</small>
        </div>
        <div class="btn-group">
            <a href="view.php?type=All" class="btn btn-sm <?php echo $filter === 'All' ? 'btn-dark' : 'btn-outline-dark'; ?>">All</a>
            <a href="view.php?type=Lost" class="btn btn-sm <?php echo $filter === 'Lost' ? 'btn-warning' : 'btn-outline-warning'; ?>">Lost Only</a>
            <a href="view.php?type=Found" class="btn btn-sm <?php echo $filter === 'Found' ? 'btn-success' : 'btn-outline-success'; ?>">Found Only</a>
        </div>
    </div>

    <div class="row g-4">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <?php $is_lost = ($row["report_type"] === "Lost"); ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 overflow-hidden">
                        <img src="<?php echo htmlspecialchars($row["image_path"]); ?>" class="card-img-top item-card-img" alt="Item Image">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge <?php echo $is_lost ? 'bg-warning text-dark' : 'bg-success'; ?>">
                                    <?php echo htmlspecialchars($row["report_type"]); ?>
                                </span>
                                <small class="text-muted">#FB-<?php echo str_pad($row["id"], 4, "0", STR_PAD_LEFT); ?></small>
                            </div>
                            <h5 class="card-title fw-bold mb-1"><?php echo htmlspecialchars($row["item_name"]); ?></h5>
                            <p class="text-muted small mb-2"><?php echo htmlspecialchars($row["category"] . " • " . $row["location"]); ?></p>
                            <p class="card-text small mb-2"><?php echo htmlspecialchars($row["description"]); ?></p>
                            <p class="small mb-0"><strong>Tags:</strong> <?php echo htmlspecialchars($row["identifying_features"]); ?></p>
                        </div>
                        <div class="card-footer bg-white border-top-0 small text-muted">
                            <strong>Contact:</strong> <?php echo htmlspecialchars($row["reporter_name"]); ?> (<?php echo htmlspecialchars($row["reporter_phone"]); ?>)<br>
                            <span>Reported: <?php echo date("d M Y", strtotime($row["reported_at"])); ?></span>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5 text-muted">
                No items reported yet under this filter. <a href="index.html">Report an item now</a>.
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
<?php $conn->close(); ?>
