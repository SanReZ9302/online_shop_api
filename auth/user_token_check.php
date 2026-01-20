<?php
require_once "../config/db.php";

$token = null;

if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
    $token = trim($_SERVER['HTTP_AUTHORIZATION']);
}

if (!$token) {
    http_response_code(401);
    echo json_encode(["error" => "Token required"]);
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, name, email FROM users WHERE api_token=?"
);
mysqli_stmt_bind_param($stmt, "s", $token);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    http_response_code(401);
    echo json_encode(["error" => "Invalid token"]);
    exit;
}

$user = mysqli_fetch_assoc($result);
