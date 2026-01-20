<?php
require_once "../config/db.php";
header("Content-Type: application/json");

$user_id = 1;
$product_id = $_POST['product_id'] ?? null;

if (!$product_id) {
    http_response_code(400);
    echo json_encode(["error" => "Missing product_id"]);
    exit;
}

mysqli_query($conn,
    "DELETE FROM carts 
     WHERE user_id=$user_id AND product_id=$product_id"
);

echo json_encode(["status" => "removed"]);
