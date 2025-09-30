<?php

session_start();
if (!empty($_SESSION["email"])&&!empty($_SESSION["mot_de_pass"])){
    header("location: ../view/dashboard_view.php");

}else{
    require_once("../modul/admin_model.php");
    class admin_controller{
        public function display_action(){


        }
        public function check_action(){
            $check = new Admine();
            $check = $check->check();
            if ($check == ""){
                header("location: ../view/index.php");
            }else{
                $_SESSION["email"] = $_POST["email"];
                $_SESSION["mot_de_pass"] = $_POST["mot_de_pass"];
                header("location: ../view/dashboard_view.php");
            }
            
        }

        public function create_action(){

        }

        public function distroy_action(){


        }
}
}
?>