<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/artigos.php';

$u = exigir_papel('su', 'member');

if (!eh_post()) {
    redirecionar('admin/index.php');
}
csrf_validar();

$artigo = buscar_por_id((int)($_POST['id'] ?? 0));
if ($artigo === null) {
    flash('erro', 'Notícia não encontrada.');
} elseif (!eh_admin($u) && (int)$artigo['author_id'] !== (int)$u['id']) {
    flash('erro', 'Você só pode excluir as suas próprias notícias.');
} else {
    db()->prepare('DELETE FROM articles_tb WHERE id = ?')->execute([$artigo['id']]);
    apagar_imagem($artigo['img']);
    flash('ok', 'Notícia excluída.');
}
redirecionar('admin/index.php');
