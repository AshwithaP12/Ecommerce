<?php 
include 'config.php';
$admin=new Admin();
if(!isset($_SESSION['id'])){
    header('location:login.php');
}
$userid=$_SESSION['id'];
$booking=$admin->ret("select * from `bookink` inner join `products` on `bookink`.`vehicle_id`=`products`.`product_id` where `bookink`.`uid`='$userid'");


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons (Optional for icons) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            background: linear-gradient(to right, #f8f9fa, #e9ecef);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .details-card {
            background: #fff;
            padding: 35px 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            transition: 0.3s ease-in-out;
        }

        .details-card:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .details-card h4 {
            font-weight: 700;
            margin-bottom: 30px;
            color: #343a40;
        }

        .info-item {
            margin-bottom: 20px;
            font-size: 18px;
            color: #495057;
        }

        .info-item i {
            color: #0d6efd;
            margin-right: 10px;
        }

        .info-item span {
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="row justify-content-center">
            <?php
            
            while($row=$booking->fetch(PDO::FETCH_ASSOC)){

            
                ?>
            <div class="col-md-6 col-lg-5">
                <div class="details-card text-center">
                    <h4><i class="bi bi-card-list"></i> Booking Details</h4>
                    
                    <div class="info-item">
                    <i class="bi bi-person-circle"></i> <span>product:</span> <?php echo $row['product_name'];?><br></br>

                        <i class="bi bi-person-circle"></i> <span>Name:</span> <?php echo $row['user_name'];?>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-currency-rupee"></i> <span>Email</span> <?php echo $row['user_email']?>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-calendar-plus"></i> <span>Start Date:</span> <?php echo $row['pickup_date'];?>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-calendar-check"></i> <span>Return Date:</span> <?php echo $row['return_date'];?>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-check-circle-fill text-success"></i> <span>Status:</span> <?php echo $row['booking_status'];?>
                    </div>
                </div>
            </div>
            <?php }?> 
        </div>
    </div>
   

    <!-- Bootstrap JS (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
