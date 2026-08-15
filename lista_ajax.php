<?php   //  Rest 07/11/2024 
        $evento = $_GET['evento'];
        $evento2=str_replace('-',' ',$evento);
        //$user = "jptlcemy_publitec";
        //$pass = "Maracay-2024";
        //$server = "localhost";
        //$db = "jptlcemy_reservas";
        
        $user = "root";
        $pass = "";
        $server = "localhost";
        $db = "reservas";

     

        $conexion = mysqli_connect($server, $user, $pass, $db);
        $consulta = "SELECT * ,DATE_FORMAT(fecha,'%d-%m-%Y') AS fecha FROM reservas  WHERE (ev=1 && evento='$evento2')";
        $resultado = mysqli_query($conexion,$consulta);
        $data=mysqli_fetch_array($resultado);
        echo '<a>Evento: '.$data['evento'].'</a><br>';
        echo '<a>Fecha: '.$data['fecha'].' Hora: '.$data['hora'].'</a><br>';
        echo '<a>costo: '.$data['costo'].'</a><br><br>';
        $consulta = "SELECT *, DATE_FORMAT(fecha,'%d-%m-%Y') AS fecha FROM reservas  where (evento='$evento2' && estado>0 && sillas!='-') ORDER BY mesa" ;
        $resultado = $conexion->query($consulta);
        $conexion->close();
        echo'
          <table>
            <thead> 
              <tr style="text-align:center">
                <th>Mesa</th>
                <th>Lista_sillas</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Cedula</th>
                <th>Telefono</th>
                <th>Costo</th>
                <th>Forma de pago</th>
                <th>Recibo</th>
                <th></th>
                <th></th>
                </tr>
            </thead>';
        while($row=$resultado->fetch_assoc())
        {   
        echo' <tr style="text-align:center">
                ';if($row['visto']==0)echo'<td style="color:black">'.$row['mesa'].'</td>  
                ';if($row['visto']==1)echo'<td style="color:green">'.$row['mesa'];echo "".'</td>
                ';if($row['visto']==0)echo'<td style="color:black">'.str_replace('0','',$row['sillas']).'</td>  
                ';if($row['visto']==1)echo'<td style="color:green">'.str_replace('0','',$row['sillas']);echo "".'</td>
                ';if($row['visto']==0)echo'<td style="color:black">'.$row['nombre'].'</td>  
                ';if($row['visto']==1)echo'<td style="color:green">'.$row['nombre'];echo "".'</td>
                ';if($row['visto']==0)echo'<td style="color:black">'.$row['apellido'].'</td>  
                ';if($row['visto']==1)echo'<td style="color:green">'.$row['apellido'];echo "".'</td>
                ';if($row['visto']==0)echo'<td style="color:black">'.$row['cedula'].'</td>  
                ';if($row['visto']==1)echo'<td style="color:green">'.$row['cedula'];echo "".'</td>
                ';if($row['visto']==0)echo'<td style="color:black">'.$row['telefono'].'</td>  
                ';if($row['visto']==1)echo'<td style="color:green">'.$row['telefono'];echo "".'</td>
                ';if($row['visto']==0)echo'<td style="color:black">'.$row['costo'].'</td>  
                ';if($row['visto']==1)echo'<td style="color:green">'.$row['costo'];echo "".'</td>
                ';if($row['visto']==0)echo'<td style="color:black">'.$row['forma'].'</td>  
                ';if($row['visto']==1)echo'<td style="color:green">'.$row['forma'];echo "".'</td>
                ';if($row['visto']==0)echo'<td style="color:black">'.$row['comprobante'].'</td>  
                ';if($row['visto']==1)echo'<td style="color:green">'.$row['comprobante'];echo "".'</td>
                <td><button  class="ing" onclick="visto('.$row['Id'].')"></button></td> 
                <td><button  class="liberar" onclick="dialogo('.$row['Id'].')"></button></td> 
                </tr>
            </tabla>';      
        }
?>
