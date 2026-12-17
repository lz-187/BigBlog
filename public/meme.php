<?php //ici la page d'accueil du blog 
session_name('crud_blog');
session_start();
$current = null;
if(!empty($_SESSION['user2'])){
    $current = $_SESSION['user2']['id'];
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel='stylesheet' href='index3.css'>
    <?php require 'themes/theme.php'; ?>
    <title>Index</title>
</head>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        function showNav(depart){
            if(depart==false){
                $('nav').slideDown(300)
            }
            document.getElementById('nav').style.display = 'flex';
            document.getElementById('nav').style.justifyContent = 'center';
            document.getElementById('burger').setAttribute('style', 'display:none;');
            document.getElementById('unShow').setAttribute('style', 'display:block;');
            // document.querySelectorAll('#article').forEach(element=>{element.setAttribute('style', 'margin-left: 0%;')});
            sessionStorage.setItem('nav', 'showed');
        }
        function unshowNav(){
            $('nav').slideUp(400);
            $('nav').css('display:none;');
            document.getElementById('burger').removeAttribute('style');
            document.getElementById('unShow').setAttribute('style', 'display:none');
            // document.querySelectorAll('#article').forEach(element=>{element.removeAttribute('style')});
            sessionStorage.removeItem('nav');
        }
    </script>
    <div id='haut'>
    <div id='nav1'>
    <button id='burger' onclick='showNav(false)'><i class="fa-solid fa-bars"></i></button>
    <button id='unShow' style='display:none' onclick="unshowNav()"><i class="fa-solid fa-xmark"></i></button>
    <?php
    if($current!=null){
        if(!empty($_SESSION['user2'])){
            if(!empty($_SESSION['user2']['pfp'])){

                echo "<span id='userh1' style='display:flex;'><img src='pfp/" . $_SESSION['user2']['pfp'] . "'><h2>" . $_SESSION['user2']['pseudo'] . "</h2></span>";

            }
            else{
                echo "<span id='userh1' style='display:flex;'><h2>" . $_SESSION['user2']['pseudo'] . "</h2></span>";
            }
        }
    }
    else{
        echo "<span id='userh1'><h2>unknown user</h2></span>";
    }
    // echo "<hr style='display:block;margin:0;padding:2px;background: black;'>"; 
?>
</div>  
</div>
    <?php 
        
        echo "<main>";
        echo "<nav id='nav'>";
        echo "<div id='liens'>";

        echo "<a href='index3.php'>Accueil</a>";
        if(!empty($current)){
            echo "<a href='selfArticles.php'>My account <i class='fa-regular fa-user'></i></a>";
            echo "<a href='logout.php'>Log-Out <i class='fa-solid fa-right-from-bracket'></i></a>";
        }
        else{
            echo "<a href='login.php'>Log-In <i class='fa-solid fa-right-to-bracket'></i></a>";
            echo "<a href='register.php'>Register</a>";
        }
        echo "<a href='contact.php'>Contact us</a>";
        echo "</div>";

    ?>
    </nav>

    <section id='section'>
    <?php

    try {
        $dbHost = '127.0.0.1';
        $dbName = 'crud_blog';
        $dbUser = 'root';
        $dbPass = '';

    //nouvel objet PDO

        $bdd = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8", $dbUser, $dbPass);
        $bdd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        //SERVEUR

        if($_SERVER['REQUEST_METHOD']=='POST'){
            if(!empty($_POST['theArticle'])){
                $_SESSION['theArticle'] = $_POST['theArticle'];
                header('Location: theArticle.php');
                exit();
            }
            if(!empty($_POST['newComment'])){
                if(!empty($current)){
                    $commentText = htmlspecialchars($_POST['newComment']);
                    $articleId = $_POST['commentArticleId'];

                    
                    $sql = 'INSERT INTO comments(user_id, article_id, `text`) VALUES(:user_id, :article_id, :text)';
                    $stmt = $bdd->prepare($sql);
                    $stmt->execute([':user_id'=>$current, ':article_id'=>$articleId, ':text'=>$commentText]);
                    
                    echo "<script>window.location.href='index2.php';</script>";
                    exit;
                }
                else{
                    echo "<script>window.location.href='login.php';</script>";
                    exit();
                }
            }

            //likes
            
                if(!empty($_POST['newLike'])){
                    if(!empty($current)){
                        //article
                        foreach($bdd->query('SELECT * FROM articles') as $article){
                            if($article['id']==$_POST['newLike']){
                                $totalLikes = $article['article_likes']+1;
                                $newLikeSql = 'UPDATE articles SET article_likes = :likes WHERE id = :id';
                                $stmtNewLike = $bdd->prepare($newLikeSql);
                                $stmtNewLike->execute([':likes'=>$totalLikes, ':id'=>$article['id']]);
                            }
                        }
                        //user
                        foreach($bdd->query('SELECT * FROM users') as $user){
                            if(!empty($_SESSION['user2'])){
                                if($user['id']==$_SESSION['user2']['id']){
                                    $likedListe = $user['liked_articles'];
                                    if($likedListe!=''){
                                        $likedListe.="," . (string)$_POST['newLike'];
                                    }
                                    else{
                                        $likedListe.=(string)$_POST['newLike'];
                                    }
                                        

                                    $newLikedSql = ('UPDATE users SET liked_articles = :liked WHERE id = :id');
                                    $stmtLiked = $bdd->prepare($newLikedSql);
                                    $stmtLiked->execute([':liked'=>$likedListe, ':id'=>$_SESSION['user2']['id']]);
                                }
                            }
                            else{
                                if($user['id']==1){
                                    $likedListe = $user['liked_articles'];
                                    if($likedListe!=''){
                                        $likedListe.="," . (string)$_POST['newLike'];
                                    }
                                    else{
                                        $likedListe.=(string)$_POST['newLike'];
                                    }
                                        

                                    $newLikedSql = ('UPDATE users SET liked_articles = :liked WHERE id = :id');
                                    $stmtLiked = $bdd->prepare($newLikedSql);
                                    $stmtLiked->execute([':liked'=>$likedListe, ':id'=>1]);
                                }
                            }
                        }
                        echo "<script>window.location.href='index3.php';</script>";
                        exit;
                    }
                    else{
                        echo "<script>window.location.href='login.php';</script>";
                        exit();
                    }


                if(!empty($_POST['unLike'])){
                    if(!empty($current)){
                        //article
                        foreach($bdd->query('SELECT * FROM articles') as $article){
                            if($article['id']==$_POST['unLike']){
                                $totalLikes = $article['article_likes']-1;
                                $newLikeSql = 'UPDATE articles SET article_likes = :likes WHERE id = :id';
                                $stmtNewLike = $bdd->prepare($newLikeSql);
                                $stmtNewLike->execute([':likes'=>$totalLikes, ':id'=>$article['id']]);
                            }
                        }
                        //user
                        foreach($bdd->query('SELECT * FROM users') as $user){
                            if($user['id']==$_SESSION['user2']['id']){
                                $likedListe = $user['liked_articles'];
                                $array1 = explode(',', $likedListe);
                                $array1Length = count($array1);
                                var_dump($likedListe);
                                for($k=0; $k<$array1Length; $k++){
                                    if($array1[$k]==$_POST['unLike']){
                                        unset($array1[$k]);
                                        break;
                                    }
                                }
                                $array1 = array_values($array1);
                                $newStr = implode(",", $array1);
                                $newLikedSql = ('UPDATE users SET liked_articles = :liked WHERE id = :id');
                                $stmtLiked = $bdd->prepare($newLikedSql);
                                $stmtLiked->execute([':liked'=>$newStr, ':id'=>$_SESSION['user2']['id']]);

                                break;
                            }
                        }
                        echo "<script>window.location.href='index3.php';</script>";
                        exit;
                    }
                    else{
                        echo "<script>window.location.href='login.php';</script>";
                        exit();
                    }
                }
            }

            //
         
            if(!empty($_POST['deleteArticle'])){
                if(!empty($current)){
                    $sql = 'DELETE FROM articles WHERE id=:id';
                    $stmt = $bdd->prepare($sql);
                    $stmt->execute([':id'=>$_POST['deleteArticle']]);

                    echo "<script>window.location.href='index2.php';</script>";
                    exit;
                }
                else{
                    echo "<script>window.location.href='login.php';</script>";
                        exit();
                }
            }


            if(!empty($_POST['deleteComment'])){
                if(!empty($current)){
                    $sql2 = 'DELETE FROM comments WHERE id=:id';
                    $stmt2 = $bdd->prepare($sql2);
                    $stmt2->execute([':id'=>$_POST['deleteComment']]);

                    echo "<script>window.location.href='index2.php';</script>";
                    exit;
                }
                else{
                    echo "<script>window.location.href='login.php';</script>";
                    exit();
                }
            }
            
        }

        //BASE DE DONNEES

        foreach($bdd->query('SELECT * FROM articles ORDER BY published_at DESC') as $article){
            if($article['category']=='meme'){
                $pseudo = null;
                $id = $article['user_id'];
                $pseudoQuery = 'SELECT * FROM users WHERE id = :user_id';
                $stmt = $bdd->prepare($pseudoQuery);
                $stmt->execute([':user_id' => $id]);
                $pseudoResult = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($pseudoResult) {
                    $pseudo = $pseudoResult['pseudo']; 

                    echo "<div id='article'>";

                    echo "<div id='enBasPhoto'>";

                    if($pseudoResult['pfp'] !== null){
                        echo "<div id='author'><span id='authorPfp'><img src='pfp/" . $pseudoResult['pfp'] . "'><p id='authorPseudo'>$pseudo</p></span><p> - </p><p id='date'>Le " . $article['published_at'] . "</p></div>";
                    }
                    else{
                        echo "<div id='author'><p id='authorPseudo'>$pseudo</p><p id='date'>Le " . $article['published_at'] . "</p></div>";
                    }

                    if(!empty($current)){
                        if($current==1){
                            echo "<div id='deleteArticle'><form method='post'><input type='number' name='deleteArticle' value=" . $article['id'] . " style='display:none;'><button type='submit'><i class='fa-solid fa-trash'></i> supprimer cet article</button></form></div>";
                        }
                    }

                    echo "</div>"; //enBasPhoto
                    if($article['image']){
                        echo "<img id='image' src='images/" . $article['image'] . "'><br>";
                    }
                    echo "<div id='contenu'>";

                    echo "<div id='structure'>";
                    echo "</div>"; //structure

                    //article tjrs ouvert

                    echo "<br>";

                    echo "<form method='post'>";
                    echo "<input type='hidden' name='theArticle' value=" . $article['id'] . ">";
                    echo "<button id='seemore' type='submit'>voir plus</button>";
                    echo "</form>";

                    echo "</div>"; //contenu

                    echo "</div>"; //article
                    
                }

            }
        }

    } catch (PDOException $e) {
        echo 'Erreur de connexion : '. $e->getMessage();
        die();
    }

    
    
    ?>
    
    <script>
/////////////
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
        });

////////////

        
        if(sessionStorage.getItem('nav')!==null){
            showNav(true);
        }

        articles = document.querySelectorAll('#article');
        areas = document.querySelectorAll('#commentArea');
        let compteur = 0;
        for (let i = 0; i < areas.length; i++) {
            if (areas[i].childNodes.length>2) {
                areas[i].setAttribute('style', 'overflow-y: scroll; height: 250px;')
            }
        }

        // likeForm = document.querySelectorAll('#sendLike');
        // likeForm.forEach(element => {
        //     element.addEventListener('submit', async function(){

        //     try{
        //         let formdata = new FormData(this);

        //         response = await fetch('index.php', {
        //             method: 'POST',
        //             body: formdata,
        //         });
        //     }
        //     catch(error){
        //         console.error(error);
        //     }
        // })});


        // unlikeForm = document.querySelectorAll('#unLike');
        // unlikeForm.forEach(element => {
        //     element.addEventListener('submit', async function(){

        //     try{
        //         let formdata = new FormData(this);

        //         response = await fetch('index.php', {
        //             method: 'POST',
        //             body: formdata,
        //         })
        //     }
        //     catch(error){
        //         console.error(error);
        //     }
        // })})


    </script>
    </section>
    </main>
    
</body>
</html>