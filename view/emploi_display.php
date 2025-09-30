<?php require_once("header_admin.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Gérer les emplois</title>
</head>
<body>
    <div class="container">
    <table>
        <thead>
            <tr>
                <th>Filière</th>
                <th>Jour</th>
                <th>Heure</th>
                <th>Matière</th>
                <th>Salle</th>
                <th>Professeur</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cours as $c){ ?>
            <tr style="background-color: <?= $c['couleur'] ?>;">
                <td><?= $c['nom_filiere'] ?></td>
                <td><?= $c['jour_semaine'] ?></td>
                <td><?= substr($c['heure_debut'], 0, 5) ?> - <?= substr($c['heure_fin'], 0, 5) ?></td>
                <td>
                    <?= $c['nom_matiere'] ?>
                </td>
                <td><?= $c['class'] ?></td>
                <td><?= $c['nom_professeur'] ?></td>
                <td><a class="btn icon-action" href="emploi_modif_tret.php?id_emploi=<?php echo $c["id_emploi"]?>"><i class="fa-solid fa-pen-to-square"></i></a> <a class="btn icon-action" href="emploi_sup_tret.php?id_emploi=<?php echo $c["id_emploi"]?>"><i class="fa-solid fa-trash"></i></a></td>
            </tr>
            <?php } ?>
        </tbody>
        
    </table>
    <a class="btn" href="emploi_ajouter_tret.php"><i class="fa-solid fa-plus"></i> Ajouter</a>
    </div>
</body>
</html>