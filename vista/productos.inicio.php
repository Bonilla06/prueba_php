<h1>Módulo de inicio de Productos</h1>

<?php
    $controlador = new controladorProductos();
    $resultado = $controlador->ctrlistar();
?>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Fecha Ingreso</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
            while($fila = mysqli_fetch_array($resultado)){
                echo "<tr>";
                echo "<td>".$fila["id"]."</td>"; 
                echo "<td>".$fila["nombre"]."</td>"; 
                echo "<td>".$fila["categoria"]."</td>";
                echo "<td>".$fila["precio"]."</td>";
                echo "<td>".$fila["stock"]."</td>"; 
                echo "<td>".$fila["fecha_ingreso"]."</td>"; 
                
                echo "<td>
                    <a href='?cargar=productos_consultar&id=".$fila["id"]."'>Consultar</a> | 
                    <a href='?cargar=productos_editar&id=".$fila["id"]."'>Editar</a> | 
                    <a href='?cargar=productos_eliminar&id=".$fila["id"]."'>Eliminar</a>
                </td>";
                echo "</tr>";
            }
        ?>
    </tbody>
</table>