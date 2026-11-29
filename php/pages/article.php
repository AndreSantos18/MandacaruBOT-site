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
</head>
<body>
<h1><?= htmlspecialchars($title) ?></h1>
<p><?= nl2br(htmlspecialchars($content)) ?></p>
<a href="../../index.php">Voltar para o início</a>
</body>
</html>
