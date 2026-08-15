<?php    // 07/12/2024
$Id=$_POST['Id'];
//*$evento=$_GET['evento'];
include'conexion.php'; 
$consulta = "DELETE FROM reservas WHERE Id = $Id";
if ($conexion->query($consulta) === TRUE) {
      } else {
    echo "Error: ". $consulta. "<br>" . $con->error;
     }
$conexion->close();
?>

