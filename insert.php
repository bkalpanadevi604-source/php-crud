<?php
// 1. Connect to the database
$conn = new mysqli("localhost", "root","","php_crud");
if ($conn->connect_error) die("Failed: " . $conn->connect_error);


// 2. Prepare the statement with placeholders (?)
$sql = "INSERT INTO users (name, email) VALUES ('devi','kalpanaappu03@gmail.com')";
$result = mysqli_query($conn, $sql);

print_r($result);
