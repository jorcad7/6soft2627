<?php
require_once("../php/modelo.php");
$mclase= new clase_clientes();
$registros=$mclase->_consultartodo($_POST['valor']); 
echo "<table id='tabla' name='tabla' class='table table-bordered'>
        <thead class='bg-primary text-light text-center'>
            <tr>
                <th>#</th>
                <th>CÓDIGO</th>
                 <th>CEDULA</th>
                <th>NOMBRES</th>
                <th>APELLIDOS</th>
                <th>Editar</th>
                <th>Eliminar</th>
            </tr>
        </thead>";

    $f=1;
    while ($fila = $registros->fetch())
    {
        echo "<tr>
                <td>".$f."</td>
                <td>".$fila['cli_id']."</td>
                <td>".$fila['cli_cedula']."</td>
                <td>".$fila['cli_nombres']."</td>
                <td>".$fila['cli_apellidos']."</td>

                <td class='text-center'><a href='../vistas/modificar.php?v_id=".$fila['cli_id']."'><img src='../../../Src/imgs/edit.png'></a></td>
                <td class='text-center'><img src='../../../Src/imgs/delete.png' onclick='ajax_eli_clientes(".$fila['cli_id'].");' data-bs-toggle='modal' data-bs-target='#eliminar'></td>
           

            </tr>";
        $f++;
    }

echo "</table>";
?>