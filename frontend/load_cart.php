<?php
require_once "../config/db.php";
header("Content-Type: application/json");

$user_id = 1;

$result = mysqli_query($conn,
    "SELECT 
        c.product_id,
        p.name,
        p.price,
        c.quantity
     FROM carts c
     JOIN products p ON c.product_id = p.id
     WHERE c.user_id = $user_id"
);

$cart = [];
while ($row = mysqli_fetch_assoc($result)) {
    $cart[] = $row;
}

echo json_encode($cart);
