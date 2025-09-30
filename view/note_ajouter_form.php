<?php require_once("header_admin.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Ajouter note</title>
</head>
<body>
    <div class="container">
    <form action="note_ajouter_action.php" method="post" enctype="multipart/form-data">
        <select name="id_etudiant" id="">
            <?php foreach($etudiants as $etud){?>
            <option value="<?php echo $etud["id_etudiant"]?>"><?php echo $etud["nom_complet"]?></option>
            <?php }?>
        </select>
        <select name="id_matiere" id="">
            <?php foreach($matier as $mat){?>
            <option value="<?php echo $mat["id_matiere"]?>"><?php echo $mat["nom_matiere"]?></option>
            <?php }?>
        </select>
        <select name="type_note" id="">
            <?php
            $type_not = ["CC", "TP", "EFM"];
            foreach($type_not as $type){?>
            <option value="<?php echo $type?>"><?php echo $type?></option>
            <?php }?>
        </select>
        <label for="">Valeur du note</label>
        <input type="number" name="valeur_note">
        <label for="">Commentaire</label>
        <input type="text" name="commentaire">
        <button type="submit">Ajouter</button>
    </form>
    </div>
</body>
</html>