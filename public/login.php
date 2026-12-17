
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign-In</title>
</head>
<body>
    <a href="index3.php">Accueil</a>
    <br>
    <h1>Sign-In</h1>
    <a href="register.php">no account ?</a>
    <form action="" method='post'>
        Pseudo : <input type="text" name='userPseudo'> <br>
        Password : <input type="password" name='userPassword'> <br>
        <input type="submit" value='se connecter'>
    </form>
    
    <?php

    if($_SERVER['REQUEST_METHOD']=='POST'){
        $pseudo = htmlspecialchars($_POST['userPseudo']);
        $password = htmlspecialchars($_POST['userPassword']);
            //le password est hashé, faut le verify

    }

    //bloc try catch

    try {
        $dbHost = '127.0.0.1';
        $dbName = 'crud_blog';
        $dbUser = 'root';
        $dbPass = '';

    //nouvel objet PDO

        $bdd = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8", $dbUser, $dbPass);
        $bdd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        if((!empty($pseudo)) && !empty($password)){
            $compteurPseudo = 0;
            $compteurPassword = 0;

            foreach($bdd->query('SELECT * FROM users') as $user){
                if($user['pseudo']===$pseudo){
                    $compteurPseudo=1;
                    if(password_verify($password, $user['password'])){
                        $compteurPassword = 1;
                        session_name('crud_blog');
                        session_start();
                        $_SESSION['userLogged']=true;
                        $_SESSION['user2']['id']=$user['id'];
                        $_SESSION['user2']['role']=$user['role'];
                        $_SESSION['user2']['pseudo']=$user['pseudo'];
                        $_SESSION['user2']['theme']=$user['theme'];
                        if($user['pfp']!=null){
                            $_SESSION['user2']['pfp']=$user['pfp'];
                        }
                        header("Location: index3.php");
                    }
                }
            }
            if($compteurPseudo == 0){
                echo "utilisateur inexistant";
            }
            else{
                if($compteurPassword==0){
                    echo "mot de passe invalide";
                }
            }

        }
            
        
    } catch (PDOException $e) {
        echo 'Erreur de connexion : '. $e->getMessage();
        die();
    }

    ?>
</body>
</html>