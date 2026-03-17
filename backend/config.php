<?php
$host = "localhost";
$db = "ecommerce";
$user = "root";      // ton utilisateur MySQL
$pass = "";          // mot de passe MySQL
$conn = new mysqli($host, $user, $pass, $db);
if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}
?>