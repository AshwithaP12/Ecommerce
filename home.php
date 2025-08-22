<?php
include 'config.php'; 
$user = new Admin();
$sl = $user->ret("SELECT * FROM `category`");





?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="my.css">
    
</head>
</head>
<body>
    <nav class="navbar navbar-expand-lg fixed-top shadow-sm" >
  <div class="container-lg">
    <a class="navbar-brand fw-bold " href="#">Ashwitha</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#hero">Home</a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link" href="about.php">About Me</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="productuser.php">Products</a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link d-lg-none" href="#">Contact Me</a>
        </li>
        
      </ul>
      <form class="d-flex d-none d-lg-block" method="GET" action="">
  <input class="form-control me-2" type="search" name="search" placeholder="Search products..." aria-label="Search">
  
</form>

    </div>
  </div>
</nav>

<section class="hero" id="hero" >
  <div class="container">
    <div class="row align-items-center">
      <div class="col-sm-6">
      <h1 class="display-2 fw-bold">Ashwitha</h1>
      <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Autem iste, eveniet, porro cumque distinctio maiores fugit, debitis quisquam ipsa fuga saepe provident sed dolorem. Porro beatae nihil tempora rerum. Voluptatibus.</p>
     
      </div>
      <div class="col-sm-6 text-center">
        <img src="https://miro.medium.com/v2/resize:fit:1400/1*m1pQS4WP-_wvl2D7dpQL_w.gif" class="img-fluid"  alt="">
      </div>
    </div>
  </div>
</section>

</section>


<section class="categories py-5 bg-light">
  <div class="container">
    <h2 class="display-5 fw-bold mb-4 text-center">Browse Categories</h2>
    <div class="row g-4">
      <?php 
      while($row=$sl->fetch(PDO::FETCH_ASSOC)) {
      ?>
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title"><?php echo htmlspecialchars($row['category_name']); ?></h5>
            <p class="card-text"><?php echo htmlspecialchars($row['category_description']); ?></p>
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>
</section>



<section class="testimonials" id="testimonials">
    <div class="container">
        <h2 class="display-5 fw-bold mb-4">Testimonials</h2>
        <div id="carouselExample" class="carousel slide carousel-dark carousel-fade">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <p>"Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus mattis orci enim, ac
                        auctor ex iaculis ut. Mauris ut elit mi. Sed nec quam bibendum, congue augue ut, molestie
                        tellus. Fusce vel semper dolor." </p>
                    <h5>John Doe</h5>
                </div>
                <div class="carousel-item">
                    <p>"Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc at tortor a massa facilisis
                        venenatis sit amet non libero. Etiam vel sem venenatis tellus laoreet feugiat eu in mi."
                    </p>
                    <h5>June Doe</h5>
                </div>
                <div class="carousel-item">
                    <p>"Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut non metus eu sem ultrices
                        tincidunt sit amet ac nisi. In hac habitasse platea dictumst. Aliquam pellentesque diam non
                        eros feugiat maximus." </p>
                    <h5>Johnny Doe</h5>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>
<section class="contact" id="contact">
    <div class="container">
        
        <div class="row">
            <div class="col-sm-4 mt-4">
                <a href="#">ashwitha.salyan70@gmail.com</a>
            </div>
            <div class="col-sm-4 mt-4">
                <div class="social-media">
                    <a href="#"><i class="bi bi-twitter"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-facebook"></i></a>
                </div>
            </div>
            <div class="col-sm-4 mt-4">
                <a href="#">+91 123456789</a>
            </div>
        </div>
    </div>
</section>

<footer class="text-center p-3 bg-body-tertiary">
    <div>© 2025. All Rights Reserved.</div>
</footer>









    

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>