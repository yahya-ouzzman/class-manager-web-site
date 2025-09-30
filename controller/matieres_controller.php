<?php
session_start();
if (!empty($_SESSION["email"])&&!empty($_SESSION["mot_de_pass"])){
    require_once("../modul/matieres_modul.php");
    class matieres_controller{

        public function display_action(){
            $display = new matieres();
            $matier = $display->display();
            require_once("../view/matieres_display.php");
        }
        public function get_form(){
            require_once("../view/matier_ajouter_form.php");

        }
        public function create_action(){
            $creat = new matieres();
            $creat->create();
            header("location: ../view/matiere_tret.php");
        }

        public function distroy_action(){
            $remv = new matieres();
            $remv->distroy();
            header("location: ../view/matiere_tret.php");
        }

        public function select_by_id_action(){
            $select_by_id = new matieres();
            $matier = $select_by_id->select_by_id();
            require_once("../view/matier_modifier_form.php");
        }


        public function edit_action(){
            $edit = new matieres();
            $edit->edit();
            header("location: ../view/matiere_tret.php");
        }

    }
}else{
    header("location: ../view/admin_view.php");
}
?>