<?php require_once("header_admin.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Modifier Matière</title>
    </head>
<body>
    <div class="container">
    <form action="matier_modif_action.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id_matiere"  value="<?php echo $matier["id_matiere"] ?>">
        <label for="">Nom de matiere</label>
        <input type="text" name="nom_matiere"  value="<?php echo $matier["nom_matiere"] ?>">
        <label for="">coefficient</label>
        <input type="number" name="coefficient" value="<?php echo $matier["coefficient"]?>">
        <label for="">Nom de professeur</label>
        <input type="text" name="nom_professeur" placeholder="nom_professeur" value="<?php echo $matier["nom_professeur"]?>">
        <label for="">couleur</label>
        <input type="color" name="couleur" value="<?php echo $matier["couleur"]?>">
        <button type="submit">Modifier</button>
    </form>
    </div>
</body>
</html>