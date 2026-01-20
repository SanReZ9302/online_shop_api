<?php   

$conn = mysqli_connect("localhost", "root", "", "online_shop_api");

if (!$conn) {
    die("Database connection failed");
}
