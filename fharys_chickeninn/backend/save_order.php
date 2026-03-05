<?php
include '../config/db.php';

$product_id = $_POST['product_id'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];
$phone = $_POST['phone'];

$total = $price * $quantity;

$conn->query("INSERT INTO orders (product_id, quantity, total_amount, phone)
              VALUES ('$product_id', '$quantity', '$total', '$phone')");

header("Location: stkpush.php?phone=$phone&amount=$total");
?>