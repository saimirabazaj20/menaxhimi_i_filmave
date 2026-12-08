<?php 

include_once("config.php");

$id = $_GET['id'];

$sql = "DELETE FROM movies WHERE id=:id";

$getMovies = $conn->prepare($sql);

$getMovies->bindParam(':id', $id);

$getMovies->execute();

header('Location:dashboard.php');

	
?>