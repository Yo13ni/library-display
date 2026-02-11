<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>library managment website</title>
</head>
<body>
    <div class="container">
        <header>
            <div class="nav_bar">
                <p id="icon">Library</p>
                <ul>
                    <li><a id="a" href="#">HOME</a></li>
                    <li><a id="a" href="book_interface.php">BOOKS</a></li>
                    <li><a id="a" href="about.php">ABOUT US</a></li>
                    <li><a id="a" href="contactus.php">CONTACT US</a></li>
                    <li><div class=logs>
                        <a id="btn1" href="login_type.php" type="button">LOG IN</a>
                      </div>     
                    </li>
                   
                </ul>
            </div>
        </header>
    <section class="home">
       <div class="title">
        <h1>WELCOME TO ONLINE LIBRARY</h1>
        <P>Explore And Borrow Books Online</P>
        <div class="buttons"></div>
        <button class="btn1"><a href="login_type.php">LOG IN</a></button>
        <button class="btn2"><a href="book_interface.php">BOOKS</a></button>
       </div>
       </div>

       
       <?php include 'footer.php'; ?>
























</body>
</html>