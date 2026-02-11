<?php
	include "connection.php";
	if(isset($_GET['user'])){
		$user = $_GET['user'];
		$delete = mysqli_query($con,"DELETE FROM add_book WHERE username='$user'");
	}
	$select = "SELECT * FROM Student";
	$query = mysqli_query($con,$select);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel=stylesheet href="style.css">
    <title>Document</title>
</head>
<body>
<div id="outer">
		<div id="main">
			<div id="titletop">
				<h1>List Books</h1>
			</div>
			<div id="return">
				<h3 id="h3"><a href="stu_dashhbored.php">Return to student page</a></h3>
			</div>
			<div id="submain">
				<table id="tbl" border="1">
					<thead>
						<tr>
                        <th>No.</th>
							<th>Book name</th>
							<th>detail</th>
							<th>author</th>
							<th>ISBN</th>
							<th>Catagory</th>
							<th>price</th>
							<th>Quantity</th>
							<th>Modify</th>
							
						</tr>
					</thead>
					<tbody>
						<?php
								include "connection.php";
								$sql = "SELECT * FROM add_Book";
								$result = mysqli_query($con,$sql);
								$num = 0;
								while ($row=mysqli_fetch_array($result)) 
								{
									$num++;
							?>
						<tr>
							<td><?php echo $num; ?></td>
							<td><?php echo $row['bookname']; ?></td>
							<td><?php echo $row['detail']; ?></td>
							<td><?php echo $row['author']; ?></td>
							<td><?php echo $row['isbn']; ?></td>
							<td><?php echo $row['category']; ?></td>
							<td><?php echo $row['price']; ?></td>
                            <td><?php echo $row['quantity']; ?></td>
							<td>
							<a href='bookupdate.php?fn=".$row['firstname']."&ln=".$row['bookname']."&in=".$row['detail']."&dep=".$row['author']."&eml=".$row['isbn']."&un=".$row['calatgory']."&pd=".$row['price']."'>Update</a>
										<a href="">Delete</a>
										
										</td>
						</tr>
						<?php 
							}
						?>
					</tbody>
				</table>
			</div>
		</div>
	</div>    

</body>
</html>