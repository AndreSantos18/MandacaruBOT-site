<?php

include "../utils/ksql.inc";

$val = $_POST["f_search"];

$database = "mandacaru_bot_website_db";
$table = "articles_tb";
$connection = KSQL::connect("localhost", "root", "", $database);


if(KSQL::element_exists($connection, $table, "title", $val)) {
    $articles_data = KSQL::get_element($connection, $table, "title", $val);

    $id = $articles_data['id'];
    $title = $articles_data['title'];
    $slug = $articles_data['slug'];
    $abstract = $articles_data['abstract'];
    $content = $articles_data['content'];
    $img = $articles_data['img'];
    $cor = $articles_data['cor'];
}
else {
    echo "Notícia não encontrada";
    echo "</br></br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
    die();
}

KSQL::close($connection);
?>



<html lang="pt-br">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Publicar - Mandacaru Bot</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@600;800&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../css/style.css">
  <link rel="stylesheet" href="../../css/auth.css">
  <link rel="icon" type="image/png" href="../../img/favicon.png">
  <link rel="apple-touch-icon" href="../../img/apple-touch-icon.png">
</head>

<body>
  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="i-cacto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22V4M12 16H6V9M12 13h6V7"/></symbol>
  </svg>

  <main class="login login--unico">

    <section class="login__painel" aria-labelledby="titulo-form">
      <div class="login__caixa login__caixa--larga">
        <!-- Para usar a sua logo: troque o conteúdo deste link por
             <img class="login__logo" src="../img/LogoTipo.png" alt="MandacaruBOT, voltar ao site"> -->
        <a class="logo" href="../index.php" aria-label="MandacaruBOT, voltar ao site">
          <img class="login__logo" src="../img/LogoTipo.png" alt="MandacaruBOT">
        </a>

        <h2 id="titulo-form">Editar notícia</h2>

        <form id="publish_article" class="login__form" name="f_publishment" method="post" action="./update.php" enctype="multipart/form-data">
        <input type="hidden" name="form_type" value="pub">
        <input type="hidden" name="pub_slug" value="<?= $slug ?>">
          <div class="campo">
            <label for="f_title">Título</label>
            <input type="text" id="f_title" name="f_title" maxlength="255" value="<?= $title ?>">
          </div>

          <div class="campo">
            <label for="abstract">Resumo</label>
            <textarea id="abstract" name="f_abstract" rows="4" maxlength="255"
              placeholder="Digite o resumo do artigo (máximo de 255 caracteres)"><?= $abstract ?></textarea>
          </div>

          <div class="campo">
            <label for="content">Texto</label>
            <textarea id="content" name="f_content" rows="10"
              placeholder="Digite o artigo aqui..."><?= $content ?></textarea>
          </div>

          <div class="campo">
            <label for="f_img">Imagem de capa (opcional)</label>
            <input type="file" id="f_img" name="f_img" accept="image/jpeg,image/png,image/webp,image/gif">
          </div>

          <fieldset class="campo campo__cores">
            <legend>Cor do fundo do cartão (usada quando não há imagem)</legend>
            <label class="cor"><input type="radio" name="f_cor" value="azul" checked><span class="cor__amostra cor__amostra--azul"></span>Azul</label>
            <label class="cor"><input type="radio" name="f_cor" value="sol"><span class="cor__amostra cor__amostra--sol"></span>Amarelo</label>
            <label class="cor"><input type="radio" name="f_cor" value="verde"><span class="cor__amostra cor__amostra--verde"></span>Verde</label>
            <label class="cor"><input type="radio" name="f_cor" value="noite"><span class="cor__amostra cor__amostra--noite"></span>Azul-escuro</label>
          </fieldset>

          <input class="botao botao--sol login__enviar" type="submit" name="f_btn_update_pub" value="Publicar alterações">
        </form>

        <a class="login__voltar" href="../../html/admin_area.html">Voltar para a área de administração</a>
      </div>
    </section>
  </main>
</body>

</html>
