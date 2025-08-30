<?php

    include 'ConexionBD.php'

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
	<title></title> 
    <meta http-equiv="X-UA-Compatible" content="width=device-width, user-scalable=yes, initial-scale=1.0, maximum-scale=3.0, minimum-scale=1.0">
    <link rel="stylesheet" href="../css/usuario.css">
    <link rel="shortcut icon" href="../imagenes/favicon.png">
</head>
<body>
    <section id= "container">
        <h1>PRODUCTOS</h1>
        <a href="../php/menu.php" class="btn_new">INICIO</a>
        <a href="../php/actualizaciones.php" class="btn_insert">INSERTAR</a>
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Color</th>
                <th>Instalacion</th>
                <th>Material</th>
                <th>Precio</th>
              
            </tr>
                
        <?php

                $query = mysqli_query($conexion, "SELECT id_producto, nombre, color, instalacion, material, precio FROM producto");

                $result = mysqli_num_rows($query);
                if($result > 0){

                    while($data = mysqli_fetch_array($query)) {                
            ?>
                  
            <tr>
                <td><?php echo $data["id_producto"]; ?></td>
                <td><?php echo $data["nombre"]; ?></td>
                <td><?php echo $data["color"]; ?></td>
                <td><?php echo $data["instalacion"]; ?></td>
                <td><?php echo $data["material"]; ?></td>
                <td><?php echo $data["precio"]; ?></td>
                <td>
                    <a class="link_edit" href="actualizaciones.php?id=<?php echo$data["id_producto"];?>">Editar</a>
                    
                    <a class="link_delete" href="eliminar.php?id_registro=<?php echo $data["id_producto"]; ?>">Eliminar</a>
                </td>
                
            </tr>

    <?php
        }

     }
?>
    </table>     
    </section>  
</body>
<script src = "../Scrips/eliminar.js"> </script>
</html>