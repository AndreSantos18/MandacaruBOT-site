<?php
declare(strict_types=1);

/*
 * Configuração geral.
 * Para mudar usuário/senha do banco SEM mexer neste arquivo, crie
 * includes/config.local.php (não vai para o Git) com, por exemplo:
 *
 *   <?php
 *   define('DB_USER', 'mandacaru');
 *   define('DB_PASS', 'sua-senha-aqui');
 */
define('RAIZ', dirname(__DIR__));

$local = __DIR__ . '/config.local.php';
if (is_file($local)) {
    require $local;
}

defined('DB_HOST') || define('DB_HOST', 'localhost');
defined('DB_NAME') || define('DB_NAME', 'mandacaru_bot_website_db');
defined('DB_USER') || define('DB_USER', 'root');   // padrão do XAMPP
defined('DB_PASS') || define('DB_PASS', '');       // padrão do XAMPP
defined('DB_DSN')  || define('DB_DSN', 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4');

// E-mail dos pedidos de visita (SMTP). Só envia se MAIL_USER e MAIL_PASS estiverem definidos
// em includes/config.local.php. Veja o README, seção "E-mail".
defined('MAIL_TO')     || define('MAIL_TO', 'contatomandacarubot@gmail.com');  // quem recebe os pedidos
defined('MAIL_HOST')   || define('MAIL_HOST', 'smtp.gmail.com');
defined('MAIL_PORT')   || define('MAIL_PORT', 587);
defined('MAIL_SECURE') || define('MAIL_SECURE', 'tls');  // 'tls' (porta 587), 'ssl' (465) ou '' (sem criptografia, só para testes locais)
defined('MAIL_USER')   || define('MAIL_USER', '');       // conta que ENVIA (normalmente o próprio Gmail)
defined('MAIL_PASS')   || define('MAIL_PASS', '');       // senha de app do Gmail (nunca a senha normal)

// Envio de imagens
defined('UPLOAD_MAX_BYTES') || define('UPLOAD_MAX_BYTES', 3 * 1024 * 1024);

// Endereço do site a partir da raiz do servidor (ex.: "/sites-ia/" no XAMPP, "/" no servidor final).
// É calculado sozinho; só defina em config.local.php se der problema.
if (!defined('BASE_URL')) {
    $doc  = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $raiz = realpath(RAIZ);
    $base = '/';
    if ($doc !== false && $raiz !== false && strpos($raiz, $doc) === 0) {
        $base = '/' . trim(str_replace('\\', '/', substr($raiz, strlen($doc))), '/');
        $base = ($base === '/') ? '/' : $base . '/';
    }
    define('BASE_URL', $base);
}

date_default_timezone_set('America/Fortaleza');
