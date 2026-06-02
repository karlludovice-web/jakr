<?php
include "db.php";

$category = $_POST['category'];
$name = $_POST['name'];
$price = $_POST['price'];
$sku = $_POST['sku'];
$qty = $_POST['qty'];

$sql = "INSERT INTO products (category, name, price, sku, qty)
VALUES ('$category', '$name', '$price', '$sku', '$qty')";

$conn->query($sql);

echo "success";
?>