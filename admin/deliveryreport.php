<?php
include("header.php");
?>

<h1 align="center">📦 Recent Orders</h1>

<div class="container">
    <table class="table table-bordered table-striped text-center">
        <thead class="table-primary">
            <tr>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Payment Method</th>
                <th>Payment ID</th>
                <th>Total Amount</th>
                <th>Order Date</th>
            </tr>
        </thead>
        <tbody>
        <?php
        include("../connection.php");

        $rs = mysqli_query($cn, "SELECT * FROM orders ORDER BY order_date DESC");
        while ($a = mysqli_fetch_assoc($rs)) {
            echo "<tr>
                    <td>{$a['fullname']}</td>
                    <td>{$a['email']}</td>
                    <td>{$a['phone']}</td>
                    <td>{$a['address']}</td>
                    <td>{$a['payment_method']}</td>
                    <td>{$a['payment_id']}</td>
                    <td>₹" . number_format($a['total_amount'], 2) . "</td>
                    <td>{$a['order_date']}</td>
                  </tr>";
        }
        ?>
        </tbody>
    </table>

    <div class="text-center">
        <input type="button" value="🖨 Print" class="btn btn-primary" onclick="window.print()">
    </div>
</div>

<?php
include("footer.php");
?>
