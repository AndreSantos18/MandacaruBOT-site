<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/funcoes.php';

const CORES_CARTAO = ['azul' => 'Azul', 'sol' => 'Amarelo', 'verde' => 'Verde'];

function listar_publicados(int $limite, int $deslocamento = 0, bool $so_com_imagem = false): array
{
    $sql = 'SELECT a.id, a.title, a.slug, a.abstract, a.img, a.cor, a.published_on, u.name AS autor
              FROM articles_tb a JOIN users_tb u ON u.id = a.author_id
             WHERE a.published_on IS NOT NULL'
         . ($so_com_imagem ? " AND a.img IS NOT NULL AND a.img <> ''" : '')
         . ' ORDER BY a.published_on DESC, a.id DESC LIMIT ' . (int)$limite . ' OFFSET ' . (int)$deslocamento;
    return db()->query($sql)->fetchAll();
}

function contar_publicados(): int
{
    return (int)db()->query('SELECT COUNT(*) FROM articles_tb WHERE published_on IS NOT NULL')->fetchColumn();
}

function buscar_por_slug(string $slug): ?array
{
    $st = db()->prepare('SELECT a.*, u.name AS autor
                           FROM articles_tb a JOIN users_tb u ON u.id = a.author_id
                          WHERE a.slug = ? AND a.published_on IS NOT NULL');
    $st->execute([$slug]);
    return $st->fetch() ?: null;
}

function buscar_por_id(int $id): ?array
{
    $st = db()->prepare('SELECT * FROM articles_tb WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

/** Gera um slug que ainda não existe (acrescenta -2, -3...). */
function slug_unico(string $titulo, ?int $ignorar_id = null): string
{
    $base = slugify($titulo);
    $slug = $base;
    $n = 2;
    $st = db()->prepare('SELECT COUNT(*) FROM articles_tb WHERE slug = ? AND id <> ?');
    while (true) {
        $st->execute([$slug, $ignorar_id ?? 0]);
        if ((int)$st->fetchColumn() === 0) {
            return $slug;
        }
        $slug = $base . '-' . $n++;
    }
}

/**
 * Valida e guarda uma imagem enviada. Retorna o caminho relativo (uploads/xxx.jpg)
 * ou null se nenhum arquivo foi enviado. Lança RuntimeException com mensagem amigável.
 */
function salvar_imagem(array $arquivo): ?string
{
    $erro = $arquivo['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($erro === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($erro !== UPLOAD_ERR_OK) {
        throw new RuntimeException($erro === UPLOAD_ERR_INI_SIZE || $erro === UPLOAD_ERR_FORM_SIZE
            ? 'A imagem é maior que o limite permitido.' : 'Não foi possível enviar a imagem.');
    }
    if (!is_uploaded_file($arquivo['tmp_name'])) {
        throw new RuntimeException('Envio de imagem inválido.');
    }
    if ($arquivo['size'] > UPLOAD_MAX_BYTES) {
        throw new RuntimeException('A imagem deve ter no máximo ' . (UPLOAD_MAX_BYTES / 1048576) . ' MB.');
    }
    // O tipo é conferido pelo conteúdo do arquivo, não pelo nome nem pelo que o navegador diz.
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($arquivo['tmp_name']);
    $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($permitidos[$mime]) || @getimagesize($arquivo['tmp_name']) === false) {
        throw new RuntimeException('Envie uma imagem JPG, PNG ou WebP.');
    }
    $nome = bin2hex(random_bytes(12)) . '.' . $permitidos[$mime];
    $pasta = RAIZ . '/uploads';
    if (!is_dir($pasta) && !mkdir($pasta, 0755, true)) {
        throw new RuntimeException('Pasta de envio indisponível.');
    }
    if (!move_uploaded_file($arquivo['tmp_name'], $pasta . '/' . $nome)) {
        throw new RuntimeException('Não foi possível salvar a imagem no servidor.');
    }
    return 'uploads/' . $nome;
}

/** Apaga do disco só arquivos enviados pelo painel (uploads/), nunca as imagens do site. */
function apagar_imagem(?string $caminho): void
{
    if ($caminho && preg_match('#^uploads/[a-f0-9]{24}\.(jpg|png|webp)$#', $caminho)) {
        $arq = RAIZ . '/' . $caminho;
        if (is_file($arq)) {
            @unlink($arq);
        }
    }
}

/** HTML de um cartão de notícia (usado na home e em noticias.php). */
function card_noticia(array $a, bool $destaque = false): string
{
    $cor  = isset(CORES_CARTAO[$a['cor'] ?? '']) ? $a['cor'] : 'azul';
    $link = e(url('noticia.php?slug=' . rawurlencode($a['slug'])));
    $midia = '';
    if (!empty($a['img'])) {
        $midia .= '<img src="' . e(url($a['img'])) . '" alt="' . e($a['title']) . '" loading="lazy">';
    }
    $midia .= '<time datetime="' . e(substr((string)$a['published_on'], 0, 10)) . '">' . e(data_curta($a['published_on'])) . '</time>';
    return '<article class="card' . ($destaque ? ' card--destaque' : '') . '">'
        . '<div class="card__midia card__midia--' . $cor . '">' . $midia . '</div>'
        . '<div class="card__corpo"><span class="card__tag">Notícia</span>'
        . '<h3><a href="' . $link . '">' . e($a['title']) . '</a></h3>'
        . '<p>' . e($a['abstract']) . '</p>'
        . '<a class="card__link" href="' . $link . '">Ler notícia completa</a></div></article>' . "\n";
}
