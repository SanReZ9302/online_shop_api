<?php
require_once "../config/db.php";
header("Content-Type: application/json");

$user_id = 1;
$product_id = $_POST['product_id'] ?? null;
$qty = $_POST['quantity'] ?? 1;

if (!$product_id) {
    http_response_code(400);
    echo json_encode(["error" => "Missing product_id"]);
    exit;
}

$check = mysqli_query($conn,
    "SELECT id FROM carts 
     WHERE user_id=$user_id AND product_id=$product_id"
);

if (mysqli_num_rows($check) > 0) {
    mysqli_query($conn,
        "UPDATE carts 
         SET quantity = quantity + $qty
         WHERE user_id=$user_id AND product_id=$product_id"
    );
} else {
    mysqli_query($conn,
        "INSERT INTO carts (user_id, product_id, quantity)
         VALUES ($user_id, $product_id, $qty)"
    );
}

echo json_encode(["status" => "added"]);
