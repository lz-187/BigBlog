<?php 
session_name('crud_blog');
session_start();
if(!empty($_SESSION['adminLogged'])){
    echo "connexion réussie";
}
else{
    header('Location: ../public/index3.php');
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Console</title>
</head>
<body>
    <a href="users.php">Table des utilisateurs</a>
    <br>
    <a href="roles.php">Gestion des Roles</a>
    <br>
    <a href="articles.php">Gestion des articles</a>
    <br>
    <a href="comments.php">Modération des commentaires</a>
    <br>
    <br>
    <br>
    <a href="../public/index3.php">Retour au site</a>    
</body>
</html>