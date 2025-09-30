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
class documents_modul{
    
    

    public function display(){

        $pdo = connexion_bd();
        $stmt = $pdo->prepare("SELECT d.id_document, d.nom_fichier, d.chemin_fichier, m.nom_matiere 
            FROM documents d 
            LEFT JOIN matieres m ON d.id_matiere = m.id_matiere
            ORDER BY m.nom_matiere");
        $stmt->execute();
        $documents = $stmt->fetchAll();
        return $documents;

    }
    public function display_for_id(){

        $pdo = connexion_bd();
        $stmt = $pdo->prepare("SELECT d.id_document, d.nom_fichier, d.chemin_fichier, m.nom_matiere 
            FROM documents d 
            LEFT JOIN matieres m ON d.id_matiere = m.id_matiere
            WHERE m.id_matiere = :id_matiere");
        $stmt->bindParam(":id_matiere", $_GET["id_matiere"]);
        $stmt->execute();
        $documents = $stmt->fetchAll();
        return $documents;

    }

    public function create(){
        $pdo = connexion_bd();

        $id_matiere = $_POST['id_matiere'];
        $nom_fichier = $_POST['nom_fichier'];

        $path = "fil/".$_FILES['chemin_fichier']['name'];
        move_uploaded_file($_FILES['chemin_fichier']['tmp_name'], $path);

        $stmt = $pdo->prepare("INSERT INTO documents(id_matiere, nom_fichier, chemin_fichier) VALUES (:id_matiere, :nom_fichier, :chemin_fichier)");
        $stmt->bindParam(":id_matiere", $id_matiere);
        $stmt->bindParam(":nom_fichier", $nom_fichier);
        $stmt->bindParam(":chemin_fichier", $path);
        $stmt->execute();
    }

    public function distroy(){
        $pdo = connexion_bd();
        $stmt = $pdo->prepare("DELETE FROM documents WHERE id_document = :id_document");
        $stmt -> bindParam(":id_document", $_GET["id_document"]);
        $stmt->execute();
    }

    public function select_by_id(){
        $pdo = connexion_bd();
        $stmt = $pdo->prepare("SELECT * FROM documents WHERE id_document = :id_document");
        $id = $_GET["id_document"];
        $stmt->bindParam(":id_document", $id);
        $stmt->execute();
        $documents = $stmt->fetch();
        return $documents;

    }


    public function edit(){

        $pdo = connexion_bd();

        $id_matiere = $_POST['id_matiere'];
        $nom_fichier = $_POST['nom_fichier'];

        $path = "fil/".$_FILES['chemin_fichier']['name'];
        move_uploaded_file($_FILES['chemin_fichier']['tmp_name'], $path);
        $stmt = $pdo->prepare("UPDATE documents SET  id_matiere = :id_matiere , nom_fichier = :nom_fichier, chemin_fichier = :chemin_fichier WHERE id_document =:id_document");
        $stmt->bindParam(":id_document", $_POST["id_document"]);
        $stmt->bindParam(":id_matiere", $id_matiere);
        $stmt->bindParam(":nom_fichier", $nom_fichier);
        $stmt->bindParam(":chemin_fichier", $path);
        $stmt->execute();
    }

}

?>