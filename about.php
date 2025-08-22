<?php
include 'config.php'; 
$user = new Admin();
$sl = $user->ret("SELECT * FROM `products`");




?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
     <link rel="stylesheet" href="my.css">
     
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
          <a class="nav-link active" aria-current="page" href="home.php">Home</a>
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
<section class="about" id="about">
    <div class="container">
        <h3 class="display-5 fw-bold mb-4">About Me</h3>
        <h3 class="display-5 fw-bold mb-4">About Me</h3>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed interdum est id pulvinar mollis. Nullam
            rhoncus dignissim ipsum, ac pulvinar tellus sodales ut. Vestibulum tincidunt malesuada consectetur.
            Nulla vel fermentum leo. Mauris rhoncus blandit justo, at congue dui rhoncus sit amet.Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed interdum est id pulvinar mollis. Nullam
            rhoncus dignissim ipsum, ac pulvinar tellus sodales ut. Vestibulum tincidunt malesuada consectetur.
            Nulla vel fermentum leo. Mauris rhoncus blandit justo, at congue dui rhoncus sit amet.Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed interdum est id pulvinar mollis. Nullam
            rhoncus dignissim ipsum, ac pulvinar tellus sodales ut. Vestibulum tincidunt malesuada consectetur.
            Nulla vel fermentum leo. Mauris rhoncus blandit justo, at congue dui rhoncus sit amet.</p>
        <p>Proin molestie
            sapien vel nulla accumsan, sit amet viverra metus ornare. Mauris iaculis ex vitae mollis pulvinar.
            Phasellus fringilla neque sed ligula lacinia iaculis.</p>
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

