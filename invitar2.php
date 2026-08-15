<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style type="text/css">
  body{
  background-color: rgb(203, 203, 203);
  font-family: Arial;
  font-size: 20px;
  color:blue;
  }
  .comandos{
  position: fixed;
  top:0;
  left:0;
  width: 100%;
  height: 70px;
  background-color: rgb(249, 247, 243);
  position: fixed;
  }
  a-1 {
  position: fixed;
  top:15px;
  left:8%;
  font-size: 17px;   
  color:blue;
  }
  a-2 {
  position: fixed;
  top:40px;
  left:8%;
  font-size: 17px;   
  color:blue;
  }
  form{
  position: absolute;
  left: 50%;
  top: 30%;
  transform: translate(-50%, -50%);
  }
  input {
  background-color:  white;
  border-top: 2px solid rgb(25, 23, 23);
  border-left: 2px solid  rgb(41, 39, 39);
  border-bottom: 1px solid rgb(233, 230, 230);
  border-radius: 3px;
  font-size: 15px;
  width: 120px;
  height: 18px;
  }
  .enviar{
  background-image: url(WA.jpg);
  background-repeat: no-repeat;
  border-color: transparent;
  padding: 3px;
  width: 82px;
  height: 36px;      
  border-radius: 5px;
  box-shadow: 0 0 5px #331e1e; 
  }
  </style>
</head>
<div class="comandos">
<?php
$evento =$_GET['evento'];
?>
</div>
<a-1 style="text-align:center">Evento:<?php echo str_replace('-',' ',$evento);?> </a-1><br>
<a-2 style="text-align:center">Numero del invitado , formato:  041422334455 </a-2>
      <form action="wa.php?evento=<?php echo $evento?>" method="post"><br><br>
        Numero<br>
        <input  type="tel"  name="numero"></input><br>
        Mensaje<br>
        <input  type="text"  name="mensaje"></input><br><br>
        <button class="enviar"></button>
      </form>
</body>
</html>