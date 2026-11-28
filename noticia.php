<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/artigos.php';

$slug = (string)($_GET['slug'] ?? '');
$a = $slug !== '' ? buscar_por_slug($slug) : null;
if ($a === null) {
    pagina_erro(404, 'Notícia não encontrada', 'Essa notícia não existe ou foi removida.');
}

cabecalho($a['title'], (string)$a['abstract']);
?>
    <article class="pagina conteudo artigo">
      <div class="artigo__meta">
        <span class="card__tag">Notícia</span>
        <time datetime="<?= e(substr((string)$a['published_on'], 0, 10)) ?>"><?= e(data_curta($a['published_on'])) ?></time>
        <span>por <?= e($a['autor']) ?></span>
      </div>
      <h1><?= e($a['title']) ?></h1>
<?php if ($a['abstract']): ?>
      <p class="artigo__resumo"><?= e($a['abstract']) ?></p>
<?php endif; ?>
<?php if ($a['img']): ?>
      <img class="artigo__imagem" src="<?= e(url($a['img'])) ?>" alt="<?= e($a['title']) ?>">
<?php endif; ?>
      <div class="artigo__texto">
        <?= paragrafos($a['content']) ?>
      </div>
      <a class="artigo__voltar" href="<?= e(url('noticias.php')) ?>">← Todas as notícias</a>
    </article>
<?php rodape(); ?>
