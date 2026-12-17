<?php 

session_name('crud_blog');
session_start();
if(!empty($_SESSION['user2'])){
    $userPseudo = $_SESSION['user2'];
}
else{
    header('Location: ../public/index3.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intrusion</title>
</head>
<body style='background: black; color:white; margin: 0px;'>
<?php
echo "<h1 style='font-size: 100px; margin-bottom: 50px;'> INTRUSION DETECTEE </h1>";
echo "<p> Une tentative d'intrusion dans notre console d'administration a été détectée. </p>";
echo "<br> <p>L'auteur de cette tentative est " . $_SESSION['user2']['pseudo'] . "</p><br>";
echo "<br> <h1>Les administrateurs ont eu vent de cette activité. Des sanctions seront envisagées envers son auteur </h1>";
echo "<br><br><br><a href='index3.php'>Retour à l'accueil</a>";
?>

</body>
</html>
