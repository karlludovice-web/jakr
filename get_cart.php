<?php

include "db.php";

$sql = "SELECT * FROM cart";

$result = $conn->query($sql);

$cart = [];

while($row = $result->fetch_assoc()){

    $cart[] = $row;

}

echo json_encode($cart);

?>