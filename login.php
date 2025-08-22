<?php
include 'config.php';
$admin=new Admin();

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="user.css">

</head>
<body>
    <div class="page">
        
        <form action="controller/login.php" method="post">
           <h1>Login form</h1>

            <label for="">Email</label>
            <input type="text" name="email"><br></br>
            <label for="">Password:</label>
            <input type="number" name="password"><br></br>

            <button class="btn" name="button"  type="submit">Submit</button>
        </form>
    </div>
    
</body>
</html>