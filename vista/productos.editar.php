<?php
    $controlador = new controladorProductos();

    if (isset($_GET["id"])) {
        $registro = $controlador->ctrconsultar($_GET["id"]);
    }

    if (isset($_POST["actualizar"])) {
        $controlador->ctrEditar(
            $_GET["id"], 
            $_POST["nombre"], 
            $_POST["categoria"], 
            $_POST["precio"], 
            $_POST["stock"], 
            $_POST["Fecha_ingreso"]
        );
        
        header("Location: productos.php");
    } 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Módulo Editar Producto</title>
</head>
<body>

    <h1>Modulo Editar Producto</h1>

    <form action="" method="post">
        <label>ID (No se puede editar)</label><br>
        <input type="text" name="id" value="<?php echo $registro['id']; ?>" readonly><br>

        <label>Nombre</label><br>
        <input type="text" name="nombre" value="<?php echo $registro['nombre']; ?>" required><br>

        <label>Categoría</label><br>
        <input type="text" name="categoria" value="<?php echo $registro['categoria']; ?>" required><br>

        <label>Precio</label><br>
        <input type="text" name="precio" value="<?php echo $registro['precio']; ?>" required><br>

        <label>Stock</label><br>
        <input type="text" name="stock" value="<?php echo $registro['stock']; ?>" required><br>

        <label>Fecha de Ingreso</label><br>
        <input type="text" name="Fecha_ingreso" value="<?php echo $registro['fecha_ingreso']; ?>" required><br>

        <br>
        <input type="submit" name="actualizar" value="Guardar Cambios">
        <a href="productos.php">Cancelar</a>
    </form>

</body>
</html>