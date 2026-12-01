<?php
session_start();

include "../utils/user.inc";
include "../utils/ksql.inc";
include "../utils/session/session_man.inc";

$database = "mandacaru_bot_website_db";
$table    = "users_tb";
$connection = KSQL::connect("localhost", "root", "", $database);

$username =$_POST["f_username"];
$email = $_POST["f_email"];
$password = $_POST["f_password"];

$form_type = $_POST["form_type"];

$role_id;
$page_return;

if($form_type == "register") {
    $role_id = $_POST["f_role_id"];
    $page_return = "register.html";
}
else {
    $role_id = 2; //usuário comum
    $page_return = "self_register.html";
}

//depois adicionar a necessidade de estar conectado a uma conta de admin ou owner para adicionar ou remover usuários do banco de dados;
if(KSQL::select_from($connection, $table, "email='$email'")) {
    echo "<br/>Já existe um usuário cadastrado com esse email";
    echo "<a href='../../html/$page_return'>Tentar novamente</a>";
}
else {
    if(KSQL::insert_into($connection, $table, "(name,role_id,email,passwd)", "'$username','$role_id','$email','$password'")) {
        echo "<br/>Inserção feita com sucesso!";
        $num = SessionMan::$cnumb;
        header("Location:../../index.php?num1=$num");
    }
    else {
        echo "<br/>Falha o realizar inserção no banco de dados<br/>";
        echo "<a href='../../html/$page_return'>Tentar novamente</a>";
    }
}

KSQL::close($connection);

?>
