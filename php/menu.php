<?php

 session_start();

    if(!isset($_SESSION['correo'])){

       echo '
            <script>
            
            alert("Porfavor inicie sesion");
            window.location:="Login_registro.php"
         </script>
         ';

        session_destroy();
         die();

     }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MENU BLACKSMITHING DLC</title>
    <script src="https://kit.fontawesome.com/a5d609a3d6.js" crossorigin="anonymous"></script>  
    <link rel="stylesheet" href="../css/menustyle.css">
    <link rel="shortcut icon" href="../imagenes/favicon.png">
   
</head>
<body>

    <header>
        <div class="header__superior">
            <div class="logo">
                <img src="../imagenes/Logo.png" alt="">
            </div>
            <div class="search">
                <input type="search" placeholder="¿Que deseas buscar?">
            </div>
        </div>
            <div class="container__menu">
                <div class="menu"> 
                     <nav>
                        <ul>
                            <li><a href="#" id="selected"></a></li>
                            <li><a href="#">PRODUCTOS</a>
                                <ul>
                                     <li><a href="../php/Puertas.php">PUERTAS</a></li>
                                        <li><a href="../php/Ventanas.php">VENTANAS</a></li>
                                        <li><a href="../php/escaleras.php">ESCALERAS</a></li>
                                        <li><a href="../php/protecciones.php">PROTECCIONES</a></li>
                                        <li><a href="../php/mensulas.php">MENSULAS</a></li>
                                        <li><a href="../php/barandales.php">BARANDALES</a></li>
                                        <li><a href="../php/techos.php">TECHOS</a></li>
                                        <li><a href="../php/adornos.php">ADORNOS DOMESTICOS</a></li>
                                        <li><a href="../php/mesas_y_sillas.php">MESAS Y SILLAS</a></li>
                                        <li><a href="../php/asadores.php">ASADORES</a></li>
                                </ul>
                             </li>
                            <li><a href="../Cotizador/index.php">PRESUPUESTO</a></li>
                            <li><a href="crearproducto.php">CREA TU PRODUCTO</a></li>
                            <li><a href="lista_usuarios.php">CONSULTAR CLIENTES</a></li>
                            <li><a href="../agregar_modificar_eliminar_DB/index.php">CONSULTA PRODUCTOS</a></li>
                          
                            <li><a href="cerrarSesion.php">CERRAR SESION</a><li>
                        </ul>
                    </nav>
                </div>
            </div>
            <section id="banner">
               <div class="capa"></div>
               <div class="info"></div>
               <h1>BIENVENIDOS A BLACKSMITHING DLC</h1>
               <p></p>
               <P>TU TALLER DE HERRERIA MAS CERCA DE TI</P>
            </section>
    </header>
   </body>

</html>