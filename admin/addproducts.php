
<?php
include("header.php");
?>
<!-- <body style="background-image :url('images/feedback.jpg'); background-size:fit;"> -->

<h1 align=center>Add Cosmetics Here</h1>
<form id=frmreg method="post" name="myForm" enctype="multipart/form-data">
<div class="row">
<div class="col-sm-4">
<div class="input-group">



    <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
    <input ng-model="contact" id="price" type="text" class="form-control" name="productid" placeholder="Product Id"  required>
  </div>
  <br>
  <div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-sunglasses"></i></span>
    <input ng-model="contact" id="price" type="text" class="form-control" name="productname" placeholder="Product Name"  required>
  </div>
  <br>
  



  <div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-filter"></i></span>
   <select name="category" class="form-control">
<option>--Select Category--</option>
<option value="Womens">Womens</option>
<option value="Mens">Mens</option>
<!-- <option value="Kids">Kids</option> -->

</select>
  </div>

<br>
  <div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-camera"></i></span>
    <input ng-model="address" id="address" type="file" class="form-control" name="file1" placeholder="Select image" required>

  </div>

<br>
<div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-star"></i></span>
    <input ng-model="contact" id="price" type="text" class="form-control" name="ratings" placeholder="Ratings"  required>
  </div>
  <br>
  <div class="input-group">
    <span class="input-group-addon"><i class="glyphicon">&#8377;</i></span>
    <input ng-model="contact" id="price" type="text" class="form-control" name="price" placeholder="Price" pattern="\d+" required>
  </div>
<br>
<!-- <div class="input-group"> -->
    <!-- <span class="input-group-addon"><i class="glyphicon glyphicon-zoom-in"></i></span>
    <input ng-model="contact" id="price" type="text" class="form-control" name="framewidth" placeholder="Framewidth" required>
  </div>
  <br>
  <div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-zoom-out"></i></span>
    <input ng-model="contact" id="price" type="text" class="form-control" name="framesize" placeholder="Framesize"  required>
  </div>
  <br>
  <div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-cloud"></i></span>
    <input ng-model="contact" id="price" type="text" class="form-control" name="colors" placeholder="Color"  required>
  </div> -->
  <br>



<br>
        <button type="submit" class="btn btn-primary" id="btnsub" name=btnsub>Submit</button>
        <button type="reset" class="btn btn-danger" id="btnres">Reset</button>

</form>
</div>

</div>
<div class="col-sm-12">
<center><b><h2>Cosmetics</h2></b><center>
<table class=table style="background-color:white" align="center">
<thead>
<tr>
<th>Actions</th><th>Product Name</th><th>Product Id</th><th>Category</th><th>Product Image</th><th>Ratings</th><th>Price</th>
</tr>
</thead>
<tbody>
<?php
include("connection.php");

$q="select * from addproducts";
$rs=mysqli_query($cn,$q);
while($a=mysqli_fetch_array($rs))
{
$pid=$a['productid'];
$pnm=$a['productname'];
$ca=$a['category'];
$pi=$a['productimage'];
$r=$a['ratings'];
$p=$a['price'];
// $fw=$a['framewidth'];
// $fs=$a['framesize'];
// $c=$a['colors'];
echo "<tr>";
echo "<td><a class='btn btn-danger' href=del.php?productid=$pid>Delete</a> <a class='btn btn-info' href=up.php?productid=$pid>Update</a></td><td>$pid</td><td>$pnm</td><td>$ca</td><td><img src=images/$pi width=100 height=100>
</td><td>$r</td><td>$p</td>";
echo "</tr>";
}
?>
</tbody>
</table>
</div>
</div>
<?php
include("footer.php");
if(isset($_POST['btnsub']))
{
$pnm=$_POST['productname'];
$pid=$_POST['productid'];
$ca=$_POST['category'];
$pi = $_FILES['file1']['name'];
$r=$_POST['ratings'];
$p=$_POST['price'];
// $fw=$_POST['framewidth'];
// $fs=$_POST['framesize'];
// $c=$_POST['colors'];
//code for image uploading
$fn=$_FILES['file1']['name'];
$s=$_FILES['file1']['size'];
$tnm=$_FILES['file1']['tmp_name'];



$ptr1=fopen($tnm,"r");
$ptr2=fopen("../images/$fn","w");


$data=fread($ptr1,$s);
fwrite($ptr2,$data);
fclose($ptr1);
fclose($ptr2);
//end of image uploading
include("connection.php");
$q = "INSERT INTO addproducts(productid, productname, category, productimage, ratings, price)
VALUES('$pid', '$pnm', '$ca', '$fn', '$r', '$p')";
mysqli_query($cn,$q);
mysqli_close($cn);
echo"<script>alert('Product Added Successfully');window.location='addproducts.php'</script>";
}



?>