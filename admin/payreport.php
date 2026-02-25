<?php
include("header.php");
?>

<h1 align=center>Recent Payment</h1>
 <table class="table">
    <thead>
      <tr>
        <th>Product Amount</th>
        <th>Mode</th>
        <th>Payable Amount</th>
<th>Username</th>
        
      </tr>
    </thead>
    <tbody>
<?php
include("../connection.php");

$rs=mysqli_query($cn,"select * from payment");
while($a=mysqli_fetch_array($rs))
{
  $am=$a["amount"];
  $wt=$a["mode"];
  $num =$a["num"];
  $unm=$a["username"];
echo "<tr><td>$am</td><td>$wt</td><td>$num</td><td>$unm</td></tr>";
}
?>
    </tbody>
  </table>
<input type=button value=Print onclick="window.print()">
<?php
include("footer.php");
?>

