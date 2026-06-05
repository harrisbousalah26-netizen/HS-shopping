<?php
session_start();
require_once 'includes/config.php';

if (!isset($_GET['id'])) {
    header("Location: shop.php");
    exit;
}

$id = intval($_GET['id']);

$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($result);

if ($product) {

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty']++;
    } else {
        $_SESSION['cart'][$id] = [
            "name" => $product['name'],
            "price" => $product['price'],
            "image" => $product['image'],
            "qty" => 1
        ];
    }
}

header("Location: cart.php");
exit;
?>