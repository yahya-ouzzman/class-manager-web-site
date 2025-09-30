<?php require_once("header_admin.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Gérer les étudiants</title>
</head>
<body>
    <div class="container">
    <table>
        <tr>
            <td>Numero d'etudiant</td>
            <td>Nom complet</td>
            <td>Filiere</td>
            <td>Email</td>
            <td>Chemin de photo du profil</td>
            <td>Action</td>
        </tr>
        <?php foreach($etudiants as $etud){?>
        <tr>
            <td><?php echo $etud["numero_etudiant"]?></td>
            <td><?php echo $etud["nom_complet"]?></td>
            <td><?php echo $etud["nom_filiere"]?></td>
            <td><?php echo $etud["email"]?></td>
            <td><img style="width: 50px;height: 50px;border-radius: 10px;" src="<?php echo $etud["photo_profil"]?>" alt=""></td>
            <td><a class="btn icon-action" href="modif_tret.php?id_etudiant=<?php echo $etud["id_etudiant"]?>"><i class="fa-solid fa-pen-to-square"></i></a> <a class="btn icon-action" href="sup_tret.php?id_etudiant=<?php echo $etud["id_etudiant"]?>"><i class="fa-solid fa-trash"></i></a></td>
        </tr>
        <?php } ?>
    </table>
    <a class="btn" href="ajouter_tret.php"><i class="fa-solid fa-plus"></i> Ajouter</a>
    </div>
</body>
</html>


