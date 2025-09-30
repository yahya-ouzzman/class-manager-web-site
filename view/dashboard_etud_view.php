<?php
    require_once("./header_etud.php");
    $_SESSION["id_filiere"] = $etudiant["id_filiere"];
    $_SESSION["id_etudiant"] = $etudiant["id_etudiant"];
    $_SESSION["photo_profil"] = $etudiant["photo_profil"];
    $_SESSION["nom_complet"] = $etudiant["nom_complet"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etudiants | Dashboard</title>
</head>
<body>
    <div class="container dashboard-etud">
        <div class="welcome-box">
            <img src="<?php echo $_SESSION["photo_profil"] ?>" alt="">
            <h2>Bienvenue <span class="name"><?php echo $_SESSION["nom_complet"] ?></span></h2>
        </div>
        <div class="cards-box">
            <div class="card">
                <i class="fa-solid fa-calendar-days"></i>
                <a href="emploi_etud_tret.php">Emploi du Temps</a>
            </div>
            <div class="card">
                <i class="fa-solid fa-book-atlas"></i>
                <a href="matiere_etud_tret.php">matieres</a>
            </div>
            <div class="card">
                <i class="fa-solid fa-table-list"></i>
                <a href="etud_note_tret.php">Votre Notes</a>
            </div>
            <div class="card">
                <i class="fa-solid fa-message"></i>
               <a href="forum_tret.php">Forum</a>
            </div>
        </div>
    </div>
</body>
</html>
