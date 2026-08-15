<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
    $A=0;$B=0;$C=0;$D=0;$E=0;$F=0;$G=0;$H=0;$X=0;$Y=0;
$evento = $_GET['evento'];
$evento2=str_replace('-',' ',$evento);
$mesa=$_GET['mesa'];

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
    if($row['X']=='X') $X=2;
    if($row['Y']=='Y') $Y=2;
} 
$conexion->close();
?>
<style type="text/css">
<?php
echo "mesa: ".$mesa;
if($mesa==1){?>
    .sala{
        margin: 0px;
        width: 100%;
        height: 100vh;
        position: fixed;
        top:0px;
        left:0px;
    }
    .mesa {
        width: 190px;
        height: 215px;
        position: fixed;
        left: -25%;
        top: -200px;
        /*transform: translate(-50%, -30%);*/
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
    .X {
        <?php if($X==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:0px;
        left:-60px;
        font-size:20px;
        }
    .Y {
        <?php if($Y==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:55px;
        left:-60px;
        font-size:20px;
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
    position: fixed;
        left: -25%;
        top: -200px;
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
    .X {
        <?php if($X==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:0px;
        left:-60px;
        font-size:20px;
        }
    .Y {
        <?php if($Y==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:55px;
        left:-60px;
        font-size:20px;
    }
<?php } 

if($mesa==4){?>
.sala{
    margin: 0px;
    width: 100%;
    height: 100vh;
    position: fixed;
    top:0px;
    left:0px;
}
.mesa {
    width: 190px;
    height: 215px;
    position: fixed;
        left: -25%;
        top: -200px;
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
    bottom:0px;
    right:55px;
}
.A {
    <?php if($A==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    top:0px;
    left:40px;
    }
.B {
    <?php if($B==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    top:0px;
    left:95px;
    }
.C {
    <?php if($C==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    top:55px;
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
    right:0px;
    }
.E {
    <?php if($E==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.F {
    <?php if($F==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    bottom:0px;
    left:0px;
    }
.G {
    <?php if($G==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    top:110px;
    left:0px;
    }
.H {
    <?php if($H==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    top:55px;
    left:0px;
}
.X {
        <?php if($X==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:0px;
        left:-60px;
        font-size:20px;
        }
    .Y {
        <?php if($Y==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:55px;
        left:-60px;
        font-size:20px;
    }
<?php } 
if(($mesa==5)||($mesa==6)||($mesa==7)||($mesa==8)||($mesa==9)||($mesa==18)||($mesa==19)||($mesa==20)||($mesa==21)||($mesa==22)||($mesa==23)){?>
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
    height: 105px;
    position: fixed;
        left: -25%;
        top: -200px;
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
    height: 105px;
    position: absolute;
    bottom:0px;
    right:55px;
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
    bottom:0px;
    right:0px;
    }
.C {
    <?php if($C==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    bottom:0px;
    left:0px;
    }
.D {
    <?php if($D==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    top:0px;
    left:0px;
    }
    .X {
        <?php if($X==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:0px;
        left:-60px;
        font-size:20px;
        }
    .Y {
        <?php if($Y==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:55px;
        left:-60px;
        font-size:20px;
    }
    <?php } 
     if(($mesa==29)||($mesa==30)||($mesa==35)||($mesa==36)||($mesa==37)){?>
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
    height: 105px;
    position: absolute;
    left: 50%;
    top: 25%;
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
    background-color:purple;
    border-radius:10%;
    width: 80px;
    height: 105px;
    position: absolute;
    bottom:0px;
    right:55px;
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
    bottom:0px;
    right:0px;
    }
.C {
    <?php if($C==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    bottom:0px;
    left:0px;
    }
.D {
    <?php if($D==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    top:0px;
    left:0px;
    }
    .X {
        <?php if($X==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:0px;
        left:-60px;
        font-size:20px;
        }
    .Y {
        <?php if($Y==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:55px;
        left:-60px;
        font-size:20px;
    }   
 <?php }
if(($mesa==10)||($mesa==11)||($mesa==14)||($mesa==15)){ ?>
.sala{
    margin: 0px;
    width: 100%;
    height: 100vh;
    position: fixed;
    top:0px;
    left:0px;
}
.mesa {
    width: 190px;
    height: 215px;
    position: fixed;
        left: -25%;
        top: -200px;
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
    bottom:0px;
    right:55px;
}
.A {
    <?php if($A==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    top:0px;
    left:67px;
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
    bottom:0px;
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
    .X {
        <?php if($X==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:0px;
        left:-60px;
        font-size:20px;
        }
    .Y {
        <?php if($Y==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:55px;
        left:-60px;
        font-size:20px;
    }   
<?php } 
if(($mesa==12)||($mesa==13)||($mesa==16)||($mesa==17)){ ?>
.sala{
    margin: 0px;
    width: 100%;
    height: 100vh;
    position: fixed;
    top:0px;
    left:0px;
}
.mesa {
    width: 190px;
    height: 215px;
    position: fixed;
        left: -25%;
        top: -200px;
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
    bottom:0px;
    right:55px;
}
.A {
    <?php if($A==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    top:0px;
    left:67px;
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
    right:0px;
    }
.E {
    <?php if($E==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    bottom:0px;
    left:0px;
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
    .X {
        <?php if($X==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:0px;
        left:-60px;
        font-size:20px;
        }
    .Y {
        <?php if($Y==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:55px;
        left:-60px;
        font-size:20px;
    }    
<?php }
 if(($mesa==24)||($mesa==34)){?>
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
    height: 50px;
    position: fixed;
        left: -25%;
        top: -200px;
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
    background-color:purple;
    border-radius:10%;
    width: 80px;
    height: 50px;
    position: absolute;
    bottom:0px;
    right:55px;
    }
.A {
    <?php if($A==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    bottom:0px;
    left:0px;
    }
.B {
    <?php if($B==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    top:0px;
    right:0px;
    }
    .X {
        <?php if($X==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:0px;
        left:-60px;
        font-size:20px;
        }
    .Y {
        <?php if($Y==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:55px;
        left:-60px;
        font-size:20px;
    }
 <?php } 
 if(($mesa==25)||($mesa==26)||($mesa==27)||($mesa==28)){?>
.sala{
    
    margin: 0px;
    width: 100%;
    height: 100vh;
    position: fixed;
    top:0px;
    left:0px;
}
.mesa {
    width: 105px;
    height: 160px;
    position: fixed;
        left: 10%;
        top: -200px;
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
    background-color:purple;
    border-radius:10%;
    width: 100px;
    height: 50px;
    position: absolute;
    bottom:55px;
    left:0px;
}
.A {
    <?php if($A==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    top:0px;
    left:0px;
    }
.B {
    <?php if($B==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    top:0px;
    right:0px;
    }
.C {
    <?php if($C==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    bottom:0px;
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
    left:0px;
    }
    .X {
        <?php if($X==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:0px;
        left:-60px;
        font-size:20px;
        }
    .Y {
        <?php if($Y==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:55px;
        left:-60px;
        font-size:20px;
    }    
  <?php }
  if(($mesa==31)||($mesa==32)||($mesa==33)){ ?>
.sala{
    margin: 0px;
    width: 100%;
    height: 100vh;
    position: fixed;
    top:0px;
    left:0px;
}
.mesa {
    width: 190px;
    height: 155px;
    position: fixed;
        left: -25%;
        top: -200px;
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
    background-color:purple;
    border-radius:10%;
    width: 80px;
    height: 100px;
    position: absolute;
    bottom:0px;
    right:55px;
}
.A {
    <?php if($A==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    top:0px;
    left:67px;
    }
.B {
    <?php if($B==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    bottom:55px;
    right:0px;
    }
.C {
    <?php if($C==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    bottom:0px;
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
    left:0px;
    }
.E {
    <?php if($E==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 50px;
    height: 50px;
    position: absolute;
    bottom:55px;
    left:0px;
    }
    .X {
        <?php if($X==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:0px;
        left:-60px;
        font-size:20px;
        }
    .Y {
        <?php if($Y==2){?> background-color: red; <?php }
                else {?> background-color: green; <?php } ?>;
        border-radius:30%;
        width: 50px;
        height: 50px;
        position: absolute;
        top:55px;
        left:-60px;
        font-size:20px;
    }   
<?php } ?>
/*----------------------------------------------*/
body{
    font-family:arial;
}
.barraSup{
  background-color:rgb(198, 198, 198);
  position: fixed;
  top:0px;
  left:0px;
  width: 100%;
  height: 50px;
}
p{
position: relative;
left:38px;
bottom:10px;
font-size: 20px;   
color:blue;
}
form{
    position: absolute;
    left: 50%;
    top: 65%;
    transform: translate(-50%, -50%);
}
.campo {
    background-color:  white;
    border-top: 2px solid rgb(25, 23, 23);
    border-left: 2px solid  rgb(41, 39, 39);
    border-bottom: 1px solid rgb(233, 230, 230);
    border-radius: 3px;
    font-size: 15px;
    width: 120px;
    height: 15px;
}
.guardar{
    background-color: white;
    border-radius: 5px;
    box-shadow: 0 0 10px #331e1e; 
    padding: 5px;
    font-size: 18px;
    color: blue;
    width: 100px;
    height: 40px;
    position: fixed;
    bottom:10%px;
    left: 12%;
}
.volver{
    background-color: white;
    border-radius: 5px;
    box-shadow: 0 0 20px #331e1e; 
    text-decoration: none;
    padding: 5px;
    font-size: 15px;
    color: blue;
    width: 65px;
    height: 18px;
    position: fixed;
    top:25px;
    left: 10%;
}
</style>
</head>
<body>
<div class="sala">
<div class="barraSup">
<p  style="text-align:center"><?php echo "evento: ".$evento2.", mesa: ".$mesa; ?></p>
<a class="volver" href='mapa.php?adm=1&evento=<?php echo $evento ?>'><< volver</a><br>
</div>
<form action="insert_reserva.php?mesa=<?php echo $mesa?>&evento=<?php echo $evento?>" method="POST"><br><br>

    Nombre<br>
    <input class="campo"  type="text"  name="nombre"  maxlength="30" ></input><br>
    Apellido<br>
    <input class="campo" type="text" name="apellido"  maxlength="30"></input><br>
    Cédula<br>
    <input class="campo" type="text" name="cedula"   maxlength="15" >  </input><br>
    Teléfono<br>
    <input class="campo" type="tel" name="telefono"    maxlength="15" ></input><br>
    Costo<br>
    <input class="campo"type="text"  name="costo" > </input><br>
    Forma de pago<br>
    <input class="campo"type="text"  name="forma" > </input><br>
    Comprobante<br>
    <input class="campo" type="text"  name="comprobante" > </input><br><br>
<div class="mesa">
<div class="clk">m<?php echo $mesa ?>
</div>    
<div class="A">
<?php if($A==0){?>a<input type="checkbox" name="A" value='A' ></input><?php }
else echo 'a'?>
</div>  
<div class="B">
<?php if($B==0){?>b<input type="checkbox" name="B" value="B" ></input><?php }
else echo 'b'?>
</div>
<div class="C">
<?php if($C==0){?>c<input type="checkbox" name="C" value="C" ><?php }
else echo 'c'?>
</div>
<div class="D">
<?php 
if (($D==0)&&(($mesa!=24) && ($mesa!=34))){?>d<input type="checkbox" name="D" value="D" ><?php };
if (($D!=0)&&(($mesa!=24) && ($mesa!=34)))echo 'd';
?>
</div>
<div class="E">
<?php 
if (($E==0)&&(($mesa!=24) && ($mesa!=34))) {?>e<input type="checkbox" name="E" value="E" ><?php };
if (($E!=0)&&(($mesa!=24) && ($mesa!=34))) echo 'e';
?>
</div>
<div class="F">
<?php
if((($mesa==1)||($mesa==2)||($mesa==3)||($mesa==4)||($mesa==12)||($mesa==13)||($mesa==16)||($mesa==17)) && ($F==0)){?>f<input type="checkbox" name="F" value="F" ><?php }
if((($mesa==1)||($mesa==2)||($mesa==3)||($mesa==4)||($mesa==12)||($mesa==13)||($mesa==16)||($mesa==17)) && ($F!=0))echo 'f';
?>
</div>
<div class="G">
<?php 
if((($mesa==1)||($mesa==4)||($mesa==12)||($mesa==13)||($mesa==16)||($mesa==17)) && ($G==0)){?>g<input type="checkbox" name="G" value="G" ><?php }
if((($mesa==1)||($mesa==4)||($mesa==12)||($mesa==13)||($mesa==16)||($mesa==17)) && ($G!=0))echo 'g';
?>
</div>
<div class="H">
<?php
if((($mesa==1) || ($mesa==4)) && ($H==0)){?>h<input type="checkbox" name="H" value="H" ><?php };
if((($mesa==1) || ($mesa==4)) && ($H!=0)) echo 'h'; 
?> 
</div>
<div class="X">
<?php if($X==0){?>ex1<input type="checkbox" name="X" value="X" ><?php }
else echo 'ex1'?>
</div>
<div class="Y">
<?php if($Y==0){?>ex2<input type="checkbox" name="Y" value="Y" ><?php }
else echo 'ex2'?>
</div>
</div> <!-- mesa -->
 <input class="guardar" type="submit" value ="guardar"/>   
<!-------------------------------------------------->
</form>
</div> <!--  sala -->
</body>
</html>