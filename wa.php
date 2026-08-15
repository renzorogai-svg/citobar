<?php // 09/12/2024

if(isset($_GET['evento']))$evento = $_GET['evento'];
else $evento='vacio';

$numero=$_POST['numero'];
$mensaje=$_POST['mensaje'];
$link="https://publitec-softtware.com/citobar/mapa.php?evento=$evento";
$numero[0]='+';
echo 'Evento: '.$evento;
$mensaje= $mensaje.' '.'Para reservas abra el siguiente enlace: '.$link;
echo 'Invitacion enviada a WA...';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enviar WA</title>
</head>
<body>
 <meta http-equiv = "refresh" content = "0;https://api.whatsapp.com/send?phone=<?php echo $numero ?>&text=<?php echo $mensaje ?>"></meta>
</body>
</html>
