<?php

require_once "../classes/Product.php";

$product = new Product();

$product_name = $_POST['product_name'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];

$product->addProduct($product_name, $price, $quantity);

header("Location: ../views/dashboard.php");
exit;