<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/artigos.php';

$u = exigir_papel('su', 'member');

$id = (int)filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$artigo = null;
if ($id > 0) {
    $artigo = buscar_por_id($id);
    if ($artigo === null) {
        pagina_erro(404, 'Notícia não encontrada', 'Não existe notícia com esse código.');
    }
    // member só edita o que é seu; su edita tudo.
    if (!eh_admin($u) && (int)$artigo['author_id'] !== (int)$u['id']) {
        pagina_erro(403, 'Acesso negado', 'Você só pode editar as suas próprias notícias.');
    }
}

$erros = [];
$titulo   = $artigo['title']    ?? '';
$resumo   = $artigo['abstract'] ?? '';
$conteudo = $artigo['content']  ?? '';
$cor      = $artigo['cor']      ?? 'azul';

if (eh_post()) {
    csrf_validar();
    $titulo   = trim((string)($_POST['f_title'] ?? ''));
    $resumo   = trim((string)($_POST['f_abstract'] ?? ''));
    $conteudo = trim((string)($_POST['f_content'] ?? ''));
    $cor      = (string)($_POST['f_cor'] ?? 'azul');
    if (!isset(CORES_CARTAO[$cor])) {
        $cor = 'azul';
    }

    if ($titulo === '' || mb_strlen($titulo) > 255) {
        $erros[] = 'Informe um título de até 255 caracteres.';
    }
    if (mb_strlen($resumo) > 500) {
        $erros[] = 'O resumo pode ter no máximo 500 caracteres.';
    }
    if ($conteudo === '') {
        $erros[] = 'Escreva o conteúdo da notícia.';
    }

    $nova_img = null;
    if (!$erros) {
        try {
            $nova_img = salvar_imagem($_FILES['f_img'] ?? []);
        } catch (RuntimeException $ex) {
            $erros[] = $ex->getMessage();
        }
    }

    if (!$erros) {
        if ($artigo === null) {
            $st = db()->prepare('INSERT INTO articles_tb (title, author_id, slug, abstract, content, img, cor, published_on)
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $st->execute([$titulo, $u['id'], slug_unico($titulo), $resumo, $conteudo, $nova_img, $cor, date('Y-m-d H:i:s')]);
            flash('ok', 'Notícia publicada!');
        } else {
            $img = $artigo['img'];
            if ($nova_img !== null) {
                apagar_imagem($img);
                $img = $nova_img;
            } elseif (!empty($_POST['remover_img'])) {
                apagar_imagem($img);
                $img = null;
            }
            $st = db()->prepare('UPDATE articles_tb SET title = ?, abstract = ?, content = ?, img = ?, cor = ? WHERE id = ?');
            $st->execute([$titulo, $resumo, $conteudo, $img, $cor, $artigo['id']]);
            flash('ok', 'Notícia atualizada!');
        }
        redirecionar('admin/index.php');
    }
}

cabecalho($artigo ? 'Editar notícia' : 'Nova notícia', '', false);
?>
    <section class="pagina conteudo">
      <div class="pagina__cab">
        <h1><?= $artigo ? 'Editar notícia' : 'Nova notícia' ?></h1>
        <a class="botao botao--contorno" href="<?= e(url('admin/index.php')) ?>">Voltar ao painel</a>
      </div>
      <div class="caixa caixa--estreita">
        <?php lista_de_erros($erros); ?>
        <form class="formulario" method="post" enctype="multipart/form-data" action="<?= e(url('admin/publicar.php' . ($artigo ? '?id=' . (int)$artigo['id'] : ''))) ?>">
          <?= csrf_campo() ?>
          <div class="campo"><label for="f_title">Título</label>
            <input type="text" id="f_title" name="f_title" maxlength="255" required value="<?= e($titulo) ?>"></div>
          <div class="campo"><label for="f_abstract">Resumo</label>
            <textarea id="f_abstract" name="f_abstract" maxlength="500" rows="3"><?= e($resumo) ?></textarea>
            <span class="campo__dica">Aparece no cartão da página inicial (até 500 caracteres).</span></div>
          <div class="campo"><label for="f_content">Conteúdo</label>
            <textarea id="f_content" name="f_content" rows="12" required><?= e($conteudo) ?></textarea>
            <span class="campo__dica">Deixe uma linha em branco para separar os parágrafos.</span></div>
<?php if ($artigo && $artigo['img']): ?>
          <div class="campo"><span>Imagem atual</span>
            <img class="previa" src="<?= e(url($artigo['img'])) ?>" alt="Imagem atual da notícia">
            <label class="check"><input type="checkbox" name="remover_img" value="1"> Remover imagem</label></div>
<?php endif; ?>
          <div class="campo"><label for="f_img"><?= $artigo ? 'Trocar imagem' : 'Imagem (opcional)' ?></label>
            <input type="file" id="f_img" name="f_img" accept="image/jpeg,image/png,image/webp">
            <span class="campo__dica">JPG, PNG ou WebP, até 3 MB.</span></div>
          <fieldset class="campo cores">
            <legend>Cor do fundo do cartão</legend>
            <div class="cores__lista">
<?php foreach (CORES_CARTAO as $chave => $rotulo): ?>
              <label class="cor cor--<?= e($chave) ?>"><input type="radio" name="f_cor" value="<?= e($chave) ?>"<?= $cor === $chave ? ' checked' : '' ?>><span><?= e($rotulo) ?></span></label>
<?php endforeach; ?>
            </div>
            <span class="campo__dica">Usada no cartão da página inicial quando a notícia não tem imagem.</span>
          </fieldset>
          <button class="botao botao--sol" type="submit"><?= $artigo ? 'Salvar alterações' : 'Publicar' ?></button>
        </form>
      </div>
    </section>
<?php rodape(); ?>
