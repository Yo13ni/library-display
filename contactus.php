<?php
	include "connection.php";
	$msg = "";
	if(isset($_POST['btn_sub']))
	{
		session_start();
		$email = $_POST['email'];
		$message = $_POST['message'];
		$chk = "SELECT * FROM contact_us WHERE email = '$email'";
		$result = mysqli_query($con,$chk);
		$num = mysqli_num_rows($result);
		if($num == 1)
		{
			$msg = "hey";
		}else{
			$sendmessage = "INSERT INTO contact_us (email,massage) VALUES ('$email','$message')";
			mysqli_query($con,$sendmessage);
			$msg = "Send successfuly";
			header('location:contactus.php');
		}
	}
  ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>contact us</title>
</head>
<body>

<section id="page-header" class="about-header">

        <h2>#Let's_talk</h2>

        <p>LEVE A MESSAGE, We love to hear from you</p>

    </section>
    <section class="c">
     <div id="container">
          <div class="content">
            <div class="left-side">
              <div class="address details">
            
                <div class="topic">Address</div>
                <p>Debre Markos,Ethiopia</p>
                
              </div>
              <div class="phone details">
                <i class="fas fa-phone-alt"></i>
                <div class="topic">Phone</div>
                <p>0955178307</p>
                <p>0982006956</p>
              </div>
              <div class="email details">
                
                <div class="topic">Email</div>
                <p>yonatanawoke27@gmail.com</p>
                <p>onilnelibrary@gmail.com</p>
              </div>
            </div>
            <div class="right-side">
              <div class="topic-text">Send us a message</div>
              <p class="topic">If you have any work from me or any types of quries related to my tutorial, you can send me message from here. It's my pleasure to help you.</p>
            <form method="post" action="contactus.php">
              <div class="input-box">
                <input type="text" placeholder="Enter your name" name="email">
              </div>
              <div class="input-box">
                <textarea name="message"  placeholder="Enter your email"></textarea>
              </div>
              <div class="input-box message-box">
                
              </div>
              <div class="button">
                <input type="button" value="Send Now" name="btn_sub" href="addbooksuccess.php">
              </div>
            </form>
          </div>
          </div>
        </div>
</section>
<?php include 'footer.php'; ?>
</body>
</html>