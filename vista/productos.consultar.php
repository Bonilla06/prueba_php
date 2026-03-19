<?php
    $controlador = new controladorProductos();

    if(isset($_GET["id"]))
        $registro = $controlador->ctrconsultar($_GET["id"]);
?>

<h1>Modulo Consultar Producto</h1>

<p>ID: <?php echo $registro["id"]; ?></p>
<p>Nombre: <?php echo $registro["nombre"]; ?></p>
<p>Categoría: <?php echo $registro["categoria"]; ?></p>
<p>Precio: <?php echo $registro["precio"]; ?></p>
<p>Stock: <?php echo $registro["stock"]; ?></p>
<p>Fecha de Ingreso: <?php echo $registro["fecha_ingreso"]; ?></p>