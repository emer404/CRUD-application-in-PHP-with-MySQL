<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
</head>
<body>
<?php 
include("conexion.php");
$resultado = $conexion -> query("SELECT * FROM usuarios");
?>

    <a href="crear.php">
        <button type="button">Agregar usuario</button>
    </a>

    <a href="index.php">
        <button type="button">Cerrar sesion</button>
    </a>
    <table class="mitabla" border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Contraseña</th>
                <th>TXT</th>
                <th width="5%">Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php while($row = $resultado -> fetch_assoc()) { ?> 
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['Nombre_usuario'] ?></td>
                    <td><?= $row['Apellido_usuario'] ?></td>
                    <td><?= $row['Contrasena_usuario'] ?></td>
                    <td>
                        <form action="txt.php" method="POST">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <input type="hidden" name="Nombre_usuario" value="<?= $row['Nombre_usuario'] ?>">
                            <input type="hidden" name="Apellido_usuario" value="<?= $row['Apellido_usuario'] ?>">
                            <input type="hidden" name="Contrasena_usuario" value="<?= $row['Contrasena_usuario'] ?>">
                            <button type="submit">enviar txt</button>
                        </form>
                    </td>
                    <td>
                        <form action="editar.php" method="POST">
                            <input type="hidden" name="id" value="<?= $row['id'] ?> ">
                            <button type="submit">Editar</button>
                        </form>
                    </td>
                    <td>
                        <form action="eliminar.php" method="POST">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    
</body>
</html>