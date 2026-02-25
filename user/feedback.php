<?php
include("header.php");
?>
<div class=main>
<div class="col-sm-8" align="center">
<h1 class=hd-1 align="center">Feedback</h1>
<form method="post">
  <div class="input-group">
    <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
    <input ng-model="address" id="price" type="text" class="form-control" name="txtcon" placeholder="Email Id" required >

  </div>


<br><br>
<textarea name=txtf class="form-control" placeholder="Your feedback">
</textarea><br>


<input type=Submit name=btnsub value=submit class="btn btn-success">
<input type=Reset name=btnres value=reset  class="btn btn-danger"><br>
</form>
</div>

<?php
include("footer.php");
if(isset($_POST['btnsub']))
{
$con=$_POST['txtcon'];
$d=$_POST['txtf'];
include("../connection.php");
$q="insert into feedback values('$con','$d')";
mysqli_query($cn,$q);
mysqli_close($cn);
echo"<script>alert('Thank you for feedback')</script>";
}


?>
