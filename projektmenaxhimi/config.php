<?php

session_start();


$user="root";
$pass="";
$server="localhost";
$db="Menaxhimi_I_Filmave";

try {
	
	$conn =new PDO("mysql:host=$server;dbname=$db",$user,$pass);


} catch (PDOException $e) {
	echo "error: " . $e->getMessage();
}


?>