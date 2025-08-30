<?php

include("ConexionBD.php");

$id = $_GET["id_registro"];

$eliminar = "DELETE FROM registro WHERE id_registro = '$id'";

$resultado = mysqli_query($conexion, $eliminar);

if($resultado){

    header("location:lista_usuarios.php");

}else{

    echo '
    <script>alert("No se pudo eliminar el usuario: '.mysqli_error($conexion).'");

        window.location= "lista_usuarios";
    </script>
    ';

}



?>
