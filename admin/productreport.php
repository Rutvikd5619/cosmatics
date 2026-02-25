<?php
include("header.php");
?>

<h1 align=center>Recent Products</h1>
 <table class="table">
    <thead>
      <tr>
        <th>Product Id</th>
        <th>Product Name   </th>
        <th>Category</th>
         <th> Product Image  </th>
         <th>Ratings   </th>
         <th> Price  </th>
              <th>  Frame Width </th>
            <th> Frame Size  </th>
            <th>Color   </th>
      </tr>
    </thead>
    <tbody>
<?php
include("../connection.php");

$rs=mysqli_query($cn,"select * from addproducts");
while($a=mysqli_fetch_array($rs))
{
  $pid=$a["productid"];
$pnm=$a["productname"];
  $ca=$a["category"];
$pi=$a["productimage"];
$r=$a["ratings"];
$p=$a["price"];
$fw=$a["framewidth"];
$fs=$a["framesize"];
$c=$a["colors"];
echo "<tr><td>$pid</td><td>$pnm</td><td>$ca</td><td>$pi</td><td>$r</td><td>$p</td><td>$fw</td><td>$fs</td><td>$c</td></tr>";
}
?>
    </tbody>
  </table>
<input type=button value=Print onclick="window.print()">
<?php
include("footer.php");
?>

