<?php //page de gestion d'article 
session_name('crud_blog');
session_start();
$current = null;
if(!empty($_SESSION['userLogged'])){
    $current = $_SESSION['user2']['id'];
}
else{
    header('Location: login.php');
}

require 'bdd.php';

$checkUserId = $_SESSION['user2']['id'];
$newRole = null;
foreach($bdd->query('SELECT * FROM users WHERE id=' . $checkUserId) as $user){
    $newRole = $user['role'];
};
$_SESSION['user2']['role'] = $newRole;
// ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Mon profil</title>
    <link rel='stylesheet' href='index3.css'>
    <?php require 'themes/theme.php'; ?>
    
    
</head>
<body>
    <script>
        showed = 0;
        if(sessionStorage.getItem('nav')){
            showed=1;
        }

        function showOptions(){
            document.getElementById('mesOptions').style.display = 'flex';
            showed=2;
            sessionStorage.setItem('nav', String(showed))
        }
        function unShowOptions(){
            document.getElementById('mesOptions').style.display = 'none';
            showed=1;
            sessionStorage.setItem('nav', String(showed))
        }
        function showUpdatePfp(){
            document.getElementById('pfpform').style.display = 'block';
        }
        function unShowUpdatePfp(){
            document.getElementById('pfpform').style.display = 'none';
        }

        function showThemes(){
            document.getElementById('themes').style.display = 'flex';
            showed=3;
            sessionStorage.setItem('nav', String(showed))
        }
        function unShowThemes(){
            document.getElementById('themes').style.display = 'none';
            showed=2;
            sessionStorage.setItem('nav', String(showed))
        }
        document.addEventListener('DOMContentLoaded', function () {
            
                let options = document.getElementById('optionsBtn');
                if(options){
                    options.addEventListener('click', function(){
                        if(document.getElementById('mesOptions').style.display == 'none'){
                            showOptions();
                        }
                        else{
                            unShowOptions();
                        }
                    })
                }
                let themes = document.getElementById('themesBtn');
                if(themes){
                    themes.addEventListener('click', function(){
                        if(document.getElementById('themes').style.display == 'none'){
                            showThemes();
                        }
                        else{
                            unShowThemes();
                        }
                    });
                }

                let pfpBtn = document.getElementById('setPfp');
                if(pfpBtn){
                    pfpBtn.addEventListener('click', function(){
                        if(document.getElementById('pfpform').style.display == 'none'){
                            showUpdatePfp();
                        }
                        else{
                            unShowUpdatePfp();
                        }
                    });
                }
        });
    </script>
<?php
        require 'navbar.php';
?>
    <script>
