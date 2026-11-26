<?php
//talvez deixar isso mais elegante depois com a classe CookieCooker
$is_logged=false;
if(isset($_COOKIE["numLogin"])) {
    $n1=$_GET["num1"];
    $n2=$_COOKIE["numLogin"];

    if($n1 != $n2) {
        echo "Login não efetuado";
        exit;
    }
    else {
        $is_logged=true;
    }
}
else {
    echo "Login não efetuado";
    exit;
}
?>
