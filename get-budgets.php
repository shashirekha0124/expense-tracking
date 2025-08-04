<?php
header("Content-Type: application/json");
$host = "localhost";
$user = "root";
$pass = "";
$db = "expense_tracker";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  echo json_encode(["error" => "Database connection failed"]);
  exit();
}

$sql = "SELECT month_key, amount FROM budgets";
$result = $conn->query($sql);

$budgets = [];
if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $budgets[$row['month_key']] = $row['amount'];
  }
}

$conn->close();
echo json_encode($budgets);
?>
