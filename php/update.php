<?php

include("ConexionBD.php");
$conexion=conectar();

$usuario=$_POST['usuario'];
$nombre=$_POST['nombre'];
$paterno=$_POST['paterno'];
$materno=$_POST['materno'];
$telefono=$_POST['telefono'];
$correo=$_POST['correo'];
$contraseña=$_POST['contraseña'];

$sql="UPDATE registro SET usuario='$usuario',nombres='$nombres',paterno='$paterno',materno='$materno' WHERE usuario='$usuario'";
$query=mysqli_query($conexion,$sql);

    if($query){
        header("Location:lista_usuario.php");
    }else{

        echo '
        <script>alert("No se pudo actualizar el usuario: '.mysqli_error($conexion).'");
    
            window.location= "lista_usuarios";
        </script>
        ';
    
    }
?>