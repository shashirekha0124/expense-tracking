<?php
header('Content-Type: application/json');

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "expense_tracker";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database connection failed."]);
    exit;
}

// Create uploads directory if it doesn't exist
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Handle attachment upload
$attachment_path = null;
if (isset($_FILES['attachment_path']) && $_FILES['attachment_path']['error'] === UPLOAD_ERR_OK) {
    $tmp_name = $_FILES['attachment_path']['tmp_name'];
    $original_name = basename($_FILES['attachment_path']['name']);
    $safe_name = preg_replace("/[^A-Za-z0-9\._-]/", "_", $original_name);
    $unique_name = time() . "_" . $safe_name;
    $target_path = $uploadDir . $unique_name;

    if (move_uploaded_file($tmp_name, $target_path)) {
        $attachment_path = $target_path;
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to upload attachment."]);
        exit;
    }
}

// Retrieve form fields
$amount = $_POST['amount'] ?? null;
$category = $_POST['category'] ?? null;
$merchant = $_POST['merchant'] ?? '';
$description = $_POST['description'] ?? '';
$payment_type = $_POST['payment_type'] ?? null;
$payer = $_POST['payer'] ?? null;
$custom_payer = $_POST['custom_payer'] ?? '';
$date = $_POST['date'] ?? null;

// Use custom payer if selected
if ($payer === 'Other' && !empty($custom_payer)) {
    $payer = $custom_payer;
}

// Validate required fields
if (!$amount || !$category || !$payment_type || !$payer || !$date) {
    echo json_encode(["status" => "error", "message" => "Missing required fields."]);
    exit;
}

// Insert into database
$stmt = $conn->prepare("INSERT INTO expenses (amount, category, merchant, description, payment_type, payer, date, attachment_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("dsssssss", $amount, $category, $merchant, $description, $payment_type, $payer, $date, $attachment_path);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Expense added successfully."]);
} else {
    echo json_encode(["status" => "error", "message" => "Database insert failed."]);
}

$stmt->close();
$conn->close();
?>
