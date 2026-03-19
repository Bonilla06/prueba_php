<?php
    $controlador = new controladorUsuario();

    if (isset($_GET["id"])) {
        $registro = $controlador->ctrconsultar($_GET["id"]);
    }

    if (isset($_POST["actualizar"])) {
        $controlador->editar(
            $_GET["id"], 
            $_POST["Cedula"], 
            $_POST["Nombre"], 
            $_POST["Apellido"], 
            $_POST["Contrasena"], 
            $_POST["Correo"], 
            $_POST["Direccion"], 
            $_POST["Telefono"]
        );
        
        header("Location: usuarios.php");
        
    } 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Módulo Editar</title>
</head>
<body>

    <h1>Modulo Editar</h1>

    <form action="" method="post">
        <label>Cédula (No se puede editar)</label><br>
        <input type="text" name="Cedula" value="<?php echo $registro['cedula']; ?>" readonly><br>

        <label>Nombre</label><br>
        <input type="text" name="Nombre" value="<?php echo $registro['nombre']; ?>" ><br>

        <label>Apellido</label><br>
        <input type="text" name="Apellido" value="<?php echo $registro['apellido']; ?>" ><br>

        <label>Contraseña</label><br>
        <input type="text" name="Contrasena" value="<?php echo $registro['contrasena']; ?>" ><br>

        <label>Correo Electrónico</label><br>
        <input type="email" name="Correo" value="<?php echo $registro['correo']; ?>" ><br>

        <label>Dirección</label><br>
        <input type="text" name="Direccion" value="<?php echo $registro['direccion']; ?>" ><br>

        <label>Teléfono</label><br>
        <input type="text" name="Telefono" value="<?php echo $registro['telefono']; ?>" ><br>

        <br>
        <input type="submit" name="actualizar" value="Guardar Cambios">
        <a href="index.php">Cancelar</a>
    </form>

</body>
</html>