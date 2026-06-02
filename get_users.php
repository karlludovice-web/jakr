<?php

header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "mtrt_db");

if ($conn->connect_error) {
  die(json_encode(["error" => "Database connection failed"]));
}

$sql = "SELECT users_id, fullname, email, account_type FROM users";
$result = $conn->query($sql);

$users = [];

while ($row = $result->fetch_assoc()) {
  $users[] = $row;
}

echo json_encode($users);

$conn->close();

?>