<?php

include_once ("conexion.php");

class Usuario {
    private $id;
    private $nombre;  
    private $apellido;
    private $correo;
    private $direccion;
    private $telefono;
    private $numero_ficha;
    private $cedula;
    private $contrasena;
    private $con;

     public function __construct() {
        $this->con = new conexion();
    }    

    public function listar(){
        $sql = "SELECT * FROM usuarios";
        $resultado = $this->con->consultaRetorno($sql);
        return $resultado;
    }

}

//$miniUsuario = new Usuario();
//$miniUsuario->listar();

?>