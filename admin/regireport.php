<?php
include("header.php");
?>

<h1 align=center>Recent Registration</h1>
 <table class="table">
    <thead>
      <tr>
        <th>Name</th>
        <th>Address</th>
        <th>Email</th>
<th>Contact No</th>
    <th>Pin Code</th><th>UserName</th><th>Password</th>    
      </tr>
    </thead>
    <tbody>
<?php
include("../connection.php");

$rs=mysqli_query($cn,"select * from signup");
while($a=mysqli_fetch_array($rs))
{
  $nm=$a["name"];
$add=$a["address"];
  $email=$a["email"];
$cno=$a["contactno"];
$pi=$a["pincode"];
$unm=$a["username"];
$pass=$a["password"];
echo "<tr><td>$nm</td><td>$add</td><td>$email</td><td>$cno</td><td>$pi</td><td>$unm</td><td>$pass</td></tr>";
}
?>
    </tbody>
  </table>
<input type=button value=Print onclick="window.print()">
<?php
include("footer.php");
?>

