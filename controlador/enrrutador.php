<?php

class enrutador{
    
   public function cargaVista($vista){

        switch ($vista) {
             case 'inicio':
             include_once("vistas/inicio.php");
             break;
    
            default:
              include_once("vistas/error404.php");
        }    
        
   }//fin de la carga de vistas

   public function validarVista($vista){
    
   }



}