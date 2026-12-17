<?php 
if(!empty($current)){
    $theme = $_SESSION['user2']['theme'];
}
if(!empty($_SESSION['user2']['theme'])){
    if($_SESSION['user2']['theme']==1){
        echo "<link id='linkrel' rel='stylesheet' href='themes/clear.css'>";
    }
    elseif($_SESSION['user2']['theme']==2){
        echo "<link id='linkrel' rel='stylesheet' href='themes/creme.css'>";

    }
    elseif($_SESSION['user2']['theme']==3){
        echo "<link id='linkrel' rel='stylesheet' href='themes/semidark.css'>";
    }
    elseif($_SESSION['user2']['theme']==4){
        echo "<link id='linkrel' rel='stylesheet' href='themes/dark.css'>";
    }

    echo "<style>";
    echo "#color" . $_SESSION['user2']['theme'] . " img{";
    echo "border: 2px solid green;";
    echo "}";
    echo "</style>";
}
else{
    echo "<link id='linkrel' rel='stylesheet' href='themes/clear.css'>";
}


?>