<?php

include_once("db.php");

 try {
     $pdo = new PDO("mysql:host=$host; dbname=$db", $user,$pass);

     $sql= "CREATE TABLE movies (id INT (6) NOT NULL AUTO_INCREMENT PRIMARY KEY,
     title VARCHAR(255) NOT NULL,
     length INT(5) NOT NULL,
     type VARCHAR(255) NOT NULL,
     ratings FLOAT(2) ,
     pricetickets FLOAT(2) NOT NULL )";

     $pdo->exec($sql);

     echo "Tabela u krijua me sukses";

 }
 catch(Expetion $e){
     echo"Tabela nuk u krijua";
 }  

 ?>