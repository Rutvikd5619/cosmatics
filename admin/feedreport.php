<?php
include("header.php");
?>

<h1 align=center>Recent Feedback</h1>
 <table class="table">
    <thead>
      <tr>
        
        <th>Email</th>
<th>Comment</th>
     
      </tr>
    </thead>
    <tbody>
<?php
include("../connection.php");

$rs=mysqli_query($cn,"select * from feedback");
while($a=mysqli_fetch_array($rs))
{
  
  $email=$a["email"];
$c=$a["comment"];

echo "<tr><td>$email</td><td>$c</td></tr>";
}
?>
    </tbody>
  </table>
<input type=button value=Print onclick="window.print()">
<?php
include("footer.php");
?>

