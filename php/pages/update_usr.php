<?php

include "../utils/ksql.inc";

$val = $_POST["f_search"];

$database = "mandacaru_bot_website_db";
$table = "users_tb";
$connection = KSQL::connect("localhost", "root", "", $database);


if(KSQL::element_exists($connection, $table, "email", $val)) {
  $user_data = KSQL::get_element($connection, $table, "email", $val);

  $id = $user_data['id'];
  $name = $user_data['name'];
  $role = $user_data['role_id'];
  $email = $user_data['email'];
  $password = $user_data['passwd'];
}
else {
  echo "Usuário não encontrado";
  echo "</br></br><a href='../../html/admin_area.html'>Voltar para a área de administração</a>";
  die();
}

KSQL::close($connection);
?>



<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registro - Mandacaru Bot</title>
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

  <main class="login">

    <aside class="login__lado">
      <h1>Alterar dados</h1>
      <?php echo "<p>Alterar dados de usuário de email $email.</p>";?>
      <svg class="login__arte" viewBox="0 0 400 460" aria-hidden="true">
        <defs>
          <pattern id="zig" width="30" height="16" patternUnits="userSpaceOnUse"><path d="M0 16 15 2 30 16" fill="none" stroke="#0C2340" stroke-width="4"/></pattern>
        </defs>
        <circle cx="200" cy="200" r="104" fill="#FFBA35"/>
        <circle cx="200" cy="200" r="138" fill="none" stroke="#0C2340" stroke-width="20" stroke-dasharray="5 15"/>
        <g fill="none" stroke="#0C2340" stroke-width="30" stroke-linecap="round" stroke-linejoin="round">
          <path d="M200 120V400"/><path d="M200 300H125V225"/><path d="M200 260H275V180"/>
        </g>
        <g stroke="#fff" stroke-width="3" stroke-dasharray="3 9" stroke-linecap="round"><path d="M200 140V390M125 285V240M275 245V195"/></g>
        <g fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M125 210V170l-35-35H40M275 165v-30l30-30h55M200 105V60l40-40"/></g>
        <g stroke="#0C2340" stroke-width="3">
          <circle class="pad" cx="40" cy="135" r="9" fill="#31b804"/>
          <circle class="pad" cx="360" cy="105" r="9" fill="#FFBA35"/>
          <circle class="pad" cx="240" cy="20" r="9" fill="#31b804"/>
        </g>
        <rect x="20" y="414" width="360" height="16" fill="url(#zig)"/>
      </svg>
    </aside>

    <section class="login__painel" aria-labelledby="titulo-form">
      <div class="login__caixa">
        <!-- Para usar a sua logo: troque o conteúdo deste link por
             <img class="login__logo" src="../img/LogoTipo.png" alt="MandacaruBOT, voltar ao site"> -->
        <a class="logo" href="../index.php" aria-label="MandacaruBOT, voltar ao site">
          <img class="login__logo" src="../../img/LogoTipo.png" alt="MandacaruBOT">
        </a>

        <?php echo "<h2 id='titulo-form'>Alterar dados de $email</h2>";?>

        <form id="register_form" class="login__form" name="f_register" method="post" action="./update.php">
        <input type="hidden" name="form_type" value="usr">
        <input type="hidden" name="email" value="<?= $email ?>">

          <div class="campo">
            <label for="f_username">Nome de usuário</label>
            <input type="text" id="f_username" name="f_username" maxlength="50" autocomplete="off" value="<?= $name ?>">
          </div>

          <div class="campo">
            <label for="f_role_id">Papel de usuário</label>
            <select id="f_role_id" name="f_role_id" value="<?= (int)$role ?>">
              <option value="1">Administrador</option>
              <option value="2">Usuário</option>
            </select>
          </div>

          <div class="campo">
            <label for="f_password">Digite a nova senha</label>
            <div class="campo__senha">
              <input type="password" id="f_password" name="f_password" maxlength="50" autocomplete="new-password">
              <button type="button" data-ver-senha="f_password" aria-pressed="false">Mostrar</button>
            </div>
          </div>
          <!--<div class="campo">
            <label for="f_password">Redigite a nova senha</label>
            <div class="campo__senha">
              <input type="password" id="f_new_password" name="f_new_password" maxlength="50" autocomplete="new-password">
              <button type="button" data-ver-senha="f_new_password" aria-pressed="false">Mostrar</button>
            </div>
          </div>-->

          <input class="botao botao--sol login__enviar" type="submit" name="f_btn_update_user" value="Salvar dados">
        </form>

        <a class="login__voltar" href="../../html/admin_area.html">Voltar para a área de administração</a>
      </div>
    </section>
  </main>

  <script src="../../js/auth.js"></script>
</body>

</html>
