<?php
session_start(); // Start session

// Check if the cart session exists, if not, create one
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Get product details from the URL
if (isset($_GET['pid']) && isset($_GET['price'])) {
    $product = [
        'pid' => $_GET['pid'],
        'price' => $_GET['price'],
        'quantity' => 1 // Default quantity
    ];

    // Check if the product already exists in the cart
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['pid'] == $product['pid']) {
            $item['quantity']++; // Increase quantity
            $found = true;
            break;
        }
    }

    // If the product is not in the cart, add it
    if (!$found) {
        $_SESSION['cart'][] = $product;
    }
}

// Redirect to the cart page
header("Location: view_cart.php");
exit();
?>
