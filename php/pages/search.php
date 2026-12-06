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
        $slug = $articles_data['slug'];
        $abstract = $articles_data['abstract'];
        $author_id = $articles_data['author_id'];
        $created_on = $articles_data['created_on'];

        echo "</br><b>Id:</b> $id";
        echo "</br><b>Título:</b> $title";
        echo "</br><b>slug:</b> $slug";
        echo "</br><b>Resumo:</b> $abstract";
        echo "</br><b>Id do autor:</b> $author_id";
        echo "</br><b>Data de publicação:</b> $created_on";
        echo "</br></br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
    }
    else {
        echo "Notícia não encontrada";
        echo "</br></br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
    }
}
else if($type == "usr") {
    $table = "users_tb";
    $connection = KSQL::connect("localhost", "root", "", $database);

    if(KSQL::element_exists($connection, $table, "email", $val)) {
        $user_data = KSQL::get_element($connection, $table, "email", $val);

        $id = $user_data['id'];
        $name = $user_data['name'];
        $role = $user_data['role_id'];
        $email = $user_data['email'];
        $password = $user_data['passwd'];

        echo "</br>Id: $id";
        echo "</br>Nome: $name";
        echo "</br>Papel: $role";
        echo "</br>Email: $email";
        echo "</br>Senha: $password";
        echo "</br></br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
    }
    else {
        echo "Usuário não encontrado";
        echo "</br></br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
    }
}

KSQL::close($connection);
?>
