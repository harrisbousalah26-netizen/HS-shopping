<?php
require_once 'includes/config.php';

$id = $_GET['id'];

// Get product
$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($result);

// If product exists
if($product) {

    $price = $product['price'];
    $stock = $product['stock'];

    if($stock > 0) {

        // Insert into sales table
        mysqli_query($conn, "
            INSERT INTO sales (product_id, quantity, unit_price, total)
            VALUES ($id, 1, $price, $price)
        ");

        // Reduce stock
        mysqli_query($conn, "
            UPDATE products 
            SET stock = stock - 1 
            WHERE id = $id
        ");

        echo "<script>
            alert('Purchase successful!');
            window.location.href='shop.php';
        </script>";

    } else {
        echo "<script>
            alert('Out of stock!');
            window.location.href='shop.php';
        </script>";
    }

} else {
    echo "Product not found";
}
?>