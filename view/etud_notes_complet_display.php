<?php require_once("./header_etud.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre Notes</title>
</head>
<body>
    <div class="container">
    <table>
        <thead>
            <tr>
                <th>Matière</th>
                <th>type</th>
                <th>notes</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($notes as $note): ?>
            <tr>
                <td><?= $note['nom_matiere'] ?></td>
                <td><?= $note['type_note'] ?></td>
                <td><?= $note['valeur_note'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</body>
</html>