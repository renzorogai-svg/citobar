
<?php
if(isset($_GET['adm']))$adm = $_GET['adm'];
else $adm=0;
if(isset($_GET['evento'])){
$evento = $_GET['evento'];
$evento2=str_replace('-',' ',$evento);
}
//$adm=1;
//$evento='palito pelotes';
//$evento2=str_replace('-',' ',$evento);
?>
<!DOCTYPE html> <!-- 27-12-2024 -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <title>Document</title>
<style>
#statusOk{
  background-color: rgb(249, 247, 243);
  display: inline-block;
  position:fixed;
  top: 15px;
  right: 50px;
  font-family: arial;
  color: black;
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
<script type="text/javascript">
/*----------------------------------- modulo  conexión internet 10-01-2025------------------*/
var conexion;


function comprobarConexion() {
  fetch('https://www.google.com', { mode: 'no-cors' })
  .then(response => {
     /* console.log('conexión OK');*/
        /* document.getElementById("statusOk").innerText = "Conexión a internet: OK...";  */
                    document.getElementById("statusOff").innerText = "";
                   if( localStorage.getItem('conexion')==0) reiniciar();
          })
      .catch(error => {
          /*console.log('conexión perdida');*/
          /*document.getElementById("statusOff").innerText = "Conexión a internet perdida !  ";*/
          document.getElementById("statusOk").innerText = ""; 
          var audio = new Audio("perdida.mp3"); 
          audio.play() 
          localStorage.setItem('conexion',0);
      });
}
/*setInterval(comprobarConexion, 10000);*/


function reiniciar(){
 var audio = new Audio("restablecida.mp3"); 
    audio.play() 
let cont2 = 0;          
function incremento2(){
cont2++;
if(cont2 == 4){
  localStorage.setItem('conexion',1);
  location.reload();    
}  
incremento2ID = setTimeout(incremento2, 1000);
}
let incremento2ID = setTimeout(incremento2, 1000);
}
/*-----------------------------------------------------------------------------------------*/
/********************* contador de 1 seg. **************/
let cont = 0;          
function incremento(){
  
console.log(cont);
cont++;
 if((cont==4)||(cont==9))actualizar();
 
  if(cont == 11){
  cont = 0;
  comprobarConexion();
 }  
 
incrementoID = setTimeout(incremento, 1000);
}
let incrementoID = setTimeout(incremento, 1000);    
/*********************funcion Ajax para traer url ******/
function actualizar()
{
    var dato = $.ajax({
    type:"POST",
    url:'mapa_ajax.php?adm=<?php echo $adm ?>&evento=<?php echo $evento ?>',
    dataType:'text',
    async:false
    }).responseText;
document.getElementById("mostrar").innerHTML = dato;
conexion = localStorage.getItem('conexion')
if(conexion==1) document.getElementById("statusOk").innerText = "Conexión a internet: OK...";
if(conexion==0) document.getElementById("statusOff").innerText = "Conexión a internet perdida !";
}
/********************************************************/
</script>

<section  id="mostrar">

</section>
</body>
</html>