<?php include("header.php"); ?>
<style>
  .page-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: calc(100vh - 150px); /* Adjust if you have a header/footer height */
    background-color: #f4f4f4;
    padding: 30px 15px;
  }

  .register-box {
    width: 100%;
    max-width: 500px;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
  }

  .register-box h2 {
    margin-bottom: 20px;
    font-weight: 600;
    color: #333;
  }

  .btn-block {
    margin-top: 10px;
  }
</style>

<div class="page-wrapper">
  <div class="register-box">
    <h2 class="text-center">Register Here</h2>
    <form method="POST">
      <div class="form-group">
        <div class="input-group">
          <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
          <input type="text" name="nm" class="form-control" placeholder="Name" pattern="\D+" required>
        </div>
      </div>

      <div class="form-group">
        <div class="input-group">
          <span class="input-group-addon"><i class="glyphicon glyphicon-home"></i></span>
          <input type="text" name="address" class="form-control" placeholder="Address" required>
        </div>
      </div>

      <div class="form-group">
        <div class="input-group">
          <span class="input-group-addon"><i class="glyphicon glyphicon-envelope"></i></span>
          <input type="email" name="email" class="form-control" placeholder="E-mail" required>
        </div>
      </div>

      <div class="form-group">
        <div class="input-group">
          <span class="input-group-addon"><i class="glyphicon glyphicon-phone"></i></span>
          <input type="text" name="contact" class="form-control" placeholder="Contact No" pattern="\d{10}" required>
        </div>
      </div>

      <div class="form-group">
        <div class="input-group">
          <span class="input-group-addon"><i class="glyphicon glyphicon-map-marker"></i></span>
          <input type="text" name="pincode" class="form-control" placeholder="Pin Code" required>
        </div>
      </div>

      <div class="form-group">
        <div class="input-group">
          <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
          <input type="text" name="unm" class="form-control" placeholder="Username" required>
        </div>
      </div>

      <div class="form-group">
        <div class="input-group">
          <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
          <input type="password" name="pass" class="form-control" placeholder="Password" required>
        </div>
      </div>

      <button type="submit" name="btnsub" class="btn btn-primary btn-block">Submit</button>
      <button type="reset" class="btn btn-danger btn-block">Reset</button>
    </form>
  </div>
</div>

<?php
include("footer.php");

if (isset($_POST['btnsub'])) {
    extract($_POST);
    include("connection.php");
    $q = "INSERT INTO signup VALUES('$nm','$address','$email','$contact','$pincode','$unm','$pass')";
    mysqli_query($cn, $q);
    mysqli_close($cn);
    echo "<script>alert('Registration successful.');window.location='login.php'</script>";
}
?>
