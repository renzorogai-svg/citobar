<!DOCTYPE html> <!-- 26-12-2024 -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <title>Document</title>

<?php

if(isset($_GET['adm']))$adm = $_GET['adm'];
else $adm=0;


$evento = $_GET['evento'];
//$evento2=str_replace('-',' ',$evento);



//$evento='palito-pelotes';
$evento2=str_replace('-',' ',$evento);

$A1=0;$B1=0;$C1=0;$D1=0;$E1=0;$F1=0;$G1=0;$H1=0;
$A2=0;$B2=0;$C2=0;$D2=0;$E2=0;$F2=0;
$A3=0;$B3=0;$C3=0;$D3=0;$E3=0;$F3=0;
$A4=0;$B4=0;$C4=0;$D4=0;$E4=0;$F4=0;$G4=0;$H4=0;
$A5=0;$B5=0;$C5=0;$D5=0;
$A6=0;$B6=0;$C6=0;$D6=0;
$A7=0;$B7=0;$C7=0;$D7=0;
$A8=0;$B8=0;$C8=0;$D8=0;
$A9=0;$B9=0;$C9=0;$D9=0;
$A10=0;$B10=0;$C10=0;$D10=0;$E10=0;
$A11=0;$B11=0;$C11=0;$D11=0;$E11=0;
$A12=0;$B12=0;$C12=0;$D12=0;$E12=0;$F12=0;$G12=0;
$A13=0;$B13=0;$C13=0;$D13=0;$E13=0;$F13=0;$G13=0;
$A14=0;$B14=0;$C14=0;$D14=0;$E14=0;
$A15=0;$B15=0;$C15=0;$D15=0;$E15=0;
$A16=0;$B16=0;$C16=0;$D16=0;$E16=0;$F16=0;$G16=0;
$A17=0;$B17=0;$C17=0;$D17=0;$E17=0;$F17=0;$G17=0;
$A18=0;$B18=0;$C18=0;$D18=0;
$A19=0;$B19=0;$C19=0;$D19=0;
$A20=0;$B20=0;$C20=0;$D20=0;
$A21=0;$B21=0;$C21=0;$D21=0;
$A22=0;$B22=0;$C22=0;$D22=0;
$A23=0;$B23=0;$C23=0;$D23=0;
$A24=0;$B24=0;
$A25=0;$B25=0;$C25=0;$D25=0;
$A26=0;$B26=0;$C26=0;$D26=0;
$A27=0;$B27=0;$C27=0;$D27=0;
$A28=0;$B28=0;$C28=0;$D28=0;
$A29=0;$B29=0;$C29=0;$D29=0;
$A30=0;$B30=0;$C30=0;$D30=0;
$A31=0;$B31=0;$C31=0;$D31=0;$E31=0;
$A32=0;$B32=0;$C32=0;$D32=0;$E32=0;
$A33=0;$B33=0;$C33=0;$D33=0;$E33=0;
$A34=0;$B34=0;
$A35=0;$B35=0;$C35=0;$D35=0;
$A36=0;$B36=0;$C36=0;$D36=0;
$A37=0;$B37=0;$C37=0;$D37=0;
$user = "root";
$pass = "";
$server = "localhost";
$db = "reservas";
$conexion = mysqli_connect($server, $user, $pass, $db);
$consulta = "SELECT * FROM reservas WHERE (evento='$evento2' && estado >0)"; 
$resultado = $conexion->query($consulta);
while($row=$resultado->fetch_assoc())
{
if((isset($row['mesa'])) && ($row['mesa']=='1')){
    if($row['A']>0) $A1=2;
    if($row['B']>0) $B1=2;
    if($row['C']>0) $C1=2;
    if($row['D']>0) $D1=2;
    if($row['E']>0) $E1=2;
    if($row['F']>0) $F1=2;
    if($row['G']>0) $G1=2;
    if($row['H']>0) $H1=2;
 }   
 if((isset($row['mesa'])) && ($row['mesa']=='2')){
    if($row['A']>0) $A2=2;
    if($row['B']>0) $B2=2;
    if($row['C']>0) $C2=2;
    if($row['D']>0) $D2=2;
    if($row['E']>0) $E2=2;
    if($row['F']>0) $F2=2;
 }
 if((isset($row['mesa'])) && ($row['mesa']=='3')){
    if($row['A']>0) $A3=2;
    if($row['B']>0) $B3=2;
    if($row['C']>0) $C3=2;
    if($row['D']>0) $D3=2;
    if($row['E']>0) $E3=2;
    if($row['F']>0) $F3=2;
 }
 if((isset($row['mesa'])) && ($row['mesa']=='4')){
    if($row['A']>0) $A4=2;
    if($row['B']>0) $B4=2;
    if($row['C']>0) $C4=2;
    if($row['D']>0) $D4=2;
    if($row['E']>0) $E4=2;
    if($row['F']>0) $F4=2;
    if($row['G']>0) $G4=2;
    if($row['H']>0) $H4=2;
 }
 if((isset($row['mesa'])) && ($row['mesa']=='5')){
    if($row['A']>0) $A5=2;
    if($row['B']>0) $B5=2;
    if($row['C']>0) $C5=2;
    if($row['D']>0) $D5=2;
 }  
 if((isset($row['mesa'])) && ($row['mesa']=='6')){
    if($row['A']>0) $A6=2;
    if($row['B']>0) $B6=2;
    if($row['C']>0) $C6=2;
    if($row['D']>0) $D6=2;
} 
if((isset($row['mesa'])) && ($row['mesa']=='7')){
    if($row['A']>0) $A7=2;
    if($row['B']>0) $B7=2;
    if($row['C']>0) $C7=2;
    if($row['D']>0) $D7=2;
} 
if((isset($row['mesa'])) && ($row['mesa']=='8')){
    if($row['A']>0) $A8=2;
    if($row['B']>0) $B8=2;
    if($row['C']>0) $C8=2;
    if($row['D']>0) $D8=2;
} 
if((isset($row['mesa'])) && ($row['mesa']=='9')){
    if($row['A']>0) $A9=2;
    if($row['B']>0) $B9=2;
    if($row['C']>0) $C9=2;
    if($row['D']>0) $D9=2;
}
if((isset($row['mesa'])) && ($row['mesa']=='10')){
    if($row['A']>0) $A10=2;
    if($row['B']>0) $B10=2;
    if($row['C']>0) $C10=2;
    if($row['D']>0) $D10=2;
    if($row['E']>0) $E10=2;
} 
if((isset($row['mesa'])) && ($row['mesa']=='11')){
    if($row['A']>0) $A11=2;
    if($row['B']>0) $B11=2;
    if($row['C']>0) $C11=2;
    if($row['D']>0) $D11=2;
    if($row['E']>0) $E11=2;
} 
if((isset($row['mesa'])) && ($row['mesa']=='12')){
    if($row['A']>0) $A12=2;
    if($row['B']>0) $B12=2;
    if($row['C']>0) $C12=2;
    if($row['D']>0) $D12=2;
    if($row['E']>0) $E12=2;
    if($row['F']>0) $F12=2;
    if($row['G']>0) $G12=2;
}   
if((isset($row['mesa'])) && ($row['mesa']=='13')){
    if($row['A']>0) $A13=2;
    if($row['B']>0) $B13=2;
    if($row['C']>0) $C13=2;
    if($row['D']>0) $D13=2;
    if($row['E']>0) $E13=2;
    if($row['F']>0) $F13=2;
    if($row['G']>0) $G13=2;
} 
if((isset($row['mesa'])) && ($row['mesa']=='14')){
    if($row['A']>0) $A14=2;
    if($row['B']>0) $B14=2;
    if($row['C']>0) $C14=2;
    if($row['D']>0) $D14=2;
    if($row['E']>0) $E14=2;
} 
if((isset($row['mesa'])) && ($row['mesa']=='15')){
    if($row['A']>0) $A15=2;
    if($row['B']>0) $B15=2;
    if($row['C']>0) $C15=2;
    if($row['D']>0) $D15=2;
    if($row['E']>0) $E15=2;
} 
if((isset($row['mesa'])) && ($row['mesa']=='16')){
    if($row['A']>0) $A16=2;
    if($row['B']>0) $B16=2;
    if($row['C']>0) $C16=2;
    if($row['D']>0) $D16=2;
    if($row['E']>0) $E16=2;
    if($row['F']>0) $F16=2;
  } 
 if((isset($row['mesa'])) && ($row['mesa']=='17')){
    if($row['A']>0) $A17=2;
    if($row['B']>0) $B17=2;
    if($row['C']>0) $C17=2;
    if($row['D']>0) $D17=2;
    if($row['E']>0) $E17=2;
    if($row['F']>0) $F17=2;
  } 
if((isset($row['mesa'])) && ($row['mesa']=='18')){
    if($row['A']>0) $A18=2;
    if($row['B']>0) $B18=2;
    if($row['C']>0) $C18=2;
    if($row['D']>0) $D18=2;
} 
if((isset($row['mesa'])) && ($row['mesa']=='19')){
    if($row['A']>0) $A19=2;
    if($row['B']>0) $B19=2;
    if($row['C']>0) $C19=2;
    if($row['D']>0) $D19=2;
} 
if((isset($row['mesa'])) && ($row['mesa']=='20')){
    if($row['A']>0) $A20=2;
    if($row['B']>0) $B20=2;
    if($row['C']>0) $C20=2;
    if($row['D']>0) $D20=2;
}
if((isset($row['mesa'])) && ($row['mesa']=='21')){
    if($row['A']>0) $A21=2;
    if($row['B']>0) $B21=2;
    if($row['C']>0) $C21=2;
    if($row['D']>0) $D21=2;
}
if((isset($row['mesa'])) && ($row['mesa']=='22')){
    if($row['A']>0) $A22=2;
    if($row['B']>0) $B22=2;
    if($row['C']>0) $C22=2;
    if($row['D']>0) $D22=2;
}
if((isset($row['mesa'])) && ($row['mesa']=='23')){
    if($row['A']>0) $A23=2;
    if($row['B']>0) $B23=2;
    if($row['C']>0) $C23=2;
    if($row['D']>0) $D23=2;
}
 if((isset($row['mesa'])) && ($row['mesa']=='24')){
    if($row['A']>0) $A24=2;
    if($row['B']>0) $B24=2;
} 
if((isset($row['mesa'])) && ($row['mesa']=='25')){
    if($row['A']>0) $A25=2;
    if($row['B']>0) $B25=2;
    if($row['C']>0) $C25=2;
    if($row['D']>0) $D25=2;
}
if((isset($row['mesa'])) && ($row['mesa']=='26')){
    if($row['A']>0) $A26=2;
    if($row['B']>0) $B26=2;
    if($row['C']>0) $C26=2;
    if($row['D']>0) $D26=2;
}
if((isset($row['mesa'])) && ($row['mesa']=='27')){
    if($row['A']>0) $A27=2;
    if($row['B']>0) $B27=2;
    if($row['C']>0) $C27=2;
    if($row['D']>0) $D27=2;
}
if((isset($row['mesa'])) && ($row['mesa']=='28')){
    if($row['A']>0) $A28=2;
    if($row['B']>0) $B28=2;
    if($row['C']>0) $C28=2;
    if($row['D']>0) $D28=2;
}
if((isset($row['mesa'])) && ($row['mesa']=='29')){
    if($row['A']>0) $A29=2;
    if($row['B']>0) $B29=2;
    if($row['C']>0) $C29=2;
    if($row['D']>0) $D29=2;
}
if((isset($row['mesa'])) && ($row['mesa']=='30')){
    if($row['A']>0) $A30=2;
    if($row['B']>0) $B30=2;
    if($row['C']>0) $C30=2;
    if($row['D']>0) $D30=2;
}
if((isset($row['mesa'])) && ($row['mesa']=='31')){
    if($row['A']>0) $A31=2;
    if($row['B']>0) $B31=2;
    if($row['C']>0) $C31=2;
    if($row['D']>0) $D31=2;
    if($row['E']>0) $E31=2;
} 
if((isset($row['mesa'])) && ($row['mesa']=='32')){
    if($row['A']>0) $A32=2;
    if($row['B']>0) $B32=2;
    if($row['C']>0) $C32=2;
    if($row['D']>0) $D32=2;
    if($row['E']>0) $E32=2;
}
if((isset($row['mesa'])) && ($row['mesa']=='33')){
    if($row['A']>0) $A33=2;
    if($row['B']>0) $B33=2;
    if($row['C']>0) $C33=2;
    if($row['D']>0) $D33=2;
    if($row['E']>0) $E33=2;
}
if((isset($row['mesa'])) && ($row['mesa']=='34')){
    if($row['A']>0) $A34=2;
    if($row['B']>0) $B34=2;
}
if((isset($row['mesa'])) && ($row['mesa']=='35')){
    if($row['A']>0) $A35=2;
    if($row['B']>0) $B35=2;
    if($row['C']>0) $C35=2;
    if($row['D']>0) $D35=2;
}
if((isset($row['mesa'])) && ($row['mesa']=='36')){
    if($row['A']>0) $A36=2;
    if($row['B']>0) $B36=2;
    if($row['C']>0) $C36=2;
    if($row['D']>0) $D36=2;
}
if((isset($row['mesa'])) && ($row['mesa']=='37')){
    if($row['A']>0) $A37=2;
    if($row['B']>0) $B37=2;
    if($row['C']>0) $C37=2;
    if($row['D']>0) $D37=2;
}
}
?>
<style type="text/css">
   body{
    background-color: rgb(203, 203, 203);
    margin: 0;
    }

