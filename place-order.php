<?php

$conn = new mysqli("localhost", "root", "", "ecommerce");

if ($conn->connect_error) {
    die("Connection failed");
}

$data = json_decode(file_get_contents("php://input"), true);

$products = json_encode($data['products'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$total = $data['total'];
$user_email = $data['useremail'];


// 🔥 IMPORTANT: escape strings
$user_email = $conn->real_escape_string($user_email);
$products = $conn->real_escape_string($products);


$sql = "INSERT INTO orders (user_email, products, total_price)
        VALUES ('$user_email', '$products', $total)";

$conn->query($sql);

echo json_encode(["message" => "Order placed successfully"]);

?>