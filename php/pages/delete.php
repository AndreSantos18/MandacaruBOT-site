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
            echo "</br></br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
        }
        else {
            echo "</br>Erro ao deletar artigo";
            echo "</br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
        }

    }
    else {
        echo "Notícia não encontrada";
        echo "</br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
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
            echo "</br></br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
        }
        else {
            echo "</br>Erro ao deletar usuário";
            echo "</br></br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
        }
    }
    else {
        echo "Usuário não encontrado";
        echo "</br></br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
    }
}

else if($type == "mem") {
    $table = "members_tb";
    $connection = KSQL::connect("localhost", "root", "", $database);

    if(KSQL::element_exists($connection, $table, "email", $val)) {
        $member_data = KSQL::get_element($connection, $table, "email", $val);

        $id = $member_data['id'];
        $name = $member_data['name'];
        $email = $member_data['email'];

        if(KSQL::delete_from($connection, $table, $id)) {
            echo "</br>Membro $name, id=$id e email=$email, foi deletado com sucesso.";
            echo "</br></br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
        }
        else {
            echo "</br>Erro ao deletar membro";
            echo "</br></br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
        }
    }
    else {
        echo "Membro não encontrado";
        echo "</br></br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
    }
}
KSQL::close($connection);
?>
