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
                    
                    <th>nom_matiere</th>
                    <th>coefficient</th>
                    <th>nom_professeur</th>
                    <th>Document</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($matier as $mat){ ?>
                    <td><?php echo $mat['nom_matiere'] ?></td>
                    <td><?php echo $mat['coefficient'] ?></td>
                    <td><?php echo $mat['nom_professeur'] ?></td>
                    <td><a class="btn" href="get_doucument.php?id_matiere=<?php echo $mat["id_matiere"]?>"><i class="fa-solid fa-file"></i></a></td>
                </tr>
                <?php } ?>
            </tbody>
            
        </table>
    </div>
</body>
</html>
