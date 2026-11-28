<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/layout.php';

$u = exigir_papel('su');   // só administrador gerencia usuários
$erros = [];
$nome = $email = '';
$papeis = db()->query('SELECT id, name FROM roles_tb ORDER BY id')->fetchAll();
$validos = array_column($papeis, 'id');

if (eh_post()) {
    csrf_validar();
    $acao = (string)($_POST['acao'] ?? '');

    if ($acao === 'criar') {
        $nome  = trim((string)($_POST['f_username'] ?? ''));
        $email = trim((string)($_POST['f_email'] ?? ''));
        $senha = (string)($_POST['f_password'] ?? '');
        $papel = (int)($_POST['f_role_id'] ?? 0);

        if ($nome === '' || mb_strlen($nome) > 50) { $erros[] = 'Informe o nome (até 50 caracteres).'; }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) { $erros[] = 'Informe um e-mail válido.'; }
        if (!in_array($papel, array_map('intval', $validos), true)) { $erros[] = 'Escolha um papel válido.'; }
        $erros = array_merge($erros, validar_senha_nova($senha, $senha));

        if (!$erros) {
            try {
                db()->prepare('INSERT INTO users_tb (name, role_id, email, passwd) VALUES (?, ?, ?, ?)')
                    ->execute([$nome, $papel, $email, password_hash($senha, PASSWORD_DEFAULT)]);
                flash('ok', 'Usuário criado.');
                redirecionar('admin/usuarios.php');
            } catch (PDOException $ex) {
                $erros[] = $ex->getCode() === '23000' ? 'Já existe uma conta com esse e-mail.' : 'Não foi possível criar o usuário.';
                if ($ex->getCode() !== '23000') { error_log($ex->getMessage()); }
            }
        }
    } elseif ($acao === 'papel' || $acao === 'excluir') {
        $alvo = (int)($_POST['id'] ?? 0);
        if ($alvo === (int)$u['id']) {
            flash('erro', 'Você não pode alterar ou excluir a sua própria conta por aqui.');
        } elseif ($acao === 'papel') {
            $papel = (int)($_POST['f_role_id'] ?? 0);
            if (in_array($papel, array_map('intval', $validos), true)) {
                db()->prepare('UPDATE users_tb SET role_id = ? WHERE id = ?')->execute([$papel, $alvo]);
                flash('ok', 'Papel atualizado.');
            } else {
                flash('erro', 'Papel inválido.');
            }
        } else {
            try {
                db()->prepare('DELETE FROM users_tb WHERE id = ?')->execute([$alvo]);
                flash('ok', 'Usuário excluído.');
            } catch (PDOException $ex) {
                flash('erro', 'Esse usuário tem notícias publicadas e não pode ser excluído. Mude o papel dele para “user”.');
            }
        }
        redirecionar('admin/usuarios.php');
    }
}

$usuarios = db()->query('SELECT u.id, u.name, u.email, u.role_id FROM users_tb u ORDER BY u.id')->fetchAll();
$rotulo = ['su' => 'su (administrador)', 'member' => 'member (equipe)', 'user' => 'user (conta comum)'];

cabecalho('Usuários', '', false);
?>
    <section class="pagina conteudo">
      <div class="pagina__cab">
        <h1>Usuários</h1>
        <a class="botao botao--contorno" href="<?= e(url('admin/index.php')) ?>">Voltar ao painel</a>
      </div>

      <div class="caixa">
        <?php mostrar_flash(); lista_de_erros($erros); ?>
        <h2>Contas cadastradas</h2>
        <div class="tabela-rolagem">
          <table class="tabela">
            <thead><tr><th>Nome</th><th>E-mail</th><th>Papel</th><th>Ações</th></tr></thead>
            <tbody>
<?php foreach ($usuarios as $x): ?>
              <tr>
                <td><?= e($x['name']) ?></td>
                <td><?= e($x['email']) ?></td>
<?php if ((int)$x['id'] === (int)$u['id']): ?>
                <td colspan="2">você (administrador)</td>
<?php else: ?>
                <td>
                  <form class="botoes" method="post" action="<?= e(url('admin/usuarios.php')) ?>">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="acao" value="papel">
                    <input type="hidden" name="id" value="<?= (int)$x['id'] ?>">
                    <select name="f_role_id" aria-label="Papel de <?= e($x['name']) ?>">
<?php foreach ($papeis as $p): ?>
                      <option value="<?= (int)$p['id'] ?>"<?= (int)$p['id'] === (int)$x['role_id'] ? ' selected' : '' ?>><?= e($rotulo[$p['name']] ?? $p['name']) ?></option>
<?php endforeach; ?>
                    </select>
                    <button class="botao botao--contorno botao--pequeno" type="submit">Salvar</button>
                  </form>
                </td>
                <td>
                  <form method="post" action="<?= e(url('admin/usuarios.php')) ?>" onsubmit="return confirm('Excluir este usuário?');">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="acao" value="excluir">
                    <input type="hidden" name="id" value="<?= (int)$x['id'] ?>">
                    <button class="botao botao--perigo botao--pequeno" type="submit">Excluir</button>
                  </form>
                </td>
<?php endif; ?>
              </tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="caixa caixa--estreita">
        <h2>Criar usuário</h2>
        <form class="formulario" method="post" action="<?= e(url('admin/usuarios.php')) ?>">
          <?= csrf_campo() ?>
          <input type="hidden" name="acao" value="criar">
          <div class="campo"><label for="f_username">Nome</label>
            <input type="text" id="f_username" name="f_username" maxlength="50" required value="<?= e($nome) ?>"></div>
          <div class="campo"><label for="f_email">E-mail</label>
            <input type="email" id="f_email" name="f_email" maxlength="100" required value="<?= e($email) ?>"></div>
          <div class="campo"><label for="f_password">Senha inicial</label>
            <input type="password" id="f_password" name="f_password" minlength="8" maxlength="72" autocomplete="new-password" required>
            <span class="campo__dica">Mínimo de 8 caracteres. A pessoa pode trocar depois em “Minha conta”.</span></div>
          <div class="campo"><label for="f_role_id">Papel</label>
            <select id="f_role_id" name="f_role_id">
<?php foreach ($papeis as $p): ?>
              <option value="<?= (int)$p['id'] ?>"<?= $p['name'] === 'member' ? ' selected' : '' ?>><?= e($rotulo[$p['name']] ?? $p['name']) ?></option>
<?php endforeach; ?>
            </select></div>
          <button class="botao botao--sol" type="submit">Criar usuário</button>
        </form>
      </div>
    </section>
<?php rodape(); ?>
