<?php
session_start();
require 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt =$conn->prepare("SELECT id, nombre, usuario, password FROM usuarios WHERE usuario = ? AND password = ?");
    $stmt->bind_param("ss", $usuario, $password);$stmt->execute();
    $resultado =$stmt->get_result();

    if ($fila =$resultado->fetch_assoc()) {
        $_SESSION['usuario_id'] =$fila['id'];
        $_SESSION['usuario_nombre'] =$fila['nombre'];
        header("Location: crud.php");
        exit;
    } else {
        echo "<script>alert('Usuario o contraseña incorrectos'); window.location='index.html';</script>";
    }
}
?>