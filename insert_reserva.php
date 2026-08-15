<?php    // 02/01/2025
$mesa=$_GET['mesa'];
$evento=$_GET['evento'];
$evento2=str_replace('-',' ',$evento);
//$fecha=$_GET['fecha'];
//$hora=$_GET['hora'];
$fecha=0;
$hora=0;
$visto=0;
if(isset($_POST['A']))$A = $_POST['A'];
else $A=0;
if(isset($_POST['B']))$B = $_POST['B'];
else $B=0;
if(isset($_POST['C']))$C = $_POST['C'];
else $C=0;
if(isset($_POST['D']))$D = $_POST['D'];
else $D=0;
if(isset($_POST['E']))$E = $_POST['E'];
else $E=0;
if(isset($_POST['F']))$F = $_POST['F'];
else $F=0;
if(isset($_POST['G']))$G = $_POST['G'];
else $G=0;
if(isset($_POST['H']))$H = $_POST['H'];
else $H=0;
if(isset($_POST['X']))$X = $_POST['X'];
else $X=0;
if(isset($_POST['Y']))$Y = $_POST['Y'];
else $Y=0;
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$cedula = $_POST['cedula'];
$telefono = $_POST['telefono'];
$costo= $_POST['costo'];
$forma= $_POST['forma'];
$comprobante= $_POST['comprobante'];
if(($A==0)&&($B==0)&&($C==0)&&($D==0)&&($E==0)&&($F==0)&&($G==0)&&($H==0)&&($X==0)&&($Y==0)){
?>
 <h1>No  ha seleccionado ninguna silla</h1>
   <meta http-equiv = "refresh" content = "5;mesa.php?evento=<?php echo $evento ?>&mesa=<?php echo $mesa ?>"> <?php 
}
else{
$asientos=[$A,$B,$C,$D,$E,$F,$G,$H,$X,$Y];
$sillas=implode(" ",$asientos);
//echo $nombre.'<br>';
//echo $sillas;
$ev=0;
$estado=0;
include'conexion.php';
$consulta = "INSERT INTO reservas (mesa,sillas,estado,fecha,hora,nombre,apellido,cedula,telefono,evento,ev,costo,forma,comprobante,A,B,C,D,E,F,G,H,X,Y,visto) VALUES ('$mesa','$sillas','$estado','$fecha','$hora','$nombre','$apellido','$cedula','$telefono','$evento2','$ev','$costo','$forma','$comprobante','$A','$B','$C','$D','$E','$F','$G','$H','$X','$Y','$visto')";   
if ($conexion->query($consulta) === TRUE) {
      } else {
    echo "Error: ". $consulta. "<br>" . $con->error;
     }
     $a=0;$b=0;$c=0;$d=0;$e=0;$f=0;$g=0;$h=0;$x=0;$y=0;
    $consulta = "SELECT * FROM reservas WHERE (evento='$evento2' && mesa ='$mesa')"; 
    $resultado = $conexion->query($consulta);
    while($row=$resultado->fetch_assoc())
       {
        if($row['A']=='A') $a=1;
        if($row['B']=='B') $b=1;
        if($row['C']=='C') $c=1;
        if($row['D']=='D') $d=1;
        if($row['E']=='E') $e=1;
        if($row['F']=='F') $f=1;
        if($row['G']=='G') $g=1;
        if($row['H']=='H') $h=1;
        if($row['X']=='X') $x=1;
        if($row['Y']=='Y') $y=1;
        } 
        $puestos=$a+$b+$c+$d+$e+$f+$g+$h+$x+$y;
        if($puestos >0) $estado=1;
$consulta = "UPDATE reservas SET estado='$estado' WHERE (evento='$evento2' && mesa ='$mesa' && sillas !=' ')"; ;
if ($conexion->query($consulta) === TRUE) {
      } else {
    echo "Error: ". $consulta. "<br>" . $con->error;
     }
$conexion->close();
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
   <title>registrando</title>
</head>
<body>
   <h2>registrando...<h2>
 <meta http-equiv = "refresh" content = "0;mapa.php?adm=1&evento=<?php echo $evento ?>"></meta>
</body>
</html>
<?php } ?>
