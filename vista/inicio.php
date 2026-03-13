<h1>Módulo de inicio</h1>

<?php
    $controlador = new controladorUsuario();
    $resultado = $controlador->ctrlistar();
?>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Contraseña</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Dirección</th>
            <th>Cédula</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
            while($fila = mysqli_fetch_array($resultado)){
                echo "<tr>";
                echo "<td>".$fila["id"]."</td>"; 
                echo "<td>".$fila["contrasena"]."</td>"; 
                echo "<td>".$fila["nombre"]."</td>";
                echo "<td>".$fila["apellido"]."</td>";
                echo "<td>".$fila["correo"]."</td>"; 
                echo "<td>".$fila["telefono"]."</td>"; 
                echo "<td>".$fila["direccion"]."</td>";
                echo "<td>".$fila["cedula"]."</td>";
                
                echo "<td>
                    <a href='?cargar=consultar&id=".$fila["id"]."'>Consultar</a> | 
                    <a href='?cargar=editar&id=".$fila["id"]."'>Editar</a> | 
                    <a href='?cargar=eliminar&id=".$fila["id"]."'>Eliminar</a>
                </td>";
                echo "</tr>";
            }
        ?>
    </tbody>
</table>