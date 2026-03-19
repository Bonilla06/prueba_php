<?php
include_once("conexion.php");

class productos {
    private $id;
    private $nombre;
    private $categoria;
    private $precio;
    private $stock;
    private $Fecha_ingreso;
    private $con;

    public function __construct() {
        $this->con = new conexion();
    }

    public function mdlset($atributo, $valor){
        $this->$atributo = $valor;
    }

    public function mdllistar(){
        $sql = "SELECT * FROM productos";
        $resultado = $this->con->consultaRetorno($sql);
        return $resultado;
    }

    public function mdlcrear(){
        
        $sql2 = "SELECT * FROM productos WHERE nombre = '$this->nombre'";
        $resultado = $this->con->consultaRetorno($sql2);
        
        $filas = mysqli_num_rows($resultado);
        
        if ($filas == 0){
            $sql = "INSERT INTO productos (nombre, categoria, precio, stock, Fecha_ingreso) 
                    VALUES ('$this->nombre', '$this->categoria', '$this->precio', '$this->stock', '$this->Fecha_ingreso')";
            
            $this->con->consultaSimple($sql);
            return true;
        } else {
            return false;
        }
    }

    public function mdlconsultar(){
        $sql = "SELECT * FROM productos WHERE id = $this->id";
        $resultado = $this->con->consultaRetorno($sql);
        $registro = mysqli_fetch_assoc($resultado);

        if ($registro) {
            $this->id = $registro["id"];
            $this->nombre = $registro["nombre"];
            $this->categoria = $registro["categoria"];
            $this->precio = $registro["precio"];
            $this->stock = $registro["stock"];
            $this->Fecha_ingreso = $registro["fecha_ingreso"];
        }

        return $registro;
    }

    public function mdleliminar(){
        $sql = "DELETE FROM productos WHERE id = $this->id";
        $this->con->consultaSimple($sql);
    }

    public function mdleditar(){
        $sql = "UPDATE productos SET 
                nombre='$this->nombre', 
                categoria='$this->categoria', 
                precio='$this->precio', 
                stock='$this->stock', 
                Fecha_ingreso='$this->Fecha_ingreso' 
                WHERE id = $this->id";
        $this->con->consultaSimple($sql);
    }
}
?>