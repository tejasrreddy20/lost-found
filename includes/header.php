<?php
$pageTitle = $pageTitle ?? "FindBack | Lost & Found Registry";
$activePage = $activePage ?? "form";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo e($pageTitle); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="./assets/css/style.css" />
</head>
<body>
  <nav class="navbar navbar-expand-md bg-white border-bottom sticky-top py-3">
    <div class="container" style="max-width: 1080px;">
      <a class="navbar-brand d-flex align-items-center gap-2 fw-semibold text-dark" href="./index.php">
        <span class="navbar-brand-mark">F</span>
        <span>FindBack</span>
      </a>
      <div class="d-flex align-items-center gap-2 gap-sm-3">
        <span class="text-muted small d-none d-sm-inline">LOST &amp; FOUND DESK · 2026</span>
        <a href="./index.php" class="btn btn-sm rounded-pill px-3 <?php echo $activePage === 'form' ? 'btn-accent' : 'btn-outline-secondary'; ?>">Report Item</a>
        <a href="./records.php" class="btn btn-sm rounded-pill px-3 <?php echo $activePage === 'records' ? 'btn-accent' : 'btn-outline-secondary'; ?>">View Registry</a>
      </div>
    </div>
  </nav>
