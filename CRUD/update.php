<?php

include("conexion.php");
$con=conectar();

$id_cliente=$_POST['id_cliente'];
$nombre=$_POST['nombre'];
$apellido_p=$_POST['apellido_p'];
$apellido_m=$_POST['apellido_m'];
$telefono=$_POST['telefono'];

$sql="UPDATE cliente SET id_cliente='$id_cliente',nombre='$nombre', apellido_p='$apellido_p', apellido_m='$apellido_m', telefono='$telefono' WHERE id_cliente='$id_cliente'";
$query=mysqli_query($con,$sql);

if($query){
    Header("Location: crud.php");
}
?>