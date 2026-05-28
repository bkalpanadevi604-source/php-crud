<?php
$conn = new mysqli("localhost", "root", "", "php_crud");

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "DELETE FROM users WHERE id = 1";
$result = mysqli_query($conn, $sql);

print_r($result);
?>
