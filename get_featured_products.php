<?php

include "db.php";

$result = $conn->query("
    SELECT *
    FROM products
    ORDER BY RAND()
    LIMIT 3
");

while($row = $result->fetch_assoc()){

    echo "
    <tr>
        <td><img src='{$row['img']}' width='120'></td>
        <td>{$row['name']}</td>
        <td>₱".number_format($row['price'],2)."</td>
        <td>
            <button onclick='addToCart({$row['id']})'>
                Add to Cart
            </button>
        </td>
    </tr>
    ";
}
?>