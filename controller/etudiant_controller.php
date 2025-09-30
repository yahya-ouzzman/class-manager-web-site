<?php
session_start();
if (!empty($_SESSION["email"])&&!empty($_SESSION["mot_de_pass"])){
    require_once("../modul/etudiants_modul.php");
    class etudiant_controller{

        public function display_action(){
            $display = new etudiants();
            $etudiants = $display->display();
            require_once("../view/etud_display.php");
        }
        public function get_form(){
            require_once("../modul/filiere_modul.php");
            $filier = new filiere();
            $filier = $filier->display();
            require_once("../view/ajouter_form.php");

        }
        public function create_action(){
            $creat = new etudiants();
            $creat->create();
            header("location: ../view/etud_tret.php");
        }

        public function distroy_action(){
            $remv = new etudiants();
            $remv->distroy();
            header("location: ../view/etud_tret.php");
        }

        public function select_by_id_action(){
            $etud = new etudiants();
            $etudiants = $etud->select_by_id();
            require_once("../modul/filiere_modul.php");
            $filier = new filiere();
            $filier = $filier->display();
            require_once("../view/modifier_form.php");
        }


        public function edit_action(){
            $edit = new etudiants();
            $edit->edit();
            header("location: ../view/etud_tret.php");
        }
        

    }
}else{
    header("location: ../view/admin_view.php");
}
?>