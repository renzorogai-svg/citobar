<?php    // 26/12/2024

if(isset($_POST['todo']))$todo=$_POST['todo'];
if($todo=='2'){
include'conexion.php'; 
$consulta = "DELETE  FROM reservas";  
if ($conexion->query($consulta) === TRUE) {
      } else {
    echo "Error: ". $consulta. "<br>" . $con->error;
      }
$consulta =" ALTER TABLE reservas AUTO_INCREMENT=1 ";
if ($conexion->query($consulta) === TRUE) {
} else {
echo "Error: ". $consulta. "<br>" . $con->error;
}
}


if(isset($_POST['Id'])){

$Id=$_POST['Id'];
include'conexion.php'; 
$consulta = "SELECT * FROM reservas  WHERE Id='$Id'"; 
$resultado = mysqli_query($conexion,$consulta);
$data=mysqli_fetch_array($resultado);
$evento=$data['evento'];

$consulta = "DELETE FROM reservas WHERE evento='$evento'";  
if ($conexion->query($consulta) === TRUE) {
      } else {
    echo "Error: ". $consulta. "<br>" . $con->error;
     }

$conexion->close();
    }
?>
