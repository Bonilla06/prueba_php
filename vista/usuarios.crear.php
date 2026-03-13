<h1>Agregar un nuevo Usuario</h1>


<form action="" method="post">
    <label for="Cedula">Cedula</label><br>
    <input type="text" name="Cedula" required><br>

    <label for="Nombre">Nombre</label><br>
    <input type="text" name="Nombre" required><br>

    <label for="Apellido">Apellido</label><br>
    <input type="text" name="Apellido" required><br>

    <label for="Contraseña">Contraseña</label><br>
    <input type="text" name="Contraseña" required><br>

    <label for="Correo">Correo</label><br>
    <input type="text" name="Correo" required><br>

    <label for="Direccion">Direccion</label><br>
    <input type="text" name="Direccion" required><br>

    <label for="Telefono">Telefono</label><br>
    <input type="text" name="Telefono" required><br>

    <input type="submit" name="enviarRegistro" value="Registrar">

</form>

    <?php
        
        $controlador = new controladorUsuario();
        if (isset($_POST["enviarRegistro"])){

            $resultado = $controlador->ctrcrear($_POST["Cedula"], $_POST["Nombre"], $_POST["Apellido"], $_POST["Contraseña"], $_POST["Correo"], $_POST["Direccion"], $_POST["Telefono"]);

            if ($resultado){
             echo "Registro agregado exitosamente.";
            } else {
            echo "Error: El usuario con esa cédula ya existe.";
            }
        }
    ?>