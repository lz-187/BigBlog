<?php 
session_name('crud_blog');
session_start();
$current = 0;
if(empty($_SESSION['user2'])){
    header('Location: login.php');
    exit();
}
else{
    if(!empty($_SESSION['user2'])){
        $current = $_SESSION['user2']['id'];
    }

    if(!empty($_SESSION['postUpdate'])){
        $id = $_SESSION['postUpdate'];
    }
    else{
        header('Location: selfArticles.php');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Article</title>
    <?php require 'themes/theme.php'; ?>
</head>
<body>

    <center>
        <nav>
            <a href='index2.php'>Accueil</a>
            <a href='selfArticles.php'>Mon profil</a>
            <?php
            
            if(!empty($current)){
                echo "<h1>" . $_SESSION['user2']['pseudo'] . "</h1>";
            }
        
            ?>

        </nav>
    </center>

    <?php 

    require 'bdd.php';
    $title = null;
    $text = null;
    $image = null;

    foreach($bdd->query('SELECT * FROM articles') as $article){
        if(!empty($id)){
            if($article['id']==$id){
                if($article['image']!=null){
                    echo "<img src='images/" . $article['image'] . "'><br>";
                    $image = $article['image'];
                }

                echo "<form method='post' enctype='multipart/form-data'>";
                echo "<input type='file' name='newImage'><br>";
                echo "<input type='hidden' name='formerImage' value='" . $article['image'] . "'>";
                if(!empty($article['title'])){
                    echo "<input type='text' name='newTitle' value='" . $article['title'] . "'>";
                }
                else{
                    echo "<input type='text' name='newTitle'>";
                }
                if(!empty($article['text'])){
                    echo "<textarea name='newText'>" . $article['text'] . "'</textarea>";
                }
                else{
                    echo "<textarea name='newText'></textarea>";
                }
                echo "<input type='submit' value='modifier mon article'>";
                echo "</form>";
                
            }
        }
    }

    if($_SERVER['REQUEST_METHOD']=='POST'){
        if(!empty($_POST)){
            $compteur=0;
            if(!empty($_POST['newTitle'])){
                $title = htmlspecialchars($_POST['newTitle']);
                $compteur+=1;
            }
            if(!empty($_POST['newText'])){
                $text = htmlspecialchars($_POST['newText']);
                $compteur+=1;
            }

            if(!empty($_FILES['newImage']['size']>0)){
                $dir = 'images/' . $_POST['formerImage'];
                if(file_exists($dir)){
                    unlink($dir);
                }

                $img = $_FILES['newImage'];
                $image = $img['name'];
                $dir = 'images/' . $image;
                move_uploaded_file($img['tmp_name'], $dir);
                $compteur+=1;
            }
            else{
                $image = $_POST['formerImage'];
            }
            header('Location: selfArticles.php');
            
        }
        else{
            header('Location: selfArticles.php');
        }
        $sqlUpdate  = 'UPDATE articles SET image = :image, title = :title, text = :text WHERE id = :id';
        $stmt = $bdd->prepare($sqlUpdate);
        $stmt->execute([':image'=>$image, ':title'=>$title, ':text'=>$text, ':id'=>$id]);

    }

    ?>
</body>
</html>