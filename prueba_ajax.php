<?php
$A1=0;
$B1=0;
$C1=0;
$D1=0;
$E1=0;
$F1=0;
$G1=0;
$H1=0;


$evento2='palito pelotes';
$user = "root";
$pass = "";
$server = "localhost";
$db = "reservas";
$conexion = mysqli_connect($server, $user, $pass, $db);
$consulta = "SELECT * FROM reservas WHERE (evento='$evento2' && estado >0)"; 
$resultado = $conexion->query($consulta);
while($row=$resultado->fetch_assoc())
{
    if($row['A']>0) $A1=2;
    if($row['B']>0) $B1=3;
    if($row['C']>0) $C1=4;
    if($row['D']>0) $D1=5;
    if($row['E']>0) $E1=6;
    if($row['F']>0) $F1=7;
    if($row['G']>0) $G1=8;
    if($row['H']>0) $H1=9;
  
}

echo $A1.$B1.$C1.$D1.$E1.$F1.$G1.$H1;


 ?>