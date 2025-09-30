<?php require_once("header_admin.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Gérer les notes</title>
</head>
<body>
    <div class="container">
    <table>
        <thead>
            <tr>
                <th>Numéro Étudiant</th>
                <th>Nom Complet</th>
                <th>Matière</th>
                <th>Type de Note</th>
                <th>Note</th>
                <th>Commentaire</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($notes as $note): ?>
            <tr>
                <td><?= $note['numero_etudiant'] ?></td>
                <td><?= $note['nom_complet'] ?></td>
                <td><?= $note['nom_matiere'] ?></td>
                <td><?= $note['type_note'] ?></td>
                <td><?= $note['valeur_note'] ?></td>
                <td><?= $note['commentaire'] ?></td>
                <td><a class="btn icon-action" href="note_sup_tret.php?id_note=<?php echo $note["id_note"]?>"><i class="fa-solid fa-trash"></i></a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a class="btn" href="note_ajouter_tret.php"><i class="fa-solid fa-plus"></i> Ajouter</a>
    </div>
</body>
</html>

