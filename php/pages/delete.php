<?php

include "../utils/ksql.inc";

$type = $_POST["form_type"];
$val = $_POST["f_search"];

$database = "mandacaru_bot_website_db";
$table;


if($type == "pub") {
    $table = "articles_tb";
    $connection = KSQL::connect("localhost", "root", "", $database);

    if(KSQL::element_exists($connection, $table, "title", $val)) {
        $articles_data = KSQL::get_element($connection, $table, "title", $val);

        $id = $articles_data['id'];
        $title = $articles_data['title'];
        $abstract = $articles_data['abstract'];
        $author_id = $articles_data['author_id'];
        $created_on = $articles_data['created_on'];

        if(KSQL::delete_from($connection, $table, $id)) {
            echo "</br>Artigo $title, id=$id, author_id=$author_id, criado em $created_on com resumo </br>$abstract</br> foi deletado com sucesso.";
        }
        else {
            echo "</br>Erro ao deletar artigo";
        }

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
        $name = $user_data['name'];
        $email = $user_data['email'];

        if(KSQL::delete_from($connection, $table, $id)) {
            echo "</br>Usuário $name, id=$id e email=$email, foi deletado com sucesso.";
        }
        else {
            echo "</br>Erro ao deletar usuário";
        }
    }
    else {
        echo "Usuário não encontrado";
    }
}

KSQL::close($connection);
?>
