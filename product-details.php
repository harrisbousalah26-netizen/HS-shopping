<?php
require_once 'includes/config.php';
include 'includes/header.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($result);
?>

<div class="container my-5">

<div class="row">

<!-- Product Image -->
<div class="col-md-6">
    <img src="assets/images/<?= $product['image']; ?>" 
    class="img-fluid shadow"
    style="border-radius:15px;">
</div>

<!-- Product Info -->
<div class="col-md-6">

    <h2><?= $product['name']; ?></h2>

    <h5 class="text-muted">
        <?= $product['category']; ?>
    </h5>

    <h3 class="text-dark my-3">
        $<?= $product['price']; ?>
    </h3>

    <p>
        <?= $product['description']; ?>
    </p>

    <p>
        <strong>Stock:</strong> <?= $product['stock']; ?>
    </p>

    <a href="buy.php?id=<?= $product['id']; ?>" 
class="btn btn-dark btn-lg w-100">
Buy Now
</a>

    <a href="add-to-cart.php?id=<?= $product['id']; ?>" 
class="btn btn-warning btn-lg w-100 mt-2">
Add to Cart
</a>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>