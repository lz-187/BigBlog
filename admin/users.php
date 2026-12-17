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
    if(!empty($_POST['deleteUser'])){
        $sql = 'DELETE FROM users WHERE id=:id';
        $stmt=$bdd->prepare($sql);
        $stmt->execute([':id'=>$_POST['deleteUser']]);

        header('Location: users.php');
    }
}

foreach($bdd->query('SELECT id, pseudo, role, pfp FROM users') as $user){
    echo "<div id='user'>";

    echo "<div style='display:flex;' id='elements'>";
    echo "<p id='number'>id : " . $user['id'] . "</p>";
    echo "<img id='pfp' src='" . $user['pfp'] . "'>";
    echo "<p id='pseudo'>" . $user['pseudo'] . "</p>";
    echo "<p id='role'>role : " . $user['role'] . "</p>";
    echo "</div>";

    if($user['role']<3){
        echo "<div id='management'>";

        echo "<form method='post'>";
        echo "<input type='hidden' name='disableUser' value=" . $user['id'] . ">";
        echo "<input type='submit' value='supprimer'>";
        echo "</form>";

        echo "</div>";
    }

    echo "</div>";
    echo "<hr>";
}

?>