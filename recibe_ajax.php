<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <title>Document</title>
</head>
<body>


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


function traerTabla()
{
   var dato = $.ajax({
    type:"POST",
    url:'mapa_ajax.php?',
    dataType:'text',
    async:false
    }).responseText;
/*document.getElementById("mostrar").innerHTML = dato;*/
document.getElementById("mostrar").innerHTML = dato;

}
/*---------------------------------------------------------*/
</script>
</head>
  <body>
      <h2> recibo </h2>
   
    
    


        <div  Id="mostrar"></div> 
       
     

    <?php 


// Cargar el contenido HTML
//$html = '<html><body><div id="miElemento">Este es el texto que quiero extraer.</div></body></html>';
$html = '<div id="variable">hola</div>';
// Crear un nuevo objeto DOMDocument
$dom = new DOMDocument;

// Cargar el HTML en el objeto DOMDocument
libxml_use_internal_errors(true); // Para evitar errores de advertencia por HTML mal formado
$dom->loadHTML($html);
libxml_clear_errors();

// Buscar el elemento por ID
$elemento = $dom->getElementById('variable');

if ($elemento) {
    // Extraer el texto
    $texto = $elemento->textContent;
    echo "El texto extraído es: " . $texto;
} else {
    echo "No se encontró el elemento con el ID especificado.";
}

?>






</body>
</html>