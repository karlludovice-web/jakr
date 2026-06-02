<?php

include "db.php";

$name = $_POST['name'];

$conn->query("
    DELETE FROM cart
    WHERE product_name='$name'
");

echo "removed";

?>