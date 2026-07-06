<?php

require_once "../classes/Product.php";

$product = new Product();

$id = $_POST['id'];
$product_name = $_POST['product_name'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];

$product->updateProduct(
    $id,
    $product_name,
    $price,
    $quantity
);

header("Location: ../views/dashboard.php");
exit;