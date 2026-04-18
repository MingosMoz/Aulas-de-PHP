<?php

namespace App\Controllers;

use App\Attributes\Get;
use App\Attributes\Post; // Corrigido: estava escrito "Atrributes"
use App\View;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Email;

class UserController
{

    public function __construct(protected Mailer $mailer)
    {
    
    }


    #[Get('user/create')]
    public function create(): View
    {
        return View::make('users/register');
    }

    #[Post('/users')]
    public function register()
    {
        $name = $_POST['name'] ?? '';
        $emailAddress = $_POST['email'] ?? '';
        $firstName = explode(' ', $name)[0];

        $text = <<<Body
Hello $firstName,
Body;

        // Criar email
        $email = (new Email())
            ->from('support@example.com')
            ->to($emailAddress)
            ->subject('Welcome')
            ->text($text);

        
        $this->mailer->send($email);
    }
}