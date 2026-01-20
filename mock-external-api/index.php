<?php
header("Content-Type: application/json");

require_once "../auth/api_key_check.php";

$products = [
    ["id" => 1, "name" => "Keyboard Mechanical", "price" => 350000],
    ["id" => 2, "name" => "Gaming Mouse", "price" => 250000],
    ["id" => 3, "name" => "Headset", "price" => 450000]
];

echo json_encode($products);
