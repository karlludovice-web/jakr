<?php
include "db.php";

$result = $conn->query(
    "SELECT * FROM orders ORDER BY id DESC"
);
?>

<h2>Orders</h2>

<?php while($row = $result->fetch_assoc()): ?>

<div style="border:1px solid #ccc; margin:10px; padding:10px;">

    <p><b>Customer:</b> <?= $row['customer_name'] ?></p>

    <p><b>Address:</b> <?= $row['address'] ?></p>

    <p><b>Payment:</b> <?= $row['payment_method'] ?></p>

    <p><b>Product:</b> <?= $row['product_name'] ?></p>

    <p><b>Quantity:</b> <?= $row['quantity'] ?></p>

    <p><b>Total:</b> ₱<?= $row['total'] ?></p>

    <p><b>Status:</b> <?= $row['status'] ?></p>

</div>

<?php endwhile; ?>