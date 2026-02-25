<?php
session_start();
include('connection.php');

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    echo "You are not logged in!";
    exit();
}

// Get the session username
$username = $_SESSION['username'];

// Fetch the full name from the 'signup' table based on the username
$sql_user = "SELECT name FROM signup WHERE username = '$username'";
$result_user = mysqli_query($cn, $sql_user);
$user = mysqli_fetch_assoc($result_user);
$customer_name = $user['name'];  // Get the full name of the user

// Query to fetch orders where customer_name matches the session's full name
$sql = "SELECT * FROM orders WHERE customer_name = '$customer_name'";

// Execute the query
$result = mysqli_query($cn, $sql);

// Check if any orders are found
if (mysqli_num_rows($result) > 0) {
    echo "<h2>Your Orders</h2>";
    echo "<table class='table table-bordered'>";
    echo "<thead>
            <tr>
                <th>Order ID</th>
                <th>Order Date</th>
                <th>Status</th>
                <th>View Items</th>
            </tr>
          </thead>";
    echo "<tbody>";
    
    while ($row = mysqli_fetch_assoc($result)) {
        $order_id = $row['order_id'];
        $order_date = $row['order_date'];
        $status = $row['status'];
        
        echo "<tr>
                <td>$order_id</td>
                <td>$order_date</td>
                <td>$status</td>
                <td><a href='view_order_items.php?order_id=$order_id'>View Order Items</a></td>
              </tr>";
    }
    
    echo "</tbody></table>";
} else {
    echo "<h3>You have no orders yet.</h3>";
}

mysqli_close($cn);
?>
