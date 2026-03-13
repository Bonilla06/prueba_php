<?php
    $controlador = new controladorUsuario();

    if(isset($_GET["id"]))
        $registro = $controlador->ctrconsultar($_GET["id"]);

?>

<h1>Modulo Consultar</h1>

<p>ID: <?php echo $registro["id"]; ?></p>
<p>Cedula: <?php echo $registro["cedula"]; ?></p>
<p>Nombre: <?php echo $registro["nombre"]; ?></p>
<p>Apellido: <?php echo $registro["apellido"]; ?></p>
<p>Contraseña: <?php echo $registro["contrasena"]; ?></p>
<p>Correo: <?php echo $registro["correo"]; ?></p>
<p>Direccion: <?php echo $registro["direccion"]; ?></p> 
<p>Telefono: <?php echo $registro["telefono"]; ?></p>
