<?php
session_start();

include "../utils/ksql.inc";
include "../utils/session/session_man.inc";

if(isset($_SESSION['userEmail']) && isset($_SESSION['profile_role']) && $_SESSION['profile_role'] == "adm") {
    $database = "mandacaru_bot_website_db";
    $table    = "members_tb";
    $connection = KSQL::connect("localhost", "root", "", $database);

    $name = mysqli_real_escape_string($connection, trim($_POST["f_name"] ?? ""));
    $email = mysqli_real_escape_string($connection, trim($_POST["f_email"] ?? ""));
    $check_in = trim($_POST["f_check_in"] ?? "");
    $check_out = trim($_POST["f_check_out"] ?? "");
    $page_return = "member_register.html";

    // as datas chegam como Y-m-d (input type="date") e são guardadas assim no banco
    $d_in = DateTime::createFromFormat("Y-m-d", $check_in);
    $d_out = ($check_out == "") ? null : DateTime::createFromFormat("Y-m-d", $check_out);

    if($name == "" || $email == "" || !$d_in || ($check_out != "" && !$d_out)) {
        echo "<br/>Preencha nome, email e uma data de entrada válida (a data de saída é opcional)";
        echo "<a href='../../html/$page_return'>Tentar novamente</a>";
    }
    elseif($d_out && $d_out < $d_in) {
        echo "<br/>A data de saída não pode ser anterior à data de entrada";
        echo "<a href='../../html/$page_return'>Tentar novamente</a>";
    }
    elseif(KSQL::select_from($connection, $table, "email='$email'")) {
        echo "<br/>Já existe um membro cadastrado com esse email";
        echo "<a href='../../html/$page_return'>Tentar novamente</a>";
    }
    else {
        $check_out_sql = $d_out ? "'$check_out'" : "NULL";
        if(KSQL::insert_into($connection, $table, "(name,email,check_in,check_out)", "'$name','$email','$check_in',$check_out_sql")) {
            $num = SessionMan::$cnumb;
            header("Location:../../html/admin_area.html?num1=$num");
        }
        else {
            echo "<br/>Falha o realizar inserção no banco de dados<br/>";
            echo "<a href='../../html/$page_return'>Tentar novamente</a>";
        }
    }

    KSQL::close($connection);
}
else {
    $_SESSION['error'] = "Autenticação de administrador necessária para registrar membro";
    header("Location:./autentication_fail.php");
}

?>
