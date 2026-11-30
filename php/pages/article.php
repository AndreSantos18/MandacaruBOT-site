<?php
session_start();

include "../utils/ksql.inc";
include "../utils/user.inc";
include "../utils/session/session_man.inc";

$database = "mandacaru_bot_website_db";
$table    = "articles_tb";
$connection = KSQL::connect("localhost", "root", "", $database);

$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
  header("Location: index.php");
  exit;
}

$response = KSQL::get_select_from_response($connection, $table, "WHERE slug='$slug' LIMIT 1");

if (!$response || mysqli_num_rows($response) === 0) {
  http_response_code(404);
  echo "<h1>Notícia não encontrada!</h1>";
  exit;
}
$article = mysqli_fetch_assoc($response);
$title = $article['title'];
$content = $article['content'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($title) ?></title>
<base href="http://localhost:8000">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@600;800&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
<link rel="icon" type="image/png" href="img/favicon.png">
</head>
<body>
<header class="topo">
  <div class="topo__barra conteudo">
    <a class="logo" href="../../index.php" aria-label="MandacaruBOT, página inicial">
      <img class="logo_mandacaru" src="img/LogoTipoWhite.png" alt="MandacaruBOT">
    </a>
  </div>
</header>
<main class="artigo conteudo">
  <article class="artigo__papel">
    <?php $capa_cor = in_array($article['cor'] ?? '', ['azul', 'sol', 'verde', 'noite'], true) ? $article['cor'] : 'azul'; ?>
    <?php if (!empty($article['img'])) { ?><img class="artigo__capa" src="<?= htmlspecialchars($article['img']) ?>" alt=""><?php } else { ?><div class="artigo__faixa artigo__faixa--<?= $capa_cor ?>"></div><?php } ?>
    <div class="artigo__corpo">
      <span class="artigo__tag">Notícia</span>
      <h1><?= htmlspecialchars($title) ?></h1>
      <p class="artigo__texto"><?= nl2br(htmlspecialchars($content)) ?></p>
      <p class="artigo__voltar"><a class="botao botao--sol" href="../../index.php">Voltar para o início</a></p>
    </div>
  </article>
</main>
</body>
</html>
