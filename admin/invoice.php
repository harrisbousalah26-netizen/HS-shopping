<?php
require_once '../includes/config.php';

$order_id = $_GET['id'];

// Get order
$order = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM orders WHERE id = $order_id")
);

// Get items
$items = mysqli_query($conn, "
    SELECT oi.*, p.name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = $order_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?= $order_id; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            background: #fff;
        }
    </style>
</head>

<body class="bg-light">

<div class="invoice-box">

    <h2 class="text-center">💎 HS Shopping Invoice</h2>
    <hr>

    <h5>Order ID: #<?= $order_id; ?></h5>
    <p>Date: <?= $order['created_at']; ?></p>

    <table class="table table-bordered text-center mt-4">

        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
        </tr>

        <?php $grandTotal = 0; ?>

        <?php while($row = mysqli_fetch_assoc($items)): ?>

        <?php
        $total = $row['price'] * $row['quantity'];
        $grandTotal += $total;
        ?>

        <tr>
            <td><?= $row['name']; ?></td>
            <td>$<?= $row['price']; ?></td>
            <td><?= $row['quantity']; ?></td>
            <td>$<?= $total; ?></td>
        </tr>

        <?php endwhile; ?>

    </table>

    <h4 class="text-end">
        Grand Total: $<?= $grandTotal; ?>
    </h4>

    <div class="text-center mt-4">

        <button onclick="window.print()" class="btn btn-dark">
            Print Invoice
        </button>

        <a href="orders.php" class="btn btn-primary">
            Back to Orders
        </a>

    </div>

</div>

</body>
</html>