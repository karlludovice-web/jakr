<?php
header("Content-Type: application/json");
include "db.php";

$order_id = intval($_GET['order_id']);

// Get order details
$order = $conn->query("SELECT * FROM orders WHERE id=$order_id")->fetch_assoc();

// Get items
$items = [];
$res = $conn->query("SELECT product_name, qty, price FROM order_items WHERE order_id=$order_id");

while($row = $res->fetch_assoc()){
    $items[] = [
        "product_name" => $row['product_name'],
        "product_price" => (float)$row['price'],
        "quantity" => (int)$row['qty']
    ];
}

// Return JSON
echo json_encode([
    "name" => $order['name'],
    "address" => $order['address'],
    "payment" => $order['payment'],
    "items" => $items
]);
?>