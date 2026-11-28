# MandacaruBOT Website

Site dinâmico do projeto MandacaruBOT, feito por André Pinheiro e Kayo Bezerra como TCC.
Stack: HTML5 + CSS3 + PHP 8 + MariaDB, rodando em XAMPP (desenvolvimento).

## Como rodar no XAMPP
1. Copie esta pasta para `htdocs` (ex.: `/opt/lampp/htdocs/sites-ia`) e inicie Apache e MySQL (`sudo /opt/lampp/lampp start`).
2. Crie o banco: `/opt/lampp/bin/mysql -u root < sql/main.sql` (ou importe `sql/main.sql` no phpMyAdmin).
3. Opcional, notícias de exemplo: `/opt/lampp/bin/mysql -u root < sql/exemplo_noticias.sql`.
4. Abra `http://localhost/sites-ia/`.

Login inicial: `admin@email.com` / `Mandacaru@2026`. **Troque a senha em "Minha conta" no primeiro acesso.**

## Banco com senha própria
Crie `includes/config.local.php` (não vai para o Git):
```php
<?php
define('DB_USER', 'mandacaru');
define('DB_PASS', 'sua-senha-aqui');
```

## Logo e ícone
Arquivos em `img/`:
- `LogoTipoWhite.png`: logo branca, no cabeçalho (fundo escuro)
- `LogoTipoHorizontal.png`: logo horizontal, no rodapé
- `LogoTipo.png`: logo colorida, nas telas de login e cadastro
- `favicon.png` e `apple-touch-icon.png`: ícone da aba do navegador
Para trocar, substitua o arquivo mantendo o nome. Se algum faltar, o site mostra o cacto em SVG com o nome.

## E-mail dos pedidos de visita
Cada pedido enviado em `visita.php` é salvo no banco e avisado por e-mail para `contatomandacarubot@gmail.com`
(biblioteca PHPMailer, em `includes/vendor/phpmailer/`). O botão "Responder" do e-mail já vai para o e-mail da escola.
Se o envio falhar, o pedido continua no painel (Visitas) com a etiqueta "e-mail não enviado".

Para ativar, crie `includes/config.local.php` com a conta que envia e a **senha de app** do Gmail (não a senha normal):
```php
<?php
define('MAIL_USER', 'contatomandacarubot@gmail.com');
define('MAIL_PASS', 'xxxx xxxx xxxx xxxx');   // senha de app de 16 letras
```
Gerar a senha de app: conta Google > Segurança > Verificação em duas etapas (ligar) > Senhas de app.
Sem `MAIL_USER` e `MAIL_PASS` o site funciona normalmente, só não envia e-mail.
Opções avançadas (servidor, porta, destinatário) estão em `includes/config.php` (`MAIL_HOST`, `MAIL_PORT`, `MAIL_SECURE`, `MAIL_TO`).

## Estrutura
- `index.php`, `noticias.php`, `noticia.php`, `galeria.php`: páginas públicas
- `login.php`, `cadastro.php`, `logout.php`, `conta.php`: autenticação
- `admin/`: painel (publicar/editar/excluir notícias; usuários, só para `su`)
- `includes/`: conexão PDO, sessão, CSRF, layout, funções, e-mail (`email.php`)
- `css/style.css`, `js/auth.js`, `img/`, `uploads/` (imagens enviadas)
- `sql/`: banco; `docs/`: diagrama de classes

## Papéis
- `su`: tudo, inclusive gerenciar usuários
- `member`: publica e edita/exclui as próprias notícias
- `user`: conta comum (quem se cadastra sozinho começa aqui)

## Segurança aplicada
Consultas preparadas (PDO), senhas com `password_hash`, sessão regenerada no login, cookie HttpOnly/SameSite,
token CSRF em todo POST, saída escapada (XSS), permissões checadas no servidor, upload validado pelo conteúdo,
limite de tentativas de login e pastas internas bloqueadas por `.htaccess`.
