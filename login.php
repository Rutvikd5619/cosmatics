<?php
session_start();
include("header.php");
?>
<style>
  body {
    background-image: url('images/login.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
  }

  .login-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: calc(100vh - 150px);
    padding: 30px 15px;
  }

  .login-box {
    background: white;
    padding: 30px;
    border-radius: 10px;
    width: 100%;
    max-width: 450px;
    box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.3);
  }

  .login-box h2 {
    text-align: center;
    margin-bottom: 20px;
    font-weight: 600;
    color: #333;
  }

  .btn-block {
    margin-top: 10px;
  }
</style>

<div class="login-wrapper">
  <div class="login-box">
    <h2>Login Here</h2>
    <?php
    if (isset($_POST['btnsub'])) {
        $unm = $_POST['unm'];
        $pass = $_POST['pass'];
        include("connection.php");

        $q = "SELECT * FROM signup WHERE username='$unm' AND password='$pass'";
        $rs = mysqli_query($cn, $q);

        if ($a = mysqli_fetch_array($rs)) {
            $_SESSION['username'] = $unm;
            $_SESSION['customer_name'] = $a['name'];
            echo "<script>window.location='user/index.php'</script>";
        } else {
            echo "<center><b><font color='red'>Incorrect username or password</font></b></center><br>";
        }

        mysqli_close($cn);
    }
    ?>

    <form method="post">
      <div class="form-group">
        <div class="input-group">
          <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
          <input type="text" class="form-control" name="unm" placeholder="Username" required>
        </div>
      </div>

      <div class="form-group">
        <div class="input-group">
          <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
          <input type="password" class="form-control" name="pass" placeholder="Password" required>
        </div>
      </div>

      <button type="submit" name="btnsub" class="btn btn-primary btn-block">Login</button>
      <button type="reset" class="btn btn-danger btn-block">Reset</button>
    </form>
  </div>
</div>

<?php include("footer.php"); ?>
