<?php
session_start();
if (!empty($_SESSION["email"])&&!empty($_SESSION["mot_de_pass"])){
    header("location: ../view/dashboard_view.php");
}else{

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | login</title>
    <script src="https://kit.fontawesome.com/cdd0ce47b4.js" crossorigin="anonymous" defer></script>
    <link rel="stylesheet" href="css/lightStyle.css">
</head>
<body>
    <div class="login-page">
        <div class="form-container">
        <form action="login_tret.php" method="post">
            <h1>Login</h1>
            <input type="email" name="email" placeholder="Email">
            <input type="password" name="mot_de_pass" placeholder="Password">
            <input type="submit" value="Connexion">
        </form>
        </div>
        <div class="general-infos">
            <h1>Espace Administrateur</h1>
            <img src="img/admin.png" alt="">
            <div class="star-box">
            <i class="fa-solid fa-star star"></i>
            <i class="fa-solid fa-star star"></i>
            <i class="fa-solid fa-star star"></i>
            <i class="fa-solid fa-star star"></i>
            <i class="fa-solid fa-star star"></i>
            </div>
            <p>Gérez les étudiants, cours, emplois du temps de l'établissement avec efficacité.</p>
        </div>
    </div>
</body>
</html>
<?php }?>