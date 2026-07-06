<?php
session_start();

require_once "../classes/Product.php";

$product_obj = new Product;

$all_products = $product_obj->getAllProducts();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- bootstrap cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand navbar-dark bg-dark" stayle="margin-bottom: 80px;">
        <div class="container">
            <a href="dashboard.php" class="navbar-brand">
                <h1 class="h3">Sales Oop</h1>
            </a>
            <div class="navbar-nav">
                <span class="navbar-text"><?= $_SESSION['full_name'] ." ". $_SESSION['id'] ?></span>
                <form action="../actions/logout.php" method="post" class="d-flex ms-2">
                <button type="submit" class="text-danger bg-transparent border-0">Log out</button>
            </form>
            </div>
        </div>

    </nav>

    <main class="row justify-content-center gx-0">
        <div class="col-6">
            <h2 class="text-center">PRODUCT LIST</h2>
            <div class="text-end mb-3">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-product">
        <i class="fa-solid fa-plus"></i> Add Product
    </button>
</div>

            
            <table class="table table-hover aline-middle">
<thead>
<tr>
    <th>ID</th>
    <th>Product Name</th>
    <th>Price</th>
    <th>Quantity</th>
    <th></th>
</tr>
</thead>

<tbody>

<?php
if($all_products->num_rows > 0){

    while($product = $all_products->fetch_assoc()){
?>

<tr>
    <td><?= $product['id'] ?></td>
    <td><?= $product['product_name'] ?></td>
    <td>$<?= number_format($product['price'],2) ?></td>
    <td><?= $product['quantity'] ?></td>
    <td>
        <a href="#" class="btn btn-warning btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#edit-product<?= $product['id'] ?>">
            <i class="fa-solid fa-pen"></i>
        </a>

        <a href="#"
            class="btn btn-danger btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#delete-product<?= $product['id'] ?>">
            <i class="fa-solid fa-trash"></i>
        </a>
           
        </a>
    </td>
</tr>

<div class="modal fade" id="edit-product<?= $product['id'] ?>">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="edit-title">Edit Product</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="../actions/edit-process.php" method="post">

                <input type="hidden" name="id" value="<?= $product['id'] ?>">

                <div class="modal-body">

                    <label>Product Name</label>
                    <input type="text"
                           name="product_name"
                           class="form-control mb-3"
                           value="<?= $product['product_name'] ?>">

                    <label>Price</label>
                    <input type="number"
                           step="0.01"
                           name="price"
                           class="form-control mb-3"
                           value="<?= $product['price'] ?>">

                    <label>Quantity</label>
                    <input type="number"
                           name="quantity"
                           class="form-control"
                           value="<?= $product['quantity'] ?>">

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary"
                            data-bs-dismiss="modal"
                            type="button">
                        Cancel
                    </button>

                    <button class="btn btn-warning" type="submit">
                        Save
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<div class="modal fade" id="delete-product<?= $product['id'] ?>">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title text-danger">Delete Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p>Are you sure you want to delete this product?</p>

                <strong><?= $product['product_name'] ?></strong>
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Cancel
                </button>

                <a href="../actions/delete-process.php?id=<?= $product['id'] ?>"
                   class="btn btn-danger">
                    Delete
                </a>
            </div>

        </div>
    </div>
</div>


<?php
    }
}else{
?>

</table>

<div class="bg-dark rounded text-center py-5">

    <h1 class="text-danger fw-bold mb-4">
        No Records Found
    </h1>

    <i class="fa-regular fa-circle-xmark text-danger display-1"></i>

</div>

<?php
}
?>

</tbody>
                    
            </table>
        </div>
    </main>
    <div class="modal fade" id="add-product">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h3 class="h5 mb-0 product-title">Add Product</h3>

                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="../actions/add-process.php" method="post">

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="product_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" step="0.01" name="price" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" class="form-control" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Add
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>