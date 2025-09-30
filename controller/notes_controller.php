<?php
session_start();
if (!empty($_SESSION["email"])&&!empty($_SESSION["mot_de_pass"])){
    require_once("../modul/notes_modul.php");
    class notes_controller{

        public function display_action(){
            $display = new notes();
            $notes = $display->display();
            require_once("../view/notes_display.php");
        }
        public function get_form(){
            require_once("../modul/etudiants_modul.php");
            $etudiants = new etudiants();
            $etudiants = $etudiants->display();
            require_once("../modul/matieres_modul.php");
            $matier = new matieres();
            $matier = $matier->display();
            require_once("../view/note_ajouter_form.php");

        }
        public function create_action(){
            $creat = new notes();
            $creat->create();
            header("location: ../view/note_tret.php");
        }

        public function distroy_action(){
            $remv = new notes();
            $remv->distroy();
            header("location: ../view/note_tret.php");
        }

    }
}else{
    header("location: ../view/admin_view.php");
}
?>