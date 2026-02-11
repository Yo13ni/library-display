<?php

include "connection.php";
$msg = "";
if(isset($_POST['submit']))
{
    session_start();
    header('location:adminlogin.php');
    
    $fname = $_POST['irstname'];
    $lname = $_POST['lastname'];
    $email = $_POST['mail'];
    $uname = $_POST['username'];
    $pass = $_POST['password'];
    $chk = "SELECT * FROM Admin WHERE username = '$uname'";
    $result = mysqli_query($con,$chk);
    $num = mysqli_num_rows($result);
    if($num == 1)
    {
        $msg = "Username already taken";
    }else{
        $siup = "INSERT INTO Admin (firstname,lastname,email,username,password) VALUES ('$fname','$lname','$email','$uname','$pass')";
        mysqli_query($con,$siup);
        $msg = "Signup successfuly";
        header('location:adminlogin.php');
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>signup</title>
</head>
<body>
   

    <div class="panel-body">
        <form name="signup" method="post">
<div class="form-group">
    <h3>ADMIN SIGN UP</h3>
<label>Enter First Name:</label>
<input class="form-control" type="text" name="firstname" autocomplete="off" required />
</div>
<div class="form-group">
<label>Enter last Number :</label>
<input class="form-control" type="text" name="lastname" />
</div>                  
<div class="form-group">
<label>Enter Email:</label> <br>
<input class="form-control" type="email" name="email" id="emailid" onBlur="checkAvailability()"  autocomplete="off" required  />
</div>
<div class="form-group">
    <label>Enter username:</label>
    <input class="form-control" type="text" name="username"   />
    </div>
<div class="form-group">
<label>Enter Password:</label>
<input class="form-control" type="password" name="password" autocomplete="off" required  />
</div>    
<button type="submit" name="submit" class="signup" id="submit">Register Now </button>

                </form>
        </div>
</body>
</html>