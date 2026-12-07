<?php

include "../utils/ksql.inc";

$val = $_POST["f_search"];

$database = "mandacaru_bot_website_db";
$table = "members_tb";
$connection = KSQL::connect("localhost", "root", "", $database);


if(KSQL::element_exists($connection, $table, "email", $val)) {
    $member_data = KSQL::get_element($connection, $table, "email", $val);

    $id = $member_data['id'];
    $name = $member_data['name'];
    $email = $member_data['email'];
    $check_in = $member_data['check_in'];
    $check_out = $member_data['check_out'];
}
else {
    echo "Membro não encontrado";
    echo "</br></br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
    die();
}

KSQL::close($connection);
?>

<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Alterar dados de membro - Mandacaru Bot</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@600;800&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../css/style.css">
  <link rel="stylesheet" href="../../css/auth.css">
  <link rel="icon" type="image/png" href="../../img/favicon.png">
  <link rel="apple-touch-icon" href="../../img/apple-touch-icon.png">
</head>
<body>
  <main class="login login--unico">
    <section class="login__painel" aria-labelledby="titulo-form">
      <div class="login__caixa">
        <a class="logo" href="../../index.php" aria-label="MandacaruBOT, voltar ao site">
          <img class="login__logo" src="../../img/LogoTipo.png" alt="MandacaruBOT">
        </a>

        <h2 id="titulo-form">Alterar dados de membro</h2>

        <form id="update_member_form" class="login__form" name="f_update_member" method="post" action="../../php/pages/update.php">
        <input type="hidden" name="form_type" value="mem">
        <input type="hidden" name="email" value="<?= $email ?>">
          <!--<div class="campo">
            <label for="f_email">Email do membro</label>
            <input type="text" id="f_email" name="f_email" maxlength="40" autocomplete="off" value="<?= $email ?>">
          </div>-->

          <div class="campo">
            <label for="f_name">Novo nome</label>
            <input type="text" id="f_name" name="f_name" maxlength="40" autocomplete="off" value="<?= $name ?>">
          </div>

          <div class="campo">
            <label for="f_check_in">Nova data de entrada</label>
            <input type="date" id="f_check_in" name="f_check_in" value="<?= $check_in ?>">
          </div>

          <div class="campo">
            <label for="f_check_out">Nova data de saída</label>
            <input type="date" id="f_check_out" name="f_check_out" value="<?= $check_out ?>">
          </div>

          <div class="campo">
            <label for="f_active">Situação</label>
            <select id="f_active" name="f_active">
              <option value="1">Ativo</option>
              <option value="0">Inativo (ex-membro)</option>
            </select>
          </div>

          <input class="botao botao--sol login__enviar" type="submit" name="f_btn_update_member" value="Salvar dados">
        </form>

        <a class="login__voltar" href="../../html/admin_area.html">Voltar para a área de administração</a>
      </div>
    </section>
  </main>
</body>
</html>
