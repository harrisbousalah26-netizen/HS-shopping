<?php
require_once dirname(__DIR__) . '/includes/config.php';

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>Products</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2>Products</h2>

<a href="add-product.php" class="btn btn-success mb-3">
Add Product
</a>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Stock</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>

<tr>

<td><?= $row['id']; ?></td>
<td><?= $row['name']; ?></td>
<td><?= $row['category']; ?></td>
<td>$<?= $row['price']; ?></td>
<td><?= $row['stock']; ?></td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>