<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/email.php';

$erros = [];
$v = ['responsavel' => '', 'escola' => '', 'cidade' => '', 'email' => '', 'telefone' => '', 'alunos' => '', 'data_sugerida' => '', 'mensagem' => ''];

if (eh_post()) {
    csrf_validar();
    foreach ($v as $campo => $_) {
        $v[$campo] = trim((string)($_POST[$campo] ?? ''));
    }

    if (($_POST['site'] ?? '') !== '') {
        // campo-isca preenchido: é robô. Finge que deu certo e não grava nada.
        flash('ok', 'Pedido enviado! A equipe do MandacaruBOT entrará em contato.');
        redirecionar('visita.php');
    }
    if (time() - (int)($_SESSION['ultima_visita'] ?? 0) < 30) {
        $erros[] = 'Aguarde alguns segundos antes de enviar outro pedido.';
    }
    if ($v['responsavel'] === '' || mb_strlen($v['responsavel']) > 100) { $erros[] = 'Informe o nome do responsável (até 100 caracteres).'; }
    if ($v['escola'] === '' || mb_strlen($v['escola']) > 150)           { $erros[] = 'Informe o nome da escola ou instituição.'; }
    if ($v['cidade'] === '' || mb_strlen($v['cidade']) > 100)           { $erros[] = 'Informe a cidade.'; }
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL) || strlen($v['email']) > 100) { $erros[] = 'Informe um e-mail válido.'; }
    if ($v['telefone'] !== '' && !preg_match('/^[0-9 ()+\-]{8,25}$/', $v['telefone'])) { $erros[] = 'Telefone inválido. Use só números, espaços, parênteses e traço.'; }

    $alunos = null;
    if ($v['alunos'] !== '') {
        $alunos = filter_var($v['alunos'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5000]]);
        if ($alunos === false) { $erros[] = 'Informe a quantidade de alunos como um número entre 1 e 5000.'; $alunos = null; }
    }
    $data = null;
    if ($v['data_sugerida'] !== '') {
        $d = DateTime::createFromFormat('Y-m-d', $v['data_sugerida']);
        if (!$d || $d->format('Y-m-d') !== $v['data_sugerida'] || $v['data_sugerida'] < date('Y-m-d')) {
            $erros[] = 'Escolha uma data de hoje em diante.';
        } else {
            $data = $v['data_sugerida'];
        }
    }
    if (mb_strlen($v['mensagem']) > 2000) { $erros[] = 'A mensagem pode ter no máximo 2000 caracteres.'; }

    if (!$erros) {
        // 1) Salva no banco primeiro: se o e-mail falhar, o pedido não se perde.
        $dados = [
            'responsavel' => $v['responsavel'], 'escola' => $v['escola'], 'cidade' => $v['cidade'],
            'email' => $v['email'], 'telefone' => $v['telefone'] !== '' ? $v['telefone'] : null,
            'alunos' => $alunos, 'data_sugerida' => $data, 'mensagem' => $v['mensagem'] !== '' ? $v['mensagem'] : null,
        ];
        db()->prepare('INSERT INTO visitas_tb (responsavel, escola, cidade, email, telefone, alunos, data_sugerida, mensagem)
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute(array_values($dados));
        $id_pedido = (int)db()->lastInsertId();

        // 2) Avisa a equipe por e-mail e registra se deu certo.
        if (enviar_pedido_visita($dados)) {
            db()->prepare('UPDATE visitas_tb SET email_enviado = 1 WHERE id = ?')->execute([$id_pedido]);
        }
        $_SESSION['ultima_visita'] = time();
        flash('ok', 'Pedido enviado! A equipe do MandacaruBOT entrará em contato pelo e-mail informado.');
        redirecionar('visita.php');
    }
}

cabecalho('Leve o MandacaruBOT à sua escola', 'Peça uma visita do MandacaruBOT à sua escola: demonstrações de robótica para estudantes.');
?>
    <section class="pagina conteudo">
      <div class="pagina__cab"><h1>Leve o MandacaruBOT à sua escola</h1></div>
      <p class="visita-info">A equipe pode visitar escolas e instituições com demonstrações de robôs e conversa com os estudantes. Preencha o formulário e entraremos em contato para combinar os detalhes.</p>

      <div class="caixa caixa--estreita">
        <?php mostrar_flash(); lista_de_erros($erros); ?>
        <form class="formulario" method="post" action="<?= e(url('visita.php')) ?>">
          <?= csrf_campo() ?>
          <div class="isca" aria-hidden="true"><label>Não preencha este campo <input type="text" name="site" tabindex="-1" autocomplete="off"></label></div>
          <div class="campo"><label for="responsavel">Nome do responsável</label>
            <input type="text" id="responsavel" name="responsavel" maxlength="100" autocomplete="name" required value="<?= e($v['responsavel']) ?>"></div>
          <div class="campo"><label for="escola">Escola ou instituição</label>
            <input type="text" id="escola" name="escola" maxlength="150" required value="<?= e($v['escola']) ?>"></div>
          <div class="campo-duplo">
            <div class="campo"><label for="cidade">Cidade</label>
              <input type="text" id="cidade" name="cidade" maxlength="100" required value="<?= e($v['cidade']) ?>"></div>
            <div class="campo"><label for="alunos">Quantidade de alunos (aprox.)</label>
              <input type="number" id="alunos" name="alunos" min="1" max="5000" value="<?= e($v['alunos']) ?>"></div>
          </div>
          <div class="campo-duplo">
            <div class="campo"><label for="email">E-mail</label>
              <input type="email" id="email" name="email" maxlength="100" autocomplete="email" required value="<?= e($v['email']) ?>"></div>
            <div class="campo"><label for="telefone">Telefone (opcional)</label>
              <input type="text" id="telefone" name="telefone" maxlength="25" autocomplete="tel" value="<?= e($v['telefone']) ?>"></div>
          </div>
          <div class="campo"><label for="data_sugerida">Data sugerida (opcional)</label>
            <input type="date" id="data_sugerida" name="data_sugerida" min="<?= date('Y-m-d') ?>" value="<?= e($v['data_sugerida']) ?>"></div>
          <div class="campo"><label for="mensagem">Mensagem (opcional)</label>
            <textarea id="mensagem" name="mensagem" rows="5" maxlength="2000"><?= e($v['mensagem']) ?></textarea>
            <span class="campo__dica">Conte o que vocês esperam da visita: faixa etária, tema, espaço disponível.</span></div>
          <button class="botao botao--sol" type="submit">Enviar pedido</button>
        </form>
      </div>
    </section>
<?php rodape(); ?>
