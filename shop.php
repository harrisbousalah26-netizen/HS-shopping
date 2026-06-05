<?php
require_once 'includes/config.php';
include 'includes/header.php';

/* SEARCH + FILTER */
$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

$sql = "SELECT * FROM products WHERE 1=1";

if ($search != '') {
    $sql .= " AND name LIKE '%$search%'";
}

if ($category != '') {
    $sql .= " AND category = '$category'";
}

$result = mysqli_query($conn, $sql);
?>

<div class="container my-4">

<h2 class="text-center mb-4">Our Jewelry Collection</h2>

<!-- SEARCH + FILTER -->
<form method="GET" class="row mb-4">

<div class="col-md-6">
    <input type="text" name="search" class="form-control" 
    placeholder="Search jewelry..."
    value="<?= $search ?>">
</div>

<div class="col-md-4">
    <select name="category" class="form-control">
        <option value="">All Categories</option>
        <option value="ring">Ring</option>
        <option value="necklace">Necklace</option>
        <option value="earrings">Earrings</option>
    </select>
</div>

<div class="col-md-2">
    <button class="btn btn-dark w-100">Search</button>
</div>

</form>

<!-- PRODUCTS -->
<div class="row">

<?php while($row = mysqli_fetch_assoc($result)): ?>

<div class="col-md-4 mb-4">

<div class="card shadow-sm border-0">

<!-- Product Image -->
<img src="assets/images/<?= $row['image']; ?>" 
class="card-img-top"
style="height:300px; object-fit:cover;"
alt="<?= $row['name']; ?>">

<div class="card-body text-center">

<h5 class="card-title">
<?= $row['name']; ?>
</h5>

<p class="text-muted">
<?= $row['category']; ?>
</p>

<p class="fw-bold text-dark">
$<?= $row['price']; ?>
</p>

<a href="product-details.php?id=<?= $row['id']; ?>" 
class="btn btn-dark w-100">
View Details
</a>

<a href="add-to-cart.php?id=<?= $row['id']; ?>" 
class="btn btn-warning w-100 mt-2">
🛒 Add to Cart
</a>

</div>

</div>
</div>

<?php endwhile; ?>

</div>

</div>

<?php include 'includes/footer.php'; ?>