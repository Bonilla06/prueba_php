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

    
}