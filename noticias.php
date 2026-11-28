<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/artigos.php';

$por_pagina = 9;
$total   = contar_publicados();
$paginas = max(1, (int)ceil($total / $por_pagina));
$pagina  = min($paginas, max(1, (int)filter_input(INPUT_GET, 'p', FILTER_VALIDATE_INT)));
$artigos = listar_publicados($por_pagina, ($pagina - 1) * $por_pagina);

cabecalho('Notícias', 'Todas as notícias do MandacaruBOT.');
?>
    <section class="secao noticias">
      <div class="conteudo">
        <header class="secao__cab">
          <h1>Notícias</h1>
          <p>Competições, eventos e bastidores do projeto.</p>
        </header>
        <div class="grade-noticias">
<?php foreach ($artigos as $a): ?>
          <?= card_noticia($a) ?>
<?php endforeach; ?>
<?php if (!$artigos): ?>
          <p>Nenhuma notícia publicada no momento.</p>
<?php endif; ?>
        </div>
<?php if ($paginas > 1): ?>
        <nav class="paginacao" aria-label="Páginas de notícias">
<?php if ($pagina > 1): ?>
          <a class="botao botao--contorno botao--pequeno" href="?p=<?= $pagina - 1 ?>">Anterior</a>
<?php endif; ?>
          <span>Página <?= $pagina ?> de <?= $paginas ?></span>
<?php if ($pagina < $paginas): ?>
          <a class="botao botao--contorno botao--pequeno" href="?p=<?= $pagina + 1 ?>">Próxima</a>
<?php endif; ?>
        </nav>
<?php endif; ?>
      </div>
    </section>
<?php rodape(); ?>
