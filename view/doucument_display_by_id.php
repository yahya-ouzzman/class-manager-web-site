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
    <h1>Liste des Documents</h1>
    <table>
        <thead>
            <tr>
                <th>Nom du Fichier</th>
                <th>Matière</th>
                <th>les fichiers</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($docs as $doc): ?>
                    <td><?= $doc['nom_fichier'] ?></td>
                    <td><?= $doc['nom_matiere'] ?? 'N/A' ?></td>
                    <td>
                        <a href="<?= $doc['chemin_fichier'] ?>" target="_blank" class="btn download"><i class="fa-solid fa-download"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</body>
</html>