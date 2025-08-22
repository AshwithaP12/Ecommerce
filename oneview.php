<?php
include 'config.php';
$user = new Admin();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sl = $user->ret("SELECT * FROM `products` WHERE  `product_id` = $id");
    $row = $sl->fetch(PDO::FETCH_ASSOC);
} else {
    echo "Invalid product ID";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Product Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  
</head>
<body>
<div class="container mt-5">
  <div class="card mb-3">
    <div class="row g-0">
      <div class="col-md-4">
        <img src="admin/controller/<?php echo $row['product_image'] ?>" class="img-fluid rounded-start" >
      </div>
      <div class="col-md-8">
        <div class="card-body">
          <h3 class="card-title"><?= $row['product_name'] ?></h3>
          <p class="card-text"><?= $row['product_description'] ?></p>
          <h4 class="text-success">$<?= $row['product_price'] ?></h4>
          <a href="productuser.php?id=<?= $row['product_id'] ?>" class="btn btn-success">Buy Now</a>
         
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
