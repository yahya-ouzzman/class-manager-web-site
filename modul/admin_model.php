<?php

function connexion_bd(){
    
        try{
            $host = "localhost";
            $dbname = "gest_etudiants";
            $user = "root";
            $password = "";
            $pdo = new PDO("mysql: host=$host;dbname=$dbname", $user, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE , PDO::ERRMODE_EXCEPTION);
            return $pdo;
        }catch(PDOException $e){
            die("Ereure in ".$e->getMessage());
        }

}
class Admine{
    


    function display(){
        $pdo = connexion_bd();
        $stmt = $pdo->prepare("SELECT * FROM admin");
        $stmt->execute();
        $admin = $stmt->fetchAll();
        return $admin;

    }
    function check(){
        $pdo = connexion_bd();
        $email = $_POST["email"];
        $mot_de_pass = $_POST["mot_de_pass"];
        $stmt = $pdo->prepare("SELECT * FROM admine WHERE email = :email and mot_de_pass = :mot_de_pass ");
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":mot_de_pass", $mot_de_pass);
        $stmt->execute();
        $admin = $stmt->fetch();
        return $admin;
    }

    function create(){
        $pdo = connexion_bd();

        $email = $_POST['email'];
        $mot_de_pass = $_POST['mot_de_pass'];


        $stmt = $pdo->prepare("INSERT INTO etudiants(email, mot_de_pass) VALUES (:email, :mot_de_pass)");
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":mot_de_pass", $mot_de_pass);

        $stmt->execute();
    }

    function distroy(){
        $pdo = connexion_bd();
        $stmt = $pdo->prepare("DELETE FROM admin WHERE id_admin = :id_admin");
        $stmt -> bindParam(":id_admin", $_GET["id_admin"]);
        $stmt->execute();
    }


}
?>