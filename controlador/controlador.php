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

    public function crear($cedula, $nombre, $apellido, $contraseña, $correo, $direccion, $telefono){
        $this->usuario->__set("cedula", $cedula);
        $this->usuario->__set("nombre", $nombre);
        $this->usuario->__set("apellido", $apellido);
        $this->usuario->__set("contrasena", $contraseña);
        
        $this->usuario->__set("correo", $correo);
        $this->usuario->__set("direccion", $direccion);
        $this->usuario->__set("telefono", $telefono);

        $resultado = $this->usuario->crear();
        return $resultado;
    }


    public function consultar($id){
        $this->usuario->__set("id", $id);
        return $this->usuario->consultar();
    }
    
    public function eliminar($id){
        $this->usuario->__set("id", $id);
        return $this->usuario->eliminar();
        
    }

    public function editar($id, $cedula, $nombre, $apellido, $contraseña, $correo, $direccion, $telefono){
        $this->usuario->__set("id", $id);
        $this->usuario->__set("cedula", $cedula);
        $this->usuario->__set("nombre", $nombre);
        $this->usuario->__set("apellido", $apellido);
        $this->usuario->__set("contrasena", $contraseña);
        
        $this->usuario->__set("correo", $correo);
        $this->usuario->__set("direccion", $direccion);
        $this->usuario->__set("telefono", $telefono);

        return $this->usuario->editar();
    }
} 
?>