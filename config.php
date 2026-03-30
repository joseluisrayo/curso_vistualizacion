<?php
$host = "192.168.100.20";
$db   = "virtualizacion_upeu";
$user = "root";
$pass = "upeu123";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

session_start();
?>