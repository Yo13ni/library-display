<?php
	session_start();
	if(!isset($_SESSION['user']))
	{
		header('location:adminlogin.php');
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Liberary</title>
</head>
<body>
<div class="container">
<div class="he">

    <button type="reset" class="logout"><a href="adminlogin.php">LOG OUT</a></button>
    <h2>Hello <?php echo $_SESSION['user'];?></h2>
    <p>Welcome to admin page  <br> this is the place where admins are work everything related to liberary</p> <hr>
</div>
<p class="dash">functionalities</p>
 <div class="gr">
 <div class="total"><a href="addbook.php">ADD BOOK</a></div>
<div class="borrow"><a href="issuebook.php">BORROW BOOKS</a></div>
<div class="view"><a href="issuedbystudent.php">VIEW BORROWED BOOKS</a></div>
<div class="return"><a href="book_list.php">BOOK LIST</a></div> <br>
<div class="list"><a href="viewstudent.php">STUDENT LIST</a></div>
<div class="list"><a href="adminsignup.php">REGESTER ADMIN</a></div>
 </div>






</div>
    
</body>
</html>