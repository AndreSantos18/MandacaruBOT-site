<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';

const FONTES = 'https://fonts.googleapis.com/css2?family=League+Spartan:wght@600;800&family=Montserrat:wght@400;500;600&display=swap';

function sprite_icones(): string
{
    return <<<'SVG'
  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="i-cacto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22V4M12 16H6V9M12 13h6V7"/></symbol>
    <symbol id="i-instagram" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/></symbol>
    <symbol id="i-youtube" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22.5 7.2a2.8 2.8 0 0 0-2-2C18.8 4.8 12 4.8 12 4.8s-6.8 0-8.5.4a2.8 2.8 0 0 0-2 2A29 29 0 0 0 1 12a29 29 0 0 0 .5 4.8 2.8 2.8 0 0 0 2 2c1.7.4 8.5.4 8.5.4s6.8 0 8.5-.4a2.8 2.8 0 0 0 2-2A29 29 0 0 0 23 12a29 29 0 0 0-.5-4.8z"/><path d="M9.8 15.2 15.5 12 9.8 8.8z"/></symbol>
    <symbol id="i-github" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.9a3.4 3.4 0 0 0-.9-2.6c3.1-.4 6.4-1.5 6.4-7A5.4 5.4 0 0 0 20 4.8 5.1 5.1 0 0 0 19.9 1S18.7.7 16 2.5a13.4 13.4 0 0 0-7 0C6.3.7 5.1 1 5.1 1A5.1 5.1 0 0 0 5 4.8a5.4 5.4 0 0 0-1.5 3.8c0 5.4 3.3 6.6 6.4 7A3.4 3.4 0 0 0 9 18.1V22"/></symbol>
    <symbol id="i-linkedin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></symbol>
  </svg>
SVG;
}

function html_inicio(string $titulo, string $descricao = '', string $classe_body = '', bool $indexar = true): void
{
    $descricao = $descricao ?: 'Notícias, competições e redes sociais do MandacaruBOT, projeto de robótica educacional e tecnológica.';
    ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?></title>
  <meta name="description" content="<?= e($descricao) ?>">
<?php if (!$indexar): ?>  <meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<?php if (is_file(RAIZ . '/img/favicon.png')): ?>
  <link rel="icon" type="image/png" href="<?= e(url('img/favicon.png')) ?>">
  <link rel="apple-touch-icon" href="<?= e(url('img/apple-touch-icon.png')) ?>">
<?php else: ?>
  <link rel="icon" type="image/svg+xml" href="<?= e(url('img/favicon.svg')) ?>">
<?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="<?= FONTES ?>" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(url('css/style.css')) ?>">
</head>
<body<?= $classe_body ? ' class="' . e($classe_body) . '"' : '' ?>>
<?= sprite_icones() ?>

<?php
}

/** Cabeçalho do site (páginas públicas e painel). */
function cabecalho(string $titulo, string $descricao = '', bool $indexar = true): void
{
    html_inicio($titulo . ' | MandacaruBOT', $descricao, '', $indexar);
    $u = usuario_atual();
    ?>
  <a class="pular" href="#conteudo">Pular para o conteúdo</a>

  <header class="topo">
    <div class="topo__barra conteudo">
      <?= logo('branca') ?>

      <div class="sociais sociais--topo">
        <a href="https://instagram.com/" aria-label="Instagram do MandacaruBOT"><svg class="icone"><use href="#i-instagram"/></svg></a>
        <a href="https://youtube.com/" aria-label="YouTube do MandacaruBOT"><svg class="icone"><use href="#i-youtube"/></svg></a>
        <a href="https://github.com/" aria-label="GitHub do MandacaruBOT"><svg class="icone"><use href="#i-github"/></svg></a>
      </div>

      <input type="checkbox" id="menu" class="menu__chave" aria-label="Abrir menu">
      <label for="menu" class="menu__botao" aria-hidden="true"><span></span></label>

      <nav class="menu" aria-label="Principal">
        <ul>
          <li><a href="<?= e(url('index.php')) ?>">Início</a></li>
          <li><a href="<?= e(url('index.php#sobre')) ?>">Sobre</a></li>
          <li><a href="<?= e(url('noticias.php')) ?>">Notícias</a></li>
          <li><a href="<?= e(url('galeria.php')) ?>">Galeria</a></li>
          <li><a href="<?= e(url('index.php#patrocinadores')) ?>">Patrocinadores</a></li>
          <li><a href="<?= e(url('visita.php')) ?>">Visita</a></li>
          <li><a href="#contato">Contato</a></li>
<?php if ($u === null): ?>
          <li class="menu__admin"><a href="<?= e(url('login.php')) ?>">Área admin</a></li>
<?php else: ?>
<?php if (pode_publicar($u)): ?>
          <li class="menu__admin"><a href="<?= e(url('admin/index.php')) ?>">Painel</a></li>
<?php endif; ?>
          <li><a href="<?= e(url('conta.php')) ?>">Minha conta</a></li>
          <li>
            <form method="post" action="<?= e(url('logout.php')) ?>"><?= csrf_campo() ?>
              <button class="menu__sair" type="submit">Sair</button>
            </form>
          </li>
<?php endif; ?>
        </ul>
      </nav>
    </div>
  </header>

  <main id="conteudo">
<?php
}

