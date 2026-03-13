<?php   
include_once("modelos/modelo.usuarios.php");

class controladorUsuario{
    private $usuario;

    public function __construct(){
        $this->usuario = new Usuario();
    }

    public function ctrlistar(){
        $listar=$this->usuario->mdllistar();
        return $listar;
    }

    public function ctrCrear($cedula, $nombre, $apellido, $contraseña, $correo, $direccion, $telefono){
        $this->usuario->mdlset("cedula", $cedula);
        $this->usuario->mdlset("nombre", $nombre);
        $this->usuario->mdlset("apellido", $apellido);
        $this->usuario->mdlset("contrasena", $contraseña);
        
        $this->usuario->mdlset("correo", $correo);
        $this->usuario->mdlset("direccion", $direccion);
        $this->usuario->mdlset("telefono", $telefono);

        $resultado = $this->usuario->mdlcrear();
        return $resultado;
    }


    public function ctrconsultar($id){
        $this->usuario->mdlset("id", $id);
        return $this->usuario->mdlconsultar();
    }
    
    public function ctreliminar($id){
        $this->usuario->mdlset("id", $id);
        return $this->usuario->mdleliminar();
        
    }

    public function editar($id, $cedula, $nombre, $apellido, $contraseña, $correo, $direccion, $telefono){
        $this->usuario->mdlset("id", $id);
        $this->usuario->mdlset("cedula", $cedula);
        $this->usuario->mdlset("nombre", $nombre);
        $this->usuario->mdlset("apellido", $apellido);
        $this->usuario->mdlset("contrasena", $contraseña);
        
        $this->usuario->mdlset("correo", $correo);
        $this->usuario->mdlset("direccion", $direccion);
        $this->usuario->mdlset("telefono", $telefono);

        return $this->usuario->mdleditar();
    }
} 
?>