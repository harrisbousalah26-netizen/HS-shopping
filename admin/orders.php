<?php
require_once '../includes/config.php';

$result = mysqli_query($conn, "
    SELECT * FROM orders
    ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Orders Management</h2>

    <table class="table table-bordered table-striped">

        <tr>
            <th>Order ID</th>
            <th>Total</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <!-- 👇 EMPTY CHECK (CORRECT PLACE) -->
        <?php if(mysqli_num_rows($result) == 0): ?>
        <tr>
            <td colspan="4" class="text-center">No orders found</td>
        </tr>
        <?php endif; ?>

        <!-- LOOP START -->
        <?php while($order = mysqli_fetch_assoc($result)): ?>
        <tr>

            <td><?= $order['id']; ?></td>
            <td>$<?= number_format($order['total'], 2); ?></td>
            <td><?= $order['created_at']; ?></td>

            <td>
                <a href="order-details.php?id=<?= $order['id']; ?>" 
                   class="btn btn-info btn-sm me-1">
                    View Details
                </a>

                <a href="invoice.php?id=<?= $order['id']; ?>" 
                   class="btn btn-dark btn-sm">
                    Invoice
                </a>
            </td>

        </tr>
        <?php endwhile; ?>

    </table>
</div>

</body>
</html>