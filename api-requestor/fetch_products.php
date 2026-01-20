<?php
require_once "../config/db.php";

$ch = curl_init("http://localhost/online-shop-api/mock-external-api/index.php");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "X-API-KEY: APIKEY123456"
]);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

if (!is_array($data)) {
    http_response_code(500);
    echo json_encode(["error" => "Invalid external API response"]);
    exit;
}

foreach ($data as $item) {
    mysqli_query($conn,
    "INSERT IGNORE INTO products (external_id, name, price, source)
     VALUES ({$item['id']}, '{$item['name']}', {$item['price']}, 'partner')"
);

}

echo json_encode(["status" => "success"]);
