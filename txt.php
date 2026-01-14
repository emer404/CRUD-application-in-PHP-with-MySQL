<?php 
$id = $_POST['id'];
$Nombre = $_POST['Nombre_usuario'];
$Apellido = $_POST['Apellido_usuario'];
$Contrasena = $_POST['Contrasena_usuario'];

$archivo = fopen("usuarios.txt", "a");

$lineas = 
"id: $id\n" .
"Nombre_usuario $Nombre\n" .
"Apellido_usuario $Apellido\n" .
"Contrasena_usuario $Contrasena\n" .
"--------------------------------------\n";

fwrite($archivo, $lineas);
fclose($archivo);

header("Location: tablauser.php");
exit;

?>