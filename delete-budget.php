<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
$year_month = $data['year_month'] ?? '';

if (!$year_month) {
    echo json_encode(["success" => false, "error" => "Missing year_month"]);
    exit;
}

$conn = new mysqli("localhost", "root", "", "expense_tracker");
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => "DB connection failed"]);
    exit;
}

$stmt = $conn->prepare("DELETE FROM budgets WHERE year_month = ?");
$stmt->bind_param("s", $year_month);
$success = $stmt->execute();

echo json_encode(["success" => $success]);
$conn->close();
?>
