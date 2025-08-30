<?php

    include "ConexionBD.php";

    $usuario= $_POST['usuario'];
    $nombre_completo = $_POST['nombre'];
    $apellido_paterno = $_POST['paterno'];
    $apellido_materno = $_POST['materno'];
    $telefono_celular = $_POST['telefono'];
    $correo_electronico = $_POST['correo'];
    $contraseña = $_POST['contraseña'];
    $validacion_contraseña=$_POST['segunda_contraseña'];
    $rol=$_POST['id_rol'];

//encriptamiento de contraseñas//
    $contraseña= hash('sha512', $contraseña);
    $validacion_contraseña= hash('sha512', $validacion_contraseña);


    $query = "INSERT INTO registro( usuario,nombre, paterno, materno, telefono, correo, contraseña,segunda_contraseña,id_rol)
                VALUES('$usuario','$nombre_completo','$apellido_paterno','$apellido_materno','$telefono_celular','$correo_electronico','$contraseña','$validacion_contraseña','$rol')";
    
   

//validacion de correo//
$verificar_correo= mysqli_query($conexion, "SELECT * FROM registro WHERE correo='$correo' " );

if(mysqli_num_rows($verificar_correo) > 0){
    echo '
        <script>
            alert("Este correo ya existe, intenta con otro diferente");
            window.location= "Login_registro.php";
        </script>
    ';
    exit();
    mysqli_close($conexion);
}

//validacion de usuario//

$verificar_usuario= mysqli_query($conexion, "SELECT * FROM registro WHERE usuario= '$usuario'");

if(mysqli_num_rows($verificar_usuario) > 0){
    echo '
    <script>
        alert("Este usuario ya existe, intenta con otro diferente");
        window.location= "Login_registro.php";
    
    </script>
    ';
    exit();
    mysqli_close($conexion);

    if ($contraseña!= $validacion_contraseña){
        echo' 
        alert("Ambas contraseñas tienen que ser iguales");
        window.location= "Login_registro.php";
        </script>
        ';
        exit();
    }

}


        $ejecutar =mysqli_query($conexion, $query);

    if($ejecutar){
        echo  '
                <script>
                alert("Usuario registrado exitosamente");
                window.location = "Login_registro.php";
                </script>
        
        ';
    }else{
        echo '
        <script>
        alert("Error de registro");
        window.location = "Login_registro.php";
        </script>
        
        ';
    }
    mysqli_close($Conexion);

?>
     