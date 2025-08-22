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
        <h1>Register form</h1>
        <form action="controller/register.php" method="post">
            <label for="">Name:</label>
            <input type ="text" name="name"><br></br>
            <label for="">Email</label>
            <input type="text" name="email"><br></br>
            <label for="">Password:</label>
            <input type="number" name="password"><br></br>

            <button class="btn" name="button" type="submit">Submit</button>
        </form>
    </div>
    
</body>
</html>