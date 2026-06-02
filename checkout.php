<?php

include "db.php";

header("Content-Type: application/json");

if($_SERVER["REQUEST_METHOD"] == "GET"){

    $result = $conn->query("
        SELECT
            product_name AS name,
            product_price AS price,
            quantity AS qty
        FROM cart
    ");

    $cart = [];

    while($row = $result->fetch_assoc()){
        $cart[] = $row;
    }

    echo json_encode($cart);
    exit();
}
?>