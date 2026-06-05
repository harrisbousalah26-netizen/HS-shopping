<?php
require_once '../includes/config.php';

if(isset($_POST['submit'])) {

    $name = $_POST['name'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    // IMAGE UPLOAD
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    $folder = "../assets/images/" . $image;

    move_uploaded_file($tmp, $folder);

    mysqli_query($conn, "
        INSERT INTO products (name, category, description, price, stock, image)
        VALUES ('$name', '$category', '$description', '$price', '$stock', '$image')
    ");

    echo "<script>
        alert('Product added successfully!');
        window.location.href='products.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="text-center mb-4">Add New Product</h2>

<form method="POST" enctype="multipart/form-data" class="w-50 mx-auto">

<input type="text" name="name" class="form-control mb-3" placeholder="Product Name" required>

<select name="category" class="form-control mb-3" required>
    <option value="">Select Category</option>
    <option value="ring">Ring</option>
    <option value="necklace">Necklace</option>
    <option value="earrings">Earrings</option>
</select>

<textarea name="description" class="form-control mb-3" placeholder="Description"></textarea>

<input type="number" name="price" class="form-control mb-3" placeholder="Price" required>

<input type="number" name="stock" class="form-control mb-3" placeholder="Stock" required>

<input type="file" name="image" class="form-control mb-3" required>

<button type="submit" name="submit" class="btn btn-success w-100">
Add Product
</button>

</form>

</div>

</body>
</html>