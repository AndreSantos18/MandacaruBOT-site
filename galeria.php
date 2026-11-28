<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/artigos.php';

$fotos = listar_publicados(60, 0, true);

cabecalho('Galeria', 'Fotos das atividades do MandacaruBOT.');
?>
    <section class="secao">
      <div class="conteudo">
        <header class="secao__cab">
          <h1>Galeria</h1>
          <p>Imagens das notícias publicadas. Clique para ler a matéria.</p>
        </header>
<?php if ($fotos): ?>
        <div class="grade-galeria">
<?php foreach ($fotos as $f): ?>
          <a class="foto" href="<?= e(url('noticia.php?slug=' . rawurlencode($f['slug']))) ?>">
            <img src="<?= e(url($f['img'])) ?>" alt="<?= e($f['title']) ?>" loading="lazy">
            <span><?= e($f['title']) ?></span>
          </a>
<?php endforeach; ?>
        </div>
<?php else: ?>
        <p class="vazio">Ainda não há fotos publicadas.</p>
<?php endif; ?>
      </div>
    </section>
<?php rodape(); ?>
