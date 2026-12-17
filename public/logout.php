<?php 
session_name('crud_blog');
session_start();
$current = null;
if(empty($_SESSION['user2'])){
    session_unset();
    header('Location: login.php');
    exit();
}
else{
    if(!empty($_SESSION['user2'])){
        $current = $_SESSION['user2']['id'];
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log-out</title>
</head>
<body>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <?php require 'themes/theme.php'; ?>
    </head>
    <body>
        <a href="index2.php">Accueil</a>
        <a href="selfArticles.php">Mon Profil</a>
        <?php 
        if(!empty($current)){
            echo "<h1>" . $_SESSION['user2']['pseudo'] . "</h1>";
        }
        ?>
        <br>
        <center>
            <form action="" method='post'>
                <h3>Souhaitez-vous vraiment vous déconnecter ?</h3>
                <input type="hidden" name='deco'>
                <input type="submit" value='déconnexion'>
            </form>
        </center>
        <?php 
        
        if($_SERVER['REQUEST_METHOD']=='POST'){
            if(!empty($_POST['deco'])){
                if(!empty($current)){
                    unset($_SESSION['userLogged']);
                    unset($_SESSION['user2']);
                }
                
            }
            session_unset();
            header('Location: index3.php');
        }
        
        ?>
    </body>
    </html>
</body>
</html>