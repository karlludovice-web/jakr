<?php
header("Content-Type: application/json");
include "db.php"; // your DB connection

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'];
$address = $data['address'];
$payment = $data['payment'];
$items = $data['items'];

// Insert order
$stmt = $conn->prepare("INSERT INTO orders (name, address, payment) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $address, $payment);
$stmt->execute();
$order_id = $stmt->insert_id;

// Insert items
foreach($items as $item){
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_name, qty, price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isid", $order_id, $item['name'], $item['qty'], $item['price']);
    $stmt->execute();
}

echo json_encode(["success"=>true, "order_id"=>$order_id]);
?>
