<?php
include 'config.php';
$admin=new Admin();
$id=$_GET['id'];
if(!isset($_SESSION['id'])){
    header("location:login.php");
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
   <div class="booking">
    <div class="controll">
        <h5>Book Bus</h5>
        <form method="post" action="controllerbooking/booknow.php" enctype="multipart/form-data ">
           <label for="exampleInputEmail1" class="form-label">Your name</label>
        <input type="text" class="form-control" id="exampleInputEmail1" name="user_name" >
                                     
           
         <label for="exampleInputEmail1" class="form-label">Description</label>
        <input type="text" class="form-control" id="exampleInputEmail2" name="user_description"    ><br></br>
                                     
         <label for="exampleInputEmail1" class="form-label">Email</label>
        <input type="text" class="form-control" id="exampleInputEmail2" name="user_email" 
                                        ><br></br>
         <label for="exampleInputEmail1" class="form-label">Contact</label>
        <input type="number" class="form-control" id="exampleInputEmail2" name="user_contact" 
                                        ><br></br>

        <label for="pickup_date">Pickup Date:</label>
        <input type="date" id="pickup-date" name="pickup_date" required>

        <label for="return_date">Return Date:</label>
        <input type="date" id="return-date" name="return_date" required>
         <label for="exampleInputEmail1" class="form-label">Additional message</label>
        <input type="text" class="form-control" id="exampleInputEmail2" name="additional_msg" 
                                        ><br></br>
                                         
        <input type="hidden" id="vehicle_id" name="vehicle_id" value="<?php echo $id;?>"required>
         
         <button name="product_button">confirm</button>
         
         
    
    </div>
   </div>
    
      
</body>
</html>