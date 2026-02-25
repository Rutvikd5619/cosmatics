<?php
include("header.php");
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {
  font-family: Arial, Helvetica, sans-serif;
  margin: 0;
}

html {
  box-sizing: border-box;
}

*, *:before, *:after {
  box-sizing: inherit;
}

.column {
  float: left;
  width: 33.3%;
  margin-bottom: 16px;
  padding: 0 8px;
}

.card {
  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
  margin: 8px;
}

.about-section {
  padding: 50px;
  text-align: center;
  background-color: #474e5d;
  color: white;
}

.container {
  padding: 0 16px;
}

.container::after, .row::after {
  content: "";
  clear: both;
  display: table;
}

.title {
  color: grey;
}

.button {
  border: none;
  outline: 0;
  display: inline-block;
  padding: 8px;
  color: white;
  background-color: #000;
  text-align: center;
  cursor: pointer;
  width: 100%;
}

.button:hover {
  background-color: #555;
}

@media screen and (max-width: 650px) {
  .column {
    width: 100%;
    display: block;
  }
}
</style>
</head>
<body>

<div class="about-section">
  <h1>About Us</h1>
 
  
</div>

<h2 style="text-align:center"></h2>
<div class="row">
  <div class="column">
    <div class="card">
      <img src="Images/back1.png" alt="Jane" style="width:100%">
      <div class="container">
      <h2>Cosmatics</h2>
        <p>"Unveil your natural beauty with cosmetics that care.<br>
From subtle glow to bold glam, express every mood in style.<br>
Crafted with precision, powered by passion — beauty begins here.<br>
Because you deserve products as radiant as you are.<br>
Elevate your everyday with luxury that lasts."<br> </p>
 </div>
    </div>
  </div>

  <div class="column">
    <div class="card">
      <img src="Images/back2.jpg" alt="Mike" style="width:100%">
      <div class="container">
      <h2>LipStick</h2>
        
        <p>"One swipe, endless confidence.<br>
Define your mood with bold, beautiful lips.<br>
From soft nudes to fierce reds — find your perfect shade.<br>
Long-lasting color, kiss-proof comfort.<br>
Because every pout deserves to be iconic."</p><br> </div>
    </div>
  </div>
  
  <div class="column">
    <div class="card">
      <img src="Images/back3.jpg" alt="John" style="width:100%">
      <div class="container">
      <h2>Mascara</h2>
        <p>"Eyes that speak volumes, lashes that never lie.<br>
Bold strokes, flawless lines — define your gaze.<br>
Lift, lengthen, and line with precision-perfect tools.<br>
From daylight drama to midnight magic — own every look.<br>
Because your eyes deserve to be unforgettable."<br>

</p><br> </div>
    </div>
  </div>
</div>



</body>
</html>
<?php
include("footer.php");
?>