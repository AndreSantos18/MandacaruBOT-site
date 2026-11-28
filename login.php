<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/layout.php';

if (usuario_atual() !== null) {
    redirecionar('index.php');
}

const MAX_TENTATIVAS = 5;
const BLOQUEIO_SEGUNDOS = 60;

$erros = [];
$email = '';

if (eh_post()) {
    csrf_validar();
    $email = trim((string)($_POST['f_email'] ?? ''));
    $senha = (string)($_POST['f_password'] ?? '');

    if (($_SESSION['bloqueio_ate'] ?? 0) > time()) {
        $erros[] = 'Muitas tentativas. Aguarde um minuto e tente de novo.';
    } else {
        $st = db()->prepare('SELECT u.id, u.passwd, r.name AS papel
                               FROM users_tb u JOIN roles_tb r ON r.id = u.role_id
                              WHERE u.email = ?');
        $st->execute([$email]);
        $u = $st->fetch();

        // Mesmo sem usuário, roda o password_verify para o tempo de resposta não revelar se o e-mail existe.
        $hash = $u['passwd'] ?? '$2y$10$Lku9/dgDEw.08Au23fXciujg5kjFbcsVVRXeIld7sw7h1unXVOtri';
        $ok = password_verify($senha, $hash) && $u;

        if ($ok) {
            if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
                db()->prepare('UPDATE users_tb SET passwd = ? WHERE id = ?')
                    ->execute([password_hash($senha, PASSWORD_DEFAULT), $u['id']]);
            }
            fazer_login((int)$u['id']);
            redirecionar(in_array($u['papel'], ['su', 'member'], true) ? 'admin/index.php' : 'index.php');
        }

        $_SESSION['tentativas'] = ($_SESSION['tentativas'] ?? 0) + 1;
        if ($_SESSION['tentativas'] >= MAX_TENTATIVAS) {
            $_SESSION['bloqueio_ate'] = time() + BLOQUEIO_SEGUNDOS;
            $_SESSION['tentativas'] = 0;
        }
        $erros[] = 'E-mail ou senha incorretos. Confira e tente de novo.';
    }
}

auth_inicio('Entrar', 'Entre no MandacaruBOT', 'Acesse sua conta para acompanhar e publicar as novidades do projeto.', 'Entrar');
lista_de_erros($erros);
?>
        <form class="login__form" method="post" action="<?= e(url('login.php')) ?>">
          <?= csrf_campo() ?>
          <div class="campo">
            <label for="f_email">E-mail</label>
            <input type="email" id="f_email" name="f_email" maxlength="100" autocomplete="username" required value="<?= e($email) ?>">
          </div>
          <div class="campo">
            <label for="f_password">Senha</label>
            <div class="campo__senha">
              <input type="password" id="f_password" name="f_password" maxlength="72" autocomplete="current-password" required>
              <button type="button" data-ver-senha="f_password" aria-pressed="false">Mostrar</button>
            </div>
          </div>
          <button class="botao botao--sol login__enviar" type="submit">Entrar</button>
        </form>
<?php auth_fim('<p class="login__alt">Ainda não tem conta? <a href="' . e(url('cadastro.php')) . '">Registrar-se</a></p>'); ?>
