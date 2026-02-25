<?php
session_start();
if (isset($_GET['index'])) {
    unset($_SESSION['cart'][$_GET['index']]); // Remove item
    $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index array
}
header("Location: view_cart.php");
exit();
?>
