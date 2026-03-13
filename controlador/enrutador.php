<?php

class enrutador {
    
    public function cargarVista($vista) {
        switch ($vista) {
            // AGREGAMOS EL CASO PARA INICIO (LA TABLA)
            case 'inicio':
                include_once("vista/inicio.php");
                break;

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
        // Si el valor es una de las vistas permitidas, retornamos "cargar"
        $vistasPermitidas = ['inicio', 'crear', 'consultar', 'editar', 'eliminar'];
        
        if (in_array($vista, $vistasPermitidas)) {
            return "cargar";
        } else {
            return "error";
        }
    }
}    
?>