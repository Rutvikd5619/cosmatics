
<?php
include("header.php");
?>
<body style="background-image :url('images/login.jpg'); width:100%;">

<div class="col-sm-10">
<center><b><h2> Manage Opticals</h2></b><center>
<table class=table style="background-color:white" align="center">
<thead>
<tr>
<th>Actions</th><th>Product Name</th><th>Product Id</th><th>Category</th><th>Product Image</th><th>Ratings</th><th>Price</th><th>Frame Width</th><th>Frame Size</th><th>Colors</th>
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
$fw=$a['framewidth'];
$fs=$a['framesize'];
$c=$a['colors'];
echo "<tr>";
echo "<td><a class='btn btn-danger' href=del.php?productid=$pid>Delete</a> <a class='btn btn-info' href=up.php?productid='$pid>Update</a></td><td>$pid</td><td>$pnm</td><td>$ca</td><td><img src=images/$pi width=100 height=100>
</td><td>$r</td><td>$p</td><td>$fw</td><td>$fs</td><td>$c</td>";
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
$fl=$_POST['flavour'];
$ty=$_POST['type'];
$pr=$_POST['price'];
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
$q="insert into addproducts(productid,productname,category,productimage,ratings,price,framewidth,framesize,colors) values('$pid','$pnm','$ca','$fn',$r,'$p','$fw','$fs','$c')";
mysqli_query($cn,$q);
mysqli_close($cn);
echo"<script>alert('Optical Updated Successfully');window.location='manageproducts.php'</script>";
}


?>