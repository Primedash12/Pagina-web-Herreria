<?php
    session_start();

    if(isset($_SESSION['correo'])){
        header("location: Login_registro");
    }


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN BLACKSMITHING DLC</title>
   

    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="../imagenes/favicon.png">

    <link rel="stylesheet" href="../css/login_registro.css">
</head>
<body>

        <main>

            <div class="contenedor__todo">
                <div class="caja__trasera">
                    <div class="caja__trasera-login">
                        <h3>¿Ya tienes una cuenta?</h3>
                        <p>Inicia sesión para entrar en la página</p>
                        <button id="btn__iniciar-sesion">INICIAR SESION</button>
                    </div>
                    <div class="caja__trasera-register">
                        <h3>¿Aún no tienes una cuenta?</h3>
                        <p>Regístrate para poder acceder</p>
                        <button id="btn__registrarse">Regístrarse</button>
                    </div>
                </div>

                <!--Formulario de Login y registro-->
                <div class="contenedor__login-register">
                    <!--Login-->
                    <form action="validacion_login.php" method= "POST" class="formulario__login">
                        <h2>INICIAR SESION</h2>
                        <input type="text" placeholder="Correo Electronico" name="correo">
                        <input type="password" placeholder="Contraseña" name= "contraseña">
                        <button>ENTRAR</button>
                    </form>

                    <!--Register-->
                    <form action="registro_usuario.php" method="POST" class="formulario__register">
                        <h2>REGISTRARSE</h2>
                        <input type="text" placeholder="Usuario"name= "usuario">
                        <input type="text" placeholder="Nombres" name="nombre">
                        <input type="text" placeholder="Apellido Paterno" name="paterno">
                        <input type="text" placeholder="Apellido Materno" name="materno">
                        <input type="text" placeholder="Correo Electronico" name="correo">
                        <input type="numerico" placeholder="Telefono" name="telefono">
                        <input type="password" placeholder="Contraseña" name ="contraseña">
                        <input type="password" placeholder="Repetir contraseña" name="segunda_contraseña">


                        <p>Tipo de Usuario</p>
<?php
    include 'ConexionBD.php';

$query_rol = mysqli_query($conexion, "SELECT * FROM roles");
$result_rol = mysqli_num_rows($query_rol)
?>

<select name="id_rol" class="form-select" aria-label="Default select example">
<?php
 if($result_rol >0)
 {
    while($rol =mysqli_fetch_array($query_rol)){
?>
 <option value="<?php echo $rol['id_rol']?>"><?php echo $rol['rol']?></option>
 <?php
 }


 }
?>
</select>

                        <button>REGISTRARSE</button>
                    </form>
                </div>
            </div>

        </main>

        <script src="../Scrips/scrip_login_registro.js"></script>
        <script src="../Scrips/contraseña.js"></script>
</body>
</html>