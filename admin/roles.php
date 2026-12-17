<?php 
session_name('crud_blog');
session_start();
if(!empty($_SESSION['adminLogged'])){
    echo "connexion réussie <br><br>";
}
else{
    header('Location: ../public/index3.php');
    exit();
}


require 'bdd.php';

if($_SERVER['REQUEST_METHOD']=='POST'){
    if(!empty($_POST['authorization'])){
        $sql = 'UPDATE users SET role = 2 WHERE id=:id';
        $stmt=$bdd->prepare($sql);
        $stmt->execute([':id'=>$_POST['authorization']]);

        header('Location: roles.php');
    }

    if(!empty($_POST['disableUser'])){
        $sql = 'UPDATE users SET role = 0 WHERE id=:id';
        $stmt=$bdd->prepare($sql);
        $stmt->execute([':id'=>$_POST['disableUser']]);

        header('Location: roles.php');
    }


}

foreach($bdd->query('SELECT id, pseudo, role FROM users') as $user){
    echo "<div id='user'>";

    echo "<div style='display:flex;' id='elements'>";
    echo "<p id='number'>id : " . $user['id'] . "</p>";
    echo "<p id='pseudo'>" . $user['pseudo'] . "</p>";
    echo "<p id='role'>role : " . $user['role'] . "</p>";
    echo "</div>";

    if($user['role']<2){
        echo "<div id='management'>";
        if($user['role']==1){
            echo "<br><h6 style='color: red;'>publication authorization requested</h6><br>";
        }
        echo "<form method='post'>";
        echo "<input type='hidden' name='authorization' value=" . $user['id'] . ">";
        echo "<input type='submit' value='autoriser à publier'>";
        echo "</form>";

        echo "</div>";
    }
    elseif($user['role']==2){
        echo "<div id='management'>";

        echo "<form method='post'>";
        echo "<input type='hidden' name='disableUser' value=" . $user['id'] . ">";
        echo "<input type='submit' value='rétrograder'>";
        echo "</form>";

        echo "</div>";
    }

    echo "</div>";
    echo "<hr>";
}

?>
