<?php
require_once __DIR__ . "/config/db.php";
require_once __DIR__ . "/includes/helpers.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = intval($_POST["id"] ?? 0);
    $status = clean_input($_POST["status"] ?? "");

    if ($id > 0 && in_array($status, ["Open", "Claimed", "Resolved"], true)) {
        $stmt = $conn->prepare("UPDATE items SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
    }
}

$conn->close();
header("Location: ./records.php");
exit;
?>