function rodape(): void
{
    ?>
  </main>

  <footer class="rodape" id="contato">
    <div class="serra serra--escuro" aria-hidden="true"></div>
    <div class="conteudo rodape__grade">
      <div>
        <?= logo('horizontal') ?>
        <p class="rodape__texto">Robótica educacional e tecnológica com raiz no Nordeste.</p>
      </div>

      <nav aria-label="Links rápidos">
        <h2 class="rodape__titulo">Links rápidos</h2>
        <ul>
          <li><a href="<?= e(url('index.php')) ?>">Início</a></li>
          <li><a href="<?= e(url('index.php#sobre')) ?>">Sobre</a></li>
          <li><a href="<?= e(url('noticias.php')) ?>">Notícias</a></li>
          <li><a href="<?= e(url('galeria.php')) ?>">Galeria</a></li>
          <li><a href="<?= e(url('index.php#patrocinadores')) ?>">Patrocinadores</a></li>
          <li><a href="<?= e(url('visita.php')) ?>">Leve o MandacaruBOT à sua escola</a></li>
          <li><a href="<?= e(url('login.php')) ?>">Área do administrador</a></li>
        </ul>
      </nav>

      <div>
        <h2 class="rodape__titulo">Contato</h2>
        <p class="rodape__texto"><a href="mailto:contatomandacarubot@gmail.com">contatomandacarubot@gmail.com</a></p>
        <div class="sociais">
          <a href="https://instagram.com/" aria-label="Instagram"><svg class="icone"><use href="#i-instagram"/></svg></a>
          <a href="https://youtube.com/" aria-label="YouTube"><svg class="icone"><use href="#i-youtube"/></svg></a>
          <a href="https://github.com/" aria-label="GitHub"><svg class="icone"><use href="#i-github"/></svg></a>
          <a href="https://linkedin.com/" aria-label="LinkedIn"><svg class="icone"><use href="#i-linkedin"/></svg></a>
        </div>
      </div>
    </div>
    <p class="rodape__creditos conteudo">© <?= date('Y') ?> MandacaruBOT. Feito pela equipe com carinho e solda.</p>
  </footer>
</body>
</html>
<?php
}

/** Páginas de login e cadastro: tela dividida com a arte do mandacaru. */
function auth_inicio(string $titulo, string $h1, string $texto, string $h2, bool $larga = false): void
{
    html_inicio($titulo . ' | MandacaruBOT', '', 'pagina-login', false);
    ?>
  <main class="login">
    <aside class="login__lado">
      <h1><?= e($h1) ?></h1>
      <p><?= e($texto) ?></p>
      <svg class="login__arte" viewBox="0 0 400 460" aria-hidden="true">
        <defs>
          <pattern id="zig" width="30" height="16" patternUnits="userSpaceOnUse"><path d="M0 16 15 2 30 16" fill="none" stroke="#0C2340" stroke-width="4"/></pattern>
        </defs>
        <circle cx="200" cy="200" r="104" fill="#FFBA35"/>
        <circle cx="200" cy="200" r="138" fill="none" stroke="#0C2340" stroke-width="20" stroke-dasharray="5 15"/>
        <g fill="none" stroke="#0C2340" stroke-width="30" stroke-linecap="round" stroke-linejoin="round">
          <path d="M200 120V400"/><path d="M200 300H125V225"/><path d="M200 260H275V180"/>
        </g>
        <g stroke="#fff" stroke-width="3" stroke-dasharray="3 9" stroke-linecap="round"><path d="M200 140V390M125 285V240M275 245V195"/></g>
        <g fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M125 210V170l-35-35H40M275 165v-30l30-30h55M200 105V60l40-40"/></g>
        <g stroke="#0C2340" stroke-width="3">
          <circle class="pad" cx="40" cy="135" r="9" fill="#31b804"/>
          <circle class="pad" cx="360" cy="105" r="9" fill="#FFBA35"/>
          <circle class="pad" cx="240" cy="20" r="9" fill="#31b804"/>
        </g>
        <rect x="20" y="414" width="360" height="16" fill="url(#zig)"/>
      </svg>
    </aside>

    <section class="login__painel" aria-labelledby="titulo-form">
      <div class="login__caixa<?= $larga ? ' login__caixa--larga' : '' ?>">
        <?= logo('azul') ?>
        <h2 id="titulo-form"><?= e($h2) ?></h2>
        <?php mostrar_flash(); ?>
<?php
}

function auth_fim(string $link_html): void
{
    ?>
        <?= $link_html ?>
        <a class="login__voltar" href="<?= e(url('index.php')) ?>">Voltar para o site</a>
      </div>
    </section>
  </main>
  <script src="<?= e(url('js/auth.js')) ?>"></script>
</body>
</html>
<?php
}

function lista_de_erros(array $erros): void
{
    foreach ($erros as $erro) {
        echo '<p class="aviso aviso--erro" role="alert">' . e($erro) . "</p>\n";
    }
}

function pagina_erro(int $codigo, string $titulo, string $texto): never
{
    http_response_code($codigo);
    cabecalho($titulo, '', false);
    ?>
    <section class="pagina conteudo erro-pagina">
      <h1><?= $codigo ?></h1>
      <h2><?= e($titulo) ?></h2>
      <p><?= e($texto) ?></p>
      <p><a class="botao botao--sol" href="<?= e(url('index.php')) ?>">Voltar para o início</a></p>
    </section>
<?php
    rodape();
    exit;
}
