<?php

include_once('config.php');

if(isset($_POST['update']))
{
	$id = $_POST['id'];
	$title = $_POST['title'];
	$length = $_POST['length'];
	$type = $_POST['type'];
    $ratings = $_POST['ratings'];
    $pricetickets = $_POST['pricetickets'];
	

	$sql = "UPDATE movies SET title=:title, length=:length, type=:type, ratings=:ratings, pricetickets=:pricetickets WHERE id=:id";
	$prep = $conn->prepare($sql);
	$prep->bindParam(':id', $id);
	$prep->bindParam(':title', $title);
    $prep->bindParam(':length', $length);
    $prep->bindParam(':type', $type);
	$prep->bindParam(':ratings', $ratings);
    $prep->bindParam(':pricetickets', $pricetickets);


	$prep->execute();

	header("Location:movie_dashboard.php");
}


?>