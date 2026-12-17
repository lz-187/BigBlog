<?php //ici la page d'accueil du blog 
header('Location: index2.php');
exit();
session_name('crud_blog');
session_start();
if(empty($_SESSION['user2']) && empty($_SESSION['adminLogged'])){
    session_unset();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel='stylesheet' href='css/index.css'>
    <title>Index</title>
</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Roboto:wght@900&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Spectral:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap');

    html{
        scroll-behavior:auto;
    }

    h1, h2, h3, h4{
        font-family: 'Roboto';
    }

    h6{
        font-family: 'Noto Sans';
    }

    a{
        cursor: pointer;
    }
    button{
        cursor: pointer;
    }
    input{
        cursor: pointer;
    }
    i{
        color: rgb(255, 0, 0);
        font-size: 25px;
    }
    #likeNbr{
        font-size: 25px;
        margin-left: 5px;
    }
    nav{
        display:none;
        width: 20%;
    }
    nav i{
        color: black;
        font-size: 18px;
    }
    nav a{
        display:block;
        color: black;
        font-family: 'Noto Sans';
        text-decoration: none;
        font-size: 20px;
        text-align: center;
        margin-top: 50px;
    }
    nav a:hover{
        color: grey;
    }
    #liens{
        padding-top: 60px;
    }
    body{
        margin: 0;
    }
    #text{
        font-size: 18px;
        font-family: 'Noto Sans';
    }

    main{
        display:flex;
    }

    #nav1{
        display:flex;
        justify-content: space-between;
        padding-top: 40px;
        padding-bottom: 40px;

    }
    #nav1 i{
        color:black;
        font-size:50px;
    }
    #nav1 img{
        width: 100px;
        clip-path:ellipse(28% 40%);
    }
    #userh1{
        margin-right: 100px;
    }
    #article img{
        padding: 0px;
        margin-left : 0px;
    }
    #burger{
        background: none;
        border:none;
        margin-left: 100px;
    }
    #unShow{
        background: none;
        border:none;
        margin-left: 100px;
    }
    section{
        width: 100%;
    }
    #article{
        margin-left: 8%;
    }
    #article h1{
        font-size: 30px;
    }
    #image{
        width: 55%;
    }
    #article #caption{
        margin-left: 1%;
    }
    #article #enBasPhoto{
        margin-left: 2%;
    }
    #commentArea{
        margin-left: 3%;
    }
    #comment1{
        padding-left: 20px;
        padding-right: 20px;
        margin-right: 65%;
        margin-left: 20px;
        padding-top: 15px;
        padding-bottom: 25px;

        margin-top: 15px;
        margin-bottom: 15px;
        box-shadow: 15px 10px 20px rgb(236, 236, 236);
        border-radius: 20px;
    }
    #comment1 #comment{
        margin-top: 20px;
        font-size: 15px;
        font-family: 'Noto Sans';
    }
    #comment1 p{
        margin-top: 5px;
        font-size: 10px;
    }
    p {
        margin-block-start: 0em;
        margin-block-end: 0em;
    }

    h6 {
        margin-block-start: 0em;
        margin-block-end: 0em;
    }
</style>
    <script>
        function showNav(){
            document.getElementById('nav').setAttribute('style', 'display:block;');
            document.getElementById('burger').setAttribute('style', 'display:none;');
            document.getElementById('unShow').setAttribute('style', 'display:block;');
            document.getElementById('section').setAttribute('style', 'width: 80%;');
            document.querySelectorAll('#article').forEach(element=>{element.setAttribute('style', 'margin-left: 0%;')});
            sessionStorage.setItem('nav', 'showed');
        }
        function unshowNav(){
            document.getElementById('nav').removeAttribute('style');
            document.getElementById('burger').removeAttribute('style');
            document.getElementById('unShow').setAttribute('style', 'display:none');
            document.getElementById('section').removeAttribute('style');
            document.querySelectorAll('#article').forEach(element=>{element.removeAttribute('style')});
            sessionStorage.removeItem('nav');
        }
    </script>
    <div id='haut'>
    <div id='nav1'>
    <button id='burger' onclick='showNav()'><i class="fa-solid fa-bars"></i></button>
    <button id='unShow' style='display:none' onclick="unshowNav()"><i class="fa-solid fa-xmark"></i></button>
    <?php
    if(!empty($_SESSION)){
        if(!empty($_SESSION['user2'])){
            if(!empty($_SESSION['user2']['pfp'])){

                echo "<span id='userh1' style='display:flex;'><img src='pfp/" . $_SESSION['user2']['pfp'] . "'><h2>" . $_SESSION['user2']['pseudo'] . "</h2></span>";
                $current = $_SESSION['user2']['id'];

            }
            else{
                echo "<span id='userh1' style='display:flex;'><h2>" . $_SESSION['user2']['pseudo'] . "</h2></span>";
                $current = $_SESSION['user2']['id'];
            }
        }
        else{
            echo "<span id='userh1' style='display:flex;'><h2>ADMIN</h2></span>";
            $current = 1;
        }
    }
    else{
        echo "<span id='userh1'><h2>unknown user</h2></span>";
    }
