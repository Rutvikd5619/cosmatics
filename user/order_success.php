<?php
session_start();
include 'db_cnn.php'; // ✅ Make sure this defines OpenCon()

// Check if data is sent via Razorpay or COD/UPI
$order = $_SESSION['order_data'] ?? null;

// Initialize values
$fullname = $email = $phone = $address = $payment_method = '';
$payment_id = $_GET['payment_id'] ?? 'COD/UPI';
$total_amount = 0;

if ($order) {
    // Razorpay session data
    $fullname = $order['fullname'];
    $email = $order['email'];
    $phone = $order['phone'];
    $address = $order['address'];
    $payment_method = $order['payment'];
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    // COD/UPI form data
    $fullname = $_POST['fullname'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $payment_method = $_POST['payment'] ?? 'COD';
} else {
    echo "❌ Invalid access. No order data found.";
    exit;
}

// Calculate total from cart
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $subtotal = $item['price'] * $item['quantity'];
        $total_amount += $subtotal;
    }
} else {
    echo "❌ Your cart is empty.";
    exit;
}

// Insert into database
$conn = OpenCon();
$stmt = $conn->prepare("INSERT INTO orders (fullname, email, phone, address, payment_method, payment_id, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssd", $fullname, $email, $phone, $address, $payment_method, $payment_id, $total_amount);

if ($stmt->execute()) {
    unset($_SESSION['cart']);
    unset($_SESSION['order_data']); // Clear order session if any
    echo "<h2>🎉 Thank you, your order has been placed!</h2>";
    echo "<p><strong>Name:</strong> $fullname</p>";
    echo "<p><strong>Payment Method:</strong> $payment_method</p>";
    echo "<p><strong>Payment ID:</strong> $payment_id</p>";
    echo "<p><strong>Total Paid:</strong> ₹" . number_format($total_amount, 2) . "</p>";
    echo "<a href='index.php'>← Continue Shopping</a>";
} else {
    echo "❌ Database error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
