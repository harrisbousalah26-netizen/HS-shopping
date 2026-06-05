<?php
session_start();
require_once 'includes/config.php';

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    header("Location: shop.php");
    exit;
}

/* Customer info */
$name = $_POST['customer_name'];
$phone = $_POST['phone'];
$address = $_POST['address'];

/* Calculate total */
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}

/* Save order */
mysqli_query($conn, "
    INSERT INTO orders (customer_name, phone, address, total, created_at)
    VALUES ('$name', '$phone', '$address', '$total', NOW())
");

$order_id = mysqli_insert_id($conn);

/* Save order items */
foreach ($cart as $id => $item) {
    mysqli_query($conn, "
        INSERT INTO order_items (order_id, product_id, price, qty)
        VALUES ($order_id, $id, {$item['price']}, {$item['qty']})
    ");
}

/* Clear cart */
unset($_SESSION['cart']);

header("Location: success.php");
exit;
?>