<?php
include("conexion.php");

$id = $_POST['id'] ?? '';

$sql = "DELETE FROM usuarios WHERE id = $id";
if($conexion->query($sql)) {
    header("Location: tablauser.php");
}else{
    echo "error: " .$conexion -> error;
}

?>