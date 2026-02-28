<?php

include_once ("conexion.php");

class Usuarios {
    private $id;
    private $nombre;  
    private $apellido;
    private $correo;
    private $direccion;
    private $telefono;
    private $numero_ficha;
    private $cedula;
    private $contraseña;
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

$miniUsuario = new Usuarios();
$miniUsuario->listar();

?>