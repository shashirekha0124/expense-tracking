<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
$year_month = $data['year_month'] ?? '';
$amount = $data['amount'] ?? '';

if (!$year_month || !$amount) {
    echo json_encode(["success" => false, "error" => "Invalid input"]);
    exit;
}

$conn = new mysqli("localhost", "root", "", "expense_tracker");
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => "DB connection failed"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO budgets (year_month, amount) VALUES (?, ?)
                        ON DUPLICATE KEY UPDATE amount = VALUES(amount)");
$stmt->bind_param("sd", $year_month, $amount);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => $stmt->error]);
}

$conn->close();
?>
