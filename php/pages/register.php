<?php
session_start();

include "../utils/user.inc";
include "../utils/ksql.inc";
include "../utils/session/session_man.inc";

if(isset($_SESSION['userEmail'])) {
    $database = "mandacaru_bot_website_db";
    $table    = "users_tb";
    $connection = KSQL::connect("localhost", "root", "", $database);

    $username =$_POST["f_username"];
    $role_id = $_POST["f_role_id"];
    $email = $_POST["f_email"];
    $password = $_POST["f_password"];

    //depois adicionar a necessidade de estar conectado a uma conta de admin ou owner para adicionar ou remover usuários do banco de dados;
    if(KSQL::select_from($connection, $table, "email='$email'")) {
        echo "<br/>Já existe um usuário cadastrado com esse email";
        echo "<a href='../../html/register.html'>Tentar novamente</a>";
    }
    else {
        if(KSQL::insert_into($connection, $table, "(name,role_id,email,passwd)", "'$username','$role_id','$email','$password'")) {
            echo "<br/>Inserção feita com sucesso!";
            $num = SessionMan::$cnumb;
            header("Location:../../index.html?num1=$num");
        }
        else {
            echo "<br/>Falha o realizar inserção no banco de dados";
            echo "<a href='../../html/register.html'>Tentar novamente</a>";
        }
    }

    KSQL::close($connection);
}
else {
    //$_SESSION['alert'] = "<script>alert(\"É necessário estar logado para registrar um usuário ou membro\")</script>";
    $_SESSION['error'] = "Autenticação necessária para registrar usuário";
    header("Location:./autentication_fail.php");
}

?>
