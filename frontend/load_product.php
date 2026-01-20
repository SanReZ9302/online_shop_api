<?php
require_once "../config/db.php";
header("Content-Type: application/json");

$result = mysqli_query($conn, "SELECT id, name, price FROM products");

$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

echo json_encode($products);
