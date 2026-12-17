<?php 
session_name('crud_blog');
session_start();
$current = null;
if(empty($_SESSION['userLogged'])){
    session_unset();
    header('Location: login.php');
    exit();
}
else{
    $current = $_SESSION['user2']['id'];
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
        <title>Mon Compte</title>
        <?php require 'themes/theme.php'; ?>
    </head>
    <body>
        <a href="index2.php">Accueil</a>
        <a href="selfArticles.php">Mon Profil</a>
        <?php 
        echo "<h1>" . $_SESSION['user2']['pseudo'] . "</h1>";
        ?>
        <br>
        <center>
            <form action="" method='post'>
                <h3>Souhaitez-vous supprimer votre compte ?</h3>
                <input type="number" style='display:none;' name='delete' value=1>
                <input type="submit" value='déconnexion'>
            </form>
        </center>
        <?php 
        
        if($_SERVER['REQUEST_METHOD']=='POST'){
            if(!empty($_POST['delete'])){
                try {
                    $dbHost = '127.0.0.1';
                    $dbName = 'crud_blog';
                    $dbUser = 'root';
                    $dbPass = '';

                    $bdd = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8", $dbUser, $dbPass);
                    $bdd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                    $sql = 'DELETE FROM users WHERE id = :id';
                    $stmt = $bdd->prepare($sql);
                    $stmt->execute([':id'=>$_SESSION['user2']['id']]);

                    unset($_SESSION['user2']);
                    unset($_SESSION['userLogged']);
                    session_unset();
                    header('Location: index3.php');
                    
                } catch (PDOException $e) {
                    echo 'Erreur de connexion : '. $e->getMessage();
                    die();
                }
                
                
            }
            else{
                echo "erreur";
            }

            //
            //
        }
        
        ?>
    </body>
    </html>
</body>
</html>