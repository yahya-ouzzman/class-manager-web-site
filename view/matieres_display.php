<?php require_once("header_admin.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Gérer les matières</title>
</head>
<body>
    <div class="container">
    <table>
        <thead>
            <tr>
                
                <th>nom_matiere</th>
                <th>coefficient</th>
                <th>nom_professeur</th>
                <th>couleur</th>
                <th>Document</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($matier as $mat){ ?>
                <td><?php echo $mat['nom_matiere'] ?></td>
                <td><?php echo $mat['coefficient'] ?></td>
                <td><?php echo $mat['nom_professeur'] ?></td>
                <td><div width="5px" height="5px" style="width: 55px; border-radius: 10px;height: 7px;background-color: <?php echo $mat['couleur'] ?>;border:1px black solid"></div><?php echo $mat['couleur'] ?></td>
                <td><a class="btn icon-action" href="get_doucument.php?id_matiere=<?php echo $mat["id_matiere"]?>"><i class="fa-solid fa-file"></i></a></td>
                <td><a class="btn icon-action" href="matier_modif_tret.php?id_matiere=<?php echo $mat["id_matiere"]?>"><i class="fa-solid fa-pen-to-square"></i></a> <a class="btn icon-action" href="matier_sup_tret.php?id_matiere=<?php echo $mat["id_matiere"]?>"><i class="fa-solid fa-trash"></i></a></td>
            </tr>
            <?php } ?>
        </tbody>
        
    </table>
    <a class="btn" href="matier_ajouter_tret.php"><i class="fa-solid fa-plus"></i> Ajouter</a>
    </div>
</body>
</html>
