<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style type="text/css">
     body{
      background-color: rgb(203, 203, 203);
      font-family: Arial;
      font-size: 25px;
    }
    .comandos{
      width: 100%;
      height: 130px;
      background-color: rgb(249, 247, 243);
      position: fixed;
    }
    form{
    position: absolute;
    top: 20%;
    left: 10%;
    }
    input {
    background-color:  white;
    border-top: 6px solid rgb(151, 149, 149);
    border-left: 6px solid  rgb(151, 149, 149);
    border-bottom: 1px solid rgb(233, 230, 230);
    font-size: 30px;
    width: 80%;
    height: 30px;
    }
    .guardar{
    border-color: rgb(249, 247, 243);
    width: 120px;
    height: 40px;      
    border-radius: 10px;
    box-shadow: 0 0 20px #331e1e; 
    font-size: 25px;
    }
    
    
        </style>   
    <title>ver</title>
</head>
<body>
    
       <p style="text-align:center">Agregar evento</p>
    
      <form action="insert_evento.php" method="post"><br><br>
      Evento<br>
      <input type="text" name="evento" maxlength="50" required></input><br>
      Fecha del evento<br>
      <input type="date" name="fecha" class="date" required></input><br>
      Costo<br>
      <input type="costo" name="costo"></input><br><br>
      <button class="guardar">Guardar</button>
    </form>

    </div> 
    

   </body>
</html>

