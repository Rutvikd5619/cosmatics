<?php
include("header.php");
$ca="mens";
if(isset($_GET["type"]))
$ca=$_GET["type"];
?>

<h1 align=center><?php echo ucfirst($ca); ?> Products:- </h1>
<div class="row">

<?php
include('connection.php');
$rs=mysqli_query($cn,"select * from addproducts where category='$ca'");
$i=0;
while($a=mysqli_fetch_array($rs))
{
$pid=$a["productid"];
$pname=$a["productname"];
$ca=$a["category"];
$pi=$a["productimage"];
$r=$a["ratings"];
$p=$a["price"];
// $fw=$a["framewidth"];
// $fs=$a["framesize"];
// $c=$a["colors"];
echo "<div class='col-md-3'>";
echo "<div class='thumbnail'>";
echo "<a href='buy.php?pid=$pid&price=$p' target='_blank'>";
echo "<img src='images/$pi' class='img-responsive' width='100%' height='80%'>";
echo "<div class='caption'>";
echo "<b>$pid <br>$pname<br>$p</b></div></a>";
echo "<a class='btn btn-primary' href='Signup.php?pid=$pid&price=$p'>Buy Now</a> ";
echo "<a class='btn btn-success' href='cart.php?pid=$pid&price=$p'>Add to Cart</a>"; // Fixed Add to Cart button
echo "</div></div>";

$i++;
if($i==3)
{
echo "</div>";
echo "<div class=\"row\">";
$i=0;
}

}
?>
</div>
<?php
include("footer.php");
?>

