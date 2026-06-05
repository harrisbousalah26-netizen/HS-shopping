<?php
session_start();
require_once 'includes/config.php';

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    echo "<script>
        alert('Cart is empty!');
        window.location.href='shop.php';
    </script>";
    exit;
}

$total = 0;

/* Calculate total first */
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}

/* Create order properly */
mysqli_query($conn, "
    INSERT INTO orders (total, created_at)
    VALUES ($total, NOW())
");

$order_id = mysqli_insert_id($conn);

/* Save items + update stock */
foreach ($cart as $id => $item) {

    $qty = $item['qty'];
    $price = $item['price'];

    mysqli_query($conn, "
        INSERT INTO order_items (order_id, product_id, quantity, price)
        VALUES ($order_id, $id, $qty, $price)
    ");

    mysqli_query($conn, "
        UPDATE products 
        SET stock = stock - $qty
        WHERE id = $id
    ");
}

/* Clear cart */
unset($_SESSION['cart']);

echo "<script>
    alert('Order placed successfully!');
    window.location.href='shop.php';
</script>";
?>