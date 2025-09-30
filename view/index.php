<?php
session_start();
if (!empty($_SESSION["email"])&&!empty($_SESSION["mot_de_passe"])){
    header("location: ../view/login_etud_tret.php");
}else{

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="css/lightStyle.css">
    <script src="https://kit.fontawesome.com/cdd0ce47b4.js" crossorigin="anonymous" defer></script>
    <script src="js/main.js" defer></script>
</head>
<body>
    <div class="login-page">
        <div class="form-container">
        <form action="login_etud_tret.php" method="post" class="">
            <h1>Login</h1>
            <input type="email" name="email" placeholder="Email">
            <input type="password" name="mot_de_passe" placeholder="Password">
            <a href="admin_view.php">je suis un admin</a>
            <input type="submit" value="Connexion">
        </form>
        </div>
        <div class="general-infos">
            <h1>Espace Étudiant</h1>
            <img src="img/site.png" alt="">
            <div class="star-box">
            <i class="fa-solid fa-star star"></i>
            <i class="fa-solid fa-star star"></i>
            <i class="fa-solid fa-star star"></i>
            <i class="fa-solid fa-star star"></i>
            <i class="fa-solid fa-star star"></i>
            </div>
            <p>Accédez à vos cours, notes, emplois du temps et messages depuis une interface simple et intuitive.</p>
        </div>
    </div>      
</body>
</html>
<?php }?>