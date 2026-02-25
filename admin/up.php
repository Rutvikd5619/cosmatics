<?php
include("header.php");
$pid=$_GET["productid"];
include("../connection.php");
$q="select * from addproducts where productid='$pid'";
$rs=mysqli_query($cn,$q);

$pnm="";
$ca="";

$r="";
$p="";
if($a=mysqli_fetch_array($rs))
{
$pid=$a['productid'];
$pnm=$a['productname'];
$ca=$a['category'];
$pi=$a['productimage'];
$r=$a['ratings'];
$p=$a['price'];
}


?>
<h2 align=center>Update Cosmetics Details Here</h2>
<div class="row">
<div class="col-sm-6">

<form id=frmreg method="post" name="myForm" enctype="multipart/form-data">
<input type= hidden name=txtpid value="<php echo $pid;?>">

<div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
    <input ng-model="contact" id="price" type="text" class="form-control" name="productid" placeholder="Product Id"  required value="<?php echo $pid;?>">
  </div>
  <br>
  <div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-sunglasses"></i></span>
    <input ng-model="contact" id="price" type="text" class="form-control" name="productname" placeholder="Product Name"  required value="<?php echo $pnm;?>">
  </div>
  <br>
  


  <div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-filter"></i></span>
   <select name="category" class="form-control">
<option><?php echo $ca;?></option>
<option value="Mens">Mens</option>
<option value="Womens">Womens</option>
<option value="Kids">Kids</option>

</select>
  </div>

<br>
  <div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-camera"></i></span>
<img src="images/<?php echo $pi;?>" width=100 height=100><br>
    <input ng-model="address" id="address" type="file" class="form-control" name="file1" placeholder="Select image" required>

  </div>

<br>
<div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-star"></i></span>
    <input ng-model="contact" id="price" type="text" class="form-control" name="ratings" placeholder="Ratings"  required value="<?php echo $r;?>">
  </div>
  <br>
  <div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-usd"></i></span>
    <input ng-model="contact" id="price" type="text" class="form-control" name="price" placeholder="Price" pattern="\d+" required value="<?php echo $p;?>">
  </div>
<br>



<br>
        <button type="submit" class="btn btn-primary" id="btnsub" name=btnsub>Update</button>
        <button type="reset" class="btn btn-danger" id="btnres">Reset</button>

</form>
  </div>






</div>




<?php
include("footer.php");
if(isset($_POST['btnsub']))
{
$pid=$_POST["productid"];
$pnm=$_POST['productname'];
$ca=$_POST['category'];

$r=$_POST['ratings'];
$p=$_POST['price'];
$fw=$_POST['framewidth'];
$fs=$_POST['framesize'];
$c=$_POST['colors'];
//code for image uploading
$fn=$_FILES['file1']['name'];
$s=$_FILES['file1']['size'];
$tnm=$_FILES['file1']['tmp_name'];


$ptr1=fopen($tnm,"r");
$ptr2=fopen("images/$fn","w");


$data=fread($ptr1,$s);
fwrite($ptr2,$data);
fclose($ptr1);
fclose($ptr2);
//end of image uploading
include("../connection.php");
$q="update addproducts set productname='$pnm',productid='$pid',category='$ca',productimage='$fn', ratings=$r, price='$p',framewidth='$fw',framesize='$fs',colors='$c' where productid='$pid'";
mysqli_query($cn,$q);
mysqli_close($cn);
echo"<script>alert('Product Updated Successfully');window.location='addproducts.php'</script>";
}


?>


