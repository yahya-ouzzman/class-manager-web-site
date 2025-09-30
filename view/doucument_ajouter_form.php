<?php require_once("header_admin.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Ajouter doucument</title>
</head>
<body>
    <div class="container">
    <form action="doucument_ajouter_action.php" method="post" enctype="multipart/form-data">
        <label for="">Nom de fichier</label>
        <input type="text" name="nom_fichier">
        <select name="id_matiere" id="">
            <?php foreach($matier as $mat){?>
            <option value="<?php echo $mat["id_matiere"]?>"><?php echo $mat["nom_matiere"]?></option>
            <?php }?>
        </select>
        <label for="">fichier</label>
        <input type="file" name="chemin_fichier">
        <button type="submit"><i class="fa-solid fa-plus"></i> Ajouter</button>
    </form>
    </div>
</body>
</html>
