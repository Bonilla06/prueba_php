<?php

    $controlador = new controladorUsuario();

    if(isset($_GET["id"])){
        $registro = $controlador->ctrconsultar($_GET["id"]);
    }    

    if(isset($_POST["Eliminar"])){
        $controlador->ctreliminar($_GET["id"]);
        header("Location: usuarios.php");

    }

?>
<h1>Eliminar Usuario</h1>
<h2>¿Está seguro de que quiere eliminar este registro?</h2>

<form action="" method="post">
    <table border=""> 
        <thead>
            <tr>
                <th>ID</th>
                <th>Cedula</th>
                <th>Nombre </th>
                <th>Apellido</th>
                 <th>Contraseña</th>
                <th>Correo</th>
                <th>Dirección</th>
                <th>Teléfono</th>
            </tr>
        </thead>
        <body>
            <tr>
                <td><?php echo $registro['id']; ?></td>
                <td><?php echo $registro['cedula']; ?></td>
                <td><?php echo $registro['nombre']; ?></td>
                <td><?php echo $registro['apellido']; ?></td>
                <td><?php echo $registro['contrasena']; ?></td>
                <td><?php echo $registro['correo']; ?></td>
                <td><?php echo $registro['direccion']; ?></td>
                <td><?php echo $registro['telefono']; ?></td>
                <td>
                    <input type="submit" name="Eliminar" value="Eliminar">
                </td>
            </tr>
        </body>
    </table>
</form>

