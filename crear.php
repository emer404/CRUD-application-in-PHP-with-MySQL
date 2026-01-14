<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

<?php if (isset($_SESSION['mensaje_exito'])): ?>
  <div class="toast toast-exito">
    <?= $_SESSION['mensaje_exito']; ?>
  </div>
<?php unset($_SESSION['mensaje_exito']); endif; ?>

<?php if (isset($_SESSION['mensaje_error'])): ?>
  <div class="toast toast-error">
    <?= $_SESSION['mensaje_error']; ?>
  </div>
<?php unset($_SESSION['mensaje_error']); endif; ?>

<h2 class="titulo">Crear usuario</h2>

<form action="guardar.php" method="POST">

    <label>Nombre</label>
    <input type="text" name="Nombre" placeholder="Nombre de usuario" required>

    <label>Apellido</label>
    <input type="text" name="Apellido" placeholder="Apellido de usuario" required>

    <label>Contraseña</label>
    <input type="password" name="Contrasena" placeholder="Contraseña segura" required>

    <button type="submit">Registrar</button>

    <a href="index.php">Cancelar</a>

</form>

</body>
</html>
