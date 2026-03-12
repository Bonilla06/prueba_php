<?php   
include_once("modelos/usuarios.php");

class controladorUsuario{
    private $usuario;

    public function __construct(){
        $this->usuario = new Usuario();
    }

    public function listar(){
        $listar=$this->usuario->listar();
        return $listar;
    }

    // FÍJATE AQUÍ: Ahora la función recibe los 7 datos
    public function crear($cedula, $nombre, $apellido, $contraseña, $correo, $direccion, $telefono){
        $this->usuario->__set("cedula", $cedula);
        $this->usuario->__set("nombre", $nombre);
        $this->usuario->__set("apellido", $apellido);
        $this->usuario->__set("contrasena", $contraseña);
        
        // Ahora estas variables ya NO darán error porque el controlador las recibe arriba
        $this->usuario->__set("correo", $correo);
        $this->usuario->__set("direccion", $direccion);
        $this->usuario->__set("telefono", $telefono);

        $resultado = $this->usuario->crear();
        return $resultado;
    }
} 
?>