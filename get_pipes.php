<?php
include "db.php";

header("Content-Type: application/json");

// ONLY PIPES CATEGORY
$sql = "SELECT id, name, price, img, sku, description, qty 
        FROM products 
        WHERE category = 'pipes'";

$result = $conn->query($sql);

$data = [];

if($result){
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }
}

echo json_encode($data);
?>