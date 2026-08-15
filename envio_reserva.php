<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <?php

$A=0;
$B=0;
$C=0;
$D=0;
$E=0;
$F=0;
$G=0;
$H=0;

$evento='Ahora si';
$mesa=1;


//$evento = $_GET['evento'];
$evento2=str_replace('-',' ',$evento);
//$mesa=$_GET['mesa'];




$a=0;$b=0;$c=0;$d=0;$e=0;$f=0;$g=0;$h=0;
include'conexion.php';
$consulta = "SELECT * FROM reservas WHERE (evento='$evento2' && mesa ='$mesa')"; 
$resultado = $conexion->query($consulta);
while($row=$resultado->fetch_assoc())
{
if($row['A']=='A') $A=2;
if($row['B']=='B') $B=2;
if($row['C']=='C') $C=2;
if($row['D']=='D') $D=2;
if($row['E']=='E') $E=2;
if($row['F']=='F') $F=2;
if($row['G']=='G') $G=2;
if($row['H']=='H') $H=2;
} 
$conexion->close();

?>

<style type="text/css">

<?php

echo "mesa: ".$mesa;
if($mesa==1){?>

.sala{
background-color:rgb(165, 165, 175);
margin: 0px;
width: 100%;
height: 100vh;
position: fixed;
top:0px;
left:0px;
}
.mesa {
background-color:rgb(72, 72, 91);


width: 190px;
height: 215px;
position: absolute;
left: 50%;
top: 17%;
transform: translate(-50%, -50%);
font-family: Arial;
font-size:30px;
color: white;
text-align:center;
}  
a {
font-family: Arial;
color: white;
position: absolute;
left: 50%;
top: 50%;
transform: translate(-50%, -50%);
}
.clk {
background-color:black;
border-radius:10%;
width: 80px;
height: 160px;
position: absolute;
top:0px;
right:55px;
color: white;
}
.A {
<?php if($A==2){?> background-color: red; <?php }
        else {?> background-color: green; <?php } ?>;
border-radius:30%;
width: 50px;
height: 50px;
position: absolute;
top:0px;
right:0px;
}
.B {
<?php if($B==2){?> background-color: red; <?php }
        else {?> background-color: green; <?php } ?>;
border-radius:30%;
width: 50px;
height: 50px;
position: absolute;
top:55px;
right:0px;
}
.C {
<?php if($C==2){?> background-color: red; <?php }
        else {?> background-color: green; <?php } ?>;
border-radius:30%;
width: 50px;
height: 50px;
position: absolute;
top:110px;
right:0px;
}
.D {
<?php if($D==2){?> background-color: red; <?php }
        else {?> background-color: green; <?php } ?>;
border-radius:30%;
width: 50px;
height: 50px;
position: absolute;
bottom:0px;
left:95px;
}
.E {
<?php if($E==2){?> background-color: red; <?php }
        else {?> background-color: green; <?php } ?>;
border-radius:30%;
width: 50px;
height: 50px;
position: absolute;
bottom:0px;
left:40px;
}
.F {
<?php if($F==2){?> background-color: red; <?php }
        else {?> background-color: green; <?php } ?>;
border-radius:30%;
width: 50px;
height: 50px;
position: absolute;
top:110px;
left:0px;
}
.G {
<?php if($G==2){?> background-color: red; <?php }
        else {?> background-color: green; <?php } ?>;
border-radius:30%;
width: 50px;
height: 50px;
position: absolute;
top:55px;
left:0px;
}
.H {
<?php if($H==2){?> background-color: red; <?php }
        else {?> background-color: green; <?php } ?>;
border-radius:30%;
width: 50px;
height: 50px;
position: absolute;
top:0px;
left:0px;
}

<?php }

