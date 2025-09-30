<?php
class filiere{
    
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

        $pdo = filiere::connexion_bd();
        $stmt = $pdo->prepare("SELECT * FROM filiere");
        $stmt->execute();
        $matieres = $stmt->fetchAll();
        return $matieres;

    }

    function create(){
        $pdo = filiere::connexion_bd();

        $id_filiere = $_POST['id_filiere'];
        $nom_filiere = $_POST['nom_filiere'];

        $stmt = $pdo->prepare("INSERT INTO filiere(id_filiere, nom_filiere, nom_professeur) VALUES (:id_filiere, :nom_filiere, :nom_professeur)");
        $stmt->bindParam(":id_filiere", $id_filiere);
        $stmt->bindParam(":nom_filiere", $nom_filiere);
        $stmt->execute();
    }

    function distroy(){
        $pdo = filiere::connexion_bd();
        $stmt = $pdo->prepare("DELETE FROM filiere WHERE id_filiere = :id_filiere");
        $stmt -> bindParam(":id_filiere", $_GET["id_filiere"]);
        $stmt->execute();
    }


}

?>