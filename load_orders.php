<?php

include "db.php";

$sql = "SELECT * FROM orders ORDER BY id DESC";

$result = $conn->query($sql);

$orders = [];

$totalOrders = 0;
$pendingOrders = 0;
$completedOrders = 0;

while($row = $result->fetch_assoc()){

    $orders[] = $row;

    $totalOrders++;

    if($row['status'] == "Pending"){
        $pendingOrders++;
    }

    if($row['status'] == "Completed"){
        $completedOrders++;
    }
}

header("Content-Type: application/json");

echo json_encode([
    "orders" => $orders,
    "totalOrders" => $totalOrders,
    "pendingOrders" => $pendingOrders,
    "completedOrders" => $completedOrders
]);

?>