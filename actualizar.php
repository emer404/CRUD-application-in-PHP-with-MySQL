<?php
include ("conexion.php");

$ID = $_POST['id'];
$Nombre = $_POST['Nombre_usuario'];
$Apellido = $_POST['Apellido_usuario'];
$Contrasena = $_POST['Contrasena_usuario'];

$sql = "UPDATE usuarios SET Nombre_usuario ='$Nombre', Apellido_usuario='$Apellido', Contrasena_usuario='$Contrasena' WHERE id=$ID";

if ($conexion -> query($sql)){
    header("Location: tablauser.php");
}else{
    echo "Error: " .$conexion -> error;
}
?>