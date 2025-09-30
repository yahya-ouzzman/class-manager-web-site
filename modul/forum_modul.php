<?php
class forum{
    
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

    function display(){

        $pdo = forum::connexion_bd();
        $stmt = $pdo->prepare("SELECT * 
        FROM (
            SELECT * 
            FROM forum 
            ORDER BY id_post DESC 
            LIMIT 5
        ) AS derniers_messages
        ORDER BY id_post ASC;");
        $stmt->execute();
        $msg = $stmt->fetchAll();
        return $msg;

    }

    function create(){
        $pdo = forum::connexion_bd();

        $contenu = $_POST['msg'];

        $stmt = $pdo->prepare("INSERT INTO forum (contenu) VALUES (:contenu)");
        $stmt->bindParam(":contenu", $contenu);
        $stmt->execute();
    }

}

?>