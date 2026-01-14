<?php 
session_start();
?>

<!DOCTYPE html>

<?php if (isset($_SESSION['error'])): ?>
  <div class="toast toast-error">
    <?= $_SESSION['error']; ?>
  </div>
<?php unset($_SESSION['error']); endif; ?>

<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

<h2 class="titulo">Iniciar sesión</h2>

<form action="login.php" method="POST">
    <label>Usuario</label><br>
    <input type="text" name="Nombre_usuario" ><br><br>

    <label>Contraseña</label><br>
    <input type="password" name="Contrasena_usuario" ><br><br>

    <button type="submit">Entrar</button>

    <a href="crear.php">Crear usuario</a>
</form>

</body>
</html>
