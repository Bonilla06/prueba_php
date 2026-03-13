<?php

include_once ("conexion.php");

class Usuario {
    private $id;
    private $nombre;  
    private $apellido;
    private $correo;
    private $direccion;
    private $telefono;
    private $cedula;
    private $contrasena;
    private $con;

     public function __construct() {
        $this->con = new conexion();
    }    

    public function listar(){
        // Esta ya la tenías bien corregida
        $sql = "SELECT * FROM usuarios";
        $resultado = $this->con->consultaRetorno($sql);
        return $resultado;
    }

    public function __set($atributo, $valor){
        $this->$atributo = $valor;
    }

    public function crear(){
        $sql2 = "SELECT * FROM usuarios WHERE cedula = '$this->cedula'";
        $resultado = $this->con->consultaRetorno($sql2);
        
        $filas = mysqli_num_rows($resultado);
        
        if ($filas == 0){
            $sql = "INSERT INTO usuarios (cedula, nombre, apellido, contrasena, correo, direccion, telefono) 
                    VALUES ('$this->cedula', '$this->nombre', '$this->apellido', '$this->contrasena', '$this->correo', '$this->direccion', '$this->telefono')";
            
            $this->con->consultaSimple($sql);
            return true;
        } else {
            return false;
        }
    }

    public function consultar(){
        $sql = "SELECT * FROM usuarios WHERE id = $this->id";
        $resultado = $this->con->consultaRetorno($sql);
        $registro= mysqli_fetch_assoc( $resultado );

        $this->id = $registro["id"];
        $this->cedula = $registro["cedula"];
        $this->nombre = $registro["nombre"];
        $this->apellido = $registro["apellido"];
        $this->contrasena = $registro["contrasena"];
        $this->correo = $registro["correo"];
        $this->direccion = $registro["direccion"];
        $this->telefono = $registro["telefono"];

        return $registro;

    }

    public function eliminar(){
    $sql = "DELETE FROM usuarios WHERE id = $this->id";
    $this->con->consultaSimple($sql);

    }

    public function editar(){
        $sql = "UPDATE usuarios SET cedula='$this->cedula', nombre='$this->nombre', apellido='$this->apellido', contrasena='$this->contrasena', correo='$this->correo', direccion='$this->direccion', telefono='$this->telefono' WHERE id = $this->id";
        $this->con->consultaSimple($sql);
    }

}
?>