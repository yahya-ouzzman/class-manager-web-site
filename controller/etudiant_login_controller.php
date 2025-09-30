<?php
require_once("../modul/etudiants_modul.php");
session_start();
if (!empty($_SESSION["email"])&&!empty($_SESSION["mot_de_passe"])){  
    $display = new etudiants();
    $etudiant = $display->display_by_email();
    require_once("../view/dashboard_etud_view.php");
        
    

}else{

    $check = new etudiants();
    $check = $check->check();
    if ($check == ""){
        header("location: ../view/index.php");
    }else{
        $_SESSION["email"] = $_POST["email"];
        $_SESSION["mot_de_passe"] = $_POST["mot_de_passe"];
        $display = new etudiants();
        $etudiant = $display->display_by_email();
        require_once("../view/dashboard_etud_view.php");
    }
    

}


?>