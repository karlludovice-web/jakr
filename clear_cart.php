<?php

include "db.php";

$conn->query("DELETE FROM cart");

echo "cleared";

?>