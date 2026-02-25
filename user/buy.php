<?php
session_start();
include("header.php");

$pid=0;
$p=0;
$ca="";

$pi="";
$unm=$_SESSION["username"];
if(isset($_GET["pid"]))
{
$pid=$_GET["pid"];
$p=$_GET["price"];
}
include("../connection.php");
$rs=mysqli_query($cn,"select * from addproducts where productid='$pid'");
if($a=mysqli_fetch_array($rs))
{
  
  $ca=$a["category"]; 
$pi=$a["productimage"];
 $pnm=$a["productname"];
}
?>

<h1 align=center>Order Details</h1>
<div class="row">
<form id=frmreg method="post" name="myForm">
  <div class="input-group">
<?php
echo "<center><img src=\"../images/$pi\" width=200 height=200></center></div>";
?>
<br>

<div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-usd"></i></span>
    <input ng-model="address" id="price" type="text" class="form-control" name="productid" placeholder="Product Id" value="<?php echo $pid; ?>" >

  </div>
 <br>
<div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-usd"></i></span>
    <input ng-model="address" id="price" type="text" class="form-control" name="productname" placeholder="Product Name" value="<?php echo $pnm; ?>" >

  </div>
 <br>
<div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-usd"></i></span>
    <input ng-model="address" id="price" type="text" class="form-control" name="category" placeholder="Category" value="<?php echo $ca; ?>" >

  </div>
<br>
  <div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-usd"></i></span>
    <input ng-model="address" id="price" type="text" class="form-control" name="price" placeholder="Price" value="<?php echo $p; ?>" >

  </div>

 


<br>
 
<br>
        <button type="submit" class="btn btn-primary" id="btnsub" name=btnsub>Submit</button>
        <button type="reset" class="btn btn-danger" id="btnres">Reset</button>

</form>




</div>


<?php
include("footer.php");
if(isset($_POST['btnsub']))
{
$unm=$_SESSION['username'];
$pid=$_POST["productid"];

$am=$_POST['amount'];

include("../connection.php");
$q="insert into buy(username,productid,productname,category,price) values('$unm','$pid','$pnm','$ca',$p)";
mysqli_query($cn,$q);
mysqli_close($cn);
echo"<script>alert('Thank You for ordering');window.location='payment.php?amount=$p'</script>";
}

?>

