<?php require_once("header_admin.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Gérer les documents</title>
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
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($docs as $doc): ?>
                <tr>

                    <td><?= $doc['nom_fichier'] ?></td>
                    <td><?= $doc['nom_matiere'] ?></td>
                    <td>
                        <a href="<?= $doc['chemin_fichier'] ?>" target="_blank" class="btn download"><i class="fa-solid fa-download"></i></a>
                    </td>
                    <td><a class="btn icon-action" href="doucument_sup_tret.php?id_document=<?php echo $doc["id_document"]?>"><i class="fa-solid fa-trash"></i></a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a class="btn" href="doucument_ajouter_tret.php"><i class="fa-solid fa-plus"></i> Ajouter</a>
    </div>
</body>
</html>


