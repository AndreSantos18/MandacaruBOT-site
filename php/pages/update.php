<?php

include "../utils/ksql.inc";

$type = $_POST["form_type"];
$val = $_POST["email"];

$database = "mandacaru_bot_website_db";
$table;


if($type == "pub") {
    $table = "articles_tb";
    $connection = KSQL::connect("localhost", "root", "", $database);

    $slug = $_POST['pub_slug'];

    if(KSQL::element_exists($connection, $table, "slug", $slug)) {
        $pub_data = KSQL::get_element($connection, $table, "slug", $slug);

        $id = $pub_data['id'];
        $title = $_POST['f_title'];
        $abstract = $_POST['f_abstract'];
        $content = $_POST['f_content'];
        $img = $_POST['f_img'];
        $cor = $_POST['f_cor'];

        if(KSQL::update($connection, $table, "title='$title', abstract='$abstract', content='$content', img='$img', cor='$cor'", $id)) {
            echo "Dados alterados com sucesso!</br>";
            echo "<a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
        }
        else {
            echo "Erro ao alterar dados";
            echo "</br></br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
        }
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

else if($type == "mem") {
    $table = "members_tb";
    $connection = KSQL::connect("localhost", "root", "", $database);

    if(KSQL::element_exists($connection, $table, "email", $val)) {
        $member_data = KSQL::get_element($connection, $table, "email", $val);

        $id = $member_data['id'];
        $name = $_POST['f_name'];
        $check_in = $_POST['f_check_in'];
        $check_out = $_POST['f_check_out'];
        $active = $_POST['f_active'];

        if($check_out == "") {
            $check_out = "NULL";
        }
        else {
            $check_out = "'$check_out'";
        }

        if(KSQL::update($connection, $table, "name='$name', check_in='$check_in', check_out=$check_out, active=$active", $id)) {
            echo "Dados alterados com sucesso!</br>";
            echo "<a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
        }
        else {
            echo "Erro ao alterar dados";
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
