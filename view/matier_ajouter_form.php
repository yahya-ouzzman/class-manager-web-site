<?php require_once("header_admin.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Ajouter Matière</title>
</head>
<body>
    <div class="container">
    <form action="matier_ajouter_action.php" method="post">
        <label for="">Nom de matiere</label>
        <input type="text" name="nom_matiere">
        <label for="">coefficient</label>
        <input type="number" name="coefficient">
        <label for="">Nom de professeur</label>
        <input type="text" name="nom_professeur">
        <label for="">Couleur</label>
        <input type="color" name="couleur">
        <button type="submit"><i class="fa-solid fa-plus"></i> Ajouter</button>
    </form>
    </div>
</body>
</html>
