

<!DOCTYPE html>  <!--07/12/2024-->
<html lang="en">
  <head>
    <title>citobar</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=0.6">
       <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <style type="text/css">
    body{
      background-color: rgb(203, 203, 203);
      font-family: Arial;
      font-size: 15px;
    }

.vent{
  background-color: rgb(215, 211, 211);
  border: 1px solid black;
  border-radius: 2px;
  box-shadow: 0 0 20px rgb(52, 101, 235); 
  width: 200px;
  height: 90px;
  position: fixed;
  top: 30%;
  left:45%;
  font-size: 15px;
  color:black;
  text-align:center
}
.eli{
    background-color: rgb(249, 247, 243);
    padding: 3px;
    width: 70px;
    border-radius: 5px;
    box-shadow: 0 0 5px #331e1e; 
    font-size: 15px;
    position: absolute;
    bottom: 10px;
    left: 15px;
}
.clr{
    background-color: rgb(249, 247, 243);
    padding: 3px;
    width: 70px;
    border-radius: 5px;
    box-shadow: 0 0 5px #331e1e; 
    font-size: 15px;
    position: absolute;
    bottom:10px;
    right: 15px;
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
    a{
    position: fixed;
    left:300px;
    font-size: 15px;
    color:blue;
    }
    .liberar{
      background-image: url(papelera.jpg);
     background-repeat: no-repeat;
     padding: 0px;
     border: 2px solid white;
     padding: 0px;
     text-decoration:none;
     border-radius: 1px;
     width: 26px;
     height: 28px;
    }
    .ing{
    background-image: url(check.jpg);
    background-repeat: no-repeat;
    padding: 0px;
    border: 1px solid white;
    padding: 0px;
    text-decoration:none;
    border-radius: 1px;
    width: 26px;
    height: 28px;
    }
    .eventos{
      background-color: rgb(249, 247, 243);
      text-decoration:none;
      padding: 10px;
      width: 50px;
      border-radius: 5px;
      box-shadow: 0 0 5px #331e1e; 
      font-size: 15px;
      color: rgb(6, 51, 185);
      position: relative;
      left: 10px;
    }
    .mapa{
      background-color: rgb(249, 247, 243);
      text-decoration:none;
      padding: 10px;
      width: 60px;
      border-radius: 5px;
      box-shadow: 0 0 5px #331e1e; 
      font-size: 15px;
      color: rgb(6, 51, 185);
      position: relative;
      left: 10px;
    }
    .imprimir{
      background-color: rgb(249, 247, 243);
      text-decoration:none;
      padding: 10px;
      width: 50px;
        
      border-radius: 5px;
      box-shadow: 0 0 5px #331e1e; 
      font-size: 15px;
      color: rgb(6, 51, 185);
      position: relative;
      left: 10px;
    }

    .tabla{
    width: 80vw;

    }

    table{
    border: 2px solid rgb(124, 112, 112);   /* lineas internas */
    box-shadow: 0 0 5px #331e1e; 
    position: sticky;
    left: 40%;
    top: 20%;
  
    background-color:white; 
  
    }
    th{
      border-bottom: 1px solid rgb(187, 174, 174);   /* lineas internas */
     padding-top:0px;
     padding-bottom:0px;
     font-size: 12px;
     color:blue;
    }
    td{
     padding-left:0px;
     padding-right:10px;   

    border: 1px solid rgb(187, 174, 174);   /* lineas internas */
    }

    </style>
        <script type="text/javascript">


/*------------------------- contadot de 1 seg. --------------*/
let cont = 0;          
function incremento(){
console.log(cont);
cont++;
 if(cont == 2){
  cont = 0;
  traerTabla();
 }                   
incrementoID = setTimeout(incremento, 1000);
}
let incrementoID = setTimeout(incremento, 1000);    
/*---------------------funcion Ajax para traer tabla---------*/
<?php  
$evento=$_GET['evento'];    

?>

function traerTabla()
{
 
   var dato = $.ajax({
    type:"POST",
    url:'lista_ajax.php?evento=<?php echo $evento ?>',
    dataType:'text',
    async:false
    }).responseText;
document.getElementById("mostrar").innerHTML = dato;
}
/*---------------------------------------------------------*/
function visto(Id)
{
var audio = new Audio("click.mp3"); 
audio.play()    
var dataen2 = 'Id='+Id;
$.ajax({
      type:"POST",
      url:'insert_visto.php',
      data: dataen2,
   });
      return false;
}
/*---------------------------------------------------------*/
function dialogo(Id)
{
var audio = new Audio("click.mp3"); 
audio.play()    

var dataenv = 'Id='+Id;
var dato2 = $.ajax({
    type:"POST",
    url:'ventana_ajax.php',
    dataType:'text',
    data:dataenv,
    async:false
    }).responseText;
document.getElementById("ventana").innerHTML = dato2;
}
/*---------------------------------------------------------*/
function eliminar(Id)
{
var audio = new Audio("click.mp3"); 
audio.play()    

var dataenv = 'Id='+Id;
$.ajax({
      type:"POST",
      url:'liberar.php',
      data: dataenv,
   });
  var dato='';
  document.getElementById("ventana").innerHTML = dato;
 return false;
}
/*---------------------------------------------------------*/
</script>
</head>
  <body>
     <div class="container">
         <div class="comandos"><br>
          <a class ="eventos" href='inicio.html'><< eventos</a>
          <a class ="mapa" href='mapa.php?adm=1&evento=<?php echo $evento ?>'>mapa</a>
          <a class ="imprimir" href='excel.php?evento=<?php echo $evento ?>'>exportar .xls</a>
         </div>
            <div class="tabla">
             <section  id="mostrar">
             </section>
            </div> 
             <section  id="ventana">
             </section>
    </div>
        
  </body>
</html>