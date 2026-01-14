<?php 
include("conexion.php");

$id = $_POST['id'] ?? '';

if ($id === ''){
    echo "Id invalido";
    exit;
}

$resultado = $conexion -> query("SELECT * FROM usuarios WHERE id = $id");
$usuarios = $resultado -> fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar perfil</title>
</head>
<body>
    <a href="index.php">
        <button type="submit">Regresar</button>
    </a>
    <h1>editar perfil de usuario</h1>
    <form action="actualizar.php" method="POST">
        <input type="hidden" name="id" value="<?= $usuarios['id']?>">
        <input type="text" name="Nombre_usuario" value="<?= $usuarios['Nombre_usuario'] ?>" required>
        <input type="text" name="Apellido_usuario" value="<?= $usuarios['Apellido_usuario']?>" required>
        <input type="text" name="Contrasena_usuario" value="<?= $usuarios['Contrasena_usuario']?>"required>

        <button type="submit">actualizar</button>
    </form>
</body>
</html>