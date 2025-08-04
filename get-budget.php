<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");

$year_month = $_GET['year_month'] ?? '';

if (!$year_month) {
    echo json_encode(["error" => "Missing year_month"]);
    exit;
}

$conn = new mysqli("localhost", "root", "", "expense_tracker");

if ($conn->connect_error) {
    echo json_encode(["error" => "DB connection failed"]);
    exit;
}

// FIXED: Check if table exists and prepare succeeded
$sql = "SELECT amount FROM budgets WHERE year_month = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(["error" => "Prepare failed: " . $conn->error]);
    exit;
}

$stmt->bind_param("s", $year_month);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

echo json_encode($data ?: []);
$conn->close();
?>
