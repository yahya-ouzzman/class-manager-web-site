<?php
session_start();
if (!empty($_SESSION["email"])&&!empty($_SESSION["mot_de_pass"])){
    require_once("../modul/emploi_du_temps_modul.php");
    class emploi_du_temps_controller{

        public function display_action(){
            $display = new emploi_du_temps_modul();
            $cours = $display->display();
            require_once("../view/emploi_display.php");
        }
        public function get_form(){
            require_once("../modul/filiere_modul.php");
            $filier = new filiere();
            $filier = $filier->display();
            require_once("../modul/matieres_modul.php");
            $matier = new matieres();
            $matier = $matier->display();
            require_once("../view/emploi_ajouter_form.php");

        }
        public function create_action(){
            $creat = new emploi_du_temps_modul();
            $creat->create();
            header("location: ../view/emploi_tret.php");
        }

        public function distroy_action(){
            $remv = new emploi_du_temps_modul();
            $remv->distroy();
            header("location: ../view/emploi_tret.php");
        }

        public function select_by_id_action(){
            $etud = new emploi_du_temps_modul();
            $emploi = $etud->select_by_id();
            require_once("../modul/filiere_modul.php");
            $filier = new filiere();
            $filier = $filier->display();
            require_once("../modul/matieres_modul.php");
            $matier = new matieres();
            $matier = $matier->display();
            require_once("../view/emploi_modifier_form.php");
        }


        public function edit_action(){
            $edit = new emploi_du_temps_modul();
            $edit->edit();
            header("location: ../view/emploi_tret.php");
        }

    }
}else{
    header("location: ../view/admin_view.php");
}
?>