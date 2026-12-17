<?php 

session_name('crud_blog');
session_start();
if(!empty($_SESSION['user2'])){
    if($_SESSION['user2']['role']<3){
        header('Location: ../public/index3.php');
        exit();
    }
}
else{
    header('Location: ../public/index3.php');
    exit();
}

echo "<center><h1>CONSOLE D'ADMINISTRATION</h1><br><p>connectez-vous</p></center>";


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <form method='post'>
        <p>Nom du serveur</p>
        <input type="password" name='serverName' required>
        <br>
        <p>Clé d'accès</p>
        <input type="password"  name='serverPassword' required>
        <br>
        <p>Mot de passe utilisateur</p>
        <input type="password" name='userPassword' required>
        <input type="hidden" name='userPseudo' value=<?php $_SESSION['user2']['pseudo'];?>>
        <br>
        <input type="submit" value='se connecter'>
    </form>
</body>
</html>

<?php 

require 'bdd.php';

//serveur
$serverName = null;
$serverPassword = null;
foreach($bdd->query('SELECT * FROM server') as $server){
    $serverName = $server['serverName'];
    $serverPassword = $server['serverPassword'];
}

//user
$userPassword = null;
foreach($bdd->query('SELECT * FROM users WHERE id = ' . $_SESSION['user2']['id']) as $user){
    $userPassword = $user['password'];
}

$userPseudo = $_SESSION['user2']['pseudo'];

//recup serveur
$attempts = null;
if(!empty($_SESSION['lgaAttempts'])){
    $attempts = $_SESSION['lgaAttempts'];
}
else{
    $attempts = 4;
    $_SESSION['lgaAttempts']=$attempts;
}

if($attempts!=4){
    echo "Tentatives restantes : " . $_SESSION['lgaAttempts']-1;
}
if($attempts==1){
    header('Location: ../public/intrusion.php');
    exit();
}
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(!empty($_POST['serverName'])){
        $testSN = htmlspecialchars($_POST['serverName']);
        $testSP = htmlspecialchars($_POST['serverPassword']);
        $testUP = htmlspecialchars($_POST['userPassword']);

        if(password_verify($testSN, $serverName)){
            if(password_verify($testSP, $serverPassword)){
                if(password_verify($testUP, $userPassword)){
                    $_SESSION['adminLogged'] = true;
                    unset($_SESSION['lgaAttempts']);
                    header('Location: console.php');
                }
                else{
                    $_SESSION['lgaAttempts']-=1;
                    echo "<script>alert('Mauvais mot de passe utilisateur')</script>";
                    header('Location: loginAdmin.php');
                }
            }
            else{
                $_SESSION['lgaAttempts']-=1;
                echo "<script>alert('Mauvais mot de passe serveur')</script>";
                header('Location: loginAdmin.php');
            }
        }
        else{
            $_SESSION['lgaAttempts']-=1;
            echo "<script>alert('Mauvais nom de serveur')</script>";
            header('Location: loginAdmin.php');
        }
    }
}
?>