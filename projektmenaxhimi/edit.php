<?php

include_once('config.php');

if(isset($_POST['update']))
{
	$id = $_POST['id'];
	$username = $_POST['name'];
	$name = $_POST['surname'];
	$surname = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
	

	$sql = "UPDATE users SET name=:name, surname=:surname, username=:username, email=:email, password=:password WHERE id=:id";
	$prep = $conn->prepare($sql);
	$prep->bindParam(':id', $id);
	$prep->bindParam(':name', $name);
    $prep->bindParam(':surname', $surname);
    $prep->bindParam(':username', $username);
	$prep->bindParam(':email', $email);
    $prep->bindParam(':password', $password);


	$prep->execute();

	header("Location:dashboard.php");
}


?>