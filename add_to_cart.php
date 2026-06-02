<?php

$conn = new mysqli("localhost", "root", "", "mtrt_db");

if ($conn->connect_error) {
    die("Connection failed");
}

if (!isset($_POST['id'])) {
    exit("No product ID");
}

$id = intval($_POST['id']);

$stmt = $conn->prepare("SELECT id, name, price FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    exit("Product not found");
}

$product = $result->fetch_assoc();

$product_id = $product['id'];
$product_name = $product['name'];
$product_price = $product['price'];

$insert = $conn->prepare("
    INSERT INTO cart (
        id,
        product_name,
        product_price,
        quantity
    )
    VALUES (?, ?, ?, 1)
");

$insert->bind_param(
    "isd",
    $product_id,
    $product_name,
    $product_price
);

if ($insert->execute()) {
    echo "success";
} else {
    echo "failed";
}

$insert->close();
$stmt->close();
$conn->close();

?>