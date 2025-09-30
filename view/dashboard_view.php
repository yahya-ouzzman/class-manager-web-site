<?php
require_once("header_admin.php");
session_start();
if (!empty($_SESSION["email"])&&!empty($_SESSION["mot_de_pass"])){
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <div class="welcome-box">
            <h2>Bienvenue <span class="name">Admin</span></h2>
        </div>
        <div class="cards-box">            
            <div class="card">
                <i class="fa-solid fa-graduation-cap"></i>
                <a href="etud_tret.php">Gérer les étudiants</a>
            </div>
            <div class="card">
                <i class="fa-solid fa-calendar-days"></i>
                <a href="emploi_tret.php">Gérer les emplois du temps</a>
            </div>
            <div class="card">
                <i class="fa-solid fa-book-atlas"></i>
                <a href="matiere_tret.php">Gérer les matières</a>
            </div>
            <div class="card">
                <i class="fa-solid fa-file"></i>
                <a href="doucument_tret.php">Gérer les doucuments</a>
            </div>
            <div class="card">
                <i class="fa-solid fa-table-list"></i>
                <a href="note_tret.php">Gérer les notes</a>
            </div>
        </div>
    </div>
</body>
</html>
<?php
}else{
    header("location: ../view/index.php");
}
?>