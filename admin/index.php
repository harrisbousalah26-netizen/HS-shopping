<?php
require_once '../includes/config.php';

/* TOTAL PRODUCTS */
$products = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM products")
);

/* TOTAL SALES (REVENUE) */
$sales = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(total) as total FROM sales")
);

/* TOTAL PURCHASES (COST) */
$purchases = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(total_cost) as total FROM purchases")
);

$revenue = $sales['total'] ?? 0;
$cost = $purchases['total'] ?? 0;
$profit = $revenue - $cost;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - HS Shopping</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h1 class="text-center mb-5">💎 HS Shopping Admin Dashboard</h1>

<div class="row text-center">

<!-- PRODUCTS -->
<div class="col-md-3">
<div class="card shadow p-3">
<h5>Total Products</h5>
<h2><?= $products['total']; ?></h2>
</div>
</div>

<!-- SALES -->
<div class="col-md-3">
<div class="card shadow p-3">
<h5>Total Revenue</h5>
<h2>$<?= number_format($revenue,2); ?></h2>
</div>
</div>

<!-- COST -->
<div class="col-md-3">
<div class="card shadow p-3">
<h5>Total Cost</h5>
<h2>$<?= number_format($cost,2); ?></h2>
</div>
</div>

<!-- PROFIT -->
<div class="col-md-3">
<div class="card shadow p-3">
<h5>Profit</h5>
<h2>$<?= number_format($profit,2); ?></h2>
</div>
</div>

</div> <!-- ✅ CLOSE ROW HERE -->

<!-- ADMIN BUTTONS -->
<div class="text-center mt-4">
    <a href="orders.php" class="btn btn-primary me-2">
        View Orders
    </a>

    <a href="products.php" class="btn btn-success me-2">
        Manage Products
    </a>

    <a href="add-product.php" class="btn btn-warning me-2">
        Add Product
    </a>

    <a href="logout.php" class="btn btn-danger">
        Logout
    </a>
</div>
</div>

</div>

</body>
</html>