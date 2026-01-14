<?php 
$conexion = new mysqli("localhost", "root", "", "crud");

if($conexion -> connect_error){
    die("Error de conexion: " .$conexion -> connect_error);
}
?>