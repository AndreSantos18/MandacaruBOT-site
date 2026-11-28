<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/layout.php';

if (usuario_atual() !== null) {
    redirecionar('index.php');
}

$erros = [];
$nome = $email = '';

if (eh_post()) {
    csrf_validar();
    $nome   = trim((string)($_POST['f_username'] ?? ''));
    $email  = trim((string)($_POST['f_email'] ?? ''));
    $senha  = (string)($_POST['f_password'] ?? '');
    $conf   = (string)($_POST['f_password2'] ?? '');

    if ($nome === '' || mb_strlen($nome) > 50) {
        $erros[] = 'Informe seu nome (até 50 caracteres).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $erros[] = 'Informe um e-mail válido.';
    }
    $erros = array_merge($erros, validar_senha_nova($senha, $conf));

    if (!$erros) {
        $papel = id_do_papel('user');   // quem se cadastra sozinho nunca ganha permissão de publicar
        try {
            db()->prepare('INSERT INTO users_tb (name, role_id, email, passwd) VALUES (?, ?, ?, ?)')
                ->execute([$nome, $papel, $email, password_hash($senha, PASSWORD_DEFAULT)]);
            flash('ok', 'Conta criada! Agora é só entrar.');
            redirecionar('login.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                $erros[] = 'Já existe uma conta com esse e-mail.';
            } else {
                error_log($ex->getMessage());
                $erros[] = 'Não foi possível criar a conta agora. Tente novamente.';
            }
        }
    }
}

auth_inicio('Criar conta', 'Faça parte do MandacaruBOT', 'Crie sua conta para acompanhar o projeto. Publicar notícias exige permissão da equipe.', 'Criar conta');
lista_de_erros($erros);
?>
        <form class="login__form" method="post" action="<?= e(url('cadastro.php')) ?>">
          <?= csrf_campo() ?>
          <div class="campo">
            <label for="f_username">Nome</label>
            <input type="text" id="f_username" name="f_username" maxlength="50" autocomplete="name" required value="<?= e($nome) ?>">
          </div>
          <div class="campo">
            <label for="f_email">E-mail</label>
            <input type="email" id="f_email" name="f_email" maxlength="100" autocomplete="email" required value="<?= e($email) ?>">
          </div>
          <div class="campo">
            <label for="f_password">Senha</label>
            <div class="campo__senha">
              <input type="password" id="f_password" name="f_password" minlength="8" maxlength="72" autocomplete="new-password" required>
              <button type="button" data-ver-senha="f_password" aria-pressed="false">Mostrar</button>
            </div>
            <span class="campo__dica">Mínimo de 8 caracteres.</span>
          </div>
          <div class="campo">
            <label for="f_password2">Repita a senha</label>
            <input type="password" id="f_password2" name="f_password2" minlength="8" maxlength="72" autocomplete="new-password" required>
          </div>
          <button class="botao botao--sol login__enviar" type="submit">Criar conta</button>
        </form>
<?php auth_fim('<p class="login__alt">Já tem conta? <a href="' . e(url('login.php')) . '">Entrar</a></p>'); ?>
