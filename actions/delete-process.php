<?php

require_once "../classes/Product.php";

$product = new Product();

$id = $_GET['id'];

$product->deleteProduct($id);

header("Location: ../views/dashboard.php");
exit;