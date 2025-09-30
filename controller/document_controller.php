<?php
session_start();
if (!empty($_SESSION["email"])&&(!empty($_SESSION["mot_de_pass"])||!empty($_SESSION["mot_de_passe"]))){
    require_once("../modul/documents_modul.php");
    class document_controller{

        public function display_action(){
            $display = new documents_modul();
            $docs = $display->display();
            require_once("../view/doucument_display.php");
        }
        public function display_for_id(){
            $display_by_id = new documents_modul();
            $docs = $display_by_id->display_for_id();
            require_once("../view/doucument_display_by_id.php");

        }
        public function get_form(){
            require_once("../modul/matieres_modul.php");
            $matier = new matieres();
            $matier = $matier->display();
            require_once("../view/doucument_ajouter_form.php");

        }
        public function create_action(){
            $creat = new documents_modul();
            $creat->create();
            header("location: ../view/doucument_tret.php");
        }

        public function distroy_action(){
            $remv = new documents_modul();
            $remv->distroy();
            header("location: ../view/doucument_tret.php");
        }

    }
}else{
    header("location: ../view/admin_view.php");
}
?>