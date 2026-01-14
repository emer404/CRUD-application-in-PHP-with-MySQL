<?php
session_start();
include("conexion.php");


$Nombre = trim($_POST['Nombre'] ?? '');
$Apellido = trim($_POST['Apellido'] ?? '');
$Contrasena = $_POST['Contrasena'];


if(empty($Nombre) || empty($Apellido) || empty($Contrasena)) {
    echo "todos los datos son obligatorios";
    exit;
}

$Contrasena_hash = password_hash($Contrasena, PASSWORD_DEFAULT);
$sql = "INSERT INTO usuarios (Nombre_usuario, Apellido_usuario, Contrasena_usuario)
        VALUES (?, ?, ?)";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("sss", $Nombre, $Apellido, $Contrasena_hash);

if ($stmt->execute()) {
    $_SESSION['mensaje_exito'] = "Usuario creado con exito";

    header("Location: crear.php");
    exit;
} else {
    echo "Error: " . $stmt->error;
}

?>