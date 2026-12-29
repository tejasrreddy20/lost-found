<?php
$host = "localhost";
$username = "root";
$password = ""; // Update for your cloud host
$dbname = "findback_db";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
