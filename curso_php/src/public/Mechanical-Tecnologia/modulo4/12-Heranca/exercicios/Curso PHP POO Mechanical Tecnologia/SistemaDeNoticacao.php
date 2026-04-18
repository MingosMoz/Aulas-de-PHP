<?php

abstract class Notificacao{

    protected $mensagem;

    public function __construct($mensagem)
    {
        $this->mensagem = $mensagem;    
    }

    abstract public function enviar();

    protected function prepararMensagem()
    {
        return "Notificacao; ".$this->mensagem;
    }
}

class EmailNotificacao extends Notificacao{
    private $destinatario;

    public function __construct($mensagem, $destinatario)
    {
        parent::__construct($mensagem);
        $this->destinatario = $destinatario;
    }

    public function enviar()
    {
        $msg = $this->prepararMensagem();
        return "Enviar email para {$this->destinatario}:{$msg}";
    }
}

class SMSNotificacao extends Notificacao{
    private $telefone;

    public function __construct($mensagem, $telefone)
    {
        parent::__construct($mensagem);
        $this->telefone = $telefone;
    }

    public function enviar()
    {
        $msg = substr($this->prepararMensagem(), 0, 160);
        return "Enviar SMS para {$this->telefone}: {$msg}";
    }
}

class PushNotificacao extends Notificacao{
    private $dispositivoID;

    public function __construct($mensagem, $dispositivoID)
    {
        parent:: __construct($mensagem);
        $this->dispositivoID = $dispositivoID;
    }
    public function enviar(){
        $msg = $this->prepararMensagem();
        return "Enviando push para dispositivo {$this->dispositivoID}: {$msg}";
    }
}

// Teste
$notificacoes = [
    new EmailNotificacao("Reuniao Amanha", "gilberto@mechanical.co.mz"),
    new SMSNotificacao("Lembrete de pagamento", "840654561"),
    new PushNotificacao("Novo conteudo disponivel", "devicel123"),
];

foreach($notificacoes as $notificacao){
    echo $notificacao->enviar(). "<br>";
}

?>