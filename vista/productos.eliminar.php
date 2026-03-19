<?php
    $controlador = new controladorProductos();

    if(isset($_GET["id"])){
        $registro = $controlador->ctrconsultar($_GET["id"]);
    }    

    if(isset($_POST["Eliminar"])){
        $controlador->ctreliminar($_GET["id"]);
        header("Location: productos.php");
    }
?>

<h1>Eliminar Producto</h1>
<h2>¿Está seguro de que quiere eliminar este registro?</h2>

<form action="" method="post">
    <table border="1"> 
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Fecha Ingreso</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $registro['id']; ?></td>
                <td><?php echo $registro['nombre']; ?></td>
                <td><?php echo $registro['categoria']; ?></td>
                <td><?php echo $registro['precio']; ?></td>
                <td><?php echo $registro['stock']; ?></td>
                <td><?php echo $registro['fecha_ingreso']; ?></td>
                <td>
                    <input type="submit" name="Eliminar" value="Eliminar">
                </td>
            </tr>
        </tbody>
    </table>
</form>