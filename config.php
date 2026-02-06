<?php
$host = "127.0.0.1";     
$port = 3308;            
$db   = "quest_manager"; 
$user = "root";          
$pass = "tanha2003";              

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
