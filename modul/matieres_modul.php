<?php

class matieres{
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

        $pdo = matieres::connexion_bd();
        $stmt = $pdo->prepare("SELECT * FROM matieres");
        $stmt->execute();
        $matieres = $stmt->fetchAll();
        return $matieres;

    }

    function create(){
        $pdo = matieres::connexion_bd();

        $nom_matiere = $_POST['nom_matiere'];
        $coefficient = $_POST['coefficient'];
        $nom_professeur = $_POST['nom_professeur'];
        $couleur = $_POST['couleur'];

        $stmt = $pdo->prepare("INSERT INTO matieres(nom_matiere, coefficient, nom_professeur, couleur) VALUES (:nom_matiere, :coefficient, :nom_professeur, :couleur)");
        $stmt->bindParam(":nom_matiere", $nom_matiere);
        $stmt->bindParam(":coefficient", $coefficient);
        $stmt->bindParam(":nom_professeur", $nom_professeur);
        $stmt->bindParam(":couleur", $couleur);
        $stmt->execute();
    }

    function distroy(){
        $pdo = matieres::connexion_bd();
        $stmt = $pdo->prepare("DELETE FROM matieres WHERE id_matiere = :id_matiere");
        $stmt -> bindParam(":id_matiere", $_GET["id_matiere"]);
        $stmt->execute();
    }

    function select_by_id(){
        $pdo = matieres::connexion_bd();
        $stmt = $pdo->prepare("SELECT * FROM matieres WHERE id_matiere = :id_matiere");
        $stmt->bindParam(":id_matiere", $_GET["id_matiere"]);
        $stmt->execute();
        $matieres = $stmt->fetch();
        return $matieres;

    }


    function edit(){

        $pdo = matieres::connexion_bd();

        $nom_matiere = $_POST['nom_matiere'];
        $coefficient = $_POST['coefficient'];
        $nom_professeur = $_POST['nom_professeur'];
        $couleur = $_POST['couleur'];
        $stmt = $pdo->prepare("UPDATE matieres SET nom_matiere = :nom_matiere, coefficient = :coefficient , nom_professeur = :nom_professeur, couleur = :couleur WHERE id_matiere =:id_matiere");
        $stmt->bindParam(":id_matiere", $_POST["id_matiere"]);
        $stmt->bindParam(":nom_matiere", $nom_matiere);
        $stmt->bindParam(":coefficient", $coefficient);
        $stmt->bindParam(":nom_professeur", $nom_professeur);
        $stmt->bindParam(":couleur", $couleur);
        $stmt->execute();

    }

}

?>