?>
</div>   
<hr style='margin:0;padding:2px;background: black;'>
</div>
    <?php 
        
        echo "<main>";
        echo "<nav id='nav'>";
        echo "<div id='liens'>";

        if($_SESSION){
            echo "<a href='selfArticles.php'>My account <i class='fa-regular fa-user'></i></a>";
            if(!empty($_SESSION['userLogged'])){
                if($_SESSION['user']['role']==1){
                    echo "<a href='admin.php'>Admin <i class='fa-solid fa-lock'></i></a>";
                    echo "<a href='logout.php'>Log-Out <i class='fa-solid fa-right-from-bracket'></i></a>";
                }
            
            }
            elseif(!empty($_SESSION['adminLogged'])){
                echo "<a href='logout.php'>Log-Out <i class='fa-solid fa-right-from-bracket'></i></a>";
            }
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
            if(!empty($_POST['newComment'])){
                if(!empty($current)){
                    $commentText = htmlspecialchars($_POST['newComment']);
                    $articleId = $_POST['commentArticleId'];

                    
                    $sql = 'INSERT INTO comments(user_id, article_id, `text`) VALUES(:user_id, :article_id, :text)';
                    $stmt = $bdd->prepare($sql);
                    $stmt->execute([':user_id'=>$current, ':article_id'=>$articleId, ':text'=>$commentText]);
                    
                    header('Location: index.php');
                    exit;
                }
                else{
                    echo "<script>window.location.href='login.php';</script>";
                    exit();
                }
            }

            //likes
            if(!empty($current)){
                if(!empty($_POST['newLike'])){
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
                    header("Location: index.php"); 
                    exit;
                }


                elseif(!empty($_POST['unLike'])){
                    //article
                    foreach($bdd->query('SELECT * FROM articles') as $article){
                        if($article['id']==$_POST['unLike']){
                            $totalLikes = $article['article_likes']-1;
                            $newLikeSql = 'UPDATE articles SET article_likes = :likes WHERE id = :id';
                            $stmtNewLike = $bdd->prepare($newLikeSql);
                            $stmtNewLike->execute([':likes'=>$totalLikes, ':id'=>$article['id']]);
                        }
                        break;
                    }
                    //user
                    foreach($bdd->query('SELECT * FROM users') as $user){
                        if($user['id']==$_SESSION['user2']['id']){
                            $likedListe = $user['liked_articles'];
                            $array1 = explode(',', $likedListe);
                            $array1Length = count($array1);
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
                    header("Location: index.php"); 
                    exit;
                }
            }
            else{
                echo "<script>window.location.href='login.php';</script>";
                exit();
            }

            //
         
            if(!empty($_POST['deleteArticle'])){
                $sql = 'DELETE FROM articles WHERE id=:id';
                $stmt = $bdd->prepare($sql);
                $stmt->execute([':id'=>$_POST['deleteArticle']]);

                header('Location: index.php');
                exit;
            }


            if(!empty($_POST['deleteComment'])){
                $sql2 = 'DELETE FROM comments WHERE id=:id';
                $stmt2 = $bdd->prepare($sql2);
                $stmt2->execute([':id'=>$_POST['deleteComment']]);

                header('Location: index.php');
                exit;
            }
            
        }

        //BASE DE DONNEES

        foreach($bdd->query('SELECT * FROM articles ORDER BY published_at DESC') as $article){
            $pseudo = null;
            $id = $article['user_id'];
            $pseudoQuery = 'SELECT * FROM users WHERE id = :user_id';
            $stmt = $bdd->prepare($pseudoQuery);
            $stmt->execute([':user_id' => $id]);
            $pseudoResult = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($pseudoResult) {
                $pseudo = $pseudoResult['pseudo']; 

                echo "<div id='article'>";
                echo "<div id='structure'>";

                if($article['image']){
                    echo "<img id='image' src='images/" . $article['image'] . "'><br>";
                }
                echo "<div id='caption'>";
                if($article['title']){
                    echo "<h1 id='title'>" . $article['title'] . "</h1>";
                }
                if($article['text']){
                    //fermeture de caption et structure
                    echo "<p id='text'>" . $article['text'] . "</p>";
                }
                echo "</div>"; //caption
                echo "</div>"; //structure

                //article tjrs ouvert

                echo "<br>";
                echo "<div id='enBasPhoto'>";

                if($pseudoResult['pfp'] !== null){
                    echo "<span id='authorPfp'><img src='pfp/" . $pseudoResult['pfp'] . "'><h4 id='authorPseudo'>$pseudo</h4></span><h6 id='date'>Le " . $article['published_at'] . "</h6>";
                }
                else{
                    echo "<div id='author'><h4 id='authorPseudo'>$pseudo</h4><h6 id='date'>Le " . $article['published_at'] . "</h6></div>";
                }

                echo "<div id='commentLike'>";
                echo "<div id='commentGenerator'>";

                echo "<form method='post'><textarea id='commentText' name='newComment' required></textarea><input id='commentArticleId' type='hidden' name='commentArticleId' value=" . $article['id'] . "><br> <input type='submit' value='publier'></form>";
                echo "</div>"; //commentGenerator

                //likes

                //enBasPhoto tjrs ouvert

                echo "<div id='likes'>"; 

                if(!empty($_SESSION['user2'])){
                    $likeurSql = 'SELECT * FROM users WHERE id = :id';
                    $stmt2 = $bdd->prepare($likeurSql);
                    $stmt2->execute([':id' => $_SESSION['user2']['id']]);
                    $likeur = $stmt2->fetch(PDO::FETCH_ASSOC); //mettre dans une variable
                    $isLiked = 0;
                    
                    if(!empty($likeur['liked_articles'])){
                        $liked = $likeur['liked_articles'];
                        
                        $array = explode(",", $liked);
                        $arrayLength = count($array);
                        for($i=0; $i<$arrayLength; $i++){
                            if((integer)$array[$i]==$article['id']){
                                $isLiked = 1;
                                break;
                            }
                        }
                    }
                    if($isLiked>0){

                        echo "<span><form style='display:flex;' method='post' id='unLike'><input type='hidden' name='unLike' value='" . $article['id'] . "'><button style='border:none; background:none;' id='UnLikeBtn' ><i class='fa-solid fa-heart'></i></button><p id='likeNbr'>" . $article['article_likes'] . "</p></form></span>";
                    }
                    else{
                        echo "<span><form style='display:flex;' method='post' id='sendLike'><input type='hidden' name='newLike' value='" . $article['id'] . "'><button style='border:none; background:none;' id='likeBtn'><i class='fa-regular fa-heart'></i></button><p id='likeNbr'>" . $article['article_likes'] . "</p></form></span>";
                    }
                }
                else{
                    echo "<span><form style='display:flex;' method='post' id='sendLike'><input type='hidden' name='newLike' value='" . $article['id'] . "'><button style='border:none; background:none;' id='likeBtn'><i class='fa-regular fa-heart'></i></button><p id='likeNbr'>" . $article['article_likes'] . "</p></form></span>";
                }
                
                echo "</div>"; //likes
                echo "</div>"; //commentLike


                //commentaires

                echo "<div id='commentArea'>";
                    
                foreach($bdd->query('SELECT * FROM comments') as $comment){
                    $articleId = $article['id'];
                    if($comment['article_id']==$article['id']){
                        $commentor = null;
                        foreach($bdd->query('SELECT id, pseudo FROM users') as $user){
                            if($user['id']==$comment['user_id']){
                                $commentor = $user['pseudo'];
                                break;
                            }
                        }
                        if(!empty($commentor)){
                            echo "<div id='comment1'>";

                            echo "<h6 id='commentor'>" . $commentor . "</h6>";
                            echo "<p id='commentDate'>Publié le " . $comment['published_at'] . "</p><hr>";
                            echo "<p id='comment'>" . $comment['text'] . "</p>";
                            if(!empty($current)){
                                if($current==1){
                                    echo "<div id='deleteComment'><form method='post'><input type='number' name='deleteComment' value=" . $comment['id'] . " style='display:none;'><input type='submit' value='supprimer le commentaire'></form>";
                                }
                            }
                            echo "</div>"; //comment1
                        }
                    }

                }

                echo "</div>"; //commentArea

                if(!empty($current)){
                    if($current==1){
                        echo "<div id='deleteArticle'><form method='post'><input type='number' name='deleteArticle' value=" . $article['id'] . " style='display:none;'><button type='submit'><i class='fa-solid fa-trash'></i> supprimer cet article</button></form></div>";
                    }
                }

                echo "</div>"; //enBasPhoto

                echo "</div>"; //article
                
                echo "<hr>";
                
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
            showNav();
        }

        articles = document.querySelectorAll('#article');
        areas = document.querySelectorAll('#commentArea');
        let compteur = 0;
        for (let i = 0; i < areas.length; i++) {
            if (areas[i].childNodes.length>2) {
                areas[i].setAttribute('style', 'overflow-y: scroll; height: 400px;')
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
