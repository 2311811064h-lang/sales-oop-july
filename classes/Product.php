<?php

require_once "Database.php";

class Product extends Database
{
    public function addProduct($product_name, $price, $quantity)
    {
        $sql = "INSERT INTO products(product_name, price, quantity)
                VALUES('$product_name', '$price', '$quantity')";

        return $this->connect()->query($sql);
    }

    public function getAllProducts()
    {
        $sql = "SELECT * FROM products ORDER BY id DESC";

        return $this->connect()->query($sql);
    }

    public function getProduct($id)
    {
        $sql = "SELECT * FROM products WHERE id = $id";

        return $this->connect()->query($sql);
    }

    public function updateProduct($id, $product_name, $price, $quantity)
    {
        $sql = "UPDATE products
                SET
                    product_name='$product_name',
                    price='$price',
                    quantity='$quantity'
                WHERE id=$id";

        return $this->connect()->query($sql);
    }

    public function deleteProduct($id)
    {
        $sql = "DELETE FROM products WHERE id=$id";

        return $this->connect()->query($sql);
    }
}