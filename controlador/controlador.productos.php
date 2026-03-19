<?php   
include_once("modelos/modelo.productos.php");

class controladorProductos {
    private $producto;

    public function __construct(){
        
        $this->producto = new productos();
    }

    public function ctrlistar(){
        $listar = $this->producto->mdllistar();
        return $listar;
    }

    public function ctrCrear($nombre, $categoria, $precio, $stock, $Fecha_ingreso){
       
        $this->producto->mdlset("nombre", $nombre);
        $this->producto->mdlset("categoria", $categoria);
        $this->producto->mdlset("precio", $precio);
        $this->producto->mdlset("stock", $stock);
        $this->producto->mdlset("Fecha_ingreso", $Fecha_ingreso);

        $resultado = $this->producto->mdlcrear();
        return $resultado;
    }

    public function ctrconsultar($id){
        $this->producto->mdlset("id", $id);
        return $this->producto->mdlconsultar();
    }
    
    public function ctreliminar($id){
        $this->producto->mdlset("id", $id);
        return $this->producto->mdleliminar();
    }

    public function ctrEditar($id, $nombre, $categoria, $precio, $stock, $Fecha_ingreso){
        $this->producto->mdlset("id", $id);
        $this->producto->mdlset("nombre", $nombre);
        $this->producto->mdlset("categoria", $categoria);
        $this->producto->mdlset("precio", $precio);
        $this->producto->mdlset("stock", $stock);
        $this->producto->mdlset("Fecha_ingreso", $Fecha_ingreso);

        return $this->producto->mdleditar();
    }
} 
?>