<?php
include 'config.php'; 
$user = new Admin();



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="my.css">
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
  <input class="form-control me-2" type="search" name="search" placeholder="Search products..." aria-label="Search" value="<?php echo isset($_GET['search'])? htmlspecialchars($_GET['search']):'';?>">
  
</form>

    </div>
  </div>
</nav>

<div class="row row-cols-1 row-cols-md-3 g-4">
  <?php
  if($_GET['search'])
  {
    $search=$_GET['search'];
    $stmt=$user->ret("SELECT * FROM `products` inner join `category` on `products`.`category`=`category`.`id` where `product_name` like '%$search%'");
  }else
  {
    $stmt=$user->ret("SELECT * FROM `products` inner join `category` on `products`.`category`=`category`.`id`");
  }
  
  while($row=$stmt->fetch(PDO::FETCH_ASSOC)){

  ?>
  <div class="col">
    <div class="card">
      <img src="admin/controller/<?php echo $row['product_image'];?>" class="card-img-top" style="height:250px; width:250px">
      <div class="card-body">
        <h5 class="card-title"><?php echo $row['product_name'];?></h5>
        <p class="card-text"><?php echo $row['product_description'];?></p>
        <h3>$<?php echo $row['product_price'];?></h3>
       
        <a href="book.php?id=<?php echo $row['product_id'] ?>" class="btn btn-primary">Buy</a>
          <a href="oneview.php?id=<?= $row['product_id'] ?>" class="btn btn-outline-secondary">View</a>

      </div>
    </div>
  </div>
  <?PHP } ?>
  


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