if(($mesa==2) || ($mesa==3)){?>

.sala{
background-color:rgb(165, 165, 175);
margin: 0px;
width: 100%;
height: 100vh;
position: fixed;
top:0px;
left:0px;
}
.mesa {

width: 190px;
height: 160px;
position: absolute;
left: 50%;
top: 12%;
transform: translate(-50%, -50%);
font-family: Arial;
font-size:30px;
color: white;
text-align:center;
}  
a {
font-family: Arial;
color: white;
position: absolute;
left: 50%;
top: 50%;
transform: translate(-50%, -50%);
}
.clk {
background-color:black;
border-radius:10%;
width: 80px;
height: 160px;
position: absolute;
top:0px;
right:55px;
color: white;
}
.A {
<?php if($A==2){?> background-color: red; <?php }
    else {?> background-color: green; <?php } ?>;
border-radius:30%;
width: 50px;
height: 50px;
position: absolute;
top:0px;
right:0px;
}
.B {
<?php if($B==2){?> background-color: red; <?php }
    else {?> background-color: green; <?php } ?>;
border-radius:30%;
width: 50px;
height: 50px;
position: absolute;
top:55px;
right:0px;
}
.C {
<?php if($C==2){?> background-color: red; <?php }
    else {?> background-color: green; <?php } ?>;
border-radius:30%;
width: 50px;
height: 50px;
position: absolute;
top:110px;
right:0px;
}
.D {
<?php if($D==2){?> background-color: red; <?php }
    else {?> background-color: green; <?php } ?>;
border-radius:30%;
width: 50px;
height: 50px;
position: absolute;
top:110px;
left:0px;
}
.E {
<?php if($E==2){?> background-color: red; <?php }
    else {?> background-color: green; <?php } ?>;
border-radius:30%;
width: 50px;
height: 50px;
position: absolute;
top:55px;
left:0px;
}
.F {
<?php if($F==2){?> background-color: red; <?php }
    else {?> background-color: green; <?php } ?>;
border-radius:30%;
width: 50px;
height: 50px;
position: absolute;
top:0px;
left:0px;
}

<?php }

?>


form{
position: absolute;
left: 50%;
top: 50%;
transform: translate(-50%, -50%);
}
.in input {
background-color:  white;
border-top: 2px solid rgb(25, 23, 23);
border-left: 2px solid  rgb(41, 39, 39);
border-bottom: 1px solid rgb(233, 230, 230);
border-radius: 3px;
font-size: 25px;
width: 120px;
height: 18px;
}

.guardar{
background-color: white;
border-radius: 10px;
box-shadow: 0 0 20px #331e1e; 
padding: 5px;
font-size: 18px;

color: rgb(191, 27, 27);
width: 100px;
height: 40px;
}
.volver{
background-color: white;
border-radius: 10px;
box-shadow: 0 0 20px #331e1e; 
text-decoration: none;
padding: 5px;
font-size: 15px;

color: rgb(191, 27, 27);
width: 65px;
height: 18px;
position: fixed;
top:4%;
left: 12%;

}



</style>
</head>
<body>


  
<div class="in">
<form action="insert_reserva.php?mesa=<?php echo $mesa?>&evento=<?php echo $evento?>" method="post"><br><br>
      
       Nombre<br>
      <input  type="text"  name="nombre"  maxlength="30" required></input><br>
       Apellido<br>
      <input  type="text" name="apellido"  maxlength="30"></input><br>
      Cédula<br>
      <input  type="text" name="cedula"   maxlength="15" >  </input><br>
      Teléfono<br>
      <input  type="tel" name="telefono"    maxlength="15" ></input><br>
      Costo<br>
      <input type="text"  name="costo" > </input><br>
      Forma de pago<br>
      <input type="text"  name="forma" > </input><br>
      Comprobante<br>
      <input type="text"  name="comprobante" > </input><br><br>
 
      <button class="guardar">Reservar</button>
     </form>

</div>
<!----------------------------------------------------
<div class="mesa">
<div class="clk">m</div>
<div class="A">
<?php if($A==0){?>a<input type="checkbox" name="A" value="A" ><?php }
else echo 'a'?>
</div>  
<div class="B">
<?php if($B==0){?>b<input type="checkbox" name="B" value="B" ><?php }
else echo 'b'?>
</div>
<div class="C">
<?php if($C==0){?>c<input type="checkbox" name="C" value="C" ><?php }
else echo 'c'?>
</div>
<div class="D">
<?php if($D==0){?>d<input type="checkbox" name="D" value="D" ><?php }
else echo 'd'?>
</div>  
<div class="E">
<?php if($E==0){?>e<input type="checkbox" name="E" value="E" ><?php }
else echo 'e'?>
</div>
<div class="F">
<?php if($F==0){?>f<input type="checkbox" name="F" value="F" ><?php }
else echo 'f'?>
</div>
<div class="G">
<?php if($G==0){?>g<input type="checkbox" name="G" value="G" ><?php }
else echo 'g'?>
</div>
<div class="H">
<?php if($H==0){?>h<input type="checkbox" name="H" value="H" ><?php }
else echo 'h'?>
</div>

</div>
</div> 
-------------------------------------------------->


</body>
</html>