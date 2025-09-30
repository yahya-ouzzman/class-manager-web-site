<?php require_once("header_admin.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Modifier emploi</title>
</head>
<body>
    <div class="container">
    <form action="emploi_modifier_action.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id_emploi"  value="<?php echo $emploi["id_emploi"] ?>">
        <select name="id_filiere" id="">
            <?php foreach($filier as $fil){?>
            <option value="<?php echo $fil["id_filiere"]?>"><?php echo $fil["nom_filiere"]?></option>
            <?php }?>
        </select>
        <select name="jour_semaine" id="">
            <?php
            $jours = ["Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi", "Dimanche"];
            foreach($jours as $jour){?>
            <option value="<?php echo $jour?>"><?php echo $jour?></option>
            <?php }?>
        </select>
        <label for="">heure_debut</label>
        <input type="time" name="heure_debut"  value="<?php echo $emploi["heure_debut"] ?>">
        <label for="">heure_fin</label>
        <input type="time" name="heure_fin" placeholder="heure_fin" value="<?php echo $emploi["heure_fin"]?>">
        <label for="">matiere</label>
        <select name="id_matiere" id="">
            <?php foreach($matier as $mat){?>
            <option value="<?php echo $mat["id_matiere"]?>"><?php echo $mat["nom_matiere"]?></option>
            <?php }?>
        </select>
        <label for="">class</label>
        <input type="text" name="class" placeholder="class" value="<?php echo $emploi["class"]?>">

        <input type="submit" value="Modifier">
    </form>
    </div>
</body>
</html>