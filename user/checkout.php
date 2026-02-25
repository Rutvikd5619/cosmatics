<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Checkout - Cosmetics Website</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .checkout-container { max-width: 800px; margin: 50px auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
        .table th { background-color: #007bff; color: white; }
        .btn-place-order { background-color: #28a745; color: white; width: 100%; }
        .btn-place-order:hover { background-color: #218838; }
    </style>
</head>
<body>

<div class="container">
    <div class="checkout-container">
        <h2 class="text-center mb-4">🛒 Checkout</h2>

        <!-- Cart Summary -->
        <h4>🛍 Your Cart:</h4>
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Price</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                if (!empty($_SESSION['cart'])) {
                    foreach ($_SESSION['cart'] as $item) {
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                        echo "<tr>
                                <td>{$item['pid']}</td>
                                <td>₹" . number_format($item['price'], 2) . "</td>
                                <td>{$item['quantity']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>Your cart is empty</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <h4 class="text-end">Total: <b>₹<?= number_format($total, 2); ?></b></h4>

        <!-- Billing Details -->
        <h4>📋 Billing Details:</h4>
        <form id="checkoutForm" action="order_success.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="fullname" id="fullname" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" id="phone" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Shipping Address</label>
                <textarea name="address" id="address" class="form-control" rows="3" required></textarea>
            </div>

            <!-- Payment Method -->
            <h4>💳 Payment Method:</h4>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="payment" value="COD" checked>
                <label class="form-check-label">Cash on Delivery</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="payment" value="Online">
                <label class="form-check-label">Pay Online (Razorpay)</label>
            </div>

            <input type="hidden" id="totalAmount" value="<?= $total * 100; ?>">
            <input type="hidden" id="customerName">
            <input type="hidden" id="customerEmail">
            <input type="hidden" id="customerPhone">

            <button type="button" id="rzp-button" class="btn btn-place-order mt-3">✅ Place Order</button>
        </form>
    </div>
</div>

<!-- Razorpay Script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
document.getElementById("rzp-button").onclick = function(e) {
    const paymentMethod = document.querySelector('input[name="payment"]:checked').value;

    const name = document.getElementById("fullname").value.trim();
    const email = document.getElementById("email").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const address = document.getElementById("address").value.trim();
    const amount = document.getElementById("totalAmount").value;

    // Validate fields
    if (!name || !email || !phone || !address) {
        alert("⚠️ Please fill in all billing details before proceeding to payment.");
        return;
    }

    document.getElementById("customerName").value = name;
    document.getElementById("customerEmail").value = email;
    document.getElementById("customerPhone").value = phone;

    if (paymentMethod === "Online") {
        var options = {
            "key": "rzp_test_A9cNpMzZXAAJCJ", // Replace with your real key
            "amount": amount,
            "currency": "INR",
            "name": "Cosmetics Shop",
            "description": "Order Payment",
            "handler": function (response) {
                fetch('save_order_data.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({
                        fullname: name,
                        email: email,
                        phone: phone,
                        address: address,
                        payment: paymentMethod
                    })
                })
                .then(res => res.text())
                .then(data => {
                    setTimeout(() => {
                        window.location.href = "order_success.php?payment_id=" + response.razorpay_payment_id;
                    }, 800);
                })
                .catch(error => {
                    alert("Error saving session data: " + error);
                });
            },
            "prefill": {
                "name": name,
                "email": email,
                "contact": phone
            },
            "theme": {
                "color": "#3399cc"
            },
            "method": {
                "upi": true,
                "card": true,
                "wallet": true,
                "netbanking": true
            }
        };
        var rzp1 = new Razorpay(options);
        rzp1.open();
        e.preventDefault();
    } else {
        document.getElementById("checkoutForm").submit();
    }
}
</script>

</body>
</html>
