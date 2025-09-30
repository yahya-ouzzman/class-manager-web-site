<?php
session_start();
if (!empty($_SESSION["email"])&&!empty($_SESSION["mot_de_passe"])){
require_once("../modul/forum_modul.php");
class forum_controller{
    

    function display_action(){
        $display= new forum();
        $msgs = $display->display();
        require_once("../view/forum_desplay.php");
    }

    function create_action(){
        $creat= new forum();
        $creat->create();
        header("location: ../view/forum_tret.php");
    }

}
}else{
    header("location: ../view/index.php");
}
?>