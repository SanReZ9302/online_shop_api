<?php
header("Content-Type: application/json");
require_once "../auth/user_token_check.php";

$user = mysqli_fetch_assoc($result);

echo json_encode([
    "id" => $user['id'],
    "name" => $user['name'],
    "email" => $user['email']
]);
