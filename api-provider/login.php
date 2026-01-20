<?php
header("Content-Type: application/json");
require_once "../config/db.php";

if (!isset($_POST['email'], $_POST['password'])) {
    http_response_code(400);
    echo json_encode(["error" => "Email and password required"]);
    exit;
}

$email = $_POST['email'];
$password = $_POST['password'];

$result = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'"
);

if (!$result || mysqli_num_rows($result) == 0) {
    http_response_code(401);
    echo json_encode(["error" => "Invalid credentials"]);
    exit;
}

$user = mysqli_fetch_assoc($result);

if (!password_verify($password, $user['password'])) {
    http_response_code(401);
    echo json_encode(["error" => "Invalid credentials"]);
    exit;
}

$token = bin2hex(random_bytes(16));

mysqli_query($conn,
    "UPDATE users SET api_token='$token' WHERE id={$user['id']}"
);

echo json_encode([
    "message" => "Login successful",
    "token" => $token
]);
