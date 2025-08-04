<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "expense_tracker";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  http_response_code(400);
  echo "Invalid ID";
  exit;
}

$id = intval($_GET['id']);

// Delete the expense
$sql = "DELETE FROM expenses WHERE id = $id";

if ($conn->query($sql) === TRUE) {
  echo "Expense deleted successfully";
} else {
  http_response_code(500);
  echo "Error deleting expense: " . $conn->error;
}

$conn->close();
?>
