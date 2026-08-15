<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <title>citobar</title>
<?php
$evento = $_GET['evento'];
$evento2=str_replace('-',' ',$evento);
$mesa=$_GET['mesa'];
?>
<script type="text/javascript">
/********************* contador de 1 seg. **************/
let cont = 0;          
function incremento(){
console.log(cont);
cont++;
 if(cont == 2){
  actualizar();
}
 if(cont == 100){
    cont = 0;
}   
incrementoID = setTimeout(incremento, 1000);
}
let incrementoID = setTimeout(incremento, 1000);    
/*********************funcion Ajax para traer url ******/
function actualizar()
{
    var dato = $.ajax({
    type:"POST",
    url:'mesa_ajax.php?evento=<?php echo $evento ?>&mesa=<?php echo $mesa ?>',
    dataType:'text',
    async:false
    }).responseText;
document.getElementById("mostrar").innerHTML = dato;

}
/********************************************************/
 </script>

 <section  id="mostrar">
 </section>

</body>
</html>