<?php
$Id=$_POST['Id'];
include'conexion.php';
$consulta = "SELECT * FROM reservas  WHERE Id='$Id'"; 
$resultado = mysqli_query($conexion,$consulta);
$data=mysqli_fetch_array($resultado);
$evento=$data['evento'];
$evento2=str_replace('-',' ',$evento);
$conexion->close();
echo '<a class="vent" ><br>¿ Eliminar ';echo $evento2.' ?'.'
<button class="eli" onclick="eliminar('.$Id.')">eliminar</button> 
<button class="clr" onclick="eliminar()">cancelar</button></a>' 
?>