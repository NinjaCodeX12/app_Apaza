<?php
$host = "localhost";
$user = "julio";
$pass = "123";
$db   = "bd_apaza";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>