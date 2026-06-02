<?php
include "db.php";

$id = $_POST['id'];
$qty = $_POST['qty'];

$sql = "UPDATE products SET qty='$qty' WHERE id=$id";

$conn->query($sql);

echo "success";
?>