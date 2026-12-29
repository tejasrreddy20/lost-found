<?php
/**
 * Trim and return safe string input from POST/GET arrays.
 */
function clean_input($value) {
    return trim((string)($value ?? ""));
}

/**
 * Generate a unique reference ID such as FB-8A4C2F.
 */
function generate_ref_id() {
    return "FB-" . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 6));
}

/**
 * Escape output for safe HTML rendering.
 */
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, "UTF-8");
}

/**
 * Handle optional item photo upload into ../uploads/ and return metadata.
 */
function handle_item_upload($fileKey, $uploadBaseDir) {
    $result = [
        "ok" => true,
        "error" => "",
        "path" => "",
        "original_name" => ""
    ];

    if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]["error"] === UPLOAD_ERR_NO_FILE) {
        return $result;
    }

    if ($_FILES[$fileKey]["error"] !== UPLOAD_ERR_OK) {
        $result["ok"] = false;
        $result["error"] = "File upload encountered an error. Please try again.";
        return $result;
    }

    $allowedExt = ["jpg", "jpeg", "png", "webp", "pdf"];
    $maxBytes = 2 * 1024 * 1024; // 2 MB

    $tmpName = $_FILES[$fileKey]["tmp_name"];
    $origName = basename($_FILES[$fileKey]["name"]);
    $fileSize = (int)$_FILES[$fileKey]["size"];
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExt, true)) {
        $result["ok"] = false;
        $result["error"] = "Only JPG, PNG, WEBP, or PDF files are allowed.";
        return $result;
    }

    if ($fileSize > $maxBytes) {
        $result["ok"] = false;
        $result["error"] = "Uploaded file must be 2 MB or smaller.";
        return $result;
    }

    if (!is_dir($uploadBaseDir)) {
        mkdir($uploadBaseDir, 0755, true);
    }

    $uniqueName = "item_" . time() . "_" . mt_rand(1000, 9999) . "." . $ext;
    $destination = rtrim($uploadBaseDir, "/") . "/" . $uniqueName;

    if (!move_uploaded_file($tmpName, $destination)) {
        $result["ok"] = false;
        $result["error"] = "Could not save the uploaded file to disk.";
        return $result;
    }

    $result["path"] = "uploads/" . $uniqueName;
    $result["original_name"] = $origName;
    return $result;
}
?>
