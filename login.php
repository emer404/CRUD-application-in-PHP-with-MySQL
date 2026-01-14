<?php
session_start();
include("conexion.php");

$nombre     = trim($_POST['Nombre_usuario'] ?? '');
$contrasena = $_POST['Contrasena_usuario'] ?? '';

if ($nombre === '' || $contrasena === '') {
    $_SESSION['error'] = "Todos los campos son obligatorios";
    header("Location: index.php");
    exit;
}

// Buscar usuario
$sql = "SELECT id, Nombre_usuario, Contrasena_usuario 
        FROM usuarios 
        WHERE Nombre_usuario = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $nombre);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    $_SESSION['error'] = "Usuario no encontrado";
    header("Location: index.php");
    exit;
}

$usuario = $res->fetch_assoc();

// Verificar contraseña
if (!password_verify($contrasena, $usuario['Contrasena_usuario'])) {
    $_SESSION['error'] = "Contraseña incorrecta";
    header("Location: index.php");
    exit;
}

// Login correcto
$_SESSION['id'] = $usuario['id'];
$_SESSION['usuario'] = $usuario['Nombre_usuario'];

header("Location: producto.php");
exit;
