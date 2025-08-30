<?php
	include 'conexion.php';

	NuevoProducto(
	$_POST['nombre'],
	$_POST['color'], 
	$_POST['instalacion'],
	$_POST['material'],
	$_POST['precio'],);

	function NuevoProducto($id_prod, $nom, $descrip)
	{
		echo $sentencia= "INSERT INTO producto(nombre, color, instalacion, material, precio) 
			VALUES ('$nombre', '$color','$instalacion','$material', '$precio')";
		mysql_query($sentencia) or die (mysql_error());
	}
?>

<script type="text/javascript">
	alert("Producto Ingresado exitosamente");
	window.location.href='index.php';
</script>
