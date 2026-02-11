<?php
    include "connection.php";
    error_reporting(0);
		$fn=$_GET['fn'];
		$ln = $_GET['ln'];
		$in = $_GET['in'];
		$dep =$_GET['dep'];
		$eml = $_GET['eml'];
		$un = $_GET['un'];
		$pd = $_GET['pd'];
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" type="text/css" href="style.css">
	<title>Sign up Student</title>
</head>
<body>
	<div  class="signin_box">
		<div id="main">
			
			<div id="submain">
				<div id="formholder">
				<div id="titletop">
				<h1>BOOK UPDATE</h1>
				</div>
					<form method="post">
						BOOK Name :<input type="text" name="bname" required value="<?php echo $fn;?>"><br><br>
						Detail : 
						<input type="text" name="lname" value="<?php echo $ln;?>"><br><br>
						Author : 
						<input type="text" name="author" required value="<?php echo $in;?>"><br><br>
						<label for="category">Category :</label>
					    <select id="bname" name="category" required>
						<option value="default">------</option>
						    <option value="Software">Software</option>
						    <option value="Computer Science">Computer Science</option>
						    <option value="Information Technology">Information Technology</option>
						    <option value="fiction">Fiction</option>
					    </select><br><br>
						Price : 
						<input type="text" name="price"  value="<?php echo $eml;?>"><br><br>
						Quantity : 
						<input type="text" name="quantity" required value="<?php echo $un;?>">
						<br><br>  
						<input id="btn1" type="submit" name="btn_sub" id="btn_sub" value="Update">
					
					</form>
				</div>
			</div>
		</div>
	</div>
</body>
</html>
<?php
	if(isset($_POST['btn_sub']))
	{
		$msg = "";
		$bname = $_POST['bname'];
		$detail = $_POST['detail'];
		$author =$_POST['author'];
		$isbn = $_POST['isbn'];
		$category = $_POST['category'];
		$price = $_POST['price'];
		$quantity = $_POST['quantity'];
		$sql = "UPDATE add_book SET bname='$bname', detail='$detail', author='$author', isbn='$isbn', category='$category', price='$price', quantity='$quantity' ";
		$result = mysqli_query($con,$sql);
		if(!$result)
		{
			$msg = "Update Failed, Try Again";
		}
		$msg = "Update Success !";
		header("Location: book_list.php");
	}
?>