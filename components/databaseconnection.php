<?php
$hostname = '127.0.0.1';
$username = 'root';
$password = '';
$database = 'dbname';

$productsTable = "
            create table `products`(
                `id` int auto_increment primary key,
                `name` varchar(10) not null,
                `price` float(10,2) not null
            );";

$connection = mysqli_connect($hostname,$username, $password, $database);

if(mysqli_connect_error()){
    $connection = mysqli_connect($hostname,$username, $password);
    if($connection->query("CREATE DATABASE `".$database."`;")){
       $connection = mysqli_connect($hostname,$username, $password, $database);
       if($connection->query($productsTable)){
         
       } 
    }
    
}


