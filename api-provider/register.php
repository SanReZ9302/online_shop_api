<?php
header("Content-Type: application/json");
require_once "../config/db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$query = mysqli_query($conn,
    "INSERT INTO users (name, email, password)
     VALUES ('$name', '$email', '$password')"
);

if ($query) {
    echo json_encode(["message" => "User registered"]);
} else {
    echo json_encode(["error" => "Registration failed"]);
}
