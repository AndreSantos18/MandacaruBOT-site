<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

/** Conexão PDO única. Sempre use consultas preparadas (?), nunca concatene valores no SQL. */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    try {
        $pdo = new PDO(DB_DSN, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        error_log('Falha ao conectar no banco: ' . $e->getMessage());
        http_response_code(500);
        exit('Não foi possível conectar ao banco de dados. Verifique se o MySQL/MariaDB está ligado e se o banco foi importado.');
    }
    return $pdo;
}
