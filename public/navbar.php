<?php 
echo "<style>";
echo "#nav1{";
echo "    width: 100%;";
echo "    display:flex;";
echo "    position: fixed;";
echo "    z-index: 1000;";
echo "    justify-content: space-between;";
echo "    padding-top: 40px;";
echo "    padding-bottom: 40px;";
echo "}";

echo "#nav1 i{";
echo "    font-size:50px;";
echo "}";

echo "#nav1 img{";
echo "    width: 100px;";
echo "    clip-path:ellipse(28% 40%);";
echo "}";

echo "#userh1{";
echo "    margin-right: 100px;";
echo "}";

echo "nav{";
echo "    padding-top: 20px;";
echo "    padding-bottom: 20px;";
echo "    display:none;";
echo "    position: fixed;";
echo "    z-index: 500;";
echo "    width: 100%;";
echo "    margin-top: 152px;";
echo "}";

echo "nav i{";
echo "    font-size: 18px;";
echo "}";

echo "nav a{";
echo "    font-family: 'Noto Sans';";
echo "    text-decoration: none;";
echo "    font-size: 20px;";
echo "    text-align: center;";
echo "    margin:10px;";
echo "}";

echo "nav button{margin:10px;font-family: 'Noto Sans';font-size: 20px;text-align: center;background:none;border:none;}";
echo "nav button:hover{text-decoration:underline;}";

echo "#burger{";
echo "    background: none;";
echo "    border:none;";
echo "    margin-left: 100px;";
echo "}";

echo "#unShow{";
echo "    background: none;";
echo "    border:none;";
echo "    margin-left: 100px;";
echo "}";
echo "@media screen and (max-width: 700px){";
echo "    #nav1{padding-top: 50px;padding-bottom: 15px;}";
echo "    nav{";
echo "        width: 100%;";
echo "        justify-content: center;";
echo "        padding-top: 10px;";
echo "        padding-bottom: 10px;";
echo "    }";
echo "    nav a{";
echo "        margin: 15px;";
echo "        display:block;";
echo "        text-align: center;";
echo "    }";
echo "    nav{margin-top: 150px;}";
echo "    #mesOptions{top: 320px;padding: 10px;}";
echo "    #themes{top: 410px; align-items:center;width: 100%;}";
echo "    #themes button{border: none;}";
echo "}";

echo "@media screen and (max-width: 500px){";
echo "    #nav1 img{";
echo "        width: 100px;";
echo "        clip-path:ellipse(28% 40%);";
echo "    }";
echo "    #userh1{";
echo "        margin-right: 30px;";
echo "    }";
echo "    #burger, #unShow{";
echo "        margin-left: 30px;";
echo "    }";
echo "    #themes{top: 420px;background-color:rgb(175, 175, 175);}";

echo "}";
echo "</style>";

echo "<script src='https://code.jquery.com/jquery-3.6.4.min.js'></script>";
echo "<script>";
echo "function showNav(depart){";
echo "    if(depart==false){";
echo "        \$('nav').slideDown(300)";
echo "    }";
echo "    document.getElementById('nav').style.display = 'flex';";
echo "    document.getElementById('nav').style.justifyContent = 'center';";
echo "    document.getElementById('burger').setAttribute('style', 'display:none;');";
echo "    document.getElementById('unShow').setAttribute('style', 'display:block;');";
// echo "    document.querySelectorAll('#article').forEach(element=>{element.setAttribute('style', 'margin-left: 0%;')});";
echo "    if(document.getElementById('nav')){sessionStorage.setItem('nav', '1');}";
echo "}";

echo "function unshowNav(){";
echo "    if(document.getElementById('mesOptions')){";
echo "    unShowThemes();";
echo "    unShowOptions();";
echo "    }";
echo "    \$('nav').slideUp(400);";
echo "    \$('nav').css('display:none;');";
echo "    document.getElementById('burger').removeAttribute('style');";
echo "    document.getElementById('unShow').setAttribute('style', 'display:none');";
// echo "    document.querySelectorAll('#article').forEach(element=>{element.removeAttribute('style')});";
echo "    sessionStorage.removeItem('nav');";
echo "}";
echo "if(document.getElementById('nav')){";
echo "  if(sessionStorage.getItem('nav')!==null){";
echo "     showNav(true)";            
echo "  }";
echo "}";

echo "</script>";
echo "<div id='haut'>";
echo "<div id='nav1'>";
echo "<button id='burger' onclick='showNav(false)'><i class=\"fa-solid fa-bars\"></i></button>";
echo "<button id='unShow' style='display:none' onclick=\"unshowNav()\"><i class=\"fa-solid fa-xmark\"></i></button>";
    if($current!=null){
        if(!empty($_SESSION['user2'])){
            if(!empty($_SESSION['user2']['pfp'])){

                echo "<span id='userh1' style='display:flex;'><img src='pfp/" . $_SESSION['user2']['pfp'] . "'><h2>" . $_SESSION['user2']['pseudo'] . "</h2></span>";

            }
            else{
                echo "<span id='userh1' style='display:flex;'><h2>" . $_SESSION['user2']['pseudo'] . "</h2></span>";
            }
        }
        elseif(!empty($_SESSION['adminLogged'])){
            echo "<span id='userh1' style='display:flex;'><h2>ADMIN</h2></span>";
        }
    }
    else{
        echo "<span id='userh1'><h2>unknown user</h2></span>";
    }

echo "</div>";  
echo "</div>";

?>