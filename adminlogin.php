<?php
	include "connection.php";
	$msg = "";
	if(isset($_POST['btn_sub']))
	{
		session_start();
		$uname = $_POST['uname'];
		$pass = $_POST['pass'];
		$chk = "SELECT * FROM Admin WHERE username = '$uname' && password = '$pass'";
		$result = mysqli_query($con,$chk);
		$num = mysqli_num_rows($result);
		if($num == 1)
		{
			$_SESSION['user'] = $uname;
			$msg = "Successfully Login";
			header('location:dashbored.php');
		}else{
			$msg = "Login Failed, Try Again";
		}
	}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" type="text/css" href="style.css">
	<title>Admin Login</title>
</head>
<body>	
	<div class="box">
		<div id="main">
			<div class="titletop">
				<h1>Login As Admin</h1>
			</div>
			<div id="submain">
				<div id="formholder">
					
					<form method="post">
						<br>Username :<input type="text" name="uname" required="required"><br><br><br>
						Password :
						<input type="password" name="pass" required="required">
						<br>
						<p style="color: red"><?php echo $msg;?></p>
						<input class="btn1" type="submit" name="btn_sub" id="btn_sub" value="Login">
					</form>
				</div>
				<div id="msgbottom">
					<p>
						Do not have acccount?  
						<a href="adminsignup.php">   Signup here</a>
					</p>
				</div>
				<div class="return">
				<h3><a href="home.php">Return to Home</a></h3>
			</div>
			</div>
		</div>
	</div>
</body>
</html>