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
        <h1>Datos de usuarios</h1>
        <a href="../php/menu.php" class="btn_new">INICIO</a>
        <a href="../php/actualizaciones.php" class="btn_insert">INSERTAR</a>
        <table>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Nombre(s)</th>
                <th>Apellido Materno</th>
                <th>Apellido Paterno</th>
                <th>Correo</th>
                <th>Telefono</th>
                <th>Acciones</th>
            </tr>
                
        <?php

                $query = mysqli_query($conexion, "SELECT id_registro, usuario, nombre, paterno, materno, telefono, correo FROM registro");

                $result = mysqli_num_rows($query);
                if($result > 0){

                    while($data = mysqli_fetch_array($query)) {                
            ?>
                  
            <tr>
                <td><?php echo $data["id_registro"]; ?></td>
                <td><?php echo $data["usuario"]; ?></td>
                <td><?php echo $data["nombre"]; ?></td>
                <td><?php echo $data["paterno"]; ?></td>
                <td><?php echo $data["materno"]; ?></td>
                <td><?php echo $data["telefono"]; ?></td>
                <td><?php echo $data["correo"]; ?></td>
                <td>
                    <a class="link_edit" href="../php/actualizaciones.php?id=<?php echo$data["id_registro"];?>">Editar</a>
                    
                    <a class="link_delete" href="eliminar.php?id_registro=<?php echo $data["id_registro"]; ?>">Eliminar</a>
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