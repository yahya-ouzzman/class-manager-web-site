<?php require_once("header_admin.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Modifier étudiant</title>
</head>
<body>
    <div class="container">
    <form action="modifier_action.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id_etudiant"  value="<?php echo $etudiants["id_etudiant"] ?>">
        <label for="">Nom complet</label>
        <input type="text" name="nom_complet" placeholder="nom_complet" value="<?php echo $etudiants["nom_complet"]?>">
        <label for="">filiere</label>
        <select name="id_filiere" id="">
            <?php foreach($filier as $fil){?>
            <option value="<?php echo $fil["id_filiere"]?>"><?php echo $fil["nom_filiere"]?></option>
            <?php }?>
        </select>
        <label for="">email</label>
        <input type="email" name="email" placeholder="email" value="<?php echo $etudiants["email"]?>">
        <label for="">Photo du profil</label>
        <?php if(!empty($etudiants["photo_profil"])): ?>
            <div>
                <img src="<?php echo $etudiants['photo_profil']; ?>" width="100" style="margin-bottom: 10px;">
                <p>Image actuelle</p>
            </div>
        <?php endif; ?>
        
        <input type="file" name="photo_profil" placeholder="photo_profil" value="<?php echo $etudiants["photo_profil"]?>">
        <input type="submit" value="Modifier">
    </form>
    </div>
</body>
</html>
