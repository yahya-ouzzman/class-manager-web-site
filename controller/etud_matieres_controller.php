<?php
session_start();
if (!empty($_SESSION["email"])&&!empty($_SESSION["mot_de_passe"])){
    require_once("../modul/matieres_modul.php");
    class etud_matieres_controller{

        public function display_action(){
            $display = new matieres();
            $matier = $display->display();
            require_once("../view/etud_matieres_display.php");
        }
        
    }
}else{
    header("location: ../view/index.php");
}
?>