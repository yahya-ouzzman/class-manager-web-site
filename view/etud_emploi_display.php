<?php require_once("./header_etud.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="js/main.js" defer></script>
    <title>Document</title>
</head>
<body>
    <div class="container">
    <table style="margin-top: 10%;">
        <thead>
            <tr>
                <th>Filière</th>
                <th>Jour</th>
                <th>Heure</th>
                <th>Matière</th>
                <th>Salle</th>
                <th>Professeur</th>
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
            </tr>
            <?php } ?>
        </tbody>
        
    </table>
    </div>
</body>
</html>