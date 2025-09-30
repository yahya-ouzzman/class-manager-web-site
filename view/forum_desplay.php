<?php require_once("./header_etud.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum</title>
</head>
<body>
    <div class="container">
    <section class="forum-box">

        <?php foreach ($msgs as $msg){ ?>
        <div style="width: 520px;" class="post">
            <div class="etud-infos">
                <i class="fa-solid fa-user"></i>
                <span>Etudiants</span>
            </div>
            <div class="post-content">
                <article><?php echo $msg["contenu"] ?></article>
            </div>
            <div class="react-box">
                <i class="fa-solid fa-thumbs-up"></i>
                <i class="fa-solid fa-thumbs-down"></i>
            </div>
        </div>
        <?php }?>
        
        <form style="width: 500px;" action="msg_tret.php" method="post" class="post-form">
            <input type="text" name="msg" id="">
            <input type="submit" value="Envoier">
        </form> 
    </section>
    </div>
</body>
</html>