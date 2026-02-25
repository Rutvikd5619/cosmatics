<?php
include("header.php");
$ca="mens";
if(isset($_GET["category"]))
$ca=$_GET["category"];
?>

<style>
    body {
        background-image: url('images/feedback.jpg');
        background-size: cover;
        background-position: center;
    }
    .product-card {
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 15px;
        background: white;
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        text-align: center;
        margin-bottom: 20px;
    }
    .product-card img {
        border-radius: 10px;
        width: 100%;
        height: 250px;
        object-fit: contain;
    }
    .btn-container {
        display: flex;
        justify-content: space-between;
        margin-top: 10px;
    }
    .btn {
        width: 48%;
        border-radius: 20px;
        padding: 10px;
    }
</style>

<h1 align=center> Products - <?php echo ucfirst($ca); ?> </h1>
<div class="row">

<?php
include('../connection.php');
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
    echo "<div class='product-card'>";
    //echo "<a href=buy.php?pid=$pid&price=$p target=\"_blank\">";
    echo "<img src=\"images/$pi\" class=\"img-responsive\">";
    echo "<div class=\"caption\">";
    echo "<b>$pname<br>$p</b></div></a>";
    echo "<div class='btn-container'>";
    echo "<a class=\"btn btn-primary\" href=cart.php?pid=$pid&price=$p>Buy Now</a>";
    echo "<a class=\"btn btn-success\" href=cart.php?pid=$pid> Add to Cart</a>";
    echo "</div>";
    echo "</div></div>";
    
    $i++;
    if($i==4)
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
