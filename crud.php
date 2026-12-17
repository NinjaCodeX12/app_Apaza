<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.html");
    exit;
}
require 'conexion.php';

// CREAR o ACTUALIZAR
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id       = $_POST['id'] ?? '';
    $nombre   = trim($_POST['nombre']);
    $usuario  = trim($_POST['usuario']);
    $password = trim($_POST['password']);
    $correo   = trim($_POST['correo']);

    if ($id) {
        $stmt = $conn->prepare("UPDATE usuarios SET nombre=?, usuario=?, password=?, correo=? WHERE id=?");
        $stmt->bind_param("ssssi", $nombre, $usuario, $password, $correo, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, usuario, password, correo) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $usuario, $password, $correo);
    }
    $stmt->execute();
    header("Location: crud.php");
    exit;
}

// ELIMINAR
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: crud.php");
    exit;
}

// CARGAR DATOS PARA EDITAR
$edit = ['id'=>'', 'nombre'=>'', 'usuario'=>'', 'password'=>'', 'correo'=>''];
if (isset($_GET['editar'])) {
    $id = (int)$_GET['editar'];
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) $edit = $row;
}

$usuarios = $conn->query("SELECT * FROM usuarios ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CRUD Usuarios | Apaza</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Gestión de Usuarios — Bienvenido, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?></h3>
    <a href="logout.php" class="btn btn-outline-danger btn-sm">Cerrar sesión</a>
  </div>

  <!-- Formulario Crear / Editar -->
  <div class="card mb-4">
    <div class="card-header"><?= $edit['id'] ? 'Editar Usuario' : 'Nuevo Usuario' ?></div>
    <div class="card-body">
      <form method="POST" class="row g-3">
        <input type="hidden" name="id" value="<?= $edit['id'] ?>">
        <div class="col-md-3">
          <input type="text" name="nombre" class="form-control" placeholder="Nombre" value="<?= htmlspecialchars($edit['nombre']) ?>" required>
        </div>
        <div class="col-md-2">
          <input type="text" name="usuario" class="form-control" placeholder="Usuario" value="<?= htmlspecialchars($edit['usuario']) ?>" required>
        </div>
        <div class="col-md-2">
          <input type="text" name="password" class="form-control" placeholder="Contraseña" value="<?= htmlspecialchars($edit['password']) ?>" required>
        </div>
        <div class="col-md-3">
          <input type="email" name="correo" class="form-control" placeholder="Correo" value="<?= htmlspecialchars($edit['correo']) ?>">
        </div>
        <div class="col-md-2 d-flex gap-2">
          <button type="submit" class="btn btn-primary w-100"><?= $edit['id'] ? 'Actualizar' : 'Guardar' ?></button>
          <?php if ($edit['id']): ?>
            <a href="crud.php" class="btn btn-secondary">X</a>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>

  <!-- Tabla de Usuarios -->
  <div class="card">
    <div class="card-body">
      <table class="table table-bordered table-striped mb-0">
        <thead class="table-dark">
          <tr><th>ID</th><th>Nombre</th><th>Usuario</th><th>Password</th><th>Correo</th><th>Acciones</th></tr>
        </thead>
        <tbody>
          <?php while ($u = $usuarios->fetch_assoc()): ?>
          <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['nombre']) ?></td>
            <td><?= htmlspecialchars($u['usuario']) ?></td>
            <td><?= htmlspecialchars($u['password']) ?></td>
            <td><?= htmlspecialchars($u['correo']) ?></td>
            <td>
              <a href="crud.php?editar=<?= $u['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
              <a href="crud.php?eliminar=<?= $u['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>