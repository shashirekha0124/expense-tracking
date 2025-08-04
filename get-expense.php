<?php //index
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "expense_tracker";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// Fetch all expenses including 'payer'
$sql = "SELECT id, amount, category, merchant, description, payment_type, date, payer, FROM expenses ORDER BY date DESC";
$result = $conn->query($sql);

$expenses = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $expenses[] = [
            'id' => $row['id'],
            'amount' => $row['amount'],
            'category' => $row['category'],
            'merchant' => $row['merchant'],
            'description' => $row['description'],
            'payment_type' => $row['payment_type'],
            'date' => $row['date'],
            'payer' => $row['payer'], // ✅ Include this field
            'added_on' => $row['added_on']
        ];
    }
}

$conn->close();

// Return JSON response
header('Content-Type: application/json');
echo json_encode($expenses);
?>
