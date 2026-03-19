<?php
    include_once ("controlador/controlador.usuarios.php");
    include_once ("modelos/modelo.usuarios.php");
    include_once ("controlador/enrutador.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>
</head>
<body>

<h1>GESTION DE USUARIOS</h1>

<nav>
    <ul>
        <li><a href="usuarios.php">Inicio</a></li>
        <li><a href="?cargar=crear">Registrar</a></li>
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
    $enrutador->cargarVista("inicio");
    }
?>

</body>
</html>