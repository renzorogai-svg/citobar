<?php    // 08/12/2024
include'conexion.php';  
$evento=$_POST['evento'];
$fecha=$_POST['fecha'];
$costo=$_POST['costo'];
$ev=1;
$mesa='0';
$sillas='-';
$estado='0';
$hora='-';
$nombre='-';
$apellido='-';
$cedula='-';
$telefono='-';
$costo='-';
$forma='-';
$comprobante='-';
$sillas='-';
$visto=0;
$A='0';
$B='0';
$C='0';
$D='0';
$E='0';
$F='0';
$G='0';
$H='0';
$X='0';
$Y='0';

$consulta = "INSERT INTO reservas (mesa,sillas,estado,fecha,hora,nombre,apellido,cedula,telefono,evento,ev,costo,forma,comprobante,A,B,C,D,E,F,G,H,X,Y,visto) VALUES ('$mesa','$sillas','$estado','$fecha','$hora','$nombre','$apellido','$cedula','$telefono','$evento','$ev','$costo','$forma','$comprobante','$A','$B','$C','$D','$E','$F','$G','$H','$X','$Y','$visto')";   
if ($conexion->query($consulta) === TRUE) {
} else {
echo "Error: ". $consulta. "<br>" . $con->error;
}
echo "Agregando 37 mesas...".'<br>';
$ev=0;
$consulta = "SELECT * FROM reservas WHERE evento ='$evento'"; 
$result = mysqli_query($conexion,$consulta);
$data=mysqli_fetch_array($result);
for($i=1;  $i<38; $i++){
$mesa =$i;    
$consulta = "INSERT INTO reservas (mesa,sillas,estado,fecha,hora,nombre,apellido,cedula,telefono,evento,ev,costo,forma,comprobante,A,B,C,D,E,F,G,H,X,Y,visto) VALUES ('$mesa','$sillas','$estado','$fecha','$hora','$nombre','$apellido','$cedula','$telefono','$evento','$ev','$costo','$forma','$comprobante','$A','$B','$C','$D','$E','$F','$G','$H','$X','$Y','$visto')";   
if ($conexion->query($consulta) === TRUE) {
} else {
echo "Error: ". $consulta. "<br>" . $con->error;
 }
}
$conexion->close();
echo "Evento agregado...ok";
?>
<meta http-equiv = "refresh" content = "1;inicio.html">  </meta> 