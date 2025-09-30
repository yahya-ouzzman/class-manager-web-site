<?php

class etudiants{
    public function connexion_bd(){
    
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
    

    public function display(){

        $pdo = etudiants::connexion_bd();
        $stmt = $pdo->prepare("SELECT e.*, f.nom_filiere FROM etudiants e JOIN filiere f ON e.id_filiere = f.id_filiere ");
        $stmt->execute();
        $etudiants = $stmt->fetchAll();
        return $etudiants;

    }

    public function create(){
        $pdo = etudiants::connexion_bd();

        $numero_etudiant = $_POST['numero_etudiant'];
        $nom_complet = $_POST['nom_complet'];
        $id_filiere = $_POST['id_filiere'];
        $email = $_POST['email'];
        $mot_de_passe = $_POST['mot_de_passe'];

        $path = "img/".$_FILES['photo_profil']['name'];
        move_uploaded_file($_FILES['photo_profil']['tmp_name'], $path);

        $stmt = $pdo->prepare("INSERT INTO etudiants(numero_etudiant, nom_complet, id_filiere, email, photo_profil, mot_de_passe) VALUES (:numero_etudiant, :nom_complet, :id_filiere, :email, :photo_profil, :mot_de_passe)");
        $stmt->bindParam(":numero_etudiant", $numero_etudiant);
        $stmt->bindParam(":nom_complet", $nom_complet);
        $stmt->bindParam(":id_filiere", $id_filiere);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":photo_profil", $path);
        $stmt->bindParam(":mot_de_passe", $mot_de_passe);
        $stmt->execute();
    }

    public function distroy(){
        $pdo = etudiants::connexion_bd();
        $stmt = $pdo->prepare("DELETE FROM etudiants WHERE id_etudiant = :id_etudiant");
        $stmt -> bindParam(":id_etudiant", $_GET["id_etudiant"]);
        $stmt->execute();
    }

    public function select_by_id(){
        $pdo = etudiants::connexion_bd();
        $stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id_etudiant = :id_etudiant");
        $id = $_GET["id_etudiant"];
        $stmt->bindParam(":id_etudiant", $id);
        $stmt->execute();
        $etudiants = $stmt->fetch();
        return $etudiants;

    }


    public function edit(){

        $pdo = etudiants::connexion_bd();

        $nom_complet = $_POST['nom_complet'];
        $id_filiere = $_POST['id_filiere'];
        $email = $_POST['email'];
        $path = "img/".$_FILES['photo_profil']['name'];
        move_uploaded_file($_FILES['photo_profil']['tmp_name'], $path);
        $stmt = $pdo->prepare("UPDATE etudiants SET  nom_complet = :nom_complet , id_filiere = :id_filiere, email = :email, photo_profil = :photo_profil WHERE id_etudiant =:id_etudiant");
        $stmt->bindParam(":id_etudiant", $_POST["id_etudiant"]);
        $stmt->bindParam(":nom_complet", $nom_complet);
        $stmt->bindParam(":id_filiere", $id_filiere);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":photo_profil", $path);
        $stmt->execute();
    }
    public function check(){
        $pdo = etudiants::connexion_bd();
        $email = $_POST["email"];
        $mot_de_passe = $_POST["mot_de_passe"];
        $stmt = $pdo->prepare("SELECT * FROM etudiants WHERE email = :email and mot_de_passe = :mot_de_passe ");
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":mot_de_passe", $mot_de_passe);
        $stmt->execute();
        $etudiant = $stmt->fetch();
        return $etudiant;
    }

    public function display_by_email(){

        $pdo = etudiants::connexion_bd();
        $stmt = $pdo->prepare("SELECT * FROM etudiants  WHERE email=:email");
        $stmt->bindParam(":email", $_SESSION["email"]);
        $stmt->execute();
        $etudiant = $stmt->fetch();
        return $etudiant;

    }

}

?>