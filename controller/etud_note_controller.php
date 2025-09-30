<?php
session_start();
if (!empty($_SESSION["email"])&&!empty($_SESSION["mot_de_passe"])){
    require_once("../modul/notes_modul.php");
    class etud_note_controller{

        public function display_by_id_action(){
            $display = new notes();
            $notes = $display->display_by_id();
            require_once("../view/etud_notes_display.php");
        }
        public function display_by_mat_action(){
            $display = new notes();
            $notes = $display->display_by_mat();
            require_once("../view/etud_notes_complet_display.php");
        }
    }
}else{
    header("location: ../view/index.php");
}
?>