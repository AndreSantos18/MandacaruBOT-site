<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/layout.php';

$u = exigir_papel('su');   // os pedidos têm dados pessoais: só o administrador vê

if (eh_post()) {
    csrf_validar();
    $id = (int)($_POST['id'] ?? 0);
    $acao = (string)($_POST['acao'] ?? '');
    if ($acao === 'respondida') {
        db()->prepare('UPDATE visitas_tb SET respondida = 1 WHERE id = ?')->execute([$id]);
        flash('ok', 'Pedido marcado como respondido.');
    } elseif ($acao === 'excluir') {
        db()->prepare('DELETE FROM visitas_tb WHERE id = ?')->execute([$id]);
        flash('ok', 'Pedido excluído.');
    }
    redirecionar('admin/visitas.php');
}

$pedidos = db()->query('SELECT * FROM visitas_tb ORDER BY respondida ASC, id DESC')->fetchAll();

cabecalho('Pedidos de visita', '', false);
?>
    <section class="pagina conteudo">
      <div class="pagina__cab">
        <h1>Pedidos de visita</h1>
        <a class="botao botao--contorno" href="<?= e(url('admin/index.php')) ?>">Voltar ao painel</a>
      </div>
      <div class="caixa">
        <?php mostrar_flash(); ?>
<?php if (!$pedidos): ?>
        <p class="vazio">Nenhum pedido ainda.</p>
<?php endif; ?>
<?php foreach ($pedidos as $p): ?>
        <article class="pedido">
          <h2><?= e($p['escola']) ?> <span class="etiqueta<?= $p['respondida'] ? ' etiqueta--ok' : '' ?>"><?= $p['respondida'] ? 'respondido' : 'novo' ?></span><?php if (!$p['email_enviado']): ?> <span class="etiqueta" title="O aviso por e-mail não foi enviado. O pedido está salvo aqui.">e-mail não enviado</span><?php endif; ?></h2>
          <dl>
            <dt>Responsável</dt><dd><?= e($p['responsavel']) ?></dd>
            <dt>Cidade</dt><dd><?= e($p['cidade']) ?></dd>
            <dt>E-mail</dt><dd><a href="mailto:<?= e($p['email']) ?>"><?= e($p['email']) ?></a></dd>
<?php if ($p['telefone']): ?>            <dt>Telefone</dt><dd><?= e($p['telefone']) ?></dd>
<?php endif; ?>
<?php if ($p['alunos']): ?>            <dt>Alunos</dt><dd><?= (int)$p['alunos'] ?></dd>
<?php endif; ?>
<?php if ($p['data_sugerida']): ?>            <dt>Data sugerida</dt><dd><?= e(data_curta($p['data_sugerida'])) ?></dd>
<?php endif; ?>
            <dt>Recebido em</dt><dd><?= e(data_curta($p['created_on'])) ?></dd>
<?php if ($p['mensagem']): ?>            <dt>Mensagem</dt><dd><?= nl2br(e($p['mensagem'])) ?></dd>
<?php endif; ?>
          </dl>
          <div class="botoes">
<?php if (!$p['respondida']): ?>
            <form method="post" action="<?= e(url('admin/visitas.php')) ?>"><?= csrf_campo() ?>
              <input type="hidden" name="acao" value="respondida"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
              <button class="botao botao--contorno botao--pequeno" type="submit">Marcar como respondido</button></form>
<?php endif; ?>
            <form method="post" action="<?= e(url('admin/visitas.php')) ?>" onsubmit="return confirm('Excluir este pedido?');"><?= csrf_campo() ?>
              <input type="hidden" name="acao" value="excluir"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
              <button class="botao botao--perigo botao--pequeno" type="submit">Excluir</button></form>
          </div>
        </article>
<?php endforeach; ?>
      </div>
    </section>
<?php rodape(); ?>
