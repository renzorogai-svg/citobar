<?php  // 24-12-2024
   $evento = $_GET['evento'];
   $evento2=str_replace('-',' ',$evento);
   //$user = "jptlcemy_publitec";
   //$pass = "Maracay-2024";
   //$server = "localhost";
   //$db = "jptlcemy_reservas";


   header("Content-Type: application/xls");      
   header("Content-Disposition:attachment; filename=$evento.xls"); 
   ?>
   <table border="1">
     <caption>Evento: <?php echo $evento2 ?></caption>  
      <tr style="text-align:center">
      <th>Mesa</th>
      <th>Lista_sillas</th>
      <th>Nombre</th>
      <th>Apellido</th>
      <th>Cedula</th>
      <th>Telefono</th>
      <th>Costo</th>
      <th>Forma de pago</th>
      <th>Comprobante</th>
      </tr>
   <?php
   $user = "root";
   $pass = "";
   $server = "localhost";
   $db = "reservas";
   $conexion = mysqli_connect($server, $user, $pass, $db);
   $consulta = "SELECT *, DATE_FORMAT(fecha,'%d-%m-%Y') AS fecha FROM reservas  where (evento='$evento2' && estado>0 && sillas!='-') ORDER BY mesa" ;
   $resultado = $conexion->query($consulta);
   $conexion->close();
   while($row=$resultado->fetch_assoc())
   {   
   ?>
      <tr style="text-align:center; font-family:arial">
      <?php ;if($row['visto']==0){ ?> <td style="color:black"> <?php echo $row['mesa']?> </td> <?php }  
      else { ?> <td style="color:green"> <?php echo $row['mesa']?> </td> <?php } ?> 
      <?php ;if($row['visto']==0){ ?> <td style="color:black"> <?php echo str_replace('0','',$row['sillas'])?> </td> <?php }  
      else { ?> <td style="color:green"> <?php echo str_replace('0','',$row['sillas'])?> </td> <?php } ?> 
      <?php ;if($row['visto']==0){ ?> <td style="color:black"> <?php echo $row['nombre']?> </td> <?php }  
      else { ?> <td style="color:green"> <?php echo $row['nombre']?> </td> <?php } ?> 
      <?php ;if($row['visto']==0){ ?> <td style="color:black"> <?php echo $row['apellido']?> </td> <?php }  
      else { ?> <td style="color:green"> <?php echo $row['apellido']?> </td> <?php } ?> 
      <?php ;if($row['visto']==0){ ?> <td style="color:black"> <?php echo $row['cedula']?> </td> <?php }  
      else { ?> <td style="color:green"> <?php echo $row['cedula']?> </td> <?php } ?> 
      <?php ;if($row['visto']==0){ ?> <td style="color:black"> <?php echo $row['telefono']?> </td> <?php }  
      else { ?> <td style="color:green"> <?php echo $row['telefono']?> </td> <?php } ?> 
      <?php ;if($row['visto']==0){ ?> <td style="color:black"> <?php echo $row['costo']?> </td> <?php }  
      else { ?> <td style="color:green"> <?php echo $row['costo']?> </td> <?php } ?>
      <?php ;if($row['visto']==0){ ?> <td style="color:black"> <?php echo $row['forma']?> </td> <?php }  
      else { ?> <td style="color:green"> <?php echo $row['forma']?> </td> <?php } ?>  
      <?php ;if($row['visto']==0){ ?> <td style="color:black"> <?php echo $row['comprobante']?> </td> <?php }  
      else { ?> <td style="color:green"> <?php echo $row['comprobante']?> </td> <?php } ?> 
      </tr>
   <?php } ?>
   </table>
