<?php
    
    include_once ("controlador/controlador.productos.php");
    include_once ("modelos/modelo.productos.php");
    include_once ("controlador/enrutador.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos</title>
</head>
<body>

<h1>GESTIÓN DE PRODUCTOS</h1>

<nav>
    <ul>
        <li><a href="?cargar=productos">Inicio</a></li>
        
        <li><a href="?cargar=productos_crear">Registrar Producto</a></li>
        
        <li><a href="index.php">Salir</a></li>
    </ul>
</nav>



<?php

    $enrutador = new Enrutador();

    if(isset($_GET['cargar'])){
    if ($enrutador->validarVista($_GET['cargar']) == "cargar") {
        $enrutador->cargarVista($_GET['cargar']);
    }
    }else{
    $enrutador->cargarVista("productos");
    }
?>

</body>
</html>