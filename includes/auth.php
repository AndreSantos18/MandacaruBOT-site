<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/funcoes.php';

function iniciar_sessao(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_name('mandacarubot');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => BASE_URL,
        'secure'   => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
iniciar_sessao();

/** Usuário logado (lido do banco a cada requisição, então mudança de papel ou exclusão valem na hora). */
function usuario_atual(): ?array
{
    static $cache = false;
    if ($cache !== false) {
        return $cache;
    }
    $cache = null;
    if (!empty($_SESSION['uid'])) {
        $st = db()->prepare('SELECT u.id, u.name, u.email, r.name AS papel
                               FROM users_tb u JOIN roles_tb r ON r.id = u.role_id
                              WHERE u.id = ?');
        $st->execute([(int)$_SESSION['uid']]);
        $cache = $st->fetch() ?: null;
        if ($cache === null) {
            unset($_SESSION['uid']);
        }
    }
    return $cache;
}

function pode_publicar(?array $u): bool
{
    return $u !== null && in_array($u['papel'], ['su', 'member'], true);
}

function eh_admin(?array $u): bool
{
    return $u !== null && $u['papel'] === 'su';
}

function exigir_login(): array
{
    $u = usuario_atual();
    if ($u === null) {
        flash('erro', 'Entre na sua conta para continuar.');
        redirecionar('login.php');
    }
    return $u;
}

/** Interrompe com erro 403 se o usuário não tiver um dos papéis. */
function exigir_papel(string ...$papeis): array
{
    $u = exigir_login();
    if (!in_array($u['papel'], $papeis, true)) {
        require_once __DIR__ . '/layout.php';
        pagina_erro(403, 'Acesso negado', 'Você não tem permissão para ver esta página.');
    }
    return $u;
}

function fazer_login(int $id): void
{
    session_regenerate_id(true);   // evita fixação de sessão
    $_SESSION['uid'] = $id;
    unset($_SESSION['tentativas'], $_SESSION['bloqueio_ate']);
}

function fazer_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => $p['path'], 'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Lax']);
    }
    session_destroy();
}

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/** Chame no início de todo POST. */
function csrf_validar(): void
{
    $enviado = $_POST['csrf'] ?? '';
    if (!is_string($enviado) || !hash_equals(csrf_token(), $enviado)) {
        http_response_code(400);
        exit('Requisição inválida (token de segurança ausente ou vencido). Volte e tente de novo.');
    }
}

function eh_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

/** Valida e-mail/senha. Retorna lista de erros (vazia = tudo certo). */
function validar_senha_nova(string $senha, string $confirma): array
{
    $erros = [];
    if (strlen($senha) < 8) {
        $erros[] = 'A senha precisa ter pelo menos 8 caracteres.';
    }
    if (strlen($senha) > 72) {
        $erros[] = 'A senha pode ter no máximo 72 caracteres.';
    }
    if ($senha !== $confirma) {
        $erros[] = 'A confirmação da senha não confere.';
    }
    return $erros;
}

function id_do_papel(string $nome): ?int
{
    $st = db()->prepare('SELECT id FROM roles_tb WHERE name = ?');
    $st->execute([$nome]);
    $id = $st->fetchColumn();
    return $id === false ? null : (int)$id;
}
