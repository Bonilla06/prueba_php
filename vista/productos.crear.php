<h1>Agregar un nuevo Producto</h1>

<form action="" method="post">
    <label for="nombre">Nombre</label><br>
    <input type="text" name="nombre" required><br>

    <label for="categoria">Categoria</label><br>
    <input type="text" name="categoria" required><br>

    <label for="precio">Precio</label><br>
    <input type="text" name="precio" required><br>

    <label for="stock">Stock</label><br>
    <input type="text" name="stock" required><br>

    <label for="Fecha_ingreso">Fecha Ingreso</label><br>
    <input type="text" name="Fecha_ingreso" required><br>

    <input type="submit" name="enviarRegistro" value="Registrar">

</form>

    <?php
        
        $controlador = new controladorProductos();
        if (isset($_POST["enviarRegistro"])){

            $resultado = $controlador->ctrCrear($_POST["nombre"], $_POST["categoria"], $_POST["precio"], $_POST["stock"], $_POST["Fecha_ingreso"]);

            if ($resultado){
             echo "Registro agregado exitosamente.";
            } else {
            echo "Error: El producto no se pudo registrar.";
            }
        }
    ?>