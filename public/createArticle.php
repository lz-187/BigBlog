<?php 
session_name('crud_blog');
session_start();
if(empty($_SESSION['userLogged'])){
    session_unset();
    header('Location: login.php');
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add an article</title>
    <?php require 'themes/theme.php'; ?>
</head>
<body>
    <a href="index3.php">Accueil</a>
    <a href="selfArticles.php">Mon Profil</a>
    <br>
    <?php 
    $current = null;
    if(!empty($_SESSION['userLogged'])){
        $current = $_SESSION['user2'];
    }

    if(!empty($current)){
        echo "<center><h1>" . $_SESSION['user2']['pseudo'] . "</h1></center>";
    }
    ?>
    <center>
        <form action="" method='POST' enctype="multipart/form-data">
            Catégorie : <br> <select name="articleCategory" ><option value="voyage">voyage</option><option value="sportauto">sport auto</option><option value="gastronomie">gastronomie</option><option value="politique">politique</option></select><br>
            Titre : <br><input type="text" name='articleTitle' minlength="10" maxlength="50"><br>
            Texte : <br><textarea name='articleText' minlength='10' maxlength='1000'></textarea><br>
            Image : <br><input type="file" name='articleImage' style='margin-top:20px; margin-bottom:20px'><br>
            <input type="submit" value='publier'>
        </form>
    </center>
    <?php

    if($_SERVER['REQUEST_METHOD']=='POST'){
        $category = null;
        if(!empty($_POST['articleCategory'])){
            $category = htmlspecialchars($_POST['articleCategory']);
        }
        $title = null;
        
        $image = null; // Par défaut, pas d'image
        $imageName=null;
        if(!empty($_FILES['articleImage'])){
            $image = $_FILES['articleImage'];
            $imageName = $_FILES['articleImage']['name'];
            $destination = 'images/' . $imageName;
            move_uploaded_file($image['tmp_name'], $destination);
        }
        $text = null;
        if(!empty($_POST['articleTitle'])){
            $title = htmlspecialchars($_POST['articleTitle']);
        }
        if(!empty($_POST['articleText'])){
            $text = htmlspecialchars($_POST['articleText']);
        }

        $sql = 'INSERT INTO articles(title, image, text, user_id, category) VALUES(:title, :image, :text, :user_id, :category)';

        $case = 0;


        if(!empty($imageName) && !empty($title) && !empty($text)){
            $case = 1;
        }
        else{
            echo "veuillez saisir un article complet";
            exit();
        }
    }



    try {
        $dbHost = '127.0.0.1';
        $dbName = 'crud_blog';
        $dbUser = 'root';
        $dbPass = '';

    //nouvel objet PDO

        $bdd = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8", $dbUser, $dbPass);
        $bdd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
            
        if(!empty($sql)){
            $stmt = $bdd->prepare($sql);
            if(!empty($current)){
                $stmt->execute([':title'=>$title,':image'=>$imageName,':text'=>$text,':user_id'=>$_SESSION['user2']['id'], ':category'=>$category]);
                header('Location: index3.php');
            }
        }
            
        
    } catch (PDOException $e) {
        echo 'Erreur de connexion : '. $e->getMessage();
        die();
    }

    ?>
</body>
</html>