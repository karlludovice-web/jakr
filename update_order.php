<?php

include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = intval($data['id']);
$status = $conn->real_escape_string($data['status']);

$sql = "UPDATE orders
        SET status='$status'
        WHERE id='$id'";

$conn->query($sql);

header("Content-Type: application/json");

echo json_encode([
    "success" => true
]);

?>