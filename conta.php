<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/layout.php';

$u = exigir_login();
$erros = [];

if (eh_post()) {
    csrf_validar();
    $atual = (string)($_POST['senha_atual'] ?? '');
    $nova  = (string)($_POST['senha_nova'] ?? '');
    $conf  = (string)($_POST['senha_conf'] ?? '');

    $st = db()->prepare('SELECT passwd FROM users_tb WHERE id = ?');
    $st->execute([$u['id']]);
    if (!password_verify($atual, (string)$st->fetchColumn())) {
        $erros[] = 'A senha atual está incorreta.';
    }
    $erros = array_merge($erros, validar_senha_nova($nova, $conf));

    if (!$erros) {
        db()->prepare('UPDATE users_tb SET passwd = ? WHERE id = ?')
            ->execute([password_hash($nova, PASSWORD_DEFAULT), $u['id']]);
        session_regenerate_id(true);
        flash('ok', 'Senha alterada com sucesso.');
        redirecionar('conta.php');
    }
}

cabecalho('Minha conta', '', false);
?>
    <section class="pagina conteudo">
      <div class="pagina__cab"><h1>Minha conta</h1></div>
      <div class="caixa caixa--estreita">
        <?php mostrar_flash(); lista_de_erros($erros); ?>
        <p><strong><?= e($u['name']) ?></strong><br><?= e($u['email']) ?> · papel: <?= e($u['papel']) ?></p>
        <h2 style="margin-top:1.5rem">Alterar senha</h2>
        <form class="formulario" method="post" action="<?= e(url('conta.php')) ?>">
          <?= csrf_campo() ?>
          <div class="campo"><label for="senha_atual">Senha atual</label>
            <input type="password" id="senha_atual" name="senha_atual" autocomplete="current-password" required></div>
          <div class="campo"><label for="senha_nova">Nova senha</label>
            <input type="password" id="senha_nova" name="senha_nova" minlength="8" maxlength="72" autocomplete="new-password" required>
            <span class="campo__dica">Mínimo de 8 caracteres.</span></div>
          <div class="campo"><label for="senha_conf">Repita a nova senha</label>
            <input type="password" id="senha_conf" name="senha_conf" minlength="8" maxlength="72" autocomplete="new-password" required></div>
          <button class="botao botao--sol" type="submit">Salvar senha</button>
        </form>
      </div>
    </section>
<?php rodape(); ?>
