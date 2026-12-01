<html lang="pt-br">

<head>
<meta charset="utf-8">
<title>Login</title>
</head>

<body>

<?php
session_start();

include "../utils/ksql.inc";
include "../utils/user.inc";
include "../utils/session/session_man.inc";

$database = "mandacaru_bot_website_db";
$table    = "users_tb";
$connection = KSQL::connect("localhost", "root", "", $database);

$email = $_POST["f_email"];
$password = $_POST["f_password"];

if(KSQL::select_from($connection, $table, "email='$email' AND passwd='$password'") == true) {
  /* echo "Logado com sucesso como $username"; */
  if(KSQL::select_from($connection, $table, "email='$email' AND passwd='$password' AND role_id=1")) {
    $_SESSION['profile_role'] = "adm";
  }
  else {
    $_SESSION['profile_role'] = "usr";
  }

  SessionMan::create_session("numLogin", $email, 100000, 900000);
  $num = SessionMan::$cnumb;
  header("Location:../../index.html?num1=$num");
}
else {
  echo "ERRO ao tentar logar<br/>";
  echo "<a href='../../html/login.php'>Voltar para a tela de login</a>'";
}

KSQL::close($connection);
?>

</body>

</html>
