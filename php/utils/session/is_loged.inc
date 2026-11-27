<?php
//talvez deixar isso mais elegante depois com a classe CookieCooker

session_start();

if(isset($_SESSION["numLogin"])) {
    $n1=$_GET["num1"];
    $n2=$_SESSION["numLogin"];

    if($n1 != $n2) {
        echo "Login não efetuado";
        exit;
    }
    /*else {
        $is_logged=true;
    }*/
}
else {
    echo "Login não efetuado";
    exit;
}
?>
