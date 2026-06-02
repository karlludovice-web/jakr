<?php

include "db.php";

$name = $_POST['name'];
$change = intval($_POST['change']);

$get = $conn->query("
    SELECT quantity FROM cart
    WHERE product_name='$name'
");

$row = $get->fetch_assoc();

$newQty = $row['quantity'] + $change;

if($newQty <= 0){

    $conn->query("
        DELETE FROM cart
        WHERE product_name='$name'
    ");

}else{

    $conn->query("
        UPDATE cart
        SET quantity='$newQty'
        WHERE product_name='$name'
    ");

}

echo "updated";

?>