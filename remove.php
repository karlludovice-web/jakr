<?php

include "db.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if(!isset($data["name"])){

    echo json_encode([
        "status" => "error",
        "message" => "No product name received"
    ]);

    exit;
}

$name = $conn->real_escape_string($data["name"]);

$conn->query("
    DELETE FROM cart
    WHERE product_name = '$name'
");

echo json_encode([
    "status" => "success",
    "message" => "Item removed from database"
]);

?>