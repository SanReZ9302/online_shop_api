<?php
require_once "../config/db.php";
header("Content-Type: application/json");

$user_id = 1;

// calculate total
$result = mysqli_query($conn,
    "SELECT SUM(p.price * c.quantity) AS total
     FROM carts c
     JOIN products p ON c.product_id = p.id
     WHERE c.user_id = $user_id"
);

$row = mysqli_fetch_assoc($result);
$total = $row['total'];

if (!$total) {
    http_response_code(400);
    echo json_encode(["error" => "Cart is empty"]);
    exit;
}

// save transaction
mysqli_query($conn,
    "INSERT INTO transactions (user_id, total)
     VALUES ($user_id, $total)"
);

// clear cart
mysqli_query($conn,
    "DELETE FROM carts WHERE user_id = $user_id"
);

echo json_encode([
    "status" => "success",
    "total" => $total
]);
