<?php
include 'conexion.php';
$con=conectar();

$id=$_POST['id_cliente'];
$nombre=$_POST['nombre'];
$apellido_p=$_POST['apellido_p'];
$apellido_m=$_POST['apellido_m'];
$telefono=$_POST['telefono'];



$sql="INSERT INTO cliente VALUES('$id','$nombre','$apellido_p','$apellido_m','$telefono')";
$query= mysqli_query($con,$sql);

if($query){
    Header("Location: crud.php");
   
    
}else {
    echo'
        <scrip>
         alert("No se pudo registrar'.mysqli_error($con).'"
         window.location ="crud.php";
        </scrip>
        ';
}
?>