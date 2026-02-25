<?php
include("header.php");
?>

<h1 align=center>Recent Order</h1>
 <table class="table">
    <thead>
      <tr>
        <th>User Name</th>
        <th>Product Id</th>
<th>Product Name</th>
<th>Category</th>
        <th>Price</th>

      </tr>
    </thead>
    <tbody>
<?php
include("../connection.php");

$rs=mysqli_query($cn,"select * from buy");
while($a=mysqli_fetch_array($rs))
{
  $unm=$a["username"];
$pid=$a["productid"];
$pnm=$a["productname"];
$ca=$a["category"];
  $p=$a["price"];

echo "<tr><td>$unm</td><td>$pid</td><td>$pnm</td><td>$ca</td><td>$p</td></tr>";
}
?>
    </tbody>
  </table>
<input type=button value=Print onclick="window.print()">
<?php
include("footer.php");
?>

