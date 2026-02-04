<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <title>NUSTFRUTA</title>
</head>
<body>
<?php include("menu.php");?>

<div id="demo" class="carousel slide" data-ride="carousel">
  <ul class="carousel-indicators">
    <li data-target="#demo" data-slide-to="0" class="active"></li>
    <li data-target="#demo" data-slide-to="1"></li>
    <li data-target="#demo" data-slide-to="2"></li>
  </ul>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images/first.jpeg" alt="Los Angeles" width="1100" height="500">
      <div class="carousel-caption">
        <h3>NUSTFRUTA</h3>
        <p>Delivering Nature's Bounty to Your Campus!</p>
      </div>   
    </div>
    <div class="carousel-item">
      <img src="images/fruits.jpg" alt="Chicago" width="1100" height="500">
      <div class="carousel-caption">
        <h3>FRESH FRUITS</h3>
        <p>At your doorstep</p>
      </div>   
    </div>
    <div class="carousel-item">
      <img src="images/chaat.jpg" alt="New York" width="1100" height="500">
      <div class="carousel-caption">
        <h3>FRUIT-CHAAT</h3>
        <p>Where Flavor and Freshness Collide!</p>
      </div>   
    </div>
  </div>
  <a class="carousel-control-prev" href="#demo" data-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </a>
  <a class="carousel-control-next" href="#demo" data-slide="next">
    <span class="carousel-control-next-icon"></span>
  </a>
</div>
<section class="my-5">
    <div class="py-5">
        <h2 class="text-center">About Us</h2>
    </div>
    <div class="container-fluid">
        <div class="row">
        <div class="col-lg-6 col-md-6 col-12">
            <img src="images/firstt.jpg" class="img-fluid aboutimg">
        </div>
        <div class="col-lg-6 col-md-6 col-12">
            <h2 class="display-4">We are NUSTFRUTA</h2>
            <p class="py-3">At NUSTFRUTA, we're dedicated to bringing a slice of freshness to the busy lives of NUST students. Our startup specializes in delivering farm-fresh fruits right to your hostel door, ensuring you stay nourished and energized throughout your academic journey. With free delivery, we're committed to making healthy choices convenient and accessible for every student at NUST.</p>
        <a href="about.php" class="btn btn-outline-success"> Learn More</a>
        </div>
    </div>
    </div>
    
</section>

<footer>
    <p class="p-3 bg-dark text-white text-center">@NustFruta</p>
</footer>


  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>