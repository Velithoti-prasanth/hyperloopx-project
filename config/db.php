<?php
$host = "localhost";
$user = "root";        
$pass = "";            
$db   = "hyperloopx";  
$port = 3307;          

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

/* DEFINE BASE_URL ONLY IF NOT ALREADY DEFINED */
if (!defined('BASE_URL')) {
    define("BASE_URL", "/HYPERLOOPX_FULL_PROJECT/");
}
?>