////chatGPT
        document.addEventListener("DOMContentLoaded", () => {
            // Vérifie si une position est enregistrée
            const savedScroll = sessionStorage.getItem("scrollPosition");
            if (savedScroll !== null) {
                window.scrollTo(0, parseInt(savedScroll));
            }

            // Écoute l'événement de scroll et enregistre la position
            window.addEventListener("scroll", () => {
                sessionStorage.setItem("scrollPosition", window.scrollY);
            });

            if(sessionStorage.getItem('nav')){
                if(Number(sessionStorage.getItem('nav'))==1){
                    showNav(true);
                }
                else if(Number(sessionStorage.getItem('nav'))==2){
                    showNav(true);
                    showOptions();
                }
                else if(Number(sessionStorage.getItem('nav'))==3){
                    showNav(true);
                    showOptions();
                    showThemes();
                }
            }
        });

    </script>
    <?php
        echo "<nav id='nav'>";
        echo "<div id='liens'>";

        if(!empty($current)){
            echo "<a href='index3.php'>Accueil</a>";
            echo "<button id='optionsBtn'>Options <i class='fa-solid fa-gear'></i></button>";
            echo "<a href='logout.php'>Log-Out <i class='fa-solid fa-right-from-bracket'></i></a>";
        }
        echo "<a href='contact.php'>Contact us</a>";
        echo "</div>";

    ?>
    </nav>
    <?php 

    echo "<div id='sa-main'>";
    echo "<div id='mesOptions' style='display:none'>";

    //GESTION DES LIENS EN FONCTION DES ROLES 

    if(!empty($_SESSION['user2']['role'])){
        if($_SESSION['user2']['role']>1){
            echo "<button><i class='fa-regular fa-square-plus'></i> <a href='createArticle.php'>Add an article</a></button>";
            echo "<button><i class='fa-regular fa-square-plus'></i> <a href='createMeme.php'>Add a meme</a></button>";
        }
    }
    else{
        echo "<form method='post'>";
        echo "<input type='hidden' name='roleRequest' value=1>";
        echo "<button type='submit' id='roleRequestButton' style='font-family:'Poppins';'>publier</button>";
        echo "</form>";
    }

    if(!empty($_SESSION['userLogged'])){
        echo "<button id='setPfp'>modifier ma photo de profil</button><form style='display:none;' method='post' id='pfpform' enctype='multipart/form-data'><input id='newPfp' type='file' name='newPfp'><input type='submit' id='submit' value='modifier'></form>";

        echo "<button id='themesBtn'>Thèmes</button>";
        echo "<div id='themes' style='display:none'>";
        echo "<form id='color1' method='post'><input name='newTheme' type='hidden' value=1><button type='submit'><img src='themes/clear.png'></button></form>";
        echo "<form id='color2' method='post'><input name='newTheme' type='hidden' value=2><button type='submit'><img src='themes/creme.png'></button></form>";
        echo "<form id='color3' method='post'><input name='newTheme' type='hidden' value=3><button type='submit'><img src='themes/semidark.png'></button></form>";
        echo "<form id='color4' method='post'><input name='newTheme' type='hidden' value=4><button type='submit'><img src='themes/dark.png'></button></form>";
        echo "</div>";
    }

    if(empty($_SESSION['adminLogged'])){
        echo "<button><i class='fa-solid fa-trash'></i><a href='deleteAcc.php'> Delete Me</a></button>";
    }

    echo "</div>";

    ?>
    <?php

        //DONNEES REQUETES SERVEUR
        if($_SERVER['REQUEST_METHOD']=='POST'){
            //ROLE 
            if(!empty($_POST['roleRequest'])){
                $role = $_POST['roleRequest'];
                var_dump($role);
                $sqlR = 'UPDATE users SET role = :role WHERE id = :id';
                $stmtR=$bdd->prepare($sqlR);
                $stmtR->execute([':role'=>$role, ':id'=>$_SESSION['user2']['id']]);

                echo "<script>alert('Vous ne disposez pas d\\'autorisation pour publier sur ce blog, une demande d\\'autorisation vient d\\'être envoyée aux administrateurs de ce blog');</script>";
            }
            //CHANGEMENT DE THEME 
            $newtheme=null;
            if(!empty($_POST['newTheme'])){
                $newtheme=$_POST['newTheme'];

                //traitement back
                $sqlX = 'UPDATE users SET theme = :theme WHERE id = :id';
                $stmtX = $bdd->prepare($sqlX);
                $stmtX->execute([':theme'=>$newtheme, ':id'=>$_SESSION['user2']['id']]);
                $_SESSION['user2']['theme']=$newtheme;

                //traitement front
                echo "<style>#themes img{border: none;}</style>";
                switch($newtheme){
                    case 1:
                        echo "<script>document.getElementById('linkrel').href='themes/clear.css';</script>";
                        echo "<style>#color" . $newtheme . " img{border: 2px solid green;}</style>";
                        break;
                    case 2:
                        echo "<script>document.getElementById('linkrel').href='themes/creme.css';</script>";
                        echo "<style>#color" . $newtheme . " img{border: 2px solid green;}</style>";
                        break;
                    case 3:
                        echo "<script>document.getElementById('linkrel').href='themes/semidark.css';</script>";
                        echo "<style>#color" . $newtheme . " img{border: 2px solid green;}</style>";
                        break;
                    case 4:
                        echo "<script>document.getElementById('linkrel').href='themes/dark.css';</script>";
                        echo "<style>#color" . $newtheme . " img{border: 2px solid green;}</style>";
                        break;
                }
            }

            //SUPPRESSION D'ARTICLE

            if(!empty($_POST['deleteArticle'])){
                $sql = 'DELETE FROM articles WHERE id=:id';
                $stmt = $bdd->prepare($sql);
                $stmt->execute([':id'=>$_POST['deleteArticle']]);

                header('Location: selfArticles.php');
                exit();
            }

            // //MODIFIER UN ARTICLE 
            if(!empty($_POST['postUpdate'])){
                $_SESSION['postUpdate']=$_POST['postUpdate'];
                header('Location: updateArticle.php');
                exit();
            }

            //MODIFIER UNE IMAGE DE PROFIL
            if(!empty($_FILES['newPfp']) && isset($_FILES['newPfp'])){
                $_FILES['newPfp']['name']= $_SESSION['user2']['pseudo'] . "_" . $_FILES['newPfp']['name'];
                $dir = 'pfp/' . $_FILES['newPfp']['name'];
                move_uploaded_file($_FILES['newPfp']['tmp_name'], $dir);

                $noUpload = 0;

                $imageFileType = strtolower(pathinfo($dir,PATHINFO_EXTENSION));
                if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" && $imageFileType != "avif"){
                    echo "Sorry, only JPG, JPEG, PNG, GIF & AVIF files are allowed.";
                    $noUpload=1;
                }

                if($noUpload==0){
                    if(!empty($_SESSION['user2']['pfp'])){
                        if(file_exists('pfp/' . $_SESSION['user2']['pfp'])){
                            unlink('pfp/' . $_SESSION['user2']['pfp']);
                        }
                        $sql2 = 'UPDATE users SET pfp = :pfp WHERE id = :id';
                        $stmt2 = $bdd->prepare($sql2);
                        $stmt2->execute([':pfp'=>$_FILES['newPfp']['name'], ':id'=>$_SESSION['user2']['id']]);
                        $_SESSION['user2']['pfp']=$_FILES['newPfp']['name'];

                        header('Location: selfArticles.php');
                        exit();
                    }
                    else{
                        $sql2 = 'UPDATE users SET pfp = :pfp WHERE id = :id';
                        $stmt2 = $bdd->prepare($sql2);
                        $stmt2->execute([':pfp'=>$_FILES['newPfp']['name'], ':id'=>$_SESSION['user2']['id']]);

                        $_SESSION['user2']['pfp']=$_FILES['newPfp']['name'];
                        header('Location: selfArticles.php');
                        exit();
                    }
                }
                else{
                    echo "file not sent";
                }
            }
        }


        //AFFICHAGE DES ARTICLES DE L'UTILISATEUR

        $compteurUser = 0;
        $compteurArticle=0;
        foreach($bdd->query('SELECT * FROM articles ORDER BY published_at DESC') as $article){
            if($article['user_id']==$current){
                $compteurUser+=1;
                $compteurArticle+=1;

                $title = $article['title'];
                $image = $article['image'];
                $text = $article['text'];
                echo "<div id='s-article'>";
                echo "<p> Article $compteurArticle </p>";
                
                if($image){
                    echo "<img id='sa-image' src='images/$image'>";
                }
                if($title){
                    echo "<h1 id='sa-title'>$title</h1>";
                }
                if($text){
                    echo "<p id='sa-caption'>$text</p>";
                }
                echo "<h6><span>publié le </span><span>" . $article['published_at'] . "</span></h6>";
                echo "<div id='deleteArticle'>
                        <form onsubmit=\"return confirm('Do you really want to delete your article?')\" method='post'>
                            <input type='number' name='deleteArticle' value='" . $article['id'] . "' style='display:none;'>
                            <input id='delBtn' type='submit' value='supprimer cet article'>
                        </form>
                    </div>";
                if($article['category']!='meme'){
                    echo "<div id='updateArticle'>";
                    echo "<form method='post'>
                                <input type='number' name='postUpdate' value='" . $article['id'] . "' style='display:none;'>
                                <input id='updateBtn' type='submit' value='modifier cet article'>
                            </form>";
                    echo "</div>";
                }
                echo "</div>";


            }
        }
        if($compteurUser == 0){
            echo "<p style='font-size: 20px;padding-top: 180px;text-align:center;'>aucun article...</p>";
        }
        echo "</div>";
        
    ?>
</body>
</html>
