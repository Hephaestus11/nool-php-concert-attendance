<?php

//Database setup
$host = "localhost"; 
$user = "root"; //Default user on Xampp
$password = ""; //No password on Xampp
$dbname = "attendance-records"; //Data base name created on PhpMyAdmin

//Data Source Name (DSN) - This is the connection string that tells PDO where to connect
$dsn = "mysql:host={$host};dbname={$dbname}";

//Create a PDO instance - This is the connection to the database
$pdo = new PDO($dsn, $user, $password);

//Set the time zone - This is to ensure that the time is set to the correct time zone
$pdo->exec("SET time_zone = '+08:00';")

?>