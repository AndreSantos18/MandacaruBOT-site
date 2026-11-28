<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/artigos.php';

$artigos = listar_publicados(5);

cabecalho('Robótica educacional do sertão');
?>
    <!-- ============ HERO ============ -->
    <section class="hero" id="inicio">
      <div class="hero__grade conteudo">
        <div class="hero__texto">
          <h1>Inovação que brota do sertão para o mundo</h1>
          <p id="sobre">O MandacaruBOT reúne estudantes e professores que constroem robôs, programam soluções e levam a tecnologia para dentro da sala de aula. Como o mandacaru, a gente cresce firme onde parece difícil.</p>
          <div class="hero__acoes">
            <a class="botao botao--sol" href="#noticias">Ver últimas notícias</a>
            <a class="botao botao--contorno" href="#conecte">Siga a equipe</a>
            <a class="botao botao--verde" href="#patrocinadores">Seja patrocinador</a>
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
<?php if ($artigos): ?>
<?php foreach ($artigos as $i => $a): ?>
          <?= card_noticia($a, $i === 0) ?>
<?php endforeach; ?>
<?php else: ?>
          <p>Nenhuma notícia publicada no momento.</p>
<?php endif; ?>
        </div>
        <p class="botoes" style="margin-top:2rem"><a class="botao botao--contorno" href="<?= e(url('noticias.php')) ?>">Ver todas as notícias</a></p>
      </div>
    </section>

    <!-- ============ PATROCINADORES ============ -->
    <section class="secao patrocinio" id="patrocinadores">
      <div class="conteudo">
        <header class="secao__cab">
          <h2>Patrocinadores</h2>
          <p>Quem apoia o MandacaruBOT ajuda a levar robótica para a sala de aula e para as competições.</p>
        </header>

        <!-- Para colocar um patrocinador: troque o conteúdo de um <li class="slot"> por
             <a href="https://site-da-empresa"><img src="img/patrocinadores/logo.png" alt="Nome da empresa"></a> -->
        <ul class="slots" aria-label="Patrocinadores atuais">
          <li class="slot">Seu logo aqui</li>
          <li class="slot">Seu logo aqui</li>
          <li class="slot">Seu logo aqui</li>
          <li class="slot">Seu logo aqui</li>
        </ul>

        <div class="patrocinio__chamada caixa">
          <h3>Quer apoiar o projeto?</h3>
          <p>Empresas, instituições e pessoas podem contribuir com recursos, materiais ou parcerias. Fale com a equipe e conheça as formas de apoio.</p>
          <p class="botoes">
            <a class="botao botao--sol" href="mailto:contatomandacarubot@gmail.com?subject=Quero%20patrocinar%20o%20MandacaruBOT">Quero ser patrocinador</a>
          </p>
        </div>
      </div>
    </section>

    <!-- ============ CONECTE-SE ============ -->
    <section class="secao conecte" id="conecte">
      <div class="conteudo">
        <header class="secao__cab">
          <h2>Conecte-se com o MandacaruBOT</h2>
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
<?php rodape(); ?>
