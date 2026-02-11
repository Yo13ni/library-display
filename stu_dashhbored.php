<?php
	session_start();
	if(!isset($_SESSION['user']))
	{
		header('location:studentlogin.php');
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

    <button type="reset" class="logout"><a href="studentlogin.php">LOG OUT</a></button>
    <h2>Hello <?php echo $_SESSION['user'];?></h2>
    <p>Welcome to student page  <br> you can see how many book you have taken from liberary with fine and many more.</p> <hr>
</div>
<p class="dash">functionalities</p>
 <div class="gr">
 <div class="total"><a href="issuedbystudent.php">VIEW BORROWED BOOKS</a></div>
 <div class="total"><a href="book_list.php">VIEW BOOKS WE HAVE</a></div>



 </div>






</div>
    
</body>
</html>