<?php

class enrutador {
    
    public function cargarVista($vista) {
        switch ($vista) {
            case 'inicio':
                include_once("vista/inicio.php");
                break;

            //Usuarios
            case 'crear':
                include_once("vista/usuarios.crear.php");
                break;
            case 'consultar':
                include_once("vista/usuarios.consultar.php");
                break;
            case 'editar':
                include_once("vista/usuarios.editar.php");
                break;
            case 'eliminar':
                include_once("vista/usuarios.eliminar.php");
                break;    

            //Productos
            case 'productos':
                include_once("vista/productos.inicio.php");
                break;
            case 'productos_crear':
                include_once("vista/productos.crear.php");
                break;
            case 'productos_consultar':
                include_once("vista/productos.consultar.php");
                break;
            case 'productos_editar':
                include_once("vista/productos.editar.php");
                break;
            case 'productos_eliminar':
                include_once("vista/productos.eliminar.php");
                break;
    
            default:
                if(file_exists("vista/error404.php")){
                    include_once("vista/error404.php");
                } else {
                    echo "Error 404: La vista no existe.";
                }
                break;
        }    
    }

    public function validarVista($vista) {
        
        $vistasPermitidas = [ 
            'crear', 'consultar', 'editar', 'eliminar',
            'productos', 'productos_crear', 'productos_consultar', 'productos_editar', 'productos_eliminar'
        ];
        
        if (in_array($vista, $vistasPermitidas)) {
            return "cargar";
        } else {
            return "error";
        }
    }
}    
?>