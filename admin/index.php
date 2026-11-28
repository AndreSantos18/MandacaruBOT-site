<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/artigos.php';

$u = exigir_papel('su', 'member');

// su vê tudo; member vê só as próprias notícias.
if (eh_admin($u)) {
    $artigos = db()->query('SELECT a.id, a.title, a.slug, a.published_on, a.author_id, x.name AS autor
                              FROM articles_tb a JOIN users_tb x ON x.id = a.author_id
                          ORDER BY a.id DESC')->fetchAll();
} else {
    $st = db()->prepare('SELECT a.id, a.title, a.slug, a.published_on, a.author_id, x.name AS autor
                           FROM articles_tb a JOIN users_tb x ON x.id = a.author_id
                          WHERE a.author_id = ? ORDER BY a.id DESC');
    $st->execute([$u['id']]);
    $artigos = $st->fetchAll();
}

$novas = eh_admin($u) ? (int)db()->query('SELECT COUNT(*) FROM visitas_tb WHERE respondida = 0')->fetchColumn() : 0;

cabecalho('Painel', '', false);
?>
    <section class="pagina conteudo">
      <div class="pagina__cab">
        <h1>Painel</h1>
        <div class="botoes">
          <a class="botao botao--sol" href="<?= e(url('admin/publicar.php')) ?>">Nova notícia</a>
<?php if (eh_admin($u)): ?>
          <a class="botao botao--contorno" href="<?= e(url('admin/visitas.php')) ?>">Visitas<?= $novas ? ' (' . $novas . ')' : '' ?></a>
          <a class="botao botao--contorno" href="<?= e(url('admin/usuarios.php')) ?>">Usuários</a>
<?php endif; ?>
        </div>
      </div>

      <div class="caixa">
        <?php mostrar_flash(); ?>
        <h2><?= eh_admin($u) ? 'Todas as notícias' : 'Minhas notícias' ?></h2>
<?php if ($artigos): ?>
        <div class="tabela-rolagem">
          <table class="tabela">
            <thead><tr><th>Título</th><th>Autor</th><th>Publicada em</th><th>Ações</th></tr></thead>
            <tbody>
<?php foreach ($artigos as $a): ?>
              <tr>
                <td><a href="<?= e(url('noticia.php?slug=' . rawurlencode($a['slug']))) ?>"><?= e($a['title']) ?></a></td>
                <td><?= e($a['autor']) ?></td>
                <td><?= $a['published_on'] ? e(data_curta($a['published_on'])) : 'rascunho' ?></td>
                <td>
                  <div class="botoes">
                    <a class="botao botao--contorno botao--pequeno" href="<?= e(url('admin/publicar.php?id=' . (int)$a['id'])) ?>">Editar</a>
                    <form method="post" action="<?= e(url('admin/excluir.php')) ?>" onsubmit="return confirm('Excluir esta notícia?');">
                      <?= csrf_campo() ?>
                      <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                      <button class="botao botao--perigo botao--pequeno" type="submit">Excluir</button>
                    </form>
                  </div>
                </td>
              </tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
<?php else: ?>
        <p class="vazio">Nenhuma notícia ainda. Clique em “Nova notícia” para começar.</p>
<?php endif; ?>
      </div>
    </section>
<?php rodape(); ?>
