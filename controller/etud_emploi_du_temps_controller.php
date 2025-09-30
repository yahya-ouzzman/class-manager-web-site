<?php
session_start();
if (!empty($_SESSION["email"])&&!empty($_SESSION["mot_de_passe"])){
    require_once("../modul/emploi_du_temps_modul.php");
    class etud_emploi_du_temps_controller{

        public function display_action(){
            $display = new emploi_du_temps_modul();
            $cours = $display->display_by_fil();
            require_once("../view/etud_emploi_display.php");
        }
    }
}else{
    header("location: ../view/index.php");
}
?>