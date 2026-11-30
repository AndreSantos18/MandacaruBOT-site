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

    // --- Acrescentado: cor do cartão e imagem de capa (opcionais) ---
    $cores_validas = ["azul", "sol", "verde", "noite"];
    $cor = $_POST["f_cor"] ?? "azul";
    if(!in_array($cor, $cores_validas, true)) {
        $cor = "azul";
    }

    $img = "";
    if(isset($_FILES["f_img"]) && $_FILES["f_img"]["error"] === UPLOAD_ERR_OK && $_FILES["f_img"]["size"] <= 3 * 1024 * 1024) {
        $info = @getimagesize($_FILES["f_img"]["tmp_name"]);
        $extensoes = [IMAGETYPE_JPEG => "jpg", IMAGETYPE_PNG => "png", IMAGETYPE_WEBP => "webp", IMAGETYPE_GIF => "gif"];
        if($info !== false && isset($extensoes[$info[2]])) {
            $nome_img = bin2hex(random_bytes(8)) . "." . $extensoes[$info[2]];
            if(move_uploaded_file($_FILES["f_img"]["tmp_name"], __DIR__ . "/../../uploads/" . $nome_img)) {
                $img = "uploads/" . $nome_img;
            }
        }
    }
    // --- fim do acrescentado ---


    if(KSQL::select_from($connection, $table, "slug='$slug'")) {
        $slug = $slug . date("d_m_Y");
    }
    if(KSQL::insert_into($connection, $table, "(title,slug,abstract,content,author_id,img,cor)", "'$title','$slug','$abstract','$content','$author_id','$img','$cor'")) {
        echo "<br/>Inserção feita com sucesso!";
        $num = SessionMan::$cnumb;
        header("Location:../../index.php?num1=$num");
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
