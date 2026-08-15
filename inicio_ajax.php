<?php   //  07/12/2024 
     /*
        $user = "jptlcemy_publitec";
        $pass = "Maracay-2024";
        $server = "localhost";
        $db = "jptlcemy_reservas";
        */
        $user = "root";
        $pass = "";
        $server = "localhost";
        $db = "reservas";
        
        $conexion = mysqli_connect($server, $user, $pass, $db);
        //------------------------------------------------------
        $consultado = "SELECT * ,DATE_FORMAT(fecha,'%d-%m-%Y') AS fecha FROM reservas WHERE ev=1";
        $resultado = $conexion->query($consultado);
        echo'<table>
             <thead>
             <tr > 
              <th>Evento</th>
              <th>Fecha</th>
              <th></th>
              <th></th>
              </tr>
             </thead>';
            while($row=$resultado->fetch_assoc())
          {
           echo'       
             <tr>
              <td>'.$row['evento'].'</td>
              <td style="text-align:center">'.$row['fecha'].'</td>
              <td> <button class="click" onclick='.'location.href="mapa.php?adm=1&evento='.str_replace(' ','-',$row['evento']).'"'.'>Mapa</button></td>
              <td><button  class="click" onclick='.'location.href="lista.php?evento='.str_replace(' ','-',$row['evento']).'"'.'>Lista</button></td>
           
              <td><button  class="click" onclick="dialogo('.$row['Id'].')">Eliminar</button></td>
             </tr>';
          } 
        echo '</table>';   
    $conexion->close();
    
  ?>

   
