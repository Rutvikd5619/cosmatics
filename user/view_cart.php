<?php
session_start(); // Start session
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Shopping Cart</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .cart-container {
            max-width: 900px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .table th {
            background-color: #007bff;
            color: white;
            text-align: center;
        }
        .btn-remove {
            background-color: #dc3545;
            border: none;
        }
        .btn-remove:hover {
            background-color: #c82333;
        }
        .btn-continue {
            background-color: #28a745;
            color: white;
        }
        .btn-continue:hover {
            background-color: #218838;
        }
        .empty-cart {
            text-align: center;
            font-size: 18px;
            color: #777;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="cart-container">
        <h2 class="text-center mb-4">🛒 Shopping Cart</h2>

        <?php if (!empty($_SESSION['cart'])): ?>
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>Product ID</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['cart'] as $key => $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['pid']); ?></td>
                            <td>₹<?= number_format($item['price'], 2); ?></td>
                            <td><?= htmlspecialchars($item['quantity']); ?></td>
                            <td>
                                <a class="btn btn-sm btn-remove text-white" href="remove_from_cart.php?index=<?= $key; ?>">❌ Remove</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="text-center">
                <a class="btn btn-continue px-4" href="products.php">🛍 Continue Shopping</a>
                <a class="btn btn-primary px-4" href="checkout.php">💳 Checkout</a>
            </div>
        <?php else: ?>
            <p class="empty-cart">Your cart is empty 🛒</p>
            <div class="text-center">
                <a class="btn btn-continue" href="products.php">🛍 Start Shopping</a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
