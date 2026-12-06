  <?php
include "./php/utils/session/session_man.inc";
include "./php/utils/article.inc";
include "./php/utils/ksql.inc";

SessionMan::start();

$database = "mandacaru_bot_website_db";
$table = "articles_tb";
$connection = KSQL::connect("localhost", "root", "", $database);

$response = KSQL::get_select_from_response($connection, $table, "ORDER BY id DESC LIMIT 5");

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MandacaruBOT | Robótica educacional do sertão</title>
  <meta name="description" content="Notícias, competições e redes sociais do MandacaruBOT, projeto de robótica educacional e tecnológica.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@600;800&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="./css/style.css">
  <link rel="icon" type="image/png" href="./img/favicon.png">
  <link rel="apple-touch-icon" href="./img/apple-touch-icon.png">
</head>
<body>

  <!-- Ícones (sprite): use com <svg class="icone"><use href="#i-nome"/></svg> -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="i-cacto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22V4M12 16H6V9M12 13h6V7"/></symbol>
    <symbol id="i-instagram" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/></symbol>
    <symbol id="i-youtube" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22.5 7.2a2.8 2.8 0 0 0-2-2C18.8 4.8 12 4.8 12 4.8s-6.8 0-8.5.4a2.8 2.8 0 0 0-2 2A29 29 0 0 0 1 12a29 29 0 0 0 .5 4.8 2.8 2.8 0 0 0 2 2c1.7.4 8.5.4 8.5.4s6.8 0 8.5-.4a2.8 2.8 0 0 0 2-2A29 29 0 0 0 23 12a29 29 0 0 0-.5-4.8z"/><path d="M9.8 15.2 15.5 12 9.8 8.8z"/></symbol>
    <symbol id="i-github" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.9a3.4 3.4 0 0 0-.9-2.6c3.1-.4 6.4-1.5 6.4-7A5.4 5.4 0 0 0 20 4.8 5.1 5.1 0 0 0 19.9 1S18.7.7 16 2.5a13.4 13.4 0 0 0-7 0C6.3.7 5.1 1 5.1 1A5.1 5.1 0 0 0 5 4.8a5.4 5.4 0 0 0-1.5 3.8c0 5.4 3.3 6.6 6.4 7A3.4 3.4 0 0 0 9 18.1V22"/></symbol>
    <symbol id="i-linkedin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></symbol>
  </svg>

  <a class="pular" href="#noticias">Pular para as notícias</a>

  <!-- ============ CABEÇALHO ============ -->
  <header class="topo">
    <div class="topo__barra conteudo">
      <a class="logo" href="#inicio" aria-label="MandacaruBOT, página inicial">
        <img class="logo_mandacaru" src="./img/LogoTipoWhite.png" alt="MandacaruBOT">
      </a>

      <div class="sociais sociais--topo">
        <a href="https://instagram.com/" aria-label="Instagram do MandacaruBOT"><svg class="icone"><use href="#i-instagram"/></svg></a>
        <a href="https://youtube.com/" aria-label="YouTube do MandacaruBOT"><svg class="icone"><use href="#i-youtube"/></svg></a>
        <a href="https://github.com" aria-label="GitHub do MandacaruBOT"><svg class="icone"><use href="#i-github"/></svg></a>
         <?php
         if(SessionMan::exists()) {
           if($_SESSION['profile_role'] == "adm") {
            echo "<a href='./html/admin_area.html' aria-label='admin_area'>Área de Administração</a>";
           }
           echo "<a href='./html/publish.html' aria-label='register'>Publicar</a>";
           echo "<a href='./php/pages/logout.php' aria-label='logout'>Logout</a>";
          }
          else {
            echo "<a href='./html/login.html' aria-label='login'>Login</a>";
            echo "<a href='./html/self_register.html' aria-label='self_register'>Registrar-se</a>";
          }
         ?>
      </div>

      <input type="checkbox" id="menu" class="menu__chave" aria-label="Abrir menu">
      <label for="menu" class="menu__botao" aria-hidden="true"><span></span></label>

      <nav class="menu" aria-label="Principal">
        <ul>
          <li><a href="#inicio">Início</a></li>
          <li><a href="#sobre">Sobre</a></li>
          <li><a href="#noticias">Notícias</a></li>
          <li><a href="galeria.html">Galeria</a></li>
          <li><a href="#contato">Contato</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <!-- ============ HERO ============ -->
    <section class="hero" id="inicio">
      <div class="hero__grade conteudo">
        <div class="hero__texto">
          <h1>Inovação que brota do sertão para o mundo</h1>
          <p id="sobre">O MandacaruBOT reúne estudantes e professores que constroem robôs, programam soluções e levam a tecnologia para dentro da sala de aula. Como o mandacaru, a gente cresce firme onde parece difícil.</p>
          <div class="hero__acoes">
            <a class="botao botao--sol" href="#noticias">Ver últimas notícias</a>
            <a class="botao botao--contorno" href="#conecte">Siga a equipe</a>
          </div>
        </div>

        <!-- Mandacaru em xilogravura com ramos em trilhas de circuito -->
        <svg class="hero__arte" viewBox="0 0 400 460" role="img" aria-label="Mandacaru com ramos em forma de trilhas de circuito, diante de um sol">
          <defs>
            <pattern id="zig" width="30" height="16" patternUnits="userSpaceOnUse"><path d="M0 16 15 2 30 16" fill="none" stroke="#0C2340" stroke-width="4"/></pattern>
          </defs>
          <circle cx="200" cy="200" r="104" fill="#FFBA35"/>
          <circle cx="200" cy="200" r="138" fill="none" stroke="#0C2340" stroke-width="20" stroke-dasharray="5 15"/>
          <g fill="none" stroke="#0C2340" stroke-width="30" stroke-linecap="round" stroke-linejoin="round">
            <path d="M200 120V400"/>
            <path d="M200 300H125V225"/>
            <path d="M200 260H275V180"/>
          </g>
          <g stroke="#fff" stroke-width="3" stroke-dasharray="3 9" stroke-linecap="round">
            <path d="M200 140V390M125 285V240M275 245V195"/>
          </g>
          <g fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
            <path d="M125 210V170l-35-35H40M275 165v-30l30-30h55M200 105V60l40-40"/>
          </g>
          <g stroke="#0C2340" stroke-width="3">
            <circle class="pad" cx="40" cy="135" r="9" fill="#31b804"/>
            <circle class="pad" cx="360" cy="105" r="9" fill="#FFBA35"/>
            <circle class="pad" cx="240" cy="20" r="9" fill="#31b804"/>
          </g>
          <rect x="20" y="414" width="360" height="16" fill="url(#zig)"/>
        </svg>
      </div>
      <div class="serra serra--claro" aria-hidden="true"></div>
    </section>

    <!-- ============ NOTÍCIAS ============ -->
    <section class="secao noticias" id="noticias">
      <div class="conteudo">
        <header class="secao__cab">
          <h2>Últimas atualizações</h2>
          <p>Competições, eventos e bastidores do projeto.</p>
        </header>

        <div class="grade-noticias">
          <!-- Para usar foto: troque o conteúdo de .card__midia por <img src="img/foto.jpg" alt="..."> -->
          <?php
          if ($response && mysqli_num_rows($response) > 0) {
            $first = true; // Para aplicar o estilo de destaque no primeiro card, se desejar
            while ($article = mysqli_fetch_assoc($response)) {
              $classeDestaque = $first ? "card card--destaque" : "card";
              $first = false;

              // Formata a data (opcional)
              $dataArtigo = date("d M Y", strtotime($article['created_on']));
              ?>
              <article class="<?php echo $classeDestaque; ?>">
              <?php $cor = in_array($article['cor'] ?? '', ['azul', 'sol', 'verde', 'noite'], true) ? $article['cor'] : 'azul'; ?>
              <div class="card__midia card__midia--<?= $cor ?>">
              <?php if (!empty($article['img'])) { ?><img src="<?= htmlspecialchars($article['img']) ?>" alt=""><?php } ?>
              <time datetime="<?php echo $article['created_on']; ?>"><?php echo $dataArtigo; ?></time>
              </div>
              <div class="card__corpo">
              <span class="card__tag">Notícia</span>
              <h3><a href="#"><?php echo htmlspecialchars($article['title']); ?></a></h3>
              <p><?php echo htmlspecialchars($article['abstract']); ?></p>
              <a class="card__link" href="php/pages/article.php?slug=<?= $article['slug'] ?>">Ler notícia completa</a> <!--TODO: VOLTAR AQUI-->
              </div>
              </article>
              <?php
            }
          } else {
            echo "<p>Nenhuma notícia publicada no momento.</p>";
          }
          ?>
        </div>
      </div>
    </section>

    <!-- ============ CONECTE-SE ============ -->
    <section class="secao conecte" id="conecte">
      <div class="conteudo">
        <header class="secao__cab">
          <h2>Conecte-se com o Mandacaru</h2>
          <p>Acompanhe a equipe onde o projeto acontece todo dia.</p>
        </header>

        <div class="grade-redes">
          <a class="rede rede--azul" href="https://instagram.com/">
            <svg class="icone rede__icone"><use href="#i-instagram"/></svg>
            <h3>Instagram</h3>
            <p>Bastidores, fotos e stories dos treinos e das competições.</p>
            <span class="rede__perfil">@mandacarubot</span>
          </a>
          <a class="rede rede--sol" href="https://youtube.com/">
            <svg class="icone rede__icone"><use href="#i-youtube"/></svg>
            <h3>YouTube</h3>
            <p>Vídeos dos robôs em ação e tutoriais para quem quer aprender.</p>
            <span class="rede__perfil">@mandacarubot</span>
          </a>
          <a class="rede rede--verde" href="https://github.com/">
            <svg class="icone rede__icone"><use href="#i-github"/></svg>
            <h3>GitHub</h3>
            <p>Código aberto dos nossos projetos. Baixe, teste e contribua.</p>
            <span class="rede__perfil">github.com/mandacarubot</span>
          </a>
          <a class="rede rede--noite" href="https://linkedin.com/">
            <svg class="icone rede__icone"><use href="#i-linkedin"/></svg>
            <h3>LinkedIn</h3>
            <p>Parcerias, apoiadores e a trajetória profissional da equipe.</p>
            <span class="rede__perfil">MandacaruBOT</span>
          </a>
        </div>
      </div>
    </section>
  </main>

  <!-- ============ RODAPÉ ============ -->
  <footer class="rodape" id="contato">
    <div class="serra serra--escuro" aria-hidden="true"></div>
    <div class="conteudo rodape__grade">
      <div>
        <a class="logo" href="#inicio">
          <img class="logo_horizontal" src="./img/LogoTipoHorizontal.png" alt="MandacaruBOT">
        </a>
        <p class="rodape__texto">Robótica educacional e tecnológica com raiz no Nordeste.</p>
      </div>

      <nav aria-label="Links rápidos">
        <h2 class="rodape__titulo">Links rápidos</h2>
        <ul>
          <li><a href="#inicio">Início</a></li>
          <li><a href="#sobre">Sobre</a></li>
          <li><a href="#noticias">Notícias</a></li>
          <li><a href="galeria.html">Galeria</a></li>
        </ul>
      </nav>

      <div>
        <h2 class="rodape__titulo">Contato</h2>
        <p class="rodape__texto"><a href="mailto:contato@mandacarubot.com.br">contato@mandacarubot.com.br</a></p>
        <div class="sociais">
          <a href="https://instagram.com/" aria-label="Instagram"><svg class="icone"><use href="#i-instagram"/></svg></a>
          <a href="https://youtube.com/" aria-label="YouTube"><svg class="icone"><use href="#i-youtube"/></svg></a>
          <a href="https://github.com/" aria-label="GitHub"><svg class="icone"><use href="#i-github"/></svg></a>
          <a href="https://linkedin.com/" aria-label="LinkedIn"><svg class="icone"><use href="#i-linkedin"/></svg></a>
        </div>
      </div>
    </div>
    <p class="rodape__creditos conteudo">© 2026 MandacaruBOT. Feito pela equipe com carinho e solda.</p>
  </footer>

</body>
</html>

<?php
KSQL::close($connection);
?>
