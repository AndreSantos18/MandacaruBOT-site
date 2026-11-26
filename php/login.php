<html lang="pt-br">

<head>
<meta charset="utf-8">
<title>Login</title>
</head>

<body>

<?php
include "./utils/ksql.inc";
include "./utils/user.inc";
include "./utils/cookie_cooker.inc";

$database = "mandacaru_bot_website_db";
$table    = "users_tb";
$connection = KSQL::connect("localhost", "root", "", $database);

$email = $_POST["f_email"];
$password = $_POST["f_password"];

if(KSQL::select_from($connection, $table, "email='$email' AND passwd='$password'") == true) {
  /* echo "Logado com sucesso como $username"; */
  CookieCooker::cookiefy("numLogin", 100000, 900000);
  $num = CookieCooker::$cnumb;
  header("Location:../index.html?num1=$num");
}
else {
  echo "ERRO ao tentar logar<br/>";
  echo "<a href='../html/login.html'>Voltar para a tela de login</a>'";
}

KSQL::close($connection);
?>

</body>

</html>
