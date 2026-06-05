<?php
require_once '../includes/config.php';

$order_id = $_GET['id'];

// Get order info
$order = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM orders WHERE id = $order_id")
);

// Get order items
$items = mysqli_query($conn, "
    SELECT oi.*, p.name, p.image
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = $order_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2>Order #<?= $order_id; ?></h2>
<h4>Total: $<?= $order['total']; ?></h4>

<table class="table table-bordered mt-4 text-center">

<tr>
    <th>Image</th>
    <th>Product</th>
    <th>Price</th>
    <th>Qty</th>
    <th>Subtotal</th>
</tr>

<?php while($row = mysqli_fetch_assoc($items)): ?>

<tr>
    <td>
        <img src="../assets/images/<?= $row['image']; ?>" width="60">
    </td>

    <td><?= $row['name']; ?></td>

    <td>$<?= $row['price']; ?></td>

    <td><?= $row['quantity']; ?></td>

    <td>$<?= $row['price'] * $row['quantity']; ?></td>
</tr>

<?php endwhile; ?>

</table>

<a href="orders.php" class="btn btn-dark">Back</a>

</div>

</body>
</html>