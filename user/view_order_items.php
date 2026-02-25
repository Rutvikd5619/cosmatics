<?php
session_start();
include('connection.php');

// Check if the customer is logged in
if (!isset($_SESSION['username'])) {
    echo "<script>alert('You must be logged in to view your order items.'); window.location='login.php';</script>";
    exit();
}

// Check if order_id is provided in the URL
if (!isset($_GET['order_id'])) {
    echo "<script>alert('Order ID is missing.'); window.location='user_orders.php';</script>";
    exit();
}

$order_id = $_GET['order_id']; // Get the order ID from the URL

// Query to get order items for the specific order
$sql = "SELECT oi.*, ap.productname AS product_name, ap.category AS product_category, ap.productid 
        FROM order_items oi 
        JOIN addproducts ap ON oi.product_id = ap.productid
        WHERE oi.order_id = '$order_id'";

$result = mysqli_query($cn, $sql);

// Display the order items
echo "<h2>Items in Order #$order_id</h2>";
if (mysqli_num_rows($result) > 0) {
    echo "<table class='table table-bordered'>";
    echo "<thead>
            <tr>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
          </thead>";
    echo "<tbody>";
    
    while ($row = mysqli_fetch_assoc($result)) {
        $product_name = $row['product_name'];
        $category = $row['product_category'];
        $price = $row['price']; // Assuming you have a price field in the order_items table
        $quantity = $row['quantity'];
        $total = $price * $quantity;
        
        echo "<tr>
                <td>$product_name</td>
                <td>$category</td>
                <td>$price</td>
                <td>$quantity</td>
                <td>$total</td>
              </tr>";
    }
    
    echo "</tbody></table>";
} else {
    echo "<h3>No items found for this order.</h3>";
}

mysqli_close($cn);
?>
