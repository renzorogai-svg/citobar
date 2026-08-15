<?php    // 23/10/2024
include'conexion.php';  
$Id = $_POST['Id'];
$consulta = "SELECT * FROM reservas WHERE Id = $Id"; 
$result = mysqli_query($conexion,$consulta);
$data=mysqli_fetch_array($result);
$visto=$data['visto'];
if($visto==0){
$visto=1;
}else $visto=0;
$consulta = "UPDATE reservas SET visto='$visto' WHERE Id=$Id";
if ($conexion->query($consulta) === TRUE) {
      } else {
    echo "Error: ". $consulta. "<br>" . $con->error;
     }
$conexion->close();
?>
