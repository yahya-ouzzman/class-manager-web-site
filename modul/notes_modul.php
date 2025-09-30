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
class notes{

    function display(){

        $pdo = connexion_bd();
        $stmt = $pdo->prepare("SELECT n.*, e.nom_complet, e.numero_etudiant, m.nom_matiere 
        FROM notes n
        JOIN etudiants e ON n.id_etudiant = e.id_etudiant
        JOIN matieres m ON n.id_matiere = m.id_matiere
        ORDER BY e.nom_complet, m.nom_matiere, n.type_note");
        $stmt->execute();
        $notes = $stmt->fetchAll();
        return $notes;

    }

    function display_by_id(){

        $pdo = connexion_bd();
        $stmt = $pdo->prepare("SELECT n.id_etudiant,n.id_matiere, e.numero_etudiant, e.nom_complet, m.nom_matiere ,AVG(n.valeur_note) as moyen
        FROM notes n
        JOIN etudiants e ON n.id_etudiant = e.id_etudiant
        JOIN matieres m ON n.id_matiere = m.id_matiere
        GROUP BY n.id_etudiant, n.id_matiere
        HAVING n.id_etudiant = :id_etudiant");
        $stmt->bindParam(":id_etudiant", $_SESSION["id_etudiant"]);
        $stmt->execute();
        $notes = $stmt->fetchAll();
        return $notes;

    }

    function display_by_mat(){

        $pdo = connexion_bd();
        $stmt = $pdo->prepare("SELECT m.nom_matiere , n.type_note, n.valeur_note
        FROM notes n
        JOIN etudiants e ON n.id_etudiant = e.id_etudiant
        JOIN matieres m ON n.id_matiere = m.id_matiere
        WHERE n.id_matiere = :id_matiere AND n.id_etudiant = :id_etudiant");
        $stmt->bindParam(":id_etudiant", $_GET["id_etudiant"]);
        $stmt->bindParam(":id_matiere", $_GET["id_matiere"]);
        $stmt->execute();
        $notes = $stmt->fetchAll();
        return $notes;

    }


    function create(){
        $pdo = connexion_bd();

        $id_etudiant = $_POST['id_etudiant'];
        $id_matiere = $_POST['id_matiere'];
        $commentaire = $_POST['commentaire'];
        $type_note = $_POST['type_note'];
        $valeur_note = $_POST['valeur_note'];

        $stmt = $pdo->prepare("INSERT INTO notes(id_etudiant, id_matiere, commentaire, type_note, valeur_note) VALUES (:id_etudiant, :id_matiere, :commentaire, :type_note, :valeur_note)");
        $stmt->bindParam(":id_etudiant", $id_etudiant);
        $stmt->bindParam(":id_matiere", $id_matiere);
        $stmt->bindParam(":commentaire", $commentaire);
        $stmt->bindParam(":type_note", $type_note);
        $stmt->bindParam(":valeur_note", $valeur_note);
        $stmt->execute();
    }

    function distroy(){
        $pdo = connexion_bd();
        $stmt = $pdo->prepare("DELETE FROM notes WHERE id_note = :id_note");
        $stmt -> bindParam(":id_note", $_GET["id_note"]);
        $stmt->execute();
    }
}

?>