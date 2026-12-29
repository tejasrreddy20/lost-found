<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

function clean($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

$report_type    = clean($_POST["report_type"] ?? "Lost");
$item_name      = clean($_POST["item_name"] ?? "");
$category       = clean($_POST["category"] ?? "");
$item_date      = clean($_POST["item_date"] ?? "");
$location       = clean($_POST["location"] ?? "");
$description    = clean($_POST["description"] ?? "");
$reporter_name  = clean($_POST["reporter_name"] ?? "");
$reporter_email = clean($_POST["reporter_email"] ?? "");
$reporter_phone = clean($_POST["reporter_phone"] ?? "");

// Multiple checkboxes to comma-separated string
$features_arr = $_POST["features"] ?? [];
$identifying_features = !empty($features_arr) ? implode(", ", array_map("clean", $features_arr)) : "";

$errors = [];
if (!in_array($report_type, ["Lost", "Found"])) $report_type = "Lost";
if (strlen($item_name) < 3) $errors[] = "Item name is required.";
if (empty($category) || empty($item_date) || empty($location) || empty($description)) $errors[] = "All item fields are required.";
if (empty($identifying_features)) $errors[] = "Please select at least one identifying feature.";
if (!filter_var($reporter_email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email address.";
if (!preg_match("/^[0-9]{10}$/", $reporter_phone)) $errors[] = "Phone number must be 10 digits.";

// Handle image upload
$upload_dir = "uploads/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

$image_path = "";
if (isset($_FILES["item_image"]) && $_FILES["item_image"]["error"] === UPLOAD_ERR_OK) {
    $tmp  = $_FILES["item_image"]["tmp_name"];
    $size = $_FILES["item_image"]["size"];
    $ext  = strtolower(pathinfo($_FILES["item_image"]["name"], PATHINFO_EXTENSION));
    $allowed = ["jpg", "jpeg", "png", "webp"];

    if (!in_array($ext, $allowed)) {
        $errors[] = "Only JPG, PNG, and WEBP images are allowed.";
    } elseif ($size > 2 * 1024 * 1024) {
        $errors[] = "Image exceeds 2MB limit.";
    } else {
        $new_name = strtolower($report_type) . "_" . time() . "_" . uniqid() . "." . $ext;
        $target = $upload_dir . $new_name;
        if (move_uploaded_file($tmp, $target)) {
            $image_path = $target;
        } else {
            $errors[] = "Failed to save uploaded image.";
        }
    }
} else {
    $errors[] = "Please upload an image of the item.";
}

$inserted_id = null;
if (empty($errors)) {
    $stmt = $conn->prepare("INSERT INTO items (report_type, item_name, category, item_date, location, identifying_features, description, reporter_name, reporter_email, reporter_phone, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssss", $report_type, $item_name, $category, $item_date, $location, $identifying_features, $description, $reporter_name, $reporter_email, $reporter_phone, $image_path);

    if ($stmt->execute()) {
        $inserted_id = $stmt->insert_id;
    } else {
        $errors[] = "Database error: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();

$badge_class = ($report_type === "Lost") ? "bg-warning text-dark" : "bg-success";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Confirmed | FindBack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-slate shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.html">Find<span class="text-brand">Back</span></a>
        <div class="ms-auto">
            <a href="view.php" class="btn btn-outline-light btn-sm">Browse All Items</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <?php if (!empty($errors)): ?>
                <div class="card border-danger shadow">
                    <div class="card-header bg-danger text-white fw-bold">Submission Failed</div>
                    <div class="card-body">
                        <ul class="mb-3">
                            <?php foreach ($errors as $err): ?>
                                <li><?php echo $err; ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="index.html" class="btn btn-secondary">Go Back & Fix</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="card shadow-lg border-0 overflow-hidden">
                    <div class="card-header bg-slate text-white text-center py-4">
                        <span class="badge <?php echo $badge_class; ?> mb-2 px-3 py-1"><?php echo $report_type; ?> Item Logged</span>
                        <h3 class="mb-1 fw-bold">Report Submitted Successfully!</h3>
                        <p class="mb-0 opacity-75">Reference ID: <strong>#FB-<?php echo str_pad($inserted_id, 4, "0", STR_PAD_LEFT); ?></strong></p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <div class="row g-4 align-items-center mb-4">
                            <div class="col-md-5 text-center">
                                <img src="<?php echo $image_path; ?>" alt="Reported Item" class="img-fluid rounded shadow-sm">
                            </div>
                            <div class="col-md-7">
                                <h4 class="fw-bold mb-1"><?php echo $item_name; ?></h4>
                                <p class="text-muted mb-2"><?php echo $category; ?> &bull; <?php echo $item_date; ?></p>
                                <p class="mb-2"><strong>Location:</strong> <?php echo $location; ?></p>
                                <p class="mb-2"><strong>Features:</strong> <?php echo $identifying_features; ?></p>
                                <p class="mb-0"><strong>Description:</strong> <?php echo nl2br($description); ?></p>
                            </div>
                        </div>
                        <hr>
                        <p class="mb-4"><strong>Reported by:</strong> <?php echo $reporter_name; ?> (<?php echo $reporter_email; ?> | <?php echo $reporter_phone; ?>)</p>
                        <div class="d-flex justify-content-between">
                            <a href="index.html" class="btn btn-outline-secondary">Report Another Item</a>
                            <a href="view.php" class="btn btn-dark">View All Items</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
