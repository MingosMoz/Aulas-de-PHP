<?php

require __DIR__ . '/vendor/autoload.php';

use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Email;

// Configura transporte para MailHog (usa o nome do container!)
$transport = Transport::fromDsn('smtp://programwithgio-mailhpg:1025');
$mailer = new Mailer($transport);

// Cria email
$email = (new Email())
    ->from('support@example.com')
    ->to('user@example.com')
    ->subject('Teste de Email')
    ->text('Olá mingos, este é um teste de envio com Symfony Mailer + MailHog.');

// Envia
$mailer->send($email);

echo "Email enviado com sucesso!\n";