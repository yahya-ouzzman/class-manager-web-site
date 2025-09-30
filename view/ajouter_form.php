<?php require_once("header_admin.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Ajouter étudiant</title>
</head>
<body>
    <div class="container">
    <form action="creat_tret.php" method="post" enctype="multipart/form-data">
        <label for="">Numero d'étudiant</label>
        <input name="numero_etudiant" type="text">
        <label for="">Nom complet</label>
        <input name="nom_complet" type="text">
        <select name="id_filiere" id="">
            <?php foreach($filier as $fil){?>
            <option value="<?php echo $fil["id_filiere"]?>"><?php echo $fil["nom_filiere"]?></option>
            <?php }?>
        </select>
        <label for="">email</label>
        <input name="email" type="email">
        <label for="">Photo de profil</label>
        <input name="photo_profil" type="file">
        <label for="">Mot de passe</label>
        <input name="mot_de_passe" type="password">
        <button type="submit"><i class="fa-solid fa-plus"></i> Ajouter</button>
    </form>
    </div>
</body>
</html>