.titulo{
    box-shadow: 0 0 10px #331e1e; 
    border-radius: 1px;
    font-family: arial;
    font-size:15px;
    color: blue;
    text-align:center;
}
.comandos{
    position: fixed;
   
      width: 100%;
      height: 69px;
      background-color: rgb(249, 247, 243);
      position: fixed;
    }
.eventos{
      background-color: white;
      text-decoration:none;
      padding: 5px;
      width: 65px;
      height: 21px;      
      border-radius: 5px;
      box-shadow: 0 0 10px #331e1e; 
      font-size: 12px;
      color: rgb(6, 51, 185);
      position: fixed;
      top:25px;
      left: 50px;
    }
.reservaciones{
      background-color:white;
      text-decoration:none;
      padding: 5px;
      width: 45px;
      height: 21px;      
      border-radius: 5px;
      box-shadow: 0 0 10px #331e1e; 
      font-size: 12px;
      color: rgb(6, 51, 185);
      position: fixed;
      top:25px;
      left: 120px;
    }
    .wa{
    background-image: url(WA.jpg);
    background-repeat: no-repeat;
    align: center;
    text-decoration:none;
    width: 77px;
    height: 31px;      
    border-radius: 5px;
    box-shadow: 0 0 10px #331e1e; 
    position: fixed;
    top:25px;
    left: 191px;
    }
.sala{
    background-color:rgb(132, 132, 146);
    box-shadow: 0 0 20px #331e1e; 
    width: 400px;
    font-family: Arial;
    font-size:18px;
    color: white;
    text-align:center;
    position: fixed;
    left: 50%;
    top: 58%;
    transform: translate(-50%, -60%);
}
.sala img{
   
  width: 100%;
  /* width: 414px;*/
}
.mesa-1 {
    background-color:white;
    width: 60px;
    height: 65px;
    position: absolute;
    top:376px;
    left:7px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk1 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 30px;
    height: 45px;
    position: absolute;
    top:0px;
    right:15px;
    color: white;
    font-size:10px;
}
.A-1 {
    <?php if($A1==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-1 {
    <?php if($B1==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:15px;
    right:0px;
    }
.C-1 {
    <?php if($C1==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:30px;
    right:0px;
    }
.D-1 {
    <?php if($D1==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:46px;
    left:31px;
    }
.E-1 {
    <?php if($E1==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:46px;
    left:16px;
    }
.F-1 {
    <?php if($F1==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:30px;
    left:0px;
    }
.G-1 {
    <?php if($G1==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:15px;
    left:0px;
}
.H-1 {
    <?php if($H1==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
}
/*--------------------------------------------------------------------------------*/
.mesa-3 {
    background-color:white;
    width: 60px;
    height: 44px;
    position: absolute;
    top:264px;
    left:7px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk3 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 30px;
    height: 45px;
    position: absolute;
    top:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-3 {
    <?php if($A3==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-3 {
    <?php if($B3==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:15px;
    right:0px;
    }
.C-3 {
    <?php if($C3==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:30px;
    right:0px;
    }
.D-3 {
    <?php if($D3==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:30px;
    left:0px;
    }
.E-3 {
    <?php if($E3==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:15px;
    left:0px;
    }
.F-3 {
    <?php if($F3==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    }
/*--------------------------------------------------------------------------------*/
.mesa-2 {
    background-color:white;
    width: 60px;
    height: 44px;
    position: absolute;
    top:320px;
    left:7px;
    font-size:12px;
    }   
    .clk2 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 30px;
    height: 45px;
    position: absolute;
    top:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-2 {
    <?php if($A2==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-2 {
    <?php if($B2==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:15px;
    right:0px;
    }
.C-2 {
    <?php if($C2==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:30px;
    right:0px;
    }
.D-2 {
    <?php if($D2==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:30px;
    left:0px;
    }
.E-2 {
    <?php if($E2==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:15px;
    left:0px;
    }
.F-2 {
    <?php if($F2==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    }
/* ----------------------------------------------------*/    
.mesa-4 {
    background-color:white;
    width: 60px;
    height: 60px;
    position: absolute;
    top:194px;
    left:7px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk4 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 30px;
    height: 45px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-4 {
    <?php if($A4==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    right:0px;
    }
.B-4 {
    <?php if($B4==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:15px;
    right:0px;
    }
.C-4 {
    <?php if($C4==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    right:0px;
    }
.D-4 {
    <?php if($D4==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:31px;
    }
.E-4 {
    <?php if($E4==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:16px;
    }
.F-4 {
    <?php if($F4==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    left:0px;
    }
.G-4 {
    <?php if($G4==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:15px;
    left:0px;
}
.H-4 {
    <?php if($H4==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    left:0px;
}
/*--------------------------------------------------------*/
.mesa-5 {
    background-color:white;
    width: 59px;
    height: 29px;
    position: absolute;
    bottom:80px;
    left:92px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk5 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 29px;
    height: 29px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-5 {
    <?php if($A5==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-5 {
    <?php if($B5==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.C-5 {
    <?php if($C5==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    left:0px;
    }
.D-5 {
    <?php if($D5==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    }
    /*--------------------------------------------------------*/
.mesa-6 {
    background-color:white;
    width: 59px;
    height: 29px;
    position: absolute;
    bottom:142px;
    left:92px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk6 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 29px;
    height: 29px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:12px;
    color: white;
}
.A-6 {
    <?php if($A6==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-6 {
    <?php if($B6==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.C-6 {
    <?php if($C6==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    left:0px;
    }
.D-6 {
    <?php if($D6==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    }
       /*--------------------------------------------------------*/
.mesa-7 {
    background-color:white;
    width: 59px;
    height: 29px;
    position: absolute;
    bottom:201px;
    left:92px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk7 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 29px;
    height: 29px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:12px;
    color: white;
}
.A-7 {
    <?php if($A7==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-7 {
    <?php if($B7==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.C-7 {
    <?php if($C7==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    left:0px;
    }
.D-7 {
    <?php if($D7==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    }
       /*--------------------------------------------------------*/
.mesa-8 {
    background-color:white;
    width: 59px;
    height: 29px;
    position: absolute;
    bottom:260px;
    left:92px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk8 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 29px;
    height: 29px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:12px;
    color: white;
}
.A-8 {
    <?php if($A8==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-8 {
    <?php if($B8==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.C-8 {
    <?php if($C8==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    left:0px;
    }
.D-8 {
    <?php if($D8==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    } 
         /*--------------------------------------------------------*/
.mesa-9 {
    background-color:white;
    width: 59px;
    height: 29px;
    position: absolute;
    bottom:319px;
    left:92px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk9 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 29px;
    height: 29px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:12px;
    color: white;
}
.A-9 {
    <?php if($A9==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-9 {
    <?php if($B9==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.C-9 {
    <?php if($C9==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    left:0px;
    }
.D-9 {
    <?php if($D9==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    }       
    /*---------------------------------------*/
.mesa-10 {
    background-color:white;
    width: 50px;
    height: 60px;
    position: absolute;
    top:370px;
    left:190px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk10 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 20px;
    height: 45px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-10 {
    <?php if($A10==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:18px;
    }
.B-10 {
    <?php if($B10==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    right:0px;
    }
.C-10 {
    <?php if($C10==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.D-10 {
    <?php if($D10==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    left:0px;
    }
.E-10{
    <?php if($E10==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    left:0px;
    }
/*--------------------------------------------------------*/
.mesa-11 {
    background-color:white;
    width: 50px;
    height: 60px;
    position: absolute;
    top:300px;
    left:190px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk11 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 20px;
    height: 45px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-11 {
    <?php if($A11==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:18px;
    }
.B-11 {
    <?php if($B11==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    right:0px;
    }
.C-11 {
    <?php if($C11==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.D-11 {
    <?php if($D11==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    left:0px;
    }
.E-11{
    <?php if($E11==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    left:0px;
    }
/*--------------------------------------------------------*/
.mesa-12 {
    background-color:white;
    width: 50px;
    height: 60px;
    position: absolute;
    top:230px;
    left:190px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk12 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 20px;
    height: 45px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-12 {
    <?php if($A12==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:18px;
    }
.B-12 {
    <?php if($B12==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    right:0px;
    }
.C-12 {
    <?php if($C12==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:15px;
    right:0px;
    }
.D-12 {
    <?php if($D12==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.E-12 {
    <?php if($E12==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:46px;
    left:0px;
    }
.F-12 {
    <?php if($F12==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:15px;
    left:0px;
    }
.G-12 {
    <?php if($G12==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    left:0px;
}
/*---------------------------------------*/
.mesa-13 {
    background-color:white;
    width: 50px;
    height: 60px;
    position: absolute;
    top:162px;
    left:190px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk13 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 20px;
    height: 45px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-13 {
    <?php if($A13==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:18px;
    }
.B-13 {
    <?php if($B13==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    right:0px;
    }
.C-13 {
    <?php if($C13==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:15px;
    right:0px;
    }
.D-13 {
    <?php if($D13==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.E-13 {
    <?php if($E13==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:46px;
    left:0px;
    }
.F-13 {
    <?php if($F13==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:15px;
    left:0px;
    }
.G-13 {
    <?php if($G13==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    left:0px;
}
/*--------------------------------------------------------*/
.mesa-14 {
    background-color:white;
    width: 50px;
    height: 60px;
    position: absolute;
    top:370px;
    left:253px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk14 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 20px;
    height: 45px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-14 {
    <?php if($A14==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:18px;
    }
.B-14 {
    <?php if($B14==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    right:0px;
    }
.C-14 {
    <?php if($C14==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.D-14 {
    <?php if($D14==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    left:0px;
    }
.E-14{
    <?php if($E14==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    left:0px;
    }
/*--------------------------------------------------------*/
.mesa-15 {
    background-color:white;
    width: 50px;
    height: 60px;
    position: absolute;
    top:300px;
    left:253px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk15 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 20px;
    height: 45px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-15 {
    <?php if($A15==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:18px;
    }
.B-15 {
    <?php if($B15==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    right:0px;
    }
.C-15 {
    <?php if($C15==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.D-15 {
    <?php if($D15==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    left:0px;
    }
.E-15{
    <?php if($E15==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    left:0px;
    }
/*--------------------------------------------------------*/
.mesa-16 {
    background-color:white;
    width: 50px;
    height: 60px;
    position: absolute;
    top:230px;
    left:253px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk16 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 20px;
    height: 45px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-16 {
    <?php if($A16==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:18px;
    }
.B-16 {
    <?php if($B16==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    right:0px;
    }
.C-16 {
    <?php if($C16==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:15px;
    right:0px;
    }
.D-16 {
    <?php if($D16==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.E-16 {
    <?php if($E16==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:46px;
    left:0px;
    }
.F-16 {
    <?php if($F16==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:15px;
    left:0px;
    }
.G-16 {
    <?php if($G16==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    left:0px;
}
/*--------------------------------------------------------*/
.mesa-17 {
    background-color:white;
    width: 50px;
    height: 60px;
    position: absolute;
    top:162px;
    left:253px;
    font-size:12px;
    
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk17 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 20px;
    height: 45px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-17 {
    <?php if($A17==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:18px;
    }
.B-17 {
    <?php if($B17==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    right:0px;
    }
.C-17 {
    <?php if($C17==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:15px;
    right:0px;
    }
.D-17 {
    <?php if($D17==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.E-17 {
    <?php if($E17==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:46px;
    left:0px;
    }
.F-17 {
    <?php if($F17==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:15px;
    left:0px;
    }
.G-17 {
    <?php if($G17==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:30px;
    left:0px;
}
/*--------------------------------*/
.mesa-18 {
    background-color:white;
    width: 59px;
    height: 29px;
    position: absolute;
    bottom:92px;
    right:10px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk18 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 29px;
    height: 29px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-18 {
    <?php if($A18==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-18 {
    <?php if($B18==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.C-18 {
    <?php if($C18==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    left:0px;
    }
.D-18 {
    <?php if($D18==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    } 
    /*--------------------------------*/
.mesa-19 {
    background-color:white;
    width: 59px;
    height: 29px;
    position: absolute;
    bottom:128px;
    right:10px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk19 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 29px;
    height: 29px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-19 {
    <?php if($A19==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-19 {
    <?php if($B19==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.C-19 {
    <?php if($C19==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    left:0px;
    }
.D-19 {
    <?php if($D19==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    } 
 /*--------------------------------*/
 .mesa-20 {
    background-color:white;
    width: 59px;
    height: 29px;
    position: absolute;
    bottom:164px;
    right:10px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk20 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 29px;
    height: 29px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-20 {
    <?php if($A20==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-20 {
    <?php if($B20==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.C-20 {
    <?php if($C20==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    left:0px;
    }
.D-20 {
    <?php if($D20==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    }                             
  
/*--------------------------------*/
.mesa-21 {
    background-color:white;
    width: 59px;
    height: 29px;
    position: absolute;
    bottom:201px;
    right:10px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk21 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 29px;
    height: 29px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-21 {
    <?php if($A21==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-21 {
    <?php if($B21==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.C-21 {
    <?php if($C21==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    left:0px;
    }
.D-21 {
    <?php if($D21==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    }                             
/*--------------------------------*/
.mesa-22 {
    background-color:white;
    width: 59px;
    height: 29px;
    position: absolute;
    bottom:236px;
    right:10px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk22 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 29px;
    height: 29px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-22 {
    <?php if($A22==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-22 {
    <?php if($B22==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.C-22 {
    <?php if($C22==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    left:0px;
    }
.D-22 {
    <?php if($D22==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    } 
/*--------------------------------*/
.mesa-23 {
    background-color:white;
    width: 59px;
    height: 29px;
    position: absolute;
    bottom:272px;
    right:10px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk23 {
    background-color:black;
    border: none;
    border-radius:10%;
    width: 29px;
    height: 29px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-23 {
    <?php if($A23==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-23 {
    <?php if($B23==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.C-23 {
    <?php if($C23==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    left:0px;
    }
.D-23 {
    <?php if($D23==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    } 
    /*--------------------------------*/
.mesa-24 {
    background-color:white;
    width: 65px;
    height: 15px;
    position: absolute;
    top:155px;
    left:7px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk24 {
    background-color:purple;
    border: none;
    border-radius:10%;
    width: 35px;
    height: 15px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-24 {
    <?php if($A24==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    }
.B-24 {
    <?php if($B24==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    } 
/*--------------------------------*/
.mesa-25 {
    background-color:white;
    width: 29px;
    height: 45px;
    position: absolute;
    top:95px;
    left:120px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk25 {
    background-color:purple;
    border: none;
    border-radius:10%;
    width: 29px;
    height: 15px;
    position: absolute;
    bottom:15px;
    right:0px;
    font-size:10px;
    color: white;
}
.A-25 {
    <?php if($A25==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    }
.B-25 {
    <?php if($B25==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.C-25 {
    <?php if($C25==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    right:0px;
    }
.D-25 {
    <?php if($D25==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    left:0px;
    }     
 /*--------------------------------*/
.mesa-26 {
    background-color:white;
    width: 29px;
    height: 45px;
    position: absolute;
    top:95px;
    left:170px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk26 {
    background-color:purple;
    border: none;
    border-radius:10%;
    width: 29px;
    height: 15px;
    position: absolute;
    bottom:15px;
    right:0px;
    font-size:10px;
    color: white;
}
.A-26 {
    <?php if($A26==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    }
.B-26 {
    <?php if($B26==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.C-26 {
    <?php if($C26==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    right:0px;
    }
.D-26 {
    <?php if($D26==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    left:0px;
    }     
/*--------------------------------*/
.mesa-27 {
    background-color:white;
    width: 29px;
    height: 45px;
    position: absolute;
    top:95px;
    left:218px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk27 {
    background-color:purple;
    border: none;
    border-radius:10%;
    width: 29px;
    height: 15px;
    position: absolute;
    bottom:15px;
    right:0px;
    font-size:10px;
    color: white;
}
.A-27 {
    <?php if($A27==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    }
.B-27 {
    <?php if($B27==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.C-27 {
    <?php if($C27==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    right:0px;
    }
.D-27 {
    <?php if($D25==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    left:0px;
    }     
/*--------------------------------*/
.mesa-28 {
    background-color:white;
    width: 29px;
    height: 45px;
    position: absolute;
    top:95px;
    left:268px;
    font-size:10px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk28 {
    background-color:purple;
    border: none;
    border-radius:10%;
    width: 29px;
    height: 15px;
    position: absolute;
    bottom:15px;
    right:0px;
    font-size:12px;
    color: white;
}
.A-28 {
    <?php if($A28==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    }
.B-28 {
    <?php if($B28==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.C-28 {
    <?php if($C28==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    right:0px;
    }
.D-28 {
    <?php if($D28==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    left:0px;
    }
/*--------------------------------*/
.mesa-29 {
    background-color:white;
    width: 59px;
    height: 29px;
    position: absolute;
    bottom:308px;
    right:10px;
    font-size:10px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk29 {
    background-color:purple;;
    border: none;
    border-radius:10%;
    width: 29px;
    height: 29px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:12px;
    color: white;
}
.A-29 {
    <?php if($A29==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-29 {
    <?php if($B29==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.C-29 {
    <?php if($C29==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    left:0px;
    }
.D-29 {
    <?php if($D29==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    } 
/*--------------------------------*/
.mesa-30 {
    background-color:white;
    width: 59px;
    height: 29px;
    position: absolute;
    bottom:344px;
    right:10px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk30 {
    background-color:purple;
    border: none;
    border-radius:10%;
    width: 29px;
    height: 29px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-30 {
    <?php if($A30==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-30 {
    <?php if($B30==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.C-30 {
    <?php if($C30==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    left:0px;
    }
.D-30 {
    <?php if($D30==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    } 
/*--------------------------------------------------------*/
.mesa-31 {
    background-color:white;
    width: 50px;
    height: 45px;
    position: absolute;
    top:34px;
    left:115px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk31 {
    background-color:purple;
    border: none;
    border-radius:10%;
    width: 20px;
    height: 30px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-31 {
    <?php if($A31==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:18px;
    }
.B-31 {
    <?php if($B31==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:15px;
    right:0px;
    }
.C-31 {
    <?php if($C31==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.D-31 {
    <?php if($D31==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    left:0px;
    }
.E-31{
    <?php if($E31==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:15px;
    left:0px;
    }
/*--------------------------------------------------------*/
.mesa-32 {
    background-color:white;
    width: 50px;
    height: 45px;
    position: absolute;
    top:34px;
    left:187px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk32 {
    background-color:purple;
    border: none;
    border-radius:10%;
    width: 20px;
    height: 30px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-32 {
    <?php if($A32==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:18px;
    }
.B-32 {
    <?php if($B32==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:15px;
    right:0px;
    }
.C-32 {
    <?php if($C32==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.D-32 {
    <?php if($D32==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    left:0px;
    }
.E-32{
    <?php if($E32==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:15px;
    left:0px;
    }
/*--------------------------------------------------------*/
.mesa-33 {
    background-color:white;
    width: 50px;
    height: 45px;
    position: absolute;
    top:34px;
    left:261px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk33 {
    background-color:purple;
    border: none;
    border-radius:10%;
    width: 20px;
    height: 30px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-33 {
    <?php if($A33==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:18px;
    }
.B-33 {
    <?php if($B33==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:15px;
    right:0px;
    }
.C-33 {
    <?php if($C33==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.D-33 {
    <?php if($D33==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    left:0px;
    }
.E-33{
    <?php if($E33==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:15px;
    left:0px;
    }
   /*--------------------------------*/
.mesa-34 {
    background-color:white;
    width: 50px;
    height: 15px;
    position: absolute;
    top:7px;
    right:86px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk34 {
    background-color:purple;
    border: none;
    border-radius:10%;
    width: 20px;
    height: 15px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-34 {
    <?php if($A34==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    }
.B-34 {
    <?php if($B34==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    } 
/*--------------------------------*/
.mesa-35 {
    background-color:white;
    width: 50px;
    height: 29px;
    position: absolute;
    top:82px;
    right:8px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk35 {
    background-color:purple;
    border: none;
    border-radius:10%;
    width: 20px;
    height: 29px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-35 {
    <?php if($A35==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-35 {
    <?php if($B35==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.C-35 {
    <?php if($C35==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    left:0px;
    }
.D-35 {
    <?php if($D35==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    } 
/*--------------------------------*/
.mesa-36 {
    background-color:white;
    width: 50px;
    height: 29px;
    position: absolute;
    top:44px;
    right:8px;
    font-size:12px;
    
    }  
.clk36 {
    background-color:purple;
    border: none;
    border-radius:10%;
    width: 20px;
    height: 29px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-36 {
    <?php if($A36==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-36 {
    <?php if($B36==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.C-36 {
    <?php if($C36==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    left:0px;
    }
.D-36 {
    <?php if($D36==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    } 
/*--------------------------------*/
.mesa-37 {
    background-color:white;
    width: 50px;
    height: 29px;
    position: absolute;
    top:7px;
    right:8px;
    font-size:12px;
    }  
a {
    font-family: Arial;
    color: white;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
   }
.clk37 {
    background-color:purple;
    border: none;
    border-radius:10%;
    width: 20px;
    height: 29px;
    position: absolute;
    bottom:0px;
    right:15px;
    font-size:10px;
    color: white;
}
.A-37 {
    <?php if($A37==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    right:0px;
    }
.B-37 {
    <?php if($B37==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom:0px;
    right:0px;
    }
.C-37 {
    <?php if($C37==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    bottom: 0px;
    left:0px;
    }
.D-37 {
    <?php if($D37==2){?> background-color: red; <?php }
            else {?> background-color: green; <?php } ?>;
    border-radius:30%;
    width: 14px;
    height: 14px;
    position: absolute;
    top:0px;
    left:0px;
    } 

#statusOk{
  background-color: rgb(249, 247, 243);
  display: inline-block;
  position:fixed;
  top: 15px;
  right: 50px;
  font-family: arial;
  color: blue;
  padding: 5px;
  border-radius: 2px;
  box-shadow: 0 0 2px white; 
  font-size: 12px;
}   
#statusOff{
  background-color: rgb(249, 247, 243);
  display: inline-block;
  position: fixed;
  top: 15px;
  right: 50px;
  font-family: arial;
  color:red;
  padding: 5px;
  border-radius: 2px;
  box-shadow: 0 0 2px white; 
  font-size: 12px;
} 
</style>

</head>
<body>

<div class="comandos">
<?php if($adm==1){?><a class ="eventos" href='inicio.html'><< Eventos</a> 
<a class ="reservaciones" href='lista.php?evento=<?php echo $evento ?>'>Lista</a> 
<a class ="wa" href='invitar2.php?evento=<?php echo $evento ?>'></a> 
<?php }?>

<h3 class="titulo">
<br><br>  
<?php
$consulta = "SELECT * ,DATE_FORMAT(fecha,'%d-%m-%Y') AS fecha FROM reservas WHERE ev=1";
$resultado = mysqli_query($conexion,$consulta);
$data=mysqli_fetch_array($resultado);
$fecha=$data['fecha'];
$costo=$data['costo'];


$conexion->close(); 

echo ' Evento: '.$evento2.', ';
echo ' Fecha: '.$fecha.', ';
echo ' Costo: '.$costo;


?>
 </h3>  
 <div Id="statusOk"> </div>
<div Id="statusOff"> </div> 


</div>

<div class="sala">
<img src="mapa4.jpg" alt="">

<div class="mesa-1">
<?php if($adm==1){?><button class="clk1" onclick='location.href="mesa.php?mesa=1&evento=<?php echo $evento ?>"'><a>1</a></button><?php }
else {?><button class="clk1">1</button><?php }?> 
<div class="A-1">a</div>  
<div class="B-1">b</div>
<div class="C-1">c</div>
<div class="D-1">d</div>  
<div class="E-1">e</div>
<div class="F-1">f</div>
<div class="G-1">g</div>
<div class="H-1">h</div>
</div> 
<div class="mesa-2">
<?php if($adm==1){?><button class="clk2" onclick='location.href="mesa.php?mesa=2&evento=<?php echo $evento ?>"'><a>2</a></button><?php }
else {?><button class="clk2">2</button><?php }?>
<div class="A-2">a</div>  
<div class="B-2">b</div>
<div class="C-2">c</div>
<div class="D-2">d</div>  
<div class="E-2">e</div>
<div class="F-2">f</div>
</div> 
<div class="mesa-3">
<?php if($adm==1){?><button class="clk3" onclick='location.href="mesa.php?mesa=3&evento=<?php echo $evento ?>"'><a>3</a></button><?php }
else {?><button class="clk3">3</button><?php }?>
<div class="A-3">a</div>  
<div class="B-3">b</div>
<div class="C-3">c</div>
<div class="D-3">d</div>  
<div class="E-3">e</div>
<div class="F-3">f</div>
</div> 
<div class="mesa-4">
<?php if($adm==1){?><button class="clk4" onclick='location.href="mesa.php?mesa=4&evento=<?php echo $evento ?>"'><a>4</a></button><?php }
else {?><button class="clk4">4</button><?php }?>
<div class="A-4">a</div>  
<div class="B-4">b</div>
<div class="C-4">c</div>
<div class="D-4">d</div>  
<div class="E-4">e</div>
<div class="F-4">f</div>
<div class="G-4">g</div>
<div class="H-4">h</div>
</div>
<div class="mesa-5">
<?php if($adm==1){?><button class="clk5" onclick='location.href="mesa.php?mesa=5&evento=<?php echo $evento ?>"'><a>5</a></button><?php }
else {?><button class="clk5">5</button><?php }?>
<div class="A-5">a</div>  
<div class="B-5">b</div>
<div class="C-5">c</div>
<div class="D-5">d</div>  
</div>
<div class="mesa-6">
<?php if($adm==1){?><button class="clk6" onclick='location.href="mesa.php?mesa=6&evento=<?php echo $evento ?>"'><a>6</a></button><?php }
else {?><button class="clk6">6</button><?php }?>
<div class="A-6">a</div>  
<div class="B-6">b</div>
<div class="C-6">c</div>
<div class="D-6">d</div>  
</div>
<div class="mesa-7">
<?php if($adm==1){?><button class="clk7" onclick='location.href="mesa.php?mesa=7&evento=<?php echo $evento ?>"'><a>7</a></button><?php }
else {?><button class="clk7">7</button><?php }?>
<div class="A-7">a</div>  
<div class="B-7">b</div>
<div class="C-7">c</div>
<div class="D-7">d</div>  
</div>
<div class="mesa-8">
<?php if($adm==1){?><button class="clk8" onclick='location.href="mesa.php?mesa=8&evento=<?php echo $evento ?>"'><a>8</a></button><?php }
else {?><button class="clk8">8</button><?php }?>
<div class="A-8">a</div>  
<div class="B-8">b</div>
<div class="C-8">c</div>
<div class="D-8">d</div>  
</div>
<div class="mesa-9">
<?php if($adm==1){?><button class="clk9" onclick='location.href="mesa.php?mesa=9&evento=<?php echo $evento ?>"'><a>9</a></button><?php }
else {?><button class="clk9">9</button><?php }?>
<div class="A-9">a</div>  
<div class="B-9">b</div>
<div class="C-9">c</div>
<div class="D-9">d</div>  
</div>
<div class="mesa-10">
<?php if($adm==1){?><button class="clk10" onclick='location.href="mesa.php?mesa=10&evento=<?php echo $evento ?>"'><a>10</a></button><?php }
else {?><button class="clk10">10</button><?php }?>
<div class="A-10">a</div>  
<div class="B-10">b</div>
<div class="C-10">c</div>
<div class="D-10">d</div>  
<div class="E-10">e</div>
</div>  
<div class="mesa-11">
<?php if($adm==1){?><button class="clk11" onclick='location.href="mesa.php?mesa=11&evento=<?php echo $evento ?>"'><a>11</a></button><?php }
else {?><button class="clk11">11</button><?php }?>
<div class="A-11">a</div>  
<div class="B-11">b</div>
<div class="C-11">c</div>
<div class="D-11">d</div>  
<div class="E-11">e</div>
</div> 
<div class="mesa-12">
<?php if($adm==1){?><button class="clk12" onclick='location.href="mesa.php?mesa=12&evento=<?php echo $evento ?>"'><a>12</a></button><?php }
else {?><button class="clk12">12</button><?php }?>
<div class="A-12">a</div>  
<div class="B-12">b</div>
<div class="C-12">c</div>
<div class="D-12">d</div>  
<div class="E-12">e</div>
<div class="F-12">f</div>
<div class="G-12">g</div>
</div> 
<div class="mesa-13">
<?php if($adm==1){?><button class="clk13" onclick='location.href="mesa.php?mesa=13&evento=<?php echo $evento ?>"'><a>13</a></button><?php }
else {?><button class="clk13">13</button><?php }?>
<div class="A-13">a</div>  
<div class="B-13">b</div>
<div class="C-13">c</div>
<div class="D-13">d</div>  
<div class="E-13">e</div>
<div class="F-13">f</div>
<div class="G-13">g</div>
</div> 
<div class="mesa-14">
<?php if($adm==1){?><button class="clk14" onclick='location.href="mesa.php?mesa=14&evento=<?php echo $evento ?>"'><a>14</a></button><?php }
else {?><button class="clk14">14</button><?php }?>
<div class="A-14">a</div>  
<div class="B-14">b</div>
<div class="C-14">c</div>
<div class="D-14">d</div>  
<div class="E-14">e</div>
</div> 
<div class="mesa-15">
<?php if($adm==1){?><button class="clk15" onclick='location.href="mesa.php?mesa=15&evento=<?php echo $evento ?>"'><a>15</a></button><?php }
else {?><button class="clk15">15</button><?php }?>
<div class="A-15">a</div>  
<div class="B-15">b</div>
<div class="C-15">c</div>
<div class="D-15">d</div>  
<div class="E-15">e</div>
</div> 
<div class="mesa-16">
<?php if($adm==1){?><button class="clk16" onclick='location.href="mesa.php?mesa=16&evento=<?php echo $evento ?>"'><a>16</a></button><?php }
else {?><button class="clk16">16</button><?php }?>
<div class="A-16">a</div>  
<div class="B-16">b</div>
<div class="C-16">c</div>
<div class="D-16">d</div>  
<div class="E-16">e</div>
<div class="F-16">f</div>
<div class="G-16">g</div>
</div> 
<div class="mesa-17">
<?php if($adm==1){?><button class="clk17" onclick='location.href="mesa.php?mesa=17&evento=<?php echo $evento ?>"'><a>17</a></button><?php }
else {?><button class="clk17">17</button><?php }?>
<div class="A-17">a</div>  
<div class="B-17">b</div>
<div class="C-17">c</div>
<div class="D-17">d</div>  
<div class="E-17">e</div>
<div class="F-17">f</div>
<div class="G-17">g</div>
</div> 
<div class="mesa-18">
<?php if($adm==1){?><button class="clk18" onclick='location.href="mesa.php?mesa=18&evento=<?php echo $evento ?>"'><a>18</a></button><?php }
else {?><button class="clk18">18</button><?php }?>
<div class="A-18">a</div>  
<div class="B-18">b</div>
<div class="C-18">c</div>
<div class="D-18">d</div>  
</div> 
<div class="mesa-19">
<?php if($adm==1){?><button class="clk19" onclick='location.href="mesa.php?mesa=19&evento=<?php echo $evento ?>"'><a>19</a></button><?php }
else {?><button class="clk19">19</button><?php }?>
<div class="A-19">a</div>  
<div class="B-19">b</div>
<div class="C-19">c</div>
<div class="D-19">d</div>  
</div> 
<div class="mesa-20">
<?php if($adm==1){?><button class="clk20" onclick='location.href="mesa.php?mesa=20&evento=<?php echo $evento ?>"'><a>20</a></button><?php }
else {?><button class="clk20">20</button><?php }?>
<div class="A-20">a</div>  
<div class="B-20">b</div>
<div class="C-20">c</div>
<div class="D-20">d</div>  
</div> 
<div class="mesa-21">
<?php if($adm==1){?><button class="clk21" onclick='location.href="mesa.php?mesa=21&evento=<?php echo $evento ?>"'><a>21</a></button><?php }
else {?><button class="clk21">21</button><?php }?>
<div class="A-21">a</div>  
<div class="B-21">b</div>
<div class="C-21">c</div>
<div class="D-21">d</div>  
</div>
<div class="mesa-22">
<?php if($adm==1){?><button class="clk22" onclick='location.href="mesa.php?mesa=22&evento=<?php echo $evento ?>"'><a>22</a></button><?php }
else {?><button class="clk22">22</button><?php }?>
<div class="A-22">a</div>  
<div class="B-22">b</div>
<div class="C-22">c</div>
<div class="D-22">d</div>  
</div> 
<div class="mesa-23">
<?php if($adm==1){?><button class="clk23" onclick='location.href="mesa.php?mesa=23&evento=<?php echo $evento ?>"'><a>23</a></button><?php }
else {?><button class="clk23">23</button><?php }?>
<div class="A-23">a</div>  
<div class="B-23">b</div>
<div class="C-23">c</div>
<div class="D-23">d</div>  
</div> 
<div class="mesa-24">
<?php if($adm==1){?><button class="clk24" onclick='location.href="mesa.php?mesa=24&evento=<?php echo $evento ?>"'><a>24</a></button><?php }
else {?><button class="clk24">24</button><?php }?>
<div class="A-24">a</div>  
<div class="B-24">b</div>
</div> 
<div class="mesa-25">
<?php if($adm==1){?><button class="clk25" onclick='location.href="mesa.php?mesa=25&evento=<?php echo $evento ?>"'><a>25</a></button><?php }
else {?><button class="clk25">25</button><?php }?>
<div class="A-25">a</div>  
<div class="B-25">b</div>
<div class="C-25">c</div>
<div class="D-25">d</div>  
</div> 
<div class="mesa-26">
<?php if($adm==1){?><button class="clk26" onclick='location.href="mesa.php?mesa=26&evento=<?php echo $evento ?>"'><a>26</a></button><?php }
else {?><button class="clk26">26</button><?php }?>
<div class="A-26">a</div>  
<div class="B-26">b</div>
<div class="C-26">c</div>
<div class="D-26">d</div>  
</div>
<div class="mesa-27">
<?php if($adm==1){?><button class="clk27" onclick='location.href="mesa.php?mesa=27&evento=<?php echo $evento ?>"'><a>27</a></button><?php }
else {?><button class="clk27">27</button><?php }?>
<div class="A-27">a</div>  
<div class="B-27">b</div>
<div class="C-27">c</div>
<div class="D-27">d</div>  
</div>
<div class="mesa-28">
<?php if($adm==1){?><button class="clk28" onclick='location.href="mesa.php?mesa=28&evento=<?php echo $evento ?>"'><a>28</a></button><?php }
else {?><button class="clk28">28</button><?php }?>
<div class="A-28">a</div>  
<div class="B-28">b</div>
<div class="C-28">c</div>
<div class="D-28">d</div>  
</div>
<div class="mesa-29">
<?php if($adm==1){?><button class="clk29" onclick='location.href="mesa.php?mesa=29&evento=<?php echo $evento ?>"'><a>29</a></button><?php }
else {?><button class="clk29">29</button><?php }?>
<div class="A-29">a</div>  
<div class="B-29">b</div>
<div class="C-29">c</div>
<div class="D-29">d</div>  
</div>
<div class="mesa-30">
<?php if($adm==1){?><button class="clk30" onclick='location.href="mesa.php?mesa=30&evento=<?php echo $evento ?>"'><a>30</a></button><?php }
else {?><button class="clk30">30</button><?php }?>
<div class="A-30">a</div>  
<div class="B-30">b</div>
<div class="C-30">c</div>
<div class="D-30">d</div>  
</div>
<div class="mesa-31">
<?php if($adm==1){?><button class="clk31" onclick='location.href="mesa.php?mesa=31&evento=<?php echo $evento ?>"'><a>31</a></button><?php }
else {?><button class="clk31">31</button><?php }?>
<div class="A-31">a</div>  
<div class="B-31">b</div>
<div class="C-31">c</div>
<div class="D-31">d</div>  
<div class="E-31">e</div>
</div> 
<div class="mesa-32">
<?php if($adm==1){?><button class="clk32" onclick='location.href="mesa.php?mesa=32&evento=<?php echo $evento ?>"'><a>32</a></button><?php }
else {?><button class="clk32">32</button><?php }?>
<div class="A-32">a</div>  
<div class="B-32">b</div>
<div class="C-32">c</div>
<div class="D-32">d</div>  
<div class="E-32">e</div>
</div> 
<div class="mesa-33">
<?php if($adm==1){?><button class="clk33" onclick='location.href="mesa.php?mesa=33&evento=<?php echo $evento ?>"'><a>33</a></button><?php }
else {?><button class="clk33">33</button><?php }?>
<div class="A-33">a</div>  
<div class="B-33">b</div>
<div class="C-33">c</div>
<div class="D-33">d</div>  
<div class="E-33">e</div>
</div>
<div class="mesa-34">
<?php if($adm==1){?><button class="clk34" onclick='location.href="mesa.php?mesa=34&evento=<?php echo $evento ?>"'><a>34</a></button><?php }
else {?><button class="clk34">34</button><?php }?>
<div class="A-34">a</div>  
<div class="B-34">b</div>
</div>
<div class="mesa-35">
<?php if($adm==1){?><button class="clk35" onclick='location.href="mesa.php?mesa=35&evento=<?php echo $evento ?>"'><a>35</a></button><?php }
else {?><button class="clk35">35</button><?php }?>
<div class="A-35">a</div>  
<div class="B-35">b</div>
<div class="C-35">c</div>
<div class="D-35">d</div>  
</div>  
<div class="mesa-36">
<?php if($adm==1){?><button class="clk36" onclick='location.href="mesa.php?mesa=36&evento=<?php echo $evento ?>"'><a>36</a></button><?php }
else {?><button class="clk36">36</button><?php }?>
<div class="A-36">a</div>  
<div class="B-36">b</div>
<div class="C-36">c</div>
<div class="D-36">d</div>  
</div> 
<div class="mesa-37">
<?php if($adm==1){?><button class="clk37" onclick='location.href="mesa.php?mesa=37&evento=<?php echo $evento ?>"'><a>37</a></button><?php }
else {?><button class="clk37">37</button><?php }?>
<div class="A-37">a</div>  
<div class="B-37">b</div>
<div class="C-37">c</div>
<div class="D-37">d</div>  
</div> 
</div> <!--  sala -->
<section  id="mostrar">
</section>
</body>
</html>

