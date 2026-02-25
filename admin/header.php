<!DOCTYPE html>
<html lang="en">
<head>
  <title>Cosmetics Website</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>
<br>
<div class="input-group">
    <input type="text" class="form-control" placeholder="What are you looking for " width=10%>
    <div class="input-group-btn">
      <button class="btn btn-default" type="submit">
        <i class="glyphicon glyphicon-search"></i>
      </button>
    </div>
  </div>
</form>
<br>

<nav class="navbar navbar-inverse">
  <div class="container-fluid">
    <div class="navbar-header">
      <a class="navbar-brand" href="#">Cosmatics</a>
    </div>
    <ul class="nav navbar-nav">
      <li class="active"><a href="index.php">Home</a></li>
      <li class="active"><a href="addproducts.php">Add Products</a></li>
      
<li class="active"><a href="manageorder.php">Recent Payments</a></li>

<li class="active"><a href="viewfeedback.php">View Feedback</a></li>

</ul>


     <ul class="nav navbar-nav navbar-right">
      
<li class="dropdown" "active">
<a class="dropdown-toggle" data-toggle="dropdown" href="reports.php">Reports
 <span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li><a href="regireport.php">Registration Report</a></li>
          <li><a href="buyreport.php">Buy Report</a></li>
          <li><a href="deliveryreport.php">Delivery Report</a></li>
	<li><a href="feedreport.php">Feedback Report</a></li>		
	<li><a href="payreport.php">Payment Report</a></li>
	<li><a href="productreport.php">Products Report</a></li>
        </ul>
      </li>

      <li><a href="logout.php"><span class="glyphicon glyphicon-log-in"></span> Logout</a></li>
    </ul>
  </div>
</nav>
  
<div class="container-fluid">

<br>
  
<div id="myCarousel" class="carousel slide" data-ride="carousel">
  <!-- Indicators -->
  <ol class="carousel-indicators">
    <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
    <li data-target="#myCarousel" data-slide-to="1"></li>
    <li data-target="#myCarousel" data-slide-to="2"></li>
 <li data-target="#myCarousel" data-slide-to="3"></li>
 <li data-target="#myCarousel" data-slide-to="4"></li>
 <li data-target="#myCarousel" data-slide-to="5"></li>
 <li data-target="#myCarousel" data-slide-to="6"></li>
<li data-target="#myCarousel" data-slide-to="7"></li>
  </ol>

  <!-- Wrapper for slides -->
  <div class="carousel-inner">
  <div class="item active">
    <img src="images/slide4.jpg" style="width: 100%; height: 400px; object-fit: cover;">
    </div>
    <div class="item">
    <img src="images/slide6.jpg" style="width: 100%; height: 400px; object-fit: cover;">
    </div>

    <div class="item">
    <img src="images/slide3.jpg" style="width: 100%; height: 400px; object-fit: cover;">
    </div>
     
     <div class="item">
     <img src="images/slide1.jpg" style="width: 100%; height: 400px; object-fit: cover;">
     </div>

       <div class="item">
       <img src="images/slide5.jpg" style="width: 100%; height: 400px; object-fit: cover;">
       </div>
 
         <div class="item">
         <img src="images/slide2.jpg" style="width: 100%; height: 400px; object-fit: cover;">
         </div>
  </div>

  <!-- Left and right controls -->
  <a class="left carousel-control" href="#myCarousel" data-slide="prev">
    <span class="glyphicon glyphicon-chevron-left"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="right carousel-control" href="#myCarousel" data-slide="next">
    <span class="glyphicon glyphicon-chevron-right"></span>
    <span class="sr-only">Next</span>
  </a>
</div>
<br>

  