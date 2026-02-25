<?php
session_start();
include("header.php");

include("../connection.php");

?>

<h1 align=center>Delivery Details</h1>
<div class="row">

<form id=frmreg method="post" name="myForm" style='width:100%'>


  <div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-home"></i></span>
   <textarea name=txtadd class="form-control"></textarea>
  </div>
<br>

  <div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-phone"></i></span>
    <input ng-model="address" id="price" type="text" class="form-control" name="mobile" placeholder="Contact No" required>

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

$add=$_POST['txtadd'];
$am=$_POST['mobile'];

include("connection.php");
$q="insert into delivery values('$add','$am')";
mysqli_query($cn,$q);
mysqli_close($cn);
echo"<script>alert('Thank you for ordering');window.location='index.php'</script>";
}

?>

