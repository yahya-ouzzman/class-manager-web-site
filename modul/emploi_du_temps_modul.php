<?php

class emploi_du_temps_modul{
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
        $pdo = emploi_du_temps_modul::connexion_bd();
        $stmt = $pdo->query("
        SELECT e.*, m.nom_matiere, m.couleur, f.nom_filiere, m.nom_professeur
        FROM emploi_du_temps e
        JOIN matieres m ON e.id_matiere = m.id_matiere
        JOIN filiere f ON e.id_filiere = f.id_filiere
        ORDER BY f.nom_filiere, e.jour_semaine, e.heure_debut
        ");
        $cours = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $cours;
    }

    public function create(){
        $pdo = emploi_du_temps_modul::connexion_bd();

        $jour_semaine = $_POST['jour_semaine'];
        $heure_debut = $_POST['heure_debut'];
        $id_filiere = $_POST['id_filiere'];
        $heure_fin = $_POST['heure_fin'];
        $id_matiere = $_POST['id_matiere'];
        $class = $_POST['class'];

        $stmt = $pdo->prepare("INSERT INTO emploi_du_temps(jour_semaine, heure_debut, id_filiere, heure_fin, id_matiere, class) VALUES (:jour_semaine, :heure_debut, :id_filiere, :heure_fin, :id_matiere, :class)");
        $stmt->bindParam(":jour_semaine", $jour_semaine);
        $stmt->bindParam(":heure_debut", $heure_debut);
        $stmt->bindParam(":id_filiere", $id_filiere);
        $stmt->bindParam(":heure_fin", $heure_fin);

        $stmt->bindParam(":id_matiere", $id_matiere);
        $stmt->bindParam(":class", $class);
        $stmt->execute();
    }

    public function distroy(){
        $pdo = emploi_du_temps_modul::connexion_bd();
        $stmt = $pdo->prepare("DELETE FROM emploi_du_temps WHERE id_emploi = :id_emploi");
        $stmt -> bindParam(":id_emploi", $_GET["id_emploi"]);
        $stmt->execute();
    }

    public function select_by_id(){
        $pdo = emploi_du_temps_modul::connexion_bd();
        $stmt = $pdo->prepare("SELECT * FROM emploi_du_temps WHERE id_emploi = :id_emploi");
        $id = $_GET["id_emploi"];
        $stmt->bindParam(":id_emploi", $id);
        $stmt->execute();
        $etudiants = $stmt->fetch();
        return $etudiants;

    }


    public function edit(){
        $pdo = emploi_du_temps_modul::connexion_bd();

        $jour_semaine = $_POST['jour_semaine'];
        $heure_debut = $_POST['heure_debut'];
        $id_filiere = $_POST['id_filiere'];
        $heure_fin = $_POST['heure_fin'];
        $id_matiere = $_POST['id_matiere'];
        $class = $_POST['class'];

        echo $_POST['jour_semaine'];
        echo $_POST['heure_debut'];
        echo $_POST['id_filiere'];
        echo $_POST['heure_fin'];
        echo $_POST['id_matiere'];
        echo $_POST['class'];

        $stmt = $pdo->prepare("UPDATE emploi_du_temps SET  id_filiere =:id_filiere, jour_semaine = :jour_semaine , heure_debut = :heure_debut, heure_fin = :heure_fin, id_matiere = :id_matiere, class = :class WHERE id_emploi =:id_emploi");
        $stmt->bindParam(":id_emploi", $_POST["id_emploi"]);
        $stmt->bindParam(":id_filiere", $id_filiere);
        $stmt->bindParam(":jour_semaine", $jour_semaine);
        $stmt->bindParam(":heure_debut", $heure_debut);
        $stmt->bindParam(":heure_fin", $heure_fin);
        $stmt->bindParam(":id_matiere", $id_matiere);
        $stmt->bindParam(":class", $class);
        $stmt->execute();
    }
    public function display_by_fil(){
        $pdo = emploi_du_temps_modul::connexion_bd();
        $stmt = $pdo->prepare("
        SELECT e.*, m.nom_matiere, m.couleur, f.nom_filiere, m.nom_professeur
        FROM emploi_du_temps e
        JOIN matieres m ON e.id_matiere = m.id_matiere
        JOIN filiere f ON e.id_filiere = f.id_filiere
        WHERE e.id_filiere = :id_filiere
        ORDER BY e.jour_semaine, e.heure_debut 
        ");
        $stmt->bindParam(":id_filiere", $_SESSION["id_filiere"]);
        $stmt->execute();
        $cours = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $cours;
    }

}

?>