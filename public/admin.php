<?php //ici c'est un form, le user se connecte, si son role est 1, c'est un admin donc il peut publier ?>
<?php 
session_name('crud_blog');
session_start();
if(!$_SESSION['userLogged']){
    session_unset();
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
</head>
<body>
    <h1>Sign-In as admin</h1>
    <a href="index2.php">Accueil</a>
    <center>
        <form action="" method='POST'><br>
            ID : <input type="text" name='adminID'>
            PASSWORD : <input type="password" name='adminPassword'><br>
            <input type="submit">
        </form>
    </center>
    <?php 
    
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $adminId = htmlspecialchars($_POST['adminID']);
        $adminPassword = htmlspecialchars($_POST['adminPassword']);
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

        if((!empty($adminId)) && !empty($adminPassword)){
            $compteur=0;
            foreach(($bdd->query('SELECT pseudo, password FROM users')) as $user){
                if($adminId == $user['pseudo']){
                    $compteur+=0.5;
                    if(password_verify($adminPassword, $user['password'])){
                        $compteur+=0.5;
                        $sql = 'UPDATE users SET role = 1 WHERE pseudo = :pseudo';
                        $stmt = $bdd->prepare($sql);
                        $stmt->execute([':pseudo'=>$_SESSION['user2']['pseudo']]);

                        unset($_SESSION['user2']);
                        unset($_SESSION['userLogged']);
                        $_SESSION['adminLogged']=true;
                        header("Location: index.php");
                    }
                }
            }
            if($compteur==0){
                echo "wrong admin ID";
            }
            if($compteur==0.5){
                echo "wrong admin password";
            }

        }

    } catch (PDOException $e) {
        echo 'Erreur de connexion : '. $e->getMessage();
        die();
    }

    
    
    ?>
</body>
</html>