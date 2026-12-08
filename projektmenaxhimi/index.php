<?php

$host = "localhost";
$user = "root";
$db = "Menaxhimi_I_Filmave";
$pass = "";


// try {
//     $conn = new PDO("mysql:host = $host; dbname = $db;", $user , $pass);

//     echo "Connected";
// }
// catch (Exeption $e) {
//     echo "Not connected";
// };



// try{
//     $conn = new PDO("mysql:host=$host", $user,$pass);

//     $sql = "CREATE DATABASE Menaxhimi_I_Filmave";
//     $conn->exec($sql);

//     echo "Databasa u krijua";
// }
// catch (Exception $e){
//     echo "Databaza nuk eshte kriju";
// }



// try {
//     $pdo = new PDO("mysql:host=$host; dbname=$db", $user,$pass);

//     $sql= "CREATE TABLE users (id INT (6) NOT NULL AUTO_INCREMENT PRIMARY KEY,
//     username VARCHAR(30) NOT NULL, password VARCHAR(30) NOT NULL )";

//     $pdo->exec($sql);

//     echo "Tabela u krijua me sukses";

// }
// catch(Expetion $e){
//     echo"Tabela nuk u krijua";
// }  


try {

$pdo = new PDO("mysql:host=localhost;dbname=$db",$user,$pass    );

$sql = "ALTER TABLE users ADD username VARCHAR(255)";

$pdo->exec($sql);

echo "Kolona u shtua me sukses!!!!!!!!!!!!!!!!!!!!!!!";
}
catch(PDOException $e){
    echo "ERROR";
}








?>