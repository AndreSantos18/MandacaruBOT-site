<?php

include "../utils/ksql.inc";

$type = $_POST["form_type"];
$val = $_POST["email"];

$database = "mandacaru_bot_website_db";
$table;


if($type == "pub") {
    $table = "articles_tb";
    $connection = KSQL::connect("localhost", "root", "", $database);

    if(KSQL::element_exists($connection, $table, "title", $val)) {
    }
    else {
        echo "Notícia não encontrada";
    }
}
else if($type == "usr") {
    $table = "users_tb";
    $connection = KSQL::connect("localhost", "root", "", $database);

    if(KSQL::element_exists($connection, $table, "email", $val)) {
        $user_data = KSQL::get_element($connection, $table, "email", $val);

        $id = $user_data['id'];
        $name = $_POST['f_username'];
        $role = $_POST['f_role_id'];
        $passwd = $_POST['f_password'];

        if(KSQL::update($connection, $table, "name='$name', role_id=$role, passwd='$passwd'", $id)) {
            echo "Dados alterados com sucesso!</br>";
            echo "<a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
        }
        else {
            echo "Erro ao alterar dados";
            echo "</br></br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
        }
    }
    else {
        echo "Usuário não encontrado";
        echo "</br></br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
    }
}

KSQL::close($connection);
?>
