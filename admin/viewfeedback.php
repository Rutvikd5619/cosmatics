<?php
include("header.php");
?>


<body style="background-image :url('images/feedback.jpg'); background-size:;">

<h1 align=center>Valuable Feedback</h1>


<?php
include("connection.php");
$rs=mysqli_query($cn,"select * from feedback");
while($a=mysqli_fetch_array($rs))
{
$im=$a["email"];
$fl=$a["comment"];

echo "<div class=\"row\"><div class='col-md-6'>";
echo "<div class=\"thumbnail\">";


echo "<div class=\"caption\">";
echo"<b>$im</b><br>$fl</div></div></div></div>";

}
?>
<?php
include("footer.php");
?>











