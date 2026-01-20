<?php
require_once "../config/db.php";

$headers = function_exists('getallheaders') ? getallheaders() : [];

$apiKey = $headers['X-API-KEY'] ?? $headers['x-api-key'] ?? null;

if (!$apiKey) {
    http_response_code(401);
    echo json_encode(["error" => "API key required"]);
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT id FROM api_clients WHERE api_key=? AND is_active=1"
);
mysqli_stmt_bind_param($stmt, "s", $apiKey);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    http_response_code(401);
    echo json_encode(["error" => "Invalid API key"]);
    exit;
}
