<?php
session_start();
require_once 'includes/config.php';
include 'includes/header.php';

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<div class="container my-5">

<h2 class="text-center mb-4">🛒 Your Cart</h2>

<?php if(empty($cart)): ?>

<h4 class="text-center">Your cart is empty</h4>

<?php else: ?>

<table class="table table-bordered text-center">

<tr>
<th>Image</th>
<th>Name</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>
<th>Action</th>
</tr>

<?php foreach($cart as $id => $item): ?>

<?php
$subtotal = $item['price'] * $item['qty'];
$total += $subtotal;
?>

<tr>
<td>
<img src="assets/images/<?= $item['image']; ?>" width="60">
</td>

<td><?= $item['name']; ?></td>

<td>$<?= $item['price']; ?></td>

<td><?= $item['qty']; ?></td>

<td>$<?= $subtotal; ?></td>

<td>
<a href="remove-from-cart.php?id=<?= $id; ?>" class="btn btn-danger btn-sm">
Remove
</a>

</td>

</tr>

<?php endforeach; ?>

</table>

<h3 class="text-end">
Total: $<?= $total; ?>
</h3>

<a href="checkout.php" class="btn btn-success btn-lg w-100 mt-3">
    Proceed to Checkout
</a>

<?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>