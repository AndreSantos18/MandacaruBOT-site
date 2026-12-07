<?php
session_start();

include "../utils/ksql.inc";
include "../utils/session/session_man.inc";

if(isset($_SESSION['userEmail']) && isset($_SESSION['profile_role']) && $_SESSION['profile_role'] == "adm") {
    $database = "mandacaru_bot_website_db";
    $table    = "members_tb";
    $connection = KSQL::connect("localhost", "root", "", $database);

    $email = mysqli_real_escape_string($connection, trim($_POST["f_email"] ?? ""));
    $page_return = "crud/delete_member.html";

    if($email == "") {
        echo "<br/>Informe o email do membro";
        echo "<a href='../../html/$page_return'>Tentar novamente</a>";
    }
    else if(!KSQL::select_from($connection, $table, "email='$email'")) {
        echo "<br/>Não existe membro cadastrado com esse email";
        echo "<a href='../../html/$page_return'>Tentar novamente</a>";
    }
    else {
        if(KSQL::delete_from($connection, $table, "email='$email'")) {
            $num = SessionMan::$cnumb;
            header("Location:../../html/admin_area.html?num1=$num");
        }
        else {
            echo "<br/>Falha ao remover o membro do banco de dados<br/>";
            echo "<a href='../../html/$page_return'>Tentar novamente</a>";
        }
    }

    KSQL::close($connection);
}
else {
    $_SESSION['error'] = "Autenticação de administrador necessária para apagar membro";
    header("Location:./autentication_fail.php");
}

?>
