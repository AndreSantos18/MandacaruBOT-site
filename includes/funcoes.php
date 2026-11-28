<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

/** Escapa texto para HTML (proteção contra XSS). Use em TODA saída vinda do banco ou do usuário. */
function e(?string $texto): string
{
    return htmlspecialchars((string)$texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Monta um endereço a partir da raiz do site: url('admin/index.php'). */
function url(string $caminho = ''): string
{
    return BASE_URL . ltrim($caminho, '/');
}

function redirecionar(string $caminho): never
{
    header('Location: ' . url($caminho));
    exit;
}

function data_curta(?string $data): string
{
    if (!$data) {
        return '';
    }
    $meses = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
    $t = strtotime($data);
    return $t ? date('d', $t) . ' ' . $meses[(int)date('n', $t) - 1] . ' ' . date('Y', $t) : '';
}

/** Transforma o texto digitado em parágrafos (quebra dupla de linha = novo parágrafo). */
function paragrafos(?string $texto): string
{
    $texto = str_replace("\r\n", "\n", (string)$texto);
    $saida = '';
    foreach (preg_split("/\n{2,}/", trim($texto)) as $p) {
        if (trim($p) !== '') {
            $saida .= '<p>' . nl2br(e(trim($p))) . "</p>\n";
        }
    }
    return $saida;
}

function slugify(string $texto): string
{
    $t = $texto;
    if (function_exists('iconv')) {
        $conv = @iconv('UTF-8', 'ASCII//TRANSLIT', $t);
        if ($conv !== false) {
            $t = $conv;
        }
    }
    $t = strtolower($t);
    $t = preg_replace('/[^a-z0-9]+/', '-', $t) ?? '';
    $t = trim($t, '-');
    return substr($t !== '' ? $t : 'noticia', 0, 80);
}

/** Mensagens que sobrevivem a um redirecionamento. */
function flash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'msg' => $mensagem];
}

function mostrar_flash(): void
{
    foreach ($_SESSION['flash'] ?? [] as $f) {
        $classe = $f['tipo'] === 'ok' ? 'aviso--ok' : 'aviso--erro';
        echo '<p class="aviso ' . $classe . '" role="' . ($f['tipo'] === 'ok' ? 'status' : 'alert') . '">' . e($f['msg']) . "</p>\n";
    }
    unset($_SESSION['flash']);
}

/** Logo: 'branca' (cabeçalho), 'horizontal' (rodapé) ou 'azul' (login). Sem o arquivo em img/, mostra o cacto em SVG com o nome. */
function logo(string $variante = 'branca', string $href = 'index.php'): string
{
    $arquivo = ['branca' => 'img/LogoTipoWhite.png', 'horizontal' => 'img/LogoTipoHorizontal.png'][$variante] ?? 'img/LogoTipo.png';
    $classe  = ['branca' => 'logo_mandacaru', 'horizontal' => 'logo_horizontal'][$variante] ?? 'login__logo';
    if (is_file(RAIZ . '/' . $arquivo)) {
        $miolo = '<img class="' . $classe . '" src="' . e(url($arquivo)) . '" alt="MandacaruBOT, página inicial">';
    } else {
        $miolo = '<svg class="icone logo__icone"><use href="#i-cacto"/></svg><span>Mandacaru<b>BOT</b></span>';
    }
    return '<a class="logo" href="' . e(url($href)) . '" aria-label="MandacaruBOT, página inicial">' . $miolo . '</a>';
}
