<?php

$conn = new mysqli("localhost", "root", "", "mtrt_db");

$id = $_GET['id'];

$sql = "DELETE FROM users WHERE users_id=$id";

$conn->query($sql);

$conn->close();

?>