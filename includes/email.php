<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/funcoes.php';

require_once __DIR__ . '/vendor/phpmailer/Exception.php';
require_once __DIR__ . '/vendor/phpmailer/PHPMailer.php';
require_once __DIR__ . '/vendor/phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

function email_configurado(): bool
{
    return MAIL_USER !== '' && MAIL_PASS !== '';
}

/** Tira quebras de linha de textos que vão para o cabeçalho do e-mail. */
function linha_unica(string $texto): string
{
    return trim(preg_replace('/\s+/', ' ', $texto) ?? '');
}

/**
 * Avisa a equipe de um novo pedido de visita.
 * Nunca lança erro: devolve false se não enviou (o pedido já está salvo no banco).
 */
function enviar_pedido_visita(array $d): bool
{
    if (!email_configurado()) {
        return false;
    }
    try {
        $m = new PHPMailer(true);
        $m->isSMTP();
        $m->Host    = MAIL_HOST;
        $m->Port    = (int)MAIL_PORT;
        $m->Timeout = 10;
        $m->CharSet = 'UTF-8';
        if (MAIL_SECURE === 'tls') {
            $m->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } elseif (MAIL_SECURE === 'ssl') {
            $m->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } else {
            $m->SMTPSecure  = '';
            $m->SMTPAutoTLS = false;
        }
        $m->SMTPAuth = true;
        $m->Username = MAIL_USER;
        $m->Password = MAIL_PASS;

        // Remetente = a conta do site. O e-mail do visitante vai em "Responder para",
        // porque provedores recusam mensagens com remetente que não é de quem enviou.
        $m->setFrom(MAIL_USER, 'Site MandacaruBOT');
        $m->addAddress(MAIL_TO);
        $m->addReplyTo($d['email'], linha_unica($d['responsavel']));

        $painel = 'Painel > Visitas';
        if (!empty($_SERVER['HTTP_HOST'])) {
            $painel = (!empty($_SERVER['HTTPS']) ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . url('admin/visitas.php');
        }

        $m->Subject = 'Novo pedido de visita: ' . linha_unica($d['escola']);
        $linhas = [
            'Novo pedido de visita do MandacaruBOT',
            '',
            'Responsável: ' . linha_unica($d['responsavel']),
            'Escola/instituição: ' . linha_unica($d['escola']),
            'Cidade: ' . linha_unica($d['cidade']),
            'E-mail: ' . $d['email'],
            'Telefone: ' . ($d['telefone'] ?: 'não informado'),
            'Alunos (aprox.): ' . ($d['alunos'] ?: 'não informado'),
            'Data sugerida: ' . ($d['data_sugerida'] ? data_curta($d['data_sugerida']) : 'não informada'),
            '',
            'Mensagem:',
            $d['mensagem'] ?: '(sem mensagem)',
            '',
            'Para responder, use o botão Responder: a resposta vai direto para ' . $d['email'] . '.',
            'Todos os pedidos também ficam no painel: ' . $painel,
        ];
        $m->isHTML(false);
        $m->Body = implode("\n", $linhas);
        $m->send();
        return true;
    } catch (MailException $ex) {
        error_log('Falha ao enviar e-mail de visita: ' . $ex->getMessage());
        return false;
    } catch (Throwable $ex) {
        error_log('Erro inesperado no envio de e-mail: ' . $ex->getMessage());
        return false;
    }
}
