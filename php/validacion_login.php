<?php

   session_start();
    include 'ConexionBD.php';


    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña'];

    //Encriptacion de contraseña//
    $contraseña=hash('sha512', $contraseña);

 $validar_login = mysqli_query($conexion, "SELECT correo, contraseña, id_rol FROM registro WHERE 
 correo= '$correo' and contraseña = '$contraseña'");

if(mysqli_num_rows($validar_login)>0){
   $_SESSION['correo']=$correo;
 
  $row= mysqli_fetch_array($validar_login);
 
  if($row['id_rol']==1){
   
   echo 
   '
    <script>
     alert("Bienvenido Administrador");
     window.location = "menu.php";
    </script>
 
   ';
 
  }else if ($row['id_rol' == 2]){
 
   echo 
   '
    <script>
     alert("Bienvenido Cliente");
     window.location = "../menu2/menu2.html";
    </script>
 
   ';
 
 
  }
 
 
 }echo 
 '
  <script>
   alert("El usuario no existe, Porfavor Revisa tus datos");
   window.location = "../Login_registro.php";
  </script>
 
 ';

?>