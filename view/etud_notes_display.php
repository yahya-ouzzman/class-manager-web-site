<?php require_once("./header_etud.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
    <table>
        <thead>
            <tr>
                <th>Numéro Étudiant</th>
                <th>Nom Complet</th>
                <th>Matière</th>
                <th>moyen</th>
                <th>les notes</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($notes as $note): ?>
            <tr>
                <td><?= $note['numero_etudiant'] ?></td>
                <td><?= $note['nom_complet'] ?></td>
                <td><?= $note['nom_matiere'] ?></td>
                <td><?= $note['moyen'] ?></td>
                <td><a class="btn" href="etud_notes_mat.php?id_matiere=<?php echo $note['id_matiere'] ?>&id_etudiant=<?php echo $note['id_etudiant'] ?>">ovrirer les notes de <?= $note['nom_matiere'] ?></a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</body>
</html>