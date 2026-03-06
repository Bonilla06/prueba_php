<?php

class enrutador{
    
   public function cargarVista($vista){

        switch ($vista) {
             
             case 'crear':
                 include_once("vista/crear.php");
                 break;

             case 'consultar':
                 include_once("vista/consultar.php");
                 break;

             case 'editar':
                 include_once("vista/editar.php");
                 break;
                 
             case 'eliminar':
                 include_once("vista/eliminar.php");
                 break;    
    
            default:
                if(file_exists("vista/error404.php")){
                    include_once("vista/error404.php");
                } else {
                    echo "Error 404: La vista no existe.";
                }
                break;
          }    
        
   }//fin de la carga de vistas

   public function validarVista($vista) {
        if (empty($vista)) {
            include_once ("vista/inicio.php");
        } else {
            return true;
        }
    }


}    
?>