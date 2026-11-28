<?php
session_start();

include "../utils/user.inc";
include "../utils/ksql.inc";
include "../utils/session/session_man.inc";

if(isset($_SESSION['userEmail'])) {
    $database = "mandacaru_bot_website_db";
    $table    = "articles_tb";
    $connection = KSQL::connect("localhost", "root", "", $database);

    $title =$_POST["f_title"];
    $abstract = $_POST["f_abstract"];
    $content = $_POST["f_content"];
    $slug = str_replace(" ", "_", $title);;
    $author_id = 1;
    /* $publish_date = date("d/m/Y"); */


    if(KSQL::select_from($connection, $table, "slug='$slug'")) {
        $slug = $slug . date("d_m_Y");
    }
    if(KSQL::insert_into($connection, $table, "(title,slug,abstract,content,author_id)", "'$title','$slug','$abstract','$content','$author_id'")) {
        echo "<br/>Inserção feita com sucesso!";
        $num = SessionMan::$cnumb;
        header("Location:../../index.html?num1=$num");
    }
    else {
        echo "<br/>Falha o realizar inserção no banco de dados";
        echo "<a href='../../html/publish.html'>Tentar novamente</a>";
    }

    KSQL::close($connection);
}
else {
    $_SESSION['error'] = "Autenticação necessária para publicar notícia/artigo";
    header("Location:./autentication_fail.php");
    //echo "<script>alert(\"É necessário estar logado para publicar um artigo\")</script>";
}

?>
