<?php //page de sign-up ?>
<!DOCTYPE html>
<html lang="FR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign-Up</title>
</head>
<body>
    <a href="index3.php">Accueil</a>
    <center>
        <form action="" method='post' enctype='multipart/form-data'>
            Pseudo : <input type="text" name='userPseudo' minlength="2" maxlength="12" required> <br>
            Password : <input type="password" name='userPassword' required> <br>
            Profil Picture : <input style='margin: 15px;' type="file" name='userPfp'> <br>
            <input type="submit" value="s'enregistrer">
        </form>
    </center>
    <?php

    if($_SERVER['REQUEST_METHOD']=='POST'){
        $pseudo = htmlspecialchars($_POST['userPseudo']);
        $password = htmlspecialchars($_POST['userPassword']);
        $password = password_hash($password, PASSWORD_DEFAULT);
        if(!empty($_FILES['userPfp'])){
            $pfp = $_FILES['userPfp'];
            $pfpName = $pfp['name'];
            $dir = 'pfp/' . $pfpName;
            move_uploaded_file($pfp['tmp_name'], $dir);
        }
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


        ////Photo de profil


        if((!empty($pseudo)) && !empty($password) ){
            if(!empty($pfp)){
                $sql = 'INSERT INTO users (pseudo, password, pfp, role) VALUES(:pseudo, :password, :pfp, :role);';
                $stmt = $bdd->prepare($sql);
            
                $stmt->execute([
                    ':pseudo'=>$pseudo,
                    ':password'=>$password,
                    ':pfp'=>$pfpName,
                    ':role'=>0
                ]);
            }
            else{
                $sql = 'INSERT INTO users (pseudo, password, role) VALUES(:pseudo, :password, :role);';

                $stmt = $bdd->prepare($sql);
            
                $stmt->execute([
                    ':pseudo'=>$pseudo,
                    ':password'=>$password,
                    ':role'=>0
                ]);
            }
            header('Location: login.php');
        }
        
            
        
    } catch (PDOException $e) {
        echo 'Erreur de connexion : '. $e->getMessage();
        die();
    }

    ?>
</body>
</html>