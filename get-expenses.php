<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'expense_tracker';

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Connection failed: " . $conn->connect_error]);
    exit();
}

// Order by ID in ascending order
$sql = "SELECT id, amount, category, merchant, description, payment_type, payer, date, attachment_path FROM expenses ORDER BY id ASC";
$result = $conn->query($sql);

$expenses = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $expenses[] = $row;
    }
    echo json_encode($expenses);
} else {
    echo json_encode([]); // Return empty array if no records
}

$conn->close();
?>
