<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';

// Só sai por POST com token: um link ou imagem de outro site não consegue deslogar o usuário.
if (eh_post()) {
    csrf_validar();
    fazer_logout();
}
redirecionar('index.php');
