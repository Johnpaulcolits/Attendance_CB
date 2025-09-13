<?php


$host = "localhost";
$username = "root";
$password = "";
$database = "cb";

$conn = new mysqli($host, $username, $password, $database);

if(!$conn){
die("Connection Error" . mysqli_connect_error());
}


?>