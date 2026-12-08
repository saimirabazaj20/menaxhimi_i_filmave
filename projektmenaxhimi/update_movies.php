<?php 

include_once('config.php');

$id = $_GET['id'];

$sql = "SELECT * FROM movies WHERE id=:id";

$prep = $conn->prepare($sql);

$prep->bindParam(':id', $id);

$prep->execute();

$data = $prep->fetch();

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Edit</title>

	<style>

		form>input {
		    margin-bottom: 10px;
		    font-size: 20px;
		    padding: 5px;
		}

		button {
		    background: none;
		    border: none;
		    border: 1px solid black;
		    padding: 10px 40px;
		    font-size: 20px;
		    cursor: pointer;
		}
	</style>
</head>
<body>
	
	<form action="edit_movies.php" method="POST">
		
	<input type="hidden" name="id" value="<?php echo $data['id']?>"><br>
    <input type="text" name="title" value="<?php echo $data['title']?>"><br>
    <input type="text" name="length" value="<?php echo $data['length']?>"><br>
    <input type="text" name="type" value="<?php echo $data['type']?>"><br>
    <input type="text" name="ratings" value="<?php echo $data['ratings']?>"><br>
    <input type="text" name="pricetickets" value="<?php echo $data['pricetickets']?>"><br>

		<br><br>
		<button type="submit" name="update">UPDATE</button>
       
	</form>
    <a href="movie_dashboard.php">Dashboard</a>
	</body>
</html>



