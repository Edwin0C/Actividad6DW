<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$db = "db_eventos